<?php
defined('BASEPATH') OR exit('No direct script access allowed');

//load Spout Library
require_once APPPATH.'third_party/Spout/Autoloader/autoload.php';

use Box\Spout\Reader\ReaderFactory;
use Box\Spout\Common\Type;

class Report extends CI_Controller {

	function __construct(){
		parent::__construct();
		$this->load->model('mmaster');
		$this->load->model('mtransaksi');
		$this->load->model('mreport');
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

	public function dibayarkan(){
		// penjualan yang sudah dibayarkan oleh Lazada
		$data['paymentLazada'] = $this->mreport->mpaymentLazada();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/dibayarkan', $data);
	}

	// untuk cek laporan pembayaran dari Lazada yang tidak ada datanya pada Pencatatan Data Penjualan
	public function cekUnrecord(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/cekUnrecord', $data);
	}

	public function viewUnrecord(){

		$data['viewUnrecord'] = $this->mreport->mviewUnrecord();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/viewUnrecord', $data);
	}

	public function transaksiSelesai(){
		// penjualan yang sudah dibayarkan oleh Lazada
		$data['paymentLazada'] = $this->mreport->mtransaksiSelesai();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/transaksiSelesai', $data);
	}

	public function dalamPengiriman(){
		// penjualan yang dalam pengiriman oleh Lazada
		$data['dalamPengiriman'] = $this->mreport->mDalamPengiriman();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/dalamPengiriman', $data);
	}


	public function gagalKirim(){
		// penjualan yang Gagal Kirim oleh Lazada
		$data['gagalKirim'] = $this->mreport->mGagalKirim();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/gagalKirim', $data);
	}

	public function updateGagalKirim($s_id_pesanan = null){
		$defog_s_id_pesanan = $this->enc->defog($s_id_pesanan);
		// Jika Hasil Decyrpt Valid
		if($defog_s_id_pesanan == TRUE){
			$data['updateGagalKirim'] = $this->mreport->mupdateGagalKirim($defog_s_id_pesanan);
			$data['getMetodePembayaran'] = $this->mtransaksi->mgetMetodePembayaran();
			$data['getStatusPesanan'] = $this->mtransaksi->mgetStatusPesanan();
			$data['getMenu'] = $this->macl->mgetMenu();
			$this->template->load('template/template', 'report/updateGagalKirim', $data);
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Edit Status Gagal Kirim karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Edit Status Gagal Kirim. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('report/gagalKirim');
			exit();
		}
	}

	public function groupPembayaran(){
		// group pembayaran berdasarkan tanggal oleh lazada
		$data['groupPembayaran'] = $this->mreport->mgroupPembayaran();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/groupPembayaran', $data);
	}

	public function validatePembayaranLazada(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_order_number = $this->input->post('s_order_number',TRUE);
			//print_r($s_order_number);die;
            $this->form_validation->set_rules(
                's_order_number', 'Order Number',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if (empty($s_order_number)){
            	// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal validasi pembayaran dari Lazada karena kosong";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Validasi pembayaran tidak boleh kosong. Silahkan ulangi kembali</p>
				</div>
				');
				redirect('report/dibayarkan');
				exit();
			}else{
				//echo"lolos validasi";die;

				$result = $this->mreport->mvalidatePembayaranLazada();

            	if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses validasi pembayaran dari Lazada";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

					// End Catat Log Activity
					// Clear Session Cart
					$this->session->unset_userdata('s_cart_session');
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil validasi pembayaran dari Lazada</p>
					</div>
                    ');
                    redirect('report/dibayarkan');
                	exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal validasi pembayaran dari Lazada";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal svalidasi pembayaran dari Lazada. Silahkan ulangi kembali</p>
					</div>
                    ');
                    redirect('report/dibayarkan');
                    exit();
                }
			}
		}else{
			show_404();
		}
	}

  // revisi aplikasi

  public function verifikasiPembayaran(){
		// penjualan yang sudah dibayarkan oleh Lazada
		$data['verifikasiPembayaran'] = $this->mreport->mverifikasiPembayaran();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/verifikasiPembayaran', $data);
	}

  public function prosesVerifikasiPembayaran(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_order_number = $this->input->post('s_order_number',TRUE);
			//print_r($s_order_number);die;
            $this->form_validation->set_rules(
                's_order_number', 'Order Number',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if (empty($s_order_number)){
            	// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal validasi pembayaran dari Lazada karena kosong";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Validasi pembayaran tidak boleh kosong. Silahkan ulangi kembali</p>
				</div>
				');
				redirect('report/verifikasiPembayaran');
				exit();
			}else{
				//echo"lolos validasi";die;

				$result = $this->mreport->mprosesVerifikasiPembayaran();

            	if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses validasi pembayaran";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);

					// End Catat Log Activity
					// Clear Session Cart
					$this->session->unset_userdata('s_cart_session');
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil validasi pembayaran dari Lazada</p>
					</div>
                    ');
                    redirect('report/verifikasiPembayaran');
                	exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal validasi pembayaran dari Lazada";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message',
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal svalidasi pembayaran dari Lazada. Silahkan ulangi kembali</p>
					</div>
                    ');
                    redirect('report/verifikasiPembayaran');
                    exit();
                }
			}
		}else{
			show_404();
		}
	}

	public function laporanTransaksi(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'report/laporanTransaksi', $data);
	}

	public function jsonDataTransaksi(){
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


}
