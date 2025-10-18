<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//load Spout Library
require_once APPPATH.'third_party/Spout/Autoloader/autoload.php';

use Box\Spout\Reader\ReaderFactory;
use Box\Spout\Common\Type;

class Transaksi extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->model('mmaster');
		//$this->load->model('mbarang');
		$this->load->model('mtransaksi');
		$this->load->model('muser');
		$this->load->library('template');
		$this->load->library('enc');
		$this->load->library(array('PHPExcel','PHPExcel/IOFactory'));

		// proteksi untuk cek session
		$this->enc->cekAcl();
		if(! $this->session->userdata('validated')){
        	redirect('login');
        }
	}

	public function penjualan(){
		//echo"test";die;
		$data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
		$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'transaksi/add_transaksi_penjualan', $data);
	}

	public function proses_transaksi(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_no_pesanan = $this->input->post('s_no_pesanan',TRUE);
			$s_id_metode = $this->input->post('s_id_metode',TRUE);
			$s_id_status_pesanan = $this->input->post('s_id_status_pesanan',TRUE);
			$n_jumlah_pesanan = $this->input->post('n_jumlah_pesanan',TRUE);
			$d_harga_ritel = $this->input->post('d_harga_ritel',TRUE);
			$d_tanggal_pesanan = $this->input->post('d_tanggal_pesanan',TRUE);
			$s_nama_pembeli = $this->input->post('s_nama_pembeli',TRUE);
			$s_no_telp = $this->input->post('s_no_telp',TRUE);

			$this->form_validation->set_rules(
                's_nama_pembeli', 'Nama Pembeli',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                's_no_telp', 'No. Telp',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

			$this->form_validation->set_rules(
                's_no_pesanan', 'No. Pesanan',
                'required|callback_checkNoPesanan['.$s_no_pesanan.']',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

			$this->form_validation->set_rules(
                's_id_metode', 'Metode Pembayaran',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

			$this->form_validation->set_rules(
                's_id_status_pesanan', 'Status Pesanan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'n_jumlah_pesanan', '	Jumlah Pesanan',
                'numeric|required',
                array(
                    'numeric'=>'<font color="red"/>Format %s hanya boleh angka</font>',
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'd_harga_ritel', 'Harga Retail',
                'numeric|required',
                array(
                    'numeric'=>'<font color="red"/>Format %s hanya boleh angka</font>',
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'd_tanggal_pesanan', 'Tanggal Pesanan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'd_tanggal_kirim', 'Tanggal Kirim',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
            	//print_r(validation_errors());die;
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal simpan transaksi karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
				$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
				$data['getMenu'] = $this->macl->mgetMenu();
				$this->template->load('template/template', 'transaksi/add_transaksi_penjualan', $data);
			}else{
				//echo"lolos validasi";die;

				$result = $this->mtransaksi->mproses_transaksi();

            	if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses simpan transaksi";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

					// End Catat Log Activity
					// Clear Session Cart
					$this->session->unset_userdata('s_cart_session');
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil simpan transaksi</p>
					</div>
                    ');
                    redirect('transaksi/penjualan');
                	exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal simpan transaksi karena proses simpan gagal ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal simpan transaksi. Silahkan ulangi kembali</p>
					</div>
                    ');
                    redirect('transaksi/penjualan');
                    exit();
                }
			}
		}else{
			show_404();
		}
	}

	public function checkNoPesanan($s_no_pesanan) {
		$this->db->select("count(*) as jumlah");
        $this->db->from("tm_penjualan tmpn");
        $this->db->where("tmpn.s_no_pesanan",$s_no_pesanan);
        $query = $this->db->get();
        $ret = $query->row();
		$jumlah = $ret->jumlah;

        if ($jumlah > 0){
            $this->form_validation->set_message('checkNoPesanan', "<font color='red'/>%s ".$s_no_pesanan." sudah pernah diinput. Silahkan cek kembali No. Pesanan Anda</font>");
            return FALSE;
        }else{
            return TRUE;
        }
    }

	public function dataPenjualan(){
		$data['dataPenjualan'] = $this->mtransaksi->mdataPenjualan();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'transaksi/dataPenjualan', $data);
	}

	public function jsonDataPenjualan2(){
		$this->load->library('datatables');
    $this->datatables->select('
			tmte.s_desc as s_desc_marketPlace,
			tmsn.s_desc as status_pesanan,
			tmmft.s_order_number as s_order_number,
			tmmft.s_package_tracking_number as s_package_tracking_number,
			tmmft.n_pieces_number as n_pieces_number,
			tmmft.d_tanggal_manifest as d_tanggal_manifest
			'
		);
    $this->datatables->from('tm_manifest tmmft');
		$this->datatables->join('tm_status_pesanan tmsn','tmsn.s_id_status_pesanan = tmmft.s_id_status_pesanan');
		$this->datatables->join('tm_mp_type tmte','tmte.s_id_mp_type = tmmft.s_id_mp_type');
		$this->datatables->add_column('action', anchor('transaksi/editDataPenjualan2/$1','Edit',array('class'=>'btn btn-danger btn-sm')), 's_order_number');
		//return print_r($this->datatables->generate());
		echo $this->datatables->generate();
	}

	public function dataPenjualan2(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'transaksi/dataPenjualan2', $data);
	}

	public function editDataPenjualan2($s_order_number = null){
		$data['editDataPenjualan2'] = $this->mtransaksi->meditDataPenjualan2($s_order_number);
		$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan2();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'transaksi/editDataPenjualan2', $data);
	}

	public function editStatusPesanan($s_id_pesanan = null){
		$defog_s_id_pesanan = $this->enc->defog($s_id_pesanan);
		// Jika Hasil Decyrpt Valid
		if($defog_s_id_pesanan == TRUE){
			$data['editStatusPesanan'] = $this->mtransaksi->meditStatusPesanan($defog_s_id_pesanan);
			$data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
			$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
			$data['getMenu'] = $this->macl->mgetMenu();
			$this->template->load('template/template', 'transaksi/editStatusPesanan', $data);
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Edit Pesanan karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Edit Pesanan. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('transaksi/dataPenjualan');
			exit();
		}
	}

	public function updateStatusPesanan2(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_order_number = $this->input->post('s_order_number',TRUE);
			$d_tanggal_update_pesanan = $this->input->post('d_tanggal_update_pesanan',TRUE);

			$this->form_validation->set_rules(
          's_order_number', 'Order Number',
          'required',
          array(
              'required' => '<font color="red"/>%s tidak boleh kosong</font>',
          )
      );

			$this->form_validation->set_rules(
          'd_tanggal_update_pesanan', 'Tanggal Update Pesanan',
          'required',
          array(
              'required' => '<font color="red"/>%s tidak boleh kosong</font>',
          )
      );

        if ($this->form_validation->run() == FALSE){
						//echo"tidak lolos";die;
						$s_url_menu = base_url(uri_string());
						$n_status = 2; // 1 =  Sukses , 2 = Gagal
						$s_activity = "Gagal Edit Pesanan karena tidak lolos validasi";
						$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
						// End Catat Log Activity
						$this->session->set_flashdata('message',
						'
						<div class="row-fluid">
							<div class="alert alert-danger">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Gagal Edit Pesanan. Silahkan ulangi kembali.</p>
						</div>
						');
						redirect('transaksi/dataPenjualan2');
						exit();
			}else{
				//echo"lolos validasi";die;

				$result = $this->mtransaksi->mupdateStatusPesanan2();

        if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses update status pesanan";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

					// End Catat Log Activity
					// Clear Session Cart
					$this->session->unset_userdata('s_cart_session');
          $this->session->set_flashdata('message',
          '
							<div class="row-fluid">
							<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Sukses update status pesanan</p>
							</div>
          ');
          redirect('transaksi/dataPenjualan2');
          exit();
        }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal update status pesanan";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
          $this->session->set_flashdata('message',
          '
						<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal Gagal update status pesanan. Silahkan ulangi kembali</p>
						</div>
          ');
          redirect('transaksi/dataPenjualan2');
          exit();
        }
			}
		}else{
			show_404();
		}
	}

	public function updateStatusPesanan(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_id_pesanan = $this->input->post('s_id_pesanan',TRUE);
			$s_id_status_pesanan = $this->input->post('s_id_status_pesanan',TRUE);
			$d_tanggal_update_pesanan = $this->input->post('d_tanggal_update_pesanan',TRUE);

			$this->form_validation->set_rules(
                's_id_pesanan', 'ID Pesanan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                's_id_status_pesanan', 'Status Pesanan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

			$this->form_validation->set_rules(
                'd_tanggal_update_pesanan', 'Tanggal Update',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
            	//print_r(validation_errors());die;
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal update Status Pesanan karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $defog_s_id_pesanan = $this->enc->defog($s_id_pesanan);
				// Jika Hasil Decyrpt Valid
				if($defog_s_id_pesanan == TRUE){
					$data['editStatusPesanan'] = $this->mtransaksi->meditStatusPesanan($defog_s_id_pesanan);
					$data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
					$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
					$data['getMenu'] = $this->macl->mgetMenu();
					$this->template->load('template/template', 'transaksi/editStatusPesanan', $data);
				}else{ // Jika Hasil Decyrpt Tidak Valid
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal Edit Pesanan karena proses hasil decyrpt tidak valid";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal Edit Pesanan. Silahkan ulangi kembali.</p>
					</div>
					');
					redirect('transaksi/dataPenjualan');
					exit();
				}
			}else{
				//echo"lolos validasi";die;

				$result = $this->mtransaksi->mupdateStatusPesanan();

            	if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses update status pesanan";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

					// End Catat Log Activity
					// Clear Session Cart
					$this->session->unset_userdata('s_cart_session');
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses update status pesanan</p>
					</div>
                    ');
                    redirect('report/dalamPengiriman');
                	exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal update status pesanan";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal Gagal update status pesanan. Silahkan ulangi kembali</p>
					</div>
                    ');
                    redirect('report/dalamPengiriman');
                    exit();
                }
			}
		}else{
			show_404();
		}
	}



	public function importManifest(){
		$data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
		$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
		$data['getMpType'] = $this->mtransaksi->mgetMpType();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'transaksi/importManifest', $data);
	}

  public function prosesImportManifestLazada(){
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
      $s_updated_by = $this->session->userdata('s_email_user');
      $s_created_by = $this->session->userdata('s_email_user');
      $date = date('Y-m-d');
      $time = gmdate("H:i:s", time()+60*60*7);
      $d_updated_on = $date.' '.$time;
      $d_created_on = $date.' '.$time;

      $d_tanggal_manifest = $this->input->post('d_tanggal_manifest',true);
			$s_id_mp_type = $this->input->post('s_id_mp_type',true);

      $this->form_validation->set_rules(
            'd_tanggal_manifest', 'Tanggal Manifest',
            'required',
            array(
                'required' => '<font color="red"/>%s tidak boleh kosong</font>',
            )
        );

				$this->form_validation->set_rules(
	            's_id_mp_type', 'Market Place Type',
	            'required',
	            array(
	                'required' => '<font color="red"/>%s tidak boleh kosong</font>',
	            )
	        );

        if ($this->form_validation->run() == FALSE){
            $data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
            $data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
            $data['getMenu'] = $this->macl->mgetMenu();
            $this->template->load('template/template', 'transaksi/importManifest', $data);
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

                      if ($numRow > 1)
                      {
                          $checkDuplicateTrackingNumber = $this->checkDuplicateTrackingNumber($row[1]);
                          $jsonDecode = json_decode($checkDuplicateTrackingNumber,TRUE);
                          //print_r($jsonDecode);die;
                          if($jsonDecode['s_package_tracking_number_double'] == 0){
                            $data = array(
                                's_id_manifest'               => $s_id_manifest,
                                'd_tanggal_manifest'          => $d_tanggal_manifest,
																's_id_mp_type'								=> $s_id_mp_type,
                                's_order_number'              => $row[0],
                                's_package_tracking_number'   => $row[1],
                                'n_pieces_number'             => $row[2],
																's_id_status_pesanan'					=> "5c797632d9778",
                                's_created_by'	              =>$s_created_by
                            );
                            //print_r($row);
                            }else{
                              // Start Catat Log Activity
                              $s_url_menu = base_url(uri_string());
                              $n_status = 1; // 1 =  Sukses , 2 = Gagal
                              $s_activity = "Gagal import payement Lazada";
                              $this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

                              // End Catat Log Activity
                              // Clear Session Cart
                              $this->session->set_flashdata('message',
                              '
                              <div class="row-fluid">
                              <div class="alert alert-danger">
                                <button type="button" class="close" data-dismiss="alert">&times;</button>
                                Gagal import payement Lazada. Terdapat duplikasi No. Pesanan '.$jsonDecode['s_transaction_number'].'</p>
                              </div>
                              ');
                              redirect('transaksi/importPaymentLazada');
                              exit();
                            }
                        //tambahkan array $data ke $save
                        $arrPush = array_push($save, $data);
                        //print_r($arrPush);
                      }

                      $numRow++;
                  }
                  //simpan data ke database

                  $result = $this->mtransaksi->mprosesImportManifestLazada($save);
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
                    redirect('transaksi/importManifest');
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
                    redirect('transaksi/importManifest');
                    exit();
                }
                  //tutup spout reader
                  $reader->close();

                  //hapus file yang sudah diupload
                  //unlink('temp_doc/'.$file['file_name']);

                  //tampilkan pesan success dan redirect ulang ke index controller import
                  /*
                  echo    '<script type="text/javascript">
                             alert(\'Data berhasil disimpan\');
                             window.location.replace("'.base_url().'");
                         </script>';
                  */
              }
          }
          else{
              echo "Error :".$this->upload->display_errors(); //tampilkan pesan error jika file gagal diupload
          }
      }
    }

    $this->load->view('import');
  }

	public function prosesImportPaymentLazada(){
		//ketika button submit diklik
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        	$s_updated_by = $this->session->userdata('s_email_user');
	        $s_created_by = $this->session->userdata('s_email_user');
	        $date = date('Y-m-d');
	        $time = gmdate("H:i:s", time()+60*60*7);
	        $d_updated_on = $date.' '.$time;
	        $d_created_on = $date.' '.$time;

	        $s_periode_pembayaran_awal = $this->input->post('s_periode_pembayaran_awal');
	        $s_periode_pembayaran_akhir = $this->input->post('s_periode_pembayaran_akhir');

	        $this->form_validation->set_rules(
                's_periode_pembayaran_awal', 'Periode Pembayaran Awal',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                's_periode_pembayaran_akhir', 'Periode Pembayaran Akhir',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
            	$data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
				$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
				$data['getMenu'] = $this->macl->mgetMenu();
				$this->template->load('template/template', 'transaksi/importPaymentLazada', $data);
            }else{

	        	//echo"prosesImportPaymentLazada";die;
	            $config['upload_path']      = './assets/import/'; //siapkan path untuk upload file
	            $config['allowed_types']    = 'csv'; //siapkan format file
	            $config['file_name']        = 'doc'.time(); //rename file yang diupload

	            $this->load->library('upload', $config);

	            if ($this->upload->do_upload('s_import_file'))
	            {
	                //fetch data upload
	                $file   = $this->upload->data();

	                $reader = ReaderFactory::create(Type::CSV); //set Type file xlsx
	                $reader->open('assets/import/'.$file['file_name']); //open file xlsx

	                //looping pembacaat sheet dalam file
	                foreach ($reader->getSheetIterator() as $sheet)
	                {
	                	$s_id_import_payment = uniqid();
	                    $numRow = 1;
	 					//print_r($sheet->getRowIterator());
	                    //siapkan variabel array kosong untuk menampung variabel array data
	                    $save   = array();

	                    //looping pembacaan row dalam sheet
	                    foreach ($sheet->getRowIterator() as $row)
	                    {

	                        if ($numRow > 1)
	                        {
	                            $checkDuplicateTransNumber = $this->checkDuplicateTransNumber($row[3]);
	                            $jsonDecode = json_decode($checkDuplicateTransNumber,TRUE);
	                            //print_r($jsonDecode);die;
	                            if($jsonDecode['s_transaction_number_double'] == 0){
		                            $data = array(
		                            	's_id_import_payment'=>$s_id_import_payment,
		                            	's_periode_pembayaran_awal'=>$s_periode_pembayaran_awal,
		                            	's_periode_pembayaran_akhir'=>$s_periode_pembayaran_akhir,

		                                's_transaction_date'              => $row[0],
		                                's_transaction_type'     => $row[1],
		                                's_fee_name'            => $row[2],
		                                's_transaction_number'            => $row[3],
		                                's_details'            => $row[4],

		                                's_seller_sku'              => $row[5],
		                                's_lazada_sku'     => $row[6],
		                                'd_amount'            => $row[7],
		                                'd_vat_amount'            => $row[8],
		                                'd_wht_amount'            => $row[9],

		                                'd_wht_include_amount'              => $row[10],
		                                's_statement'     => $row[11],
		                                's_paid_status'            => $row[12],
		                                's_order_number'            => $row[13],
		                                's_order_item_number'            => $row[14],

		                                's_order_item_status'              => $row[15],
		                                's_shipping_provider'     => $row[16],
		                                's_shipping_speed'            => $row[17],
		                                's_shipment_type'            => $row[18],
		                                's_reference'            => $row[19],

		                                's_comment'            => $row[20],
		                                's_paymentrefId'            => $row[21],
		                                's_created_by'	=>$s_created_by
		                            );
		 							//print_r($row);
		                        }else{
		                        	// Start Catat Log Activity
									$s_url_menu = base_url(uri_string());
									$n_status = 1; // 1 =  Sukses , 2 = Gagal
									$s_activity = "Gagal import payement Lazada";
									$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

									// End Catat Log Activity
									// Clear Session Cart
				                    $this->session->set_flashdata('message',
				                    '
									<div class="row-fluid">
									<div class="alert alert-danger">
										<button type="button" class="close" data-dismiss="alert">&times;</button>
										Gagal import payement Lazada. Terdapat duplikasi No. Pesanan '.$jsonDecode['s_transaction_number'].'</p>
									</div>
				                    ');
				                    redirect('transaksi/importPaymentLazada');
				                	exit();
		                        }
		                        //tambahkan array $data ke $save
		                        $arrPush = array_push($save, $data);
		                        //print_r($arrPush);
	                        }

	                        $numRow++;
	                    }
	                    //simpan data ke database

	                    $result = $this->mtransaksi->mprosesImportPaymentLazada($save);
	            		//$result = 1;die;
		            	if($result > 0){
							// Start Catat Log Activity
							$s_url_menu = base_url(uri_string());
							$n_status = 1; // 1 =  Sukses , 2 = Gagal
							$s_activity = "Sukses import payement Lazada";
							$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

							// End Catat Log Activity
							// Clear Session Cart
		                    $this->session->set_flashdata('message',
		                    '
							<div class="row-fluid">
							<div class="alert alert-success">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Sukses import payement Lazada</p>
							</div>
		                    ');
		                    redirect('transaksi/importPaymentLazada');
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
								Gagal Sukses import payement Lazada. Silahkan ulangi kembali</p>
							</div>
		                    ');
		                    redirect('transaksi/importPaymentLazada');
		                    exit();
		                }
	                    //tutup spout reader
	                    $reader->close();

	                    //hapus file yang sudah diupload
	                    //unlink('temp_doc/'.$file['file_name']);

	                    //tampilkan pesan success dan redirect ulang ke index controller import
	                    /*
	                    echo    '<script type="text/javascript">
	                               alert(\'Data berhasil disimpan\');
	                               window.location.replace("'.base_url().'");
	                           </script>';
	                    */
	                }
	            }
	            else{
	                echo "Error :".$this->upload->display_errors(); //tampilkan pesan error jika file gagal diupload
	            }
        	}
        }

        $this->load->view('import');
	}

	private function checkDuplicateTransNumber($arrayTransactionNumber = null){
		// Fungsi untuk cek duplikasi Transaction Number pada Excel Pembayaran Lazada
		$this->db->select("
			s_transaction_number,
			COUNT(*) s_transaction_number
		");
        $this->db->from("th_lazada_payment");
        $this->db->where_in("s_transaction_number",$arrayTransactionNumber);
        $this->db->group_by("s_transaction_number");
        $query = $this->db->get();
        $ret = $query->row();
        if(!empty($ret)){
			$data['s_transaction_number_double'] = $ret->s_transaction_number;
			$data['s_transaction_number'] = $arrayTransactionNumber;
			$data['hasil'] = 1;
			$result = json_encode($data);
			return $result;
			//print_r($s_transaction_number);
		}else{
			$data['s_transaction_number_double'] = "0";
			$data['s_transaction_number'] = "";
			$data['hasil'] = 0;
			$result = json_encode($data);
			return $result;
		}
	}

  private function checkDuplicateTrackingNumber($arrayTrackingNumber = null){
		// Fungsi untuk cek duplikasi Transaction Number pada Excel Pembayaran Lazada
		$this->db->select("
			s_package_tracking_number,
			COUNT(*) s_package_tracking_number
		");
        $this->db->from("tm_manifest");
        $this->db->where_in("s_package_tracking_number",$arrayTrackingNumber);
        $this->db->group_by("s_package_tracking_number");
        $query = $this->db->get();
        $ret = $query->row();
        if(!empty($ret)){
			$data['s_package_tracking_number_double'] = $ret->s_transaction_number;
			$data['s_package_tracking_number'] = $arrayTrackingNumber;
			$data['hasil'] = 1;
			$result = json_encode($data);
			return $result;
			//print_r($s_transaction_number);
		}else{
			$data['s_package_tracking_number_double'] = "0";
			$data['s_package_tracking_number'] = "";
			$data['hasil'] = 0;
			$result = json_encode($data);
			return $result;
		}
	}

	public function importPaymentLazada(){
		$data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
		$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'transaksi/importPaymentLazada', $data);
	}

}
