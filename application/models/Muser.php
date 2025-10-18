<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Muser extends CI_Model{

    function __construct(){
        parent::__construct();
		$this->load->library('bcrypt');
		$this->load->library('enc');
    }

	public function mgetGroup(){
        $n_status = array('1');
        $this->db->select("*");
        $this->db->from("tm_group_user tmgu");
        $this->db->where_in("tmgu.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

	public function mgetUser(){
        $n_status = array('1');
        $this->db->select("tmu.s_id_user,
		tmu.s_nama_user,
		tmgu.s_id_group_user,
		tmgu.s_desc as group_user,
		tmu.s_email_user");
        $this->db->from("tm_user tmu");
        //$this->db->join("tm_jabatan_user tmju","tmju.s_id_jabatan_user = tmu.s_id_jabatan_user");
        //$this->db->join("tm_struktur_kantor tmsk","tmsk.s_id_struktur_kantor = tmu.s_id_struktur_kantor");
        $this->db->join("tm_group_user tmgu","tmgu.s_id_group_user = tmu.s_id_group_user");
        //$this->db->join("td_struktur_kantor tdsk","tdsk.s_id_detail = tmu.s_id_detail");
        $this->db->where_in("tmu.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

	public function msave_user(){
		$s_id_user = uniqid();
		$s_nama_user = $this->input->post('s_nama_user',TRUE);
		$s_id_group_user = $this->input->post('s_id_group_user',TRUE);
		$s_password = $this->input->post('s_password',TRUE);
		$password_salt = $this->bcrypt->hash_password($s_password);
		$s_email_user = $this->input->post('s_email_user',TRUE);
		$s_created_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_created_on = $date.' '.$time;

		$this->db->trans_start();

        $data = array(
            's_id_user'=>$s_id_user,
            's_nama_user'=>$s_nama_user,
            's_id_group_user'=>$s_id_group_user,
            's_password'=>$password_salt,
            's_email_user'=>$s_email_user,
            's_created_by'=>$s_created_by,

            'd_created_on'=>$d_created_on,
        );
		//print_r($data);die;
        $this->db->insert('tm_user',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
	}

	public function meditUser($s_id_user){
		$enc_s_id_user = $this->enc->defog($s_id_user);
		$n_status = array('1');
        $this->db->select("
		tmu.s_id_user,
		tmu.s_nama_user,
		tmgu.s_id_group_user,
		tmgu.s_desc as group_user,
		tmu.s_email_user");
        $this->db->from("tm_user tmu");
        //$this->db->join("tm_jabatan_user tmju","tmju.s_id_jabatan_user = tmu.s_id_jabatan_user");
        //$this->db->join("tm_struktur_kantor tmsk","tmsk.s_id_struktur_kantor = tmu.s_id_struktur_kantor");
        $this->db->join("tm_group_user tmgu","tmgu.s_id_group_user = tmu.s_id_group_user");
        //$this->db->join("td_struktur_kantor tdsk","tdsk.s_id_detail = tmu.s_id_detail");
        $this->db->where("tmu.s_id_user",$enc_s_id_user);
        $this->db->where_in("tmu.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
	}

	public function msave_edit_user(){
		$s_id_user = $this->enc->defog($this->input->post('s_id_user',TRUE));
		$s_nama_user = $this->input->post('s_nama_user',TRUE);
		$s_id_group_user = $this->input->post('s_id_group_user',TRUE);

		$s_email_user = $this->input->post('s_email_user',TRUE);

		$s_updated_by = $this->session->userdata('s_email_user',TRUE);
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;

		$this->db->trans_start();

        $data = array(
            's_nama_user'=>$s_nama_user,
            's_id_group_user'=>$s_id_group_user,
            's_email_user'=>$s_email_user,
            's_updated_by'=>$s_updated_by,

            'd_updated_on'=>$d_updated_on,
        );
		//print_r($data);die;

        $this->db->where('s_id_user',$s_id_user);
        $this->db->update('tm_user',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
	}

	public function mdelete_user($s_id_user){
		$enc_s_id_user = $this->enc->defog($s_id_user);
		$s_updated_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;

		$this->db->trans_start();

        $data = array(
            's_updated_by'=>$s_updated_by,
            'd_updated_on'=>$d_updated_on,
			'n_istatus'=>'3',
        );
		//print_r($data);die;

        $this->db->where('s_id_user',$enc_s_id_user);
        $this->db->update('tm_user',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
	}

	public function mgetLocation(){
		$s_id_struktur_kantor = $this->input->post('s_id_struktur_kantor',TRUE);
		$n_status = array('1');
		//print_r($s_id_struktur_kantor);die;
        $this->db->select("*");
        $this->db->from("td_struktur_kantor tdsk");
        $this->db->where("tdsk.s_id_struktur_kantor",$s_id_struktur_kantor);
        $this->db->where_in("tdsk.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
	}

	public function mgetSupervisor(){
		$s_id_detail = $this->input->post('s_id_detail',TRUE);
		$n_status = array('1');
        $this->db->select("tmu.s_id_user,tmu.s_nama_user");
        $this->db->from("tm_user tmu");
        $this->db->where("tmu.s_id_detail",$s_id_detail);
        $this->db->where_in("tmu.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
	}

	public function mgetOldSupervisor($enc_s_id_user){
		$s_id_detail = $this->input->post('s_id_detail',TRUE);
		$n_status = array('1');
        $this->db->select("tmu.s_supervisor");
        $this->db->from("tm_user tmu");
        $this->db->where("tmu.s_id_user",$enc_s_id_user);
        $this->db->where_in("tmu.n_istatus",$n_status);
        $query = $this->db->get();
		$ret = $query->row();
        $s_supervisor = $ret->s_supervisor;

        return $s_supervisor;
	}

	public function manage_supervisor($enc_s_id_user,$enc_s_id_detail,$enc_s_id_group_user){
		// 582f15ae24fd1 = Inputer
		// 582f15ae24fd4 = Supervisor
		// 582f15ae24fd5 = Inputer Supervisor

		//echo $enc_s_id_group_user;die;
    $s_id_detail = $this->session->userdata('id_kantor_cabang');

		if($enc_s_id_group_user == "582f15ae24fd1"){ // Inputer
			$s_id_group_user = array('582f15ae24fd4','582f15ae24fd5');
		}else if($enc_s_id_group_user == "582f15ae24fd4"){ // Supervisor
			$s_id_group_user = array('582f15ae24fd4');
		}else{ // Inputer Supervisor
			$s_id_group_user = array('582f15ae24fd4');
		}
		$n_status = array('1');
		$this->db->select("tmu.s_id_user,tmu.s_nama_user");
        $this->db->from("tm_user tmu");
        $this->db->where("tmu.s_id_detail",$enc_s_id_detail);
        $this->db->where_in("tmu.s_id_group_user",$s_id_group_user);
        $this->db->where_in("tmu.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
	}

	public function msave_manage_supervisor(){
		$s_supervisor = $this->input->post('s_supervisor');
		$s_id_user = $this->input->post('s_id_user');
		$s_id_detail = $this->input->post('s_id_detail');
		$enc_s_id_user = $this->enc->defog($s_id_user);
		$enc_s_id_detail = $this->enc->defog($s_id_detail);

		$s_updated_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;

		$this->db->trans_start();

        $data = array(
            's_supervisor'=>$s_supervisor,
            's_updated_by'=>$s_updated_by,
            'd_updated_on'=>$d_updated_on
        );
		//print_r($data);die;

        $this->db->where('s_id_user',$enc_s_id_user);
        $this->db->update('tm_user',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
	}

	public function mganti_password($enc_s_id_user){
		$n_status = array('1');
        $this->db->select("tmu.s_password");
        $this->db->from("tm_user tmu");
        $this->db->where("tmu.s_id_user",$enc_s_id_user);
        $this->db->where_in("tmu.n_istatus",$n_status);
        $query = $this->db->get();
		$ret = $query->row();
        $s_password = $ret->s_password;

        return $s_password;
	}

	public function msave_ganti_password(){
		$s_password = $this->input->post('s_password',TRUE);
		$password_salt = $this->bcrypt->hash_password($s_password);
		$s_id_user = $this->input->post('s_id_user',TRUE);
		$enc_s_id_user = $this->enc->defog($s_id_user);

		$s_updated_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;

		$this->db->trans_start();

        $data = array(
            's_password'=>$password_salt,
            's_updated_by'=>$s_updated_by,
            'd_updated_on'=>$d_updated_on
        );
		//print_r($data);die;

        $this->db->where('s_id_user',$enc_s_id_user);
        $this->db->update('tm_user',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
	}
}
