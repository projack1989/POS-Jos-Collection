	<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Parameter extends CI_Controller {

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
		$this->load->model('mmaster');
		$this->load->model('muser');
		$this->load->model('mparameter');
		$this->load->library('template');
		$this->load->library('enc');
		$this->load->library(array('PHPExcel','PHPExcel/IOFactory'));
		
		// proteksi untuk cek session
		$this->enc->cekAcl();
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}

	public function add_satuan_jml_barang(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'parameter/add_satuan_jml_barang', $data);
	}

	public function data_toko(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$data['getToko'] = $this->mparameter->mgetToko();
		$this->template->load('template/template', 'parameter/data_toko', $data);
	}

	public function save_data_toko(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc');
			//print_r($s_desc);die;
			$this->form_validation->set_rules(
                's_desc', 'Satuan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Toko karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Toko tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_toko');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->msave_data_toko();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses tambah Toko";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil tambah data</p>
					</div>
                    ');
                    redirect('parameter/data_toko');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal tambah Toko ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_toko');
                    exit();
                }
			}
		}else{
			show_404();
			exit();
		}
	}

	public function update_data_toko(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc');
			$s_id_jenis_toko = $this->input->post('s_id_jenis_toko');
			$defog_s_id_jenis_toko = $this->enc->defog($s_id_jenis_toko);
			//print_r($defog_s_id_jenis_toko);die;
			$this->form_validation->set_rules(
                's_desc', 'Satuan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal update Toko karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Toko tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_toko');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->mupdate_data_toko();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses edit Toko";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil edit data</p>
					</div>
                    ');
                    redirect('parameter/data_toko');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal edit Toko";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_toko');
                    exit();
                }
			}	
		}else{
			show_404();
			exit();
		}
	}

	public function delete_data_toko($s_id_jenis_toko = null){
		$defog_s_id_jenis_toko = $this->enc->defog($s_id_jenis_toko);
		// Jika Hasil Decyrpt Valid
		if($defog_s_id_jenis_toko == TRUE){
			$delete = $this->mparameter->mdelete_data_toko($defog_s_id_jenis_toko);
			if($delete > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Delete Toko dengan Id ".$defog_s_id_jenis_toko;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses hapus data</p>
				</div>
				');
				redirect('parameter/data_toko');
				exit();
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Delete Toko dengan Id ".$defog_s_id_jenis_toko." karena proses delete gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan ulangi kembali.</p>
				</div>
				');
				redirect('parameter/data_toko');
				exit();
			}
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Delete Toko karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Delete data. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('parameter/data_toko');
			exit();
		}
	}

	public function data_lokasi_barang(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$data['getLokasiBarang'] = $this->mparameter->mgetLokasiBarang();
		$data['getLokasiToko'] = $this->mparameter->mgetLokasiToko();
		$this->template->load('template/template', 'parameter/data_lokasi_barang', $data);
	}

	public function delete_lokasi_barang($s_id_lokasi_barang = null){
		$defog_s_id_lokasi_barang = $this->enc->defog($s_id_lokasi_barang);
		// Jika Hasil Decyrpt Valid
		if($defog_s_id_lokasi_barang == TRUE){
			$delete = $this->mparameter->mdelete_lokasi_barang($defog_s_id_lokasi_barang);
			if($delete > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Delete Lokasi Barang dengan Id ".$defog_s_id_lokasi_barang;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses hapus data</p>
				</div>
				');
				redirect('parameter/data_lokasi_barang');
				exit();
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Delete Lokasi Barang dengan Id ".$defog_s_id_lokasi_barang." karena proses delete gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan ulangi kembali.</p>
				</div>
				');
				redirect('parameter/data_lokasi_barang');
				exit();
			}
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Delete Lokasi Barang karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Delete data. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('parameter/data_lokasi_barang');
			exit();
		}
	}

	public function save_lokasi_barang(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc',TRUE);
			$s_id_jenis_toko = $this->input->post('s_id_jenis_toko',TRUE);
			//print_r($s_desc);die;
			$this->form_validation->set_rules(
                's_desc', 'Satuan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                's_id_jenis_toko', 'Lokasi Toko',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Data Satuan Jumlah Barang karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Form tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_lokasi_barang');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->msave_lokasi_barang();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses tambah Data Satuan Jumlah Barang";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil tambah data</p>
					</div>
                    ');
                    redirect('parameter/data_lokasi_barang');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal tambah Data Satuan Jumlah Barang ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_lokasi_barang');
                    exit();
                }
			}
		}else{
			show_404();
			exit();
		}
	}

	public function update_lokasi_barang(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc');
			$s_id_lokasi_barang = $this->input->post('s_id_lokasi_barang');
			$defog_s_id_lokasi_barang = $this->enc->defog($s_id_lokasi_barang);
			//print_r($defog_s_id_jenis_toko);die;
			
			$this->form_validation->set_rules(
                's_id_lokasi_barang', 'Lokasi Toko',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

			$this->form_validation->set_rules(
                's_desc', 'Lokasi Barang',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal update Lokasi Barang karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Lokasi Barang tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_lokasi_barang');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->update_lokasi_barang();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses edit Lokasi Barang";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil edit data</p>
					</div>
                    ');
                    redirect('parameter/data_lokasi_barang');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal edit Lokasi Barang";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_lokasi_barang');
                    exit();
                }
			}	
		}else{
			show_404();
			exit();
		}
	}

