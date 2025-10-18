<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Getparam
{
    
    function getValueParam($param){
        $CI =& get_instance();

        $s_group_code = $CI->session->userdata('s_id_group_user');
        if(empty($s_group_code)){
            $url = base_url();
            redirect($url);
            exit();
        }

        $ci = &get_instance();
        $ci->db->select("tmpu.s_value_parameter");
        $ci->db->from("tm_parameter tmpu");
        $ci->db->where("tmpu.s_id_parameter",$param);
        $ci->db->where("tmpu.n_istatus = '1'");
        $query = $ci->db->get();
        $ret = $query->row();
		if(!empty($ret)){
			$s_value_parameter = $ret->s_value_parameter;
			return $s_value_parameter;
		}

    }
}
