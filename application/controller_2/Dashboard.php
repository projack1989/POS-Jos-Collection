<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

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
		$this->load->model('muser');
		$this->load->model('mdashboard');
		$this->load->library('template');
		$this->load->library('enc');
		$this->load->helpers('dinamis_menu_helper');
		// proteksi untuk cek session
		$this->enc->cekAcl();
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index(){
		$data['getTotPenjualan'] = $this->mdashboard->mgetTotPenjualan();
		$data['getBarangTerjual'] = $this->mdashboard->mgetBarangTerjual();
		$data['getCustomer'] = $this->mdashboard->mgetCustomer();		
		$data['getGrafik'] = $this->mdashboard->mgetGrafik();
		$data['getStok'] = $this->mdashboard->mgetGrafikStok();		
		//print_r($data['getGrafik']);die;
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'dashboard/index2', $data);
	}

	public function scrollChart(){
		$data['getStok'] = $this->mdashboard->mgetGrafikStok();
		//print_r($data['getStok']);die;
		$this->load->view('dashboard/scrollChart', $data);
	}
	
}