/* CRUD Distributor */
	public function data_distributor(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$data['getDistributor'] = $this->mparameter->mgetDistributor();
		// $this->_dump($data);
		$this->template->load('template/template', 'parameter/data_distributor', $data);
	}

	public function save_distributor()
	{
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_nama_distributor = $this->input->post('distributor_name',TRUE);
			$s_alamat = $this->input->post('distributor_address',TRUE);
			$s_no_telp = $this->input->post('distributor_telp',TRUE);
			//print_r($s_desc);die;
			$this->form_validation->set_rules(
                'distributor_name', 'Nama Distributor',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'distributor_address', 'Alamat Distributor',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'distributor_telp', 'Nomer Telp',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Data Distributor karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Form tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_distributor');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->save_distributor();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses tambah Data Distributor";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil tambah data</p>
					</div>
                    ');
                    redirect('parameter/data_distributor');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal tambah Data Satuan Jumlah Barang ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_distributor');
                    exit();
                }
			}
		}else{
			show_404();
			exit();
		}
	}

	public function update_distributor(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_id_distributor = $this->input->post('s_id_distributor',TRUE);
			$s_nama_distributor = $this->input->post('distributor_name',TRUE);
			$s_alamat = $this->input->post('distributor_address',TRUE);
			$s_no_telp = $this->input->post('distributor_telp',TRUE);
			$defog_s_id_distributor = $this->enc->defog($s_id_distributor);
			//print_r($defog_s_id_jenis_toko);die;
			
			$this->form_validation->set_rules(
                'distributor_name', 'Nama Distributor',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'distributor_address', 'Alamat Distributor',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'distributor_telp', 'Nomer Telp',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal update Distributor karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Distributor tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_distributor');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->update_distributor();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses edit Distributor";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil edit data</p>
					</div>
                    ');
                    redirect('parameter/data_distributor');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal edit Distributor";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_distributor');
                    exit();
                }
			}	
		}else{
			show_404();
			exit();
		}
	}

	public function delete_distributor($defog_s_id_distributor = null){
		$defog_s_id_distributor = $this->enc->defog($defog_s_id_distributor);
		// $this->_dump($defog_s_id_distributor);
		// Jika Hasil Decyrpt Valid
		if($defog_s_id_distributor == TRUE){
			$delete = $this->mparameter->delete_distributor($defog_s_id_distributor);
			if($delete > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Delete Distributor dengan Id ".$defog_s_id_distributor;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses hapus data</p>
				</div>
				');
				redirect('parameter/data_distributor');
				exit();
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Delete Distributor dengan Id ".$defog_s_id_distributor." karena proses delete gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal delete data. Silahkan ulangi kembali.</p>
				</div>
				');
				redirect('parameter/data_distributor');
				exit();
			}
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Delete Distributor karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Delete data. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('parameter/data_distributor');
			exit();
		}
	}

