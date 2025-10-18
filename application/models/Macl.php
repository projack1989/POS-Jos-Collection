<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Macl extends CI_Model{

    function __construct(){
        parent::__construct();

    }

    public function mgetGroups(){
        $n_status = array('1');
        $this->db->select("*");
        $this->db->from("tm_group_user tmgu");
        $this->db->where_in("tmgu.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

    public function mgetAllMenu(){
        $n_status = array('1');
        $this->db->select("*");
        $this->db->from("tm_menu tmu");
        $this->db->where_in("tmu.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

    public function mupdate_acl(){
        $s_id_menu = $this->input->post('s_id_menu');
        $s_id_menu2 = $this->input->post('s_id_menu2');
        $s_id_menu_child = $this->input->post('s_id_menu_child');
        $enc_s_group_code = $this->input->post('enc_s_group_code');
        $s_group_code = $this->enc->defog($enc_s_group_code);
        $count1 = count($s_id_menu);
        $count2 = count($s_id_menu_child);
        //print_r($s_group_code);die;
        $this->db->trans_start();
        // Delete dulus semuanya
        $this->db->where('s_group_code',$s_group_code);
        $this->db->delete('tm_acl');
        //die;
        for($i=0; $i<$count1; $i++){
            if (isset($s_id_menu[$i])) {
                $data = array(
                    's_group_code' => $s_group_code,
                    's_id_menu' => $s_id_menu[$i],
                    'n_is_allow_id_menu' => '1',
                    's_id_menu_child' => 0,
                    'n_is_allow_id_menu_child' => 1,
                    'n_istatus' => 1
                );
                $this->db->insert('tm_acl',$data);
            }
        }

        for($j=0; $j<$count2; $j++){
            if (isset($s_id_menu_child[$j])) {
                // baca dulu parent id sub menunya
                $getParent = $this->db->query("select * from td_menu_child tmd where tmd.s_id_menu_child = '$s_id_menu_child[$j]'");
                foreach ($getParent->result() as $rowGetParent){
                   $parentID = $rowGetParent->s_id_menu;
                }
                $data2 = array(
                    's_group_code' => $s_group_code,
                    's_id_menu' => $parentID,
                    'n_is_allow_id_menu' => '1',
                    's_id_menu_child' => $s_id_menu_child[$j],
                    'n_is_allow_id_menu_child' => 1,
                    'n_istatus' => 1
                );
                $this->db->insert('tm_acl',$data2);
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
    }

    public function mgetMenu(){
        $s_group_code = $this->session->userdata('s_id_group_user');
        $n_status = array('1');
        $this->db->select("
            TMU.s_id_menu,
            TMU.s_iclass,
            TMU.s_nama_menu,
            TMU.s_url_menu,
            TMU.n_have_child
        ");
        $this->db->from("tm_acl TMA");
        $this->db->join("tm_menu TMU","TMU.s_id_menu = TMA.s_id_menu");
        $this->db->where("TMA.s_group_code",$s_group_code);
        $this->db->where_in("TMU.n_istatus",$n_status);
        $this->db->group_by("
            s_id_menu,
			      s_iclass,
			      s_nama_menu,
			      s_url_menu,
			      n_have_child
        ");
        $this->db->order_by("TMU.n_order_id","ASC");
        $query = $this->db->get();
        return $query->result();
    }
}
?>
