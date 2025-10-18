<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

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
		/*
		
		$this->load->model('macl');
		$this->load->library('datatables');
		$this->load->helper('dinamis_menu_helper');
		*/
		$this->load->model('mmaster');
		$this->load->model('mlogin');
		$this->load->library('template');
		$this->load->library('enc');
		
		//$this->load->model('login_model');
		// proteksi untuk cek session
		/*if(! $this->session->userdata('validated')){
            redirect('login');
        }*/
	}
	
	public function index(){
		$data = array();
		$this->load->view('login/index', $data);
	}
	
	public function proses(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			
			$this->form_validation->set_rules(
                's_password', 'Password',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );
			
			$this->form_validation->set_rules(
                's_email_user', 'Email',
                'required|valid_email',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'valid_email' => '<font color="red"/>%s tidak valid</font>',
                )
            );
			
            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Login karena form tidak diisi lengkap";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$data = array();
				$this->load->view('login/index', $data);
			}else{
				//echo"lolos validasi";die;
				$result = $this->mlogin->validate();
                if($result > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses Login Elearning";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Welcome ...</p>
					</div>
                    ');
                    redirect('user');
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal Login Elearning karena result mlogin->validate !=1 ";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
					<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal Login. Username atau Password salah</p>
					</div>
                    ');
                    redirect('login');
                }
			}
		}else{
			show_404();
		}	
			
	}
	
	public function logout(){
		// Start Catat Log Activity
		$s_url_menu = base_url(uri_string());
		$n_status = 1; // 1 =  Sukses , 2 = Gagal
		$s_activity = "Berhasil Logout dari Aplikasi";
		$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
		// End Catat Log Activity
		$this->session->sess_destroy();	
        redirect('login');
	}
	
}