/* CRUD customer */
public function data_customer()
{
	$data['getMenu'] = $this->macl->mgetMenu();
	$data['getCustomer'] = $this->mparameter->getCostumer();
	// $this->_dump($data);
	$this->template->load('template/template', 'parameter/data_customer', $data);
}

public function save_customer()
{
	if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_nama_customer = $this->input->post('customer_name',TRUE);
			$s_alamat = $this->input->post('customer_address',TRUE);
			$s_no_telp = $this->input->post('customer_telp',TRUE);
			//print_r($s_desc);die;
			$this->form_validation->set_rules(
                'customer_name', 'Nama customer',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'customer_address', 'Alamat customer',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'customer_telp', 'Nomer Telp',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Data customer karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Form tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_customer');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->save_costumer();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses tambah Data customer";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil tambah data</p>
					</div>
                    ');
                    redirect('parameter/data_customer');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal tambah Data Satuan Jumlah Barang ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_customer');
                    exit();
                }
			}
		}else{
			show_404();
			exit();
		}
}

public function update_customer()
{
	if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            $s_id_customer = $this->input->post('s_id_customer',TRUE);
            $s_nama_customer = $this->input->post('customer_name',TRUE);
            $s_alamat = $this->input->post('customer_address',TRUE);
            $s_no_telp = $this->input->post('customer_telp',TRUE);
            $defog_s_id_customer = $this->enc->defog($s_id_customer);
            //print_r($defog_s_id_jenis_toko);die;
            
            $this->form_validation->set_rules(
                'customer_name', 'Nama customer',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'customer_address', 'Alamat customer',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            $this->form_validation->set_rules(
                'customer_telp', 'Nomer Telp',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
                // Start Catat Log Activity
                $s_url_menu = base_url(uri_string());
                $n_status = 2; // 1 =  Sukses , 2 = Gagal
                $s_activity = "Gagal update customer karena tidak lolos validasi ";
                $this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
                // End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
                <div class="row-fluid">
                    <div class="alert alert-danger">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        Gagal edit data. customer tidak boleh kosong</p>
                </div>
                ');
                redirect('parameter/data_customer');
                exit();
            }else{
                //echo"lolos validasi";die;
                $result = $this->mparameter->update_costumer();
                if($result > 0){
                    // Start Catat Log Activity
                    $s_url_menu = base_url(uri_string());
                    $n_status = 1; // 1 =  Sukses , 2 = Gagal
                    $s_activity = "Sukses edit customer";
                    $this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
                    // End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
                    <div class="row-fluid">
                    <div class="alert alert-success">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        Berhasil edit data</p>
                    </div>
                    ');
                    redirect('parameter/data_customer');
                    exit();
                }else{
                    // Start Catat Log Activity
                    $s_url_menu = base_url(uri_string());
                    $n_status = 2; // 1 =  Sukses , 2 = Gagal
                    $s_activity = "Gagal edit customer";
                    $this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
                    // End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
                    <div class="row-fluid">
                    <div class="alert alert-danger">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        Gagal edit data. Silahkan coba kembali</p>
                    </div>
                    ');
                    redirect('parameter/data_customer');
                    exit();
                }
            }   
        }else{
            show_404();
            exit();
        }
}

