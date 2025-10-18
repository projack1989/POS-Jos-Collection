<?php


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

	//Penambahan Scanner Barcode Shopee
	public function scanLabelShopee(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'scanner/scanLabelShopee', $data);
	}

	public function checkLabelShopee(){
		$s_package_tracking_number = $this->input->post('s_package_tracking_number');
		$s_created_by = $this->session->userdata('s_email_user');
		$s_updated_by = $this->session->userdata('s_email_user',TRUE);
    	$date = date('Y-m-d');
   	 	$time = gmdate("H:i:s", time()+60*60*7);
    	$d_created_on = $date.' '.$time;
		$d_updated_on = $date.' '.$time;
		$s_id_manifest = uniqid();
		//print_r($s_package_tracking_number);die;
		// 1. cek apakah barcode valid
		/*
		$this->db->select('s_barcode');
		$this->db->where('s_barcode',$s_barcode);
		$query = $this->db->get('tm_stock_barang');
		*/
		// query baru
		$this->db->select("
			tmmt.s_order_number,
			tmmt.s_package_tracking_number
        ");
        $this->db->from("tm_manifest tmmt");
		$this->db->where('tmmt.s_package_tracking_number',$s_package_tracking_number);
        $query = $this->db->get();
		// end query baru

		$num = $query->num_rows();
		$ret = $query->row();
		if(!empty($ret)){
			$infoBarcode ="Tracking Number sudah diinput. Ulangi Kembali";
		}

		if ($num == 0) { // jika Tracking Number belum pernah diinput simpan ke tabel tm_manifest
			$data = array(
				's_id_manifest'=>$s_id_manifest,
				's_order_number'=>$s_package_tracking_number,
				's_package_tracking_number'=>$s_package_tracking_number,
				'n_pieces_number'=>1,
				's_id_status_pesanan'=> "5c797632d9778",
				's_id_mp_type'=>"5d72884a4a122",
				's_created_by'=>$s_created_by,
				'd_created_on'=>$d_created_on,
				'd_tanggal_manifest'=>date('Y-m-d'),
				'n_istatus'=>1
			);
		    $this->db->insert('tm_manifest',$data);

		    $this->db->trans_complete();

		    if ($this->db->trans_status() === FALSE){
		        // gagal simpan barcode ke dalam tabel temp_penjualan
				$msg="Gagal input tracking Number ".$s_package_tracking_number." .Silahkan diulang kembali";
		        echo json_encode(array("statusCode"=>202));
		    }else{
		        // jika sukses insert token
				$msg="sukses input tracking Number ".$s_package_tracking_number;
		        echo json_encode(array("statusCode"=>200,"infoBarcode"=>$msg));
		    }

		}else{ // Jika tracking Number Shopee sudah pernah diinput langsung beri pesan error
			$msg="Tracking Number sudah pernah diinput ".$s_package_tracking_number;
			echo json_encode(array("statusCode"=>201,"infoBarcode"=>$msg));
		}
		/*
		}else { // Jika barcode tidak valid return false
			echo json_encode(array("statusCode"=>202));
		}
		*/
		//echo $s_barcode;
	}
	//End Penambahan Scanner Barcode Shopee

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
		/*
		$this->db->select('s_barcode');
		$this->db->where('s_barcode',$s_barcode);
		$query = $this->db->get('tm_stock_barang');
		*/
		// query baru
		$this->db->select("
		  tmsb.s_id_stock_barang,
		  tmsb.s_barcode,
          tmkm.s_desc as merek,
          tmkml.s_kode_model,
          tmkwa.s_desc as warna,
          tmkun.s_kode_ukuran
        ");
        $this->db->from("tm_stock_barang tmsb");
        //$this->db->join("tm_stock_barang tmsb","tmsb.s_barcode = ttmp.s_barcode");
        $this->db->join("tm_kode_merek tmkm","tmkm.s_id_kode_merek = tmsb.s_id_kode_merek");
        $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsb.s_id_kode_model");
        $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsb.s_id_warna");
		$this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsb.s_id_ukuran");
		$this->db->where('tmsb.s_barcode',$s_barcode);
        $query = $this->db->get();
		// end query baru

		$num = $query->num_rows();
		$ret = $query->row();
		if(!empty($ret)){
			$s_barcode = $ret->s_barcode;
			$s_kode_model = $ret->s_kode_model	;
			$warna = $ret->warna;
			$s_kode_ukuran = $ret->s_kode_ukuran;
			$infoBarcode = $s_kode_model.' '.$warna.' '.$s_kode_ukuran;
		}else{
			$infoBarcode ="Data Barcode TIDAK DITEMUKAN. Ulangi Kembali";
		}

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
				'd_updated_on'=>$d_updated_on,
		    );
		    //print_r($data);die;
		    $this->db->insert('tm_temporary_penjualan',$data);

		    $this->db->trans_complete();

		    if ($this->db->trans_status() === FALSE){
		        // gagal simpan barcode ke dalam tabel temp_penjualan
		        echo json_encode(array("statusCode"=>202));
		    }else{
		        // jika sukses insert token
		        echo json_encode(array("statusCode"=>200,"infoBarcode"=>$infoBarcode));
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
		        echo json_encode(array("statusCode"=>204,"infoBarcode"=>$infoBarcode));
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

	// penambahan data label shopee today
	public function jsonDataLabelShopeeToday(){
		$dateToday = date('Y:m:d');
		$this->load->library('datatables');
    	$this->datatables->select('
			tmmt.s_id_manifest as s_id_manifest,
			tmmt.d_created_on as tanggalTransaksi,
			tmmt.s_order_number as OrderNumber,
			tmmt.s_package_tracking_number as TrackingNumber,
			tmmt.d_tanggal_manifest as TanggalScan,			
			'
		);
		$this->datatables->from("tm_manifest tmmt");
		$this->datatables->where('tmmt.d_tanggal_manifest',$dateToday);
		//$this->datatables->order_by('tmmt.d_tanggal_manifest');
		$this->datatables->add_column('action', anchor('scanner/editDataTempPenjualan/$1','Edit',array('class'=>'btn btn-danger btn-sm')), 's_id_manifest');
		//return print_r($this->datatables->generate());
		echo $this->datatables->generate();
	}
	// end penambahan data label shopee today


	public function jsonDataTempPenjualan(){
		$this->load->library('datatables');
    	$this->datatables->select('
			ttmp.s_barcode as s_barcode,
			ttmp.d_updated_on as tanggalTransaksi,
			tmsb.n_jumlah as stockAkhir,
			ttmp.n_jumlah as jumlahTerjual,
			tmsb.s_id_stock_barang,
			tmkm.s_desc as merek,
			tmkml.s_kode_model,
			tmkwa.s_desc as warna,
			tmkun.s_kode_ukuran,
			ttmp.d_updated_on
			'
		);
		$this->datatables->from("tm_temporary_penjualan ttmp");
        $this->datatables->join("tm_stock_barang tmsb","tmsb.s_barcode = ttmp.s_barcode");
        $this->datatables->join("tm_kode_merek tmkm","tmkm.s_id_kode_merek = tmsb.s_id_kode_merek");
        $this->datatables->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsb.s_id_kode_model");
        $this->datatables->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsb.s_id_warna");
        $this->datatables->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsb.s_id_ukuran");
		
		$this->datatables->add_column('action', anchor('scanner/editDataTempPenjualan/$1','Edit',array('class'=>'btn btn-danger btn-sm')), 's_barcode');
		//return print_r($this->datatables->generate());
		echo $this->datatables->generate();
	}

	public function prosesTempPenjualan(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_barcode = $this->input->post('s_barcode',TRUE);
			$d_tanggal_transaksi = $this->input->post('d_tanggal_transaksi',TRUE);
			//print_r($s_order_number);die;
			$this->form_validation->set_rules(
				's_barcode', 'Barcode',
				'required',
				array(
					'required' => '<font color="red"/>%s tidak boleh kosong</font>',
				)
			);

			$this->form_validation->set_rules(
				'd_tanggal_transaksi', 'Tanggal Transaksi',
				'required',
				array(
					'required' => '<font color="red"/>%s tidak boleh kosong</font>',
				)
			);

      if (empty($s_barcode) OR empty($d_tanggal_transaksi)){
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
					Lengkapi semua Data Barcode / Tanggal Transaksi. Silahkan ulangi kembali</p>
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
            redirect('scanner/index');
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
										redirect('scanner/tempBarcode');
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
										redirect('scanner/importBarcode');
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

	public function clearBarcode(){
		$clearBarcode = $this->mscanner->mclearBarcode();
		if($clearBarcode > 0){
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 1; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Sukses Hapus Temp Barcode";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
					<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Sukses Hapus Temp Barcode</p>
			</div>
			');
			//redirect('scanner/importBarcode');
			redirect($_SERVER['HTTP_REFERER']);
		}else{
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Sukses Hapus Temp Barcode karena proses simpan gagal";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
						<div class="alert alert-danger">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Gagal Hapus Temp Barcode. Silahkan ulangi kembali.</p>
				</div>
				');
				redirect($_SERVER['HTTP_REFERER']);
			}
		//$data['getMenu'] = $this->macl->mgetMenu();
		//$this->load->view('scanner/cetakBarcode', $data);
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
    
    public function tempBarcode(){
		$data['dataStock'] = $this->mscanner->mtempBarcode();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'scanner/tempBarcode', $data);
	}

	public function hapusTempBarcode(){
		//echo"hapusTempBarcode";die;
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			//echo"post";die;
			$save = $this->mscanner->mhapusTempBarcode();
			if($save > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Hapus Temp Barcode";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
						<div class="alert alert-success">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Sukses Hapus Temp Barcode</p>
				</div>
				');
				redirect('scanner/tempBarcode');
		}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Sukses Hapus Temp Barcode karena proses simpan gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
							<div class="alert alert-danger">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									Gagal Hapus Temp Barcode. Silahkan ulangi kembali.</p>
					</div>
					');
					redirect($_SERVER['HTTP_REFERER']);
			}
		}else{
			show_404();
		}
	}

	public function editTempStock($s_barcode = null){
		$defog_s_barcode = $this->enc->defog($s_barcode);
		//print_r($defog_s_barcode);
		// Jika Hasil Decyrpt Valid
		if($defog_s_barcode == TRUE){
			$data['editTempStock'] = $this->mscanner->meditTempStock($defog_s_barcode);
			$data['getMenu'] = $this->macl->mgetMenu();
			$this->template->load('template/template', 'scanner/editTempStock', $data);
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Edit Temporary Pesanan karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Edit Temporary Pesanan Pesanan. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('scanner/dataTempPenjualan');
			exit();
		}
	}

	public function prosesUpdateStock(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_barcode = $this->input->post('s_barcode',TRUE);
			$defog_s_barcode = $this->enc->defog($s_barcode);
			//echo $defog_s_id_stock_barang;die;

			$this->form_validation->set_rules(
				's_barcode', 's_barcode',
				'required',
			array(
				'required' => '<font color="red"/>%s tidak boleh kosong</font>',
			)
		);

		if ($this->form_validation->run() == FALSE){
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Edit jumlah Stock karena tidak lolos form validasi";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
					<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal Update jumlah Stock. Silahkan lengkapi data</p>
			</div>
			');
			redirect($_SERVER['HTTP_REFERER']);
		}else{
			//echo"lolos validasi";die;
			$save = $this->mscanner->mprosesUpdateStock();
			if($save > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Edit Stock";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses Update Temp Stock</p>
				</div>
				');
				redirect('scanner/dataTempPenjualan');
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Edit Stock karena proses simpan gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal Update Temp Stock. Silahkan ulangi kembali.</p>
					</div>
					');
					redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}else{
			show_404();
		}
	}

	public function deleteTempStock($s_barcode = null){
		$defog_s_barcode = $this->enc->defog($s_barcode);
		//print_r($defog_s_barcode);
		// Jika Hasil Decyrpt Valid
		if($defog_s_barcode == TRUE){
			$save = $this->mscanner->mdeleteTempStock($defog_s_barcode);
			if($save > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Delete Temporary Stock";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses Delete Temp Stock</p>
				</div>
				');
				redirect('scanner/dataTempPenjualan');
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Edit Stock karena proses simpan gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal Delete Temp Stock. Silahkan ulangi kembali.</p>
					</div>
					');
					redirect($_SERVER['HTTP_REFERER']);
			}

		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Delete Temporary Pesanan karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Delete Temporary Pesanan Pesanan. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('scanner/dataTempPenjualan');
			exit();
		}
	}
   
// --------------------------------------- Penambahan Function Import Temp Penjualan ----------------------------------------------------------//
	public function importTempPenjualan(){
		//echo"importTempPenjualan";die;
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_updated_by = $this->session->userdata('s_email_user');
			$s_created_by = $this->session->userdata('s_email_user');
			$date = date('Y-m-d');
			$time = gmdate("H:i:s", time()+60*60*7);
			$d_updated_on = $date.' '.$time;
			$d_created_on = $date.' '.$time;

			$s_import_temp_penjualan = $this->input->post('s_import_temp_penjualan',true);

				if (empty($_FILES['s_import_temp_penjualan']['name'])) {
					//echo"gagal validasi";die;
				//if ($this->form_validation->run() == FALSE){
					$data['dataStock'] = $this->mscanner->mdataStock();
					$data['getMenu'] = $this->macl->mgetMenu();
					//$this->template->load('template/template', 'scanner/dataStock', $data);
					$this->template->load('template/template', 'scanner/index', $data);
				}else{

					//echo"prosesImportPaymentLazada";die;
					$config['upload_path']      = './assets/import/'; //siapkan path untuk upload file
					$config['allowed_types']    = '*'; //siapkan format file
					$config['file_name']        = 'doc'.time(); //rename file yang diupload

					$this->load->library('upload', $config);
					//echo"upload";die;
					if ($this->upload->do_upload('s_import_temp_penjualan'))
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
											//print_r($row[6]);die;
											// Array ( [0] => Merek [1] => Model [2] => Warna [3] => Barcode [4] => Ukuran [5] => Stock [6] => Terjual )
											if ($numRow > 1){
												//if($row[6] > 0 and $row[6] !="Terjual"){
													$data = array(
														's_barcode' => $row[3],
														'n_jumlah'=>$row[5],
														's_created_by'=>$s_created_by,
														'd_created_on'=>$d_created_on,
													);
												//}
												//tambahkan array $data ke $save
												$arrPush = array_push($save, $data);
												//print_r($arrPush);die;
											}

											$numRow++;
									}
									//simpan data ke database

									$result = $this->mscanner->mimportTempPenjualan($save);
									//$result = 1;die;
							if($result > 0){
										// Start Catat Log Activity
										$s_url_menu = base_url(uri_string());
										$n_status = 1; // 1 =  Sukses , 2 = Gagal
										$s_activity = "Sukses import Temp Penjualan";
										$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

										// End Catat Log Activity
										// Clear Session Cart
										$this->session->set_flashdata('message',
										'
										<div class="row-fluid">
										<div class="alert alert-success">
											<button type="button" class="close" data-dismiss="alert">&times;</button>
											Sukses import Temp Penjualan</p>
										</div>
										');
										redirect('scanner/index');
										exit();
								}else{
										// Start Catat Log Activity
										$s_url_menu = base_url(uri_string());
										$n_status = 2; // 1 =  Sukses , 2 = Gagal
										$s_activity = "Gagal import Temp Penjualan";
										$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
										// End Catat Log Activity
										$this->session->set_flashdata('message',
										'
											<div class="row-fluid">
											<div class="alert alert-danger">
												<button type="button" class="close" data-dismiss="alert">&times;</button>
												Gagal Sukses import Temp Penjualan. Silahkan ulangi kembali</p>
											</div>
										');
										redirect('scanner/index');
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
// --------------------------------------- Penambahan Function Import Temp Penjualan ----------------------------------------------------------//

}
