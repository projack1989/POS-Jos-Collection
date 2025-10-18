<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Acl extends CI_Controller {

    function __construct(){
        parent::__construct();
        $this->load->library('template');
        $this->load->library('form_validation');
        $this->load->model('macl');
        $this->load->library('enc');
        $this->enc->cekAcl();
        $this->load->helper('dinamis_menu_helper');
        if(! $this->session->userdata('validated')){
            redirect('login');
        }
    }

    public function index(){
        $data['getGroups'] = $this->macl->mgetGroups();
        $data['getMenu'] = $this->macl->mgetMenu();
        $this->template->load('template/template', 'acl/index',$data);
    }
    
    public function detail_acl($enc_s_group_code){
        $s_group_code = $this->enc->defog($enc_s_group_code);
        //echo $s_group_code;die;
        $data['s_group_code'] = $s_group_code;
        $data['enc_s_group_code'] = $enc_s_group_code;
        $data['getAllMenu'] = $this->macl->mgetAllMenu();
        $data['getMenu'] = $this->macl->mgetMenu();
        $this->template->load('template/template', 'acl/detail_acl',$data);
    }
    
    public function update_acl(){
        if ($_SERVER['REQUEST_METHOD'] == 'POST'){
            $enc_s_group_code = $this->input->post('enc_s_group_code');
			$s_id_jabatan_user = $this->enc->defog($enc_s_group_code);
            $update = $this->macl->mupdate_acl();
            if($update > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Atur Hak Akses dengan s_id_jabatan_user ".$s_id_jabatan_user;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
                <div class="row-fluid">
                    <div class="alert alert-success">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        Sukses Atur Hak Akses</p>
                </div>
                ');
                redirect('acl/detail_acl/'.$enc_s_group_code);
            }else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Atur Hak Akses dengan s_id_jabatan_user ".$s_id_jabatan_user." karena proses simpan gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
                $this->session->set_flashdata('message', 
                '
                <div class="row-fluid">
                    <div class="alert alert-danger">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        Gagal Atur Hak Akses</p>
                </div>
                ');
                redirect('acl/detail_acl/'.$enc_s_group_code);
            }
        }else{
            show_404();
        }
    }
    
    
}