public function delete_customer($defog_s_id_customer = null)
{
		$defog_s_id_customer = $this->enc->defog($defog_s_id_customer);
    // $this->_dump($defog_s_id_customer);
    // Jika Hasil Decyrpt Valid
    if($defog_s_id_customer == TRUE){
        $delete = $this->mparameter->delete_costumer($defog_s_id_customer);
        if($delete > 0){
            // Start Catat Log Activity
            $s_url_menu = base_url(uri_string());
            $n_status = 1; // 1 =  Sukses , 2 = Gagal
            $s_activity = "Sukses Delete customer dengan Id ".$defog_s_id_customer;
            $this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
            // End Catat Log Activity
            $this->session->set_flashdata('message', 
            '
            <div class="row-fluid">
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    Sukses hapus data</p>
            </div>
            ');
            redirect('parameter/data_customer');
            exit();
        }else{
            // Start Catat Log Activity
            $s_url_menu = base_url(uri_string());
            $n_status = 2; // 1 =  Sukses , 2 = Gagal
            $s_activity = "Gagal Delete customer dengan Id ".$defog_s_id_customer." karena proses delete gagal";
            $this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
            // End Catat Log Activity
            $this->session->set_flashdata('message', 
            '
            <div class="row-fluid">
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    Gagal delete data. Silahkan ulangi kembali.</p>
            </div>
            ');
            redirect('parameter/data_customer');
            exit();
        }
    }else{ // Jika Hasil Decyrpt Tidak Valid
        // Start Catat Log Activity
        $s_url_menu = base_url(uri_string());
        $n_status = 2; // 1 =  Sukses , 2 = Gagal
        $s_activity = "Gagal Delete customer karena proses hasil decyrpt tidak valid";
        $this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
        // End Catat Log Activity
        $this->session->set_flashdata('message', 
        '
        <div class="row-fluid">
            <div class="alert alert-danger">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                Gagal Delete data. Silahkan ulangi kembali.</p>
        </div>
        ');
        redirect('parameter/data_customer');
        exit();
    }	
}

/* CRUD Satuan Jumlah Barang */
	public function data_satuan_jml_barang(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$data['getSatuanJmlBarang'] = $this->mparameter->mgetSatuanJmlBarang();
		$this->template->load('template/template', 'parameter/data_satuan_jml_barang', $data);
	}

	public function save_satuan_jml_barang(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc');
			//print_r($s_desc);die;
			$this->form_validation->set_rules(
                's_desc', 'Satuan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Data Satuan Jumlah Barang karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Satuan Barang tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_satuan_jml_barang');
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->msave_satuan_jml_barang();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses tambah Data Satuan Jumlah Barang";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil tambah data</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_jml_barang');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal tambah Data Satuan Jumlah Barang ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_jml_barang');
                    exit();
                }
			}
		}else{
			show_404();
			exit();
		}	
	}

	public function update_satuan_jml_barang(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc');
			$s_id_satuan_total_jumlah_barang2 = $this->input->post('s_id_satuan_total_jumlah_barang2');
			$defog_s_id_satuan_total_jumlah_barang2 = $this->enc->defog($s_id_satuan_total_jumlah_barang2);
			//print_r($defog_s_id_satuan_total_jumlah_barang2);die;
			$this->form_validation->set_rules(
                's_desc', 'Satuan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Data Satuan Jumlah Barang karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Satuan Barang tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_satuan_jml_barang');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->mupdate_satuan_jml_barang();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses edit Data Satuan Jumlah Barang";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil edit data</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_jml_barang');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal edit Data Satuan Jumlah Barang ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_jml_barang');
                    exit();
                }
			}	
		}else{
			show_404();
			exit();
		}	
	}

	public function delete_data_satuan_jml_barang($s_id_satuan_total_jumlah_barang = NULL){
		$defog_s_id_satuan_total_jumlah_barang = $this->enc->defog($s_id_satuan_total_jumlah_barang);
		// Jika Hasil Decyrpt Valid
		if($defog_s_id_satuan_total_jumlah_barang == TRUE){
			$delete = $this->mparameter->mdelete_data_satuan_jml_barang($defog_s_id_satuan_total_jumlah_barang);
			if($delete > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Delete Satuan Jumlah Barang dengan Id ".$defog_s_id_satuan_total_jumlah_barang;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses hapus data</p>
				</div>
				');
				redirect('parameter/data_satuan_jml_barang');
				exit();
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Delete Satuan Jumlah Barang dengan Id ".$defog_s_id_satuan_total_jumlah_barang." karena proses delete gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan ulangi kembali.</p>
				</div>
				');
				redirect('parameter/data_satuan_jml_barang');
				exit();
			}
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Delete Satuan Jumlah Barang karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Delete data. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('parameter/data_satuan_jml_barang');
			exit();
		}
	}

/* CRUD Satuan ISI Barang*/
public function data_satuan_isi_barang(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$data['getSatuanIsi'] = $this->mparameter->getSatuanIsi();
		$this->template->load('template/template', 'parameter/data_satuan_isi_barang', $data);
	}

	public function save_satuan_isi_barang(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc');
			//print_r($s_desc);die;
			$this->form_validation->set_rules(
                's_desc', 'Satuan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Data Satuan Jumlah Barang karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Satuan Barang tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_satuan_isi_barang');
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->save_satuan_isi();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses tambah Data Satuan Jumlah Barang";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil tambah data</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_isi_barang');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal tambah Data Satuan Jumlah Barang ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_isi_barang');
                    exit();
                }
			}
		}else{
			show_404();
			exit();
		}	
	}

	public function update_satuan_isi_barang(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_desc = $this->input->post('s_desc');
			$s_id_satuan_jumlah_barang2 = $this->input->post('s_id_satuan_jumlah_barang2');
			$defog_s_id_satuan_jumlah_barang2 = $this->enc->defog($s_id_satuan_jumlah_barang2);
			//print_r($defog_s_id_satuan_jumlah_barang2);die;
			$this->form_validation->set_rules(
                's_desc', 'Satuan',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );

            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal tambah Data Satuan Jumlah Barang karena tidak lolos validasi ";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Satuan Barang tidak boleh kosong</p>
				</div>
                ');
                redirect('parameter/data_satuan_isi_barang');
                exit();
			}else{
				//echo"lolos validasi";die;
				$result = $this->mparameter->update_satuan_isi();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses edit Data Satuan Jumlah Barang";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil edit data</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_isi_barang');
                    exit();
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal edit Data Satuan Jumlah Barang ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal edit data. Silahkan coba kembali</p>
					</div>
                    ');
                    redirect('parameter/data_satuan_isi_barang');
                    exit();
                }
			}	
		}else{
			show_404();
			exit();
		}	
	}

	public function delete_data_satuan_isi_barang($s_id_satuan_jumlah_barang = NULL){
		$defog_s_id_satuan_jumlah_barang = $this->enc->defog($s_id_satuan_jumlah_barang);
		// Jika Hasil Decyrpt Valid
		if($defog_s_id_satuan_jumlah_barang == TRUE){
			$delete = $this->mparameter->delete_satuan_isi($defog_s_id_satuan_jumlah_barang);
			if($delete > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Delete Satuan Jumlah Barang dengan Id ".$defog_s_id_satuan_jumlah_barang;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses hapus data</p>
				</div>
				');
				redirect('parameter/data_satuan_isi_barang');
				exit();
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Delete Satuan Jumlah Barang dengan Id ".$defog_s_id_satuan_jumlah_barang." karena proses delete gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal tambah data. Silahkan ulangi kembali.</p>
				</div>
				');
				redirect('parameter/data_satuan_isi_barang');
				exit();
			}
		}else{ // Jika Hasil Decyrpt Tidak Valid
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Delete Satuan Jumlah Barang karena proses hasil decyrpt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Gagal Delete data. Silahkan ulangi kembali.</p>
			</div>
			');
			redirect('parameter/data_satuan_isi_barang');
			exit();
		}
	}

	private function _dump($data = null)
	{
		echo "<pre>";
		die (print_r($data));
	}

}	