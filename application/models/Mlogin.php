<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mlogin extends CI_Model {

	function __construct(){
		parent::__construct();
		$this->load->library('encrypt');
		$this->load->library('bcrypt');
	}

	public function validate(){
		$s_email_user = $this->security->xss_clean($this->input->post('s_email_user'));
        $user_password = $this->security->xss_clean($this->input->post('s_password'));
		$n_status = array('1');
		$this->db->select ("
		tmu.s_id_user,
		tmu.s_nama_user,
		tmu.s_id_group_user,
		tmu.s_password,
		tmgu.s_desc as group_user,
		tmu.s_email_user
		");
		//$this->db->from("tm_registration_user tmru"); Testing sebelum ada User di Registrasikan
		$this->db->from("tm_user tmu");
    	//$this->db->join("tm_jabatan_user tmju","tmju.s_id_jabatan_user = tmu.s_id_jabatan_user");
  		//$this->db->join("tm_struktur_kantor tmsk","tmsk.s_id_struktur_kantor = tmu.s_id_struktur_kantor");
		//$this->db->join("td_struktur_kantor tdsk","tdsk.s_id_struktur_kantor = tmsk.s_id_struktur_kantor");
		$this->db->join("tm_group_user tmgu","tmgu.s_id_group_user = tmu.s_id_group_user");
		$this->db->where_in("tmu.n_istatus",$n_status);
		$this->db->where('tmu.s_email_user', $s_email_user);
		$query = $this->db->get();
		//print_r($query->num_rows());die;
		// Let's check if there are any results
		if($query->num_rows() >= 1)
        {
			foreach ($query->result() as $row){
				$getPassword = $row->s_password;
			}

			if($this->bcrypt->check_password($user_password,$getPassword)){
				//echo "password valid";die;
				// If there is a user, then create session data
				$row = $query->row();
				$data = array(
						's_id_user' => $row->s_id_user,
						's_nama_user' => $row->s_nama_user,
						's_id_jabatan_user' => $row->s_id_jabatan_user,
						's_id_group_user' => $row->s_id_group_user,
						's_desc' => $row->jabatan,
						'group_user' => $row->group_user,
						's_email_user'=>$row->s_email_user,
						'validated' => true
						);
				//print_r($data);die;
				$this->session->set_userdata($data);

				return true;
			}else{
				//echo "password tidak valid";die;
				return false;
			}
        }
        // then return false.
        return false;
    }

}
