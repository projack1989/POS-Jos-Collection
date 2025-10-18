<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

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
		/*$this->load->model('mmenu');
		$this->load->model('mmaster');
		$this->load->model('macl');
		$this->load->library('datatables');
		$this->load->helper('dinamis_menu_helper');
		*/
		$this->load->library('template');
		$this->load->library('pdfgenerator');
		$this->load->library('m_pdf');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		/*if(! $this->session->userdata('validated')){
            redirect('login');
        }*/
	}

	public function index(){
		$data = array();
		$this->template->load('template/template', 'welcome/test', $data);
	}
}
