<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mmaster extends CI_Model{
	
    function __construct(){
        parent::__construct();
    
    }
    
    public function msave_log($s_url_menu,$n_status,$s_activity){
        $s_email_user = $this->session->userdata('s_email_user');
		if(!empty($s_email_user)){
			$s_created_by = $s_email_user;
		}else{
			$s_created_by = $this->input->post('s_email_user',TRUE);
		}
		
        $s_created_on = date('Y-m-d');
        $s_time_created = gmdate("H:i:s", time()+60*60*7);
        $valid_date = $s_created_on.' '.$s_time_created;
        $s_ip_address = $this->input->ip_address();
        
        $data = array(
            's_url_menu' => $s_url_menu,
            's_created_by' => $s_created_by,
            'n_status' => $n_status,
            's_activity' => $s_activity,
            's_ip_address' => $s_ip_address,
            
            's_created_on' => $valid_date,
        );
        //print_r($data);die;
        $this->db->insert('th_log_activity',$data);
    }
}
?>