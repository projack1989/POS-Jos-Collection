<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//load Spout Library
require_once APPPATH.'third_party/Spout/Autoloader/autoload.php';

use Box\Spout\Reader\ReaderFactory;
use Box\Spout\Common\Type;


class Scanner extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */

	function __construct(){
		parent::__construct();
		$this->load->model('mscanner');
		$this->load->library('template');
		$this->load->library('enc');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		$this->enc->cekAcl();
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}

	public function index(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'scanner/index', $data);
	}

	public function checkBarcode(){
		$s_barcode = $this->input->post('s_barcode');
		$s_created_by = $this->session->userdata('s_email_user');
		$s_updated_by = $this->session->userdata('s_email_user',TRUE);
    	$date = date('Y-m-d');
   	 	$time = gmdate("H:i:s", time()+60*60*7);
    	$d_created_on = $date.' '.$time;
		$d_updated_on = $date.' '.$time;

		// 1. cek apakah barcode valid
		$this->db->select('s_barcode');
		$this->db->where('s_barcode',$s_barcode);
		$query = $this->db->get('tm_stock_barang');
		$num = $query->num_rows();

		if ($num > 0) {
			// 2. Jika barcode valid
			// 2.a Cek apakah kode barcode sudah pernah diinput pada hari ini
			$this->db->select('s_barcode');
			$this->db->where('s_barcode',$s_barcode);
			$cekDuplicate = $this->db->get('tm_temporary_penjualan');
			$numDuplicate = $cekDuplicate->num_rows();
			if($numDuplicate == 0){ // 2.b Input barcode jika masih kosong untuk transaksi hari ini
				$data = array(
		        's_barcode'=>$s_barcode,
		        'n_jumlah'=>'1',
		        's_created_by'=>$s_created_by,
		    );
		    //print_r($data);die;
		    $this->db->insert('tm_temporary_penjualan',$data);

		    $this->db->trans_complete();

		    if ($this->db->trans_status() === FALSE){
		        // gagal simpan barcode ke dalam tabel temp_penjualan
		        echo json_encode(array("statusCode"=>202));
		    }else{
		        // jika sukses insert token
		        echo json_encode(array("statusCode"=>200));
		    }

			}else{ // 2.c Update kolom jumlah barang terjual pada tabel temp_penjualan jika sudah pernah diinput
				// 2.d Cek jumlah pesanan sementara pada temp penjualan berdasarkan Barcode
				$this->db->select('n_jumlah');
				$this->db->where('s_barcode',$s_barcode);
				$result = $this->db->get('tm_temporary_penjualan')->row();
				$n_jumlah = $result->n_jumlah;
				$newStock = $n_jumlah +1;

				$data = array(
						'n_jumlah'=>$newStock,
						's_updated_by'=>$s_updated_by,
						'd_updated_on'=>$d_updated_on,
				);
				//print_r($data);die;
				$this->db->where('s_barcode',$s_barcode);
				$this->db->update('tm_temporary_penjualan',$data);

				$this->db->trans_complete();

		    if ($this->db->trans_status() === FALSE){
		        // generate an error... or use the log_message() function to log your error
						// gagal update stock pada temp_penjualan
		        echo json_encode(array("statusCode"=>203));
		    }else{
		        	// sukses update stock pada temp_penjualan
		        echo json_encode(array("statusCode"=>204));
		    }


			}

		}
		else { // Jika barcode tidak valid return false
			echo json_encode(array("statusCode"=>201));
		}
		//echo $s_barcode;
	}

	public function dataTempPenjualan(){
		$data['dataTempPenjualan'] = $this->mscanner->mdataTempPenjualan();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'scanner/dataTempPenjualan', $data);
	}

	public function prosesTempPenjualan(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_barcode = $this->input->post('s_barcode',TRUE);
			//print_r($s_order_number);die;
      $this->form_validation->set_rules(
          's_barcode', 'Barcode',
          'required',
          array(
              'required' => '<font color="red"/>%s tidak boleh kosong</font>',
          )
      );

      if (empty($s_barcode)){
      	// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Proses Penjualan Sementara karena Barcode kosong";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Kode Barcode tidak boleh kosong. Silahkan ulangi kembali</p>
				</div>
				');
				redirect('scanner/dataTempPenjualan');
				exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mscanner->mprosesTempPenjualan();

        if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses simpan Temp Penjualan";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

					// End Catat Log Activity
					// Clear Session Cart
					$this->session->unset_userdata('s_cart_session');
          $this->session->set_flashdata('message',
          '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil simpan Temp Penjualan</p>
					</div>
            ');
            redirect('scanner/dataTempPenjualan');
        	exit();
        }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal simpan Temp Penjualan";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
          $this->session->set_flashdata('message',
          '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal simpan Temp Penjualan. Silahkan ulangi kembali</p>
					</div>
          ');
          redirect('scanner/dataTempPenjualan');
          exit();
        }
			}
		}else{
			show_404();
		}
	}

	public function importBarcode(){
		$data['dataStock'] = $this->mscanner->mdataStock();
		$data['getMenu'] = $this->macl->mgetMenu();
		//$this->template->load('template/template', 'scanner/dataStock', $data);
		$this->template->load('template/template', 'scanner/importBarcode', $data);
	}

	public function testCetak(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->load->view('scanner/testCetak', $data);
	}

	public function prosesImportBarcode(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_updated_by = $this->session->userdata('s_email_user');
			$s_created_by = $this->session->userdata('s_email_user');
			$date = date('Y-m-d');
			$time = gmdate("H:i:s", time()+60*60*7);
			$d_updated_on = $date.' '.$time;
			$d_created_on = $date.' '.$time;

			$s_import_file = $this->input->post('s_import_file',true);

				if (empty($_FILES['s_import_file']['name'])) {
					//echo"gagal validasi";die;
				//if ($this->form_validation->run() == FALSE){
					$data['dataStock'] = $this->mscanner->mdataStock();
					$data['getMenu'] = $this->macl->mgetMenu();
					//$this->template->load('template/template', 'scanner/dataStock', $data);
					$this->template->load('template/template', 'scanner/importBarcode', $data);
				}else{

				//echo"prosesImportPaymentLazada";die;
					$config['upload_path']      = './assets/import/'; //siapkan path untuk upload file
					$config['allowed_types']    = '*'; //siapkan format file
					$config['file_name']        = 'doc'.time(); //rename file yang diupload

					$this->load->library('upload', $config);
					//echo"upload";die;
					if ($this->upload->do_upload('s_import_file'))
					{

							//fetch data upload
							$file   = $this->upload->data();

							$reader = ReaderFactory::create(Type::ODS); //set Type file xlsx
							$reader->open('assets/import/'.$file['file_name']); //open file xlsx

							//looping pembacaat sheet dalam file
							foreach ($reader->getSheetIterator() as $sheet)
							{
									$s_id_manifest = uniqid();
									$numRow = 1;
									//print_r($sheet->getRowIterator());
									//siapkan variabel array kosong untuk menampung variabel array data
									$save   = array();

									//looping pembacaan row dalam sheet
									foreach ($sheet->getRowIterator() as $row)
									{

											if ($numRow > 1){
												$data = array(
														's_barcode' => $row[0],
												);
												//tambahkan array $data ke $save
												$arrPush = array_push($save, $data);
												//print_r($arrPush);
											}

											$numRow++;
									}
									//simpan data ke database

									$result = $this->mscanner->mprosesImportBarcode($save);
									//$result = 1;die;
							if($result > 0){
										// Start Catat Log Activity
										$s_url_menu = base_url(uri_string());
										$n_status = 1; // 1 =  Sukses , 2 = Gagal
										$s_activity = "Sukses import Manifest Lazada";
										$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

										// End Catat Log Activity
										// Clear Session Cart
										$this->session->set_flashdata('message',
										'
										<div class="row-fluid">
										<div class="alert alert-success">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											Sukses import Manifest Lazada</p>
										</div>
										');
										redirect('scanner/cetakBarcode');
										exit();
								}else{
										// Start Catat Log Activity
										$s_url_menu = base_url(uri_string());
										$n_status = 2; // 1 =  Sukses , 2 = Gagal
										$s_activity = "Gagal uSukses import payement Lazada";
										$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
										// End Catat Log Activity
										$this->session->set_flashdata('message',
										'
											<div class="row-fluid">
											<div class="alert alert-danger">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												Gagal Sukses import Manifest Lazada. Silahkan ulangi kembali</p>
											</div>
										');
										redirect('scanner/cetakBarcode');
										exit();
								}
									//tutup spout reader
									$reader->close();
							}
					}else{
							echo "Error :".$this->upload->display_errors(); //tampilkan pesan error jika file gagal diupload
					}
			}
		}
	}

	public function cetakBarcode1(){

		//generate barcode
		//Zend_Barcode::render('code128', 'image', array('text'=>$code), array());
		$data['getDataBarcode'] = $this->mscanner->mgetDataBarcode();
		//print_r($data['getDataBarcode']);die;
		//$i = 0;

		//echo '<table border = "1">
		//<tr>';
		foreach($data['getDataBarcode'] as $item){
				//print_r($item);
				//load library
				$this->load->library('zend');
				//load in folder Zend
				$this->zend->load('Zend/Barcode');
		    $s_barcode = $item->s_barcode;
				//echo $s_barcode;
		    //$i++;
				//echo '<td>'.Zend_Barcode::render('code128', 'image', array('text'=>$s_barcode), array()).'</td>';
		  	Zend_Barcode::render('code128', 'image', array('text'=>$s_barcode), array());

		    //if($i == 4) { // three items in a row. Edit this to get more or less items on a row
		        //echo '</tr><tr>';
		        //$i = 0;
		    //}
		}
		//echo '    </tr>
		        //</table>';
		//$data['getMenu'] = $this->macl->mgetMenu();
		//$this->load->view('scanner/cetakBarcode', $data);
	}

	public function cetakBarcode(){
		$data['getDataBarcode'] = $this->mscanner->mgetDataBarcode();
		//$data['getMenu'] = $this->macl->mgetMenu();
		$this->load->view('scanner/cetakBarcode', $data);
	}

	public function set_barcode($code="")
	{
		//load library
		$this->load->library('zend');
		//load in folder Zend
		$this->zend->load('Zend/Barcode');
		$rendererOptions = array();
		//generate barcode
		Zend_Barcode::render('code128', 'image', array('text'=>$code), array($rendererOptions));
	}

}
