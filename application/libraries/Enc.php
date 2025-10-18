<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
// created by : Alfin Akhret
// alfin.akhret@gmail.com
class Enc
{
    //class variable utk menentukan "apa" diganti dengan "apa".. you know what i mean lah...
    var $needle = array(
        '/', '\\', '+', '='
    );

    var $replacing_str = array(
        'ss11', 'bs12', 'ps13', 'eq14'
    );

	public function __construct()
    {
        $CI =& get_instance();
        $CI->load->library('encrypt');
    }

    function fogit($the_message)
    {
        $CI =& get_instance();

    	$text = $CI->encrypt->encode($the_message);
        $the_fog = $text;
        for($i=0; $i<4; $i++)
        {
            $the_fog = str_replace($this->needle[$i], $this->replacing_str[$i], $the_fog);
        }

    	return $the_fog;
    }

    function defog($the_fog)
    {
        $CI =& get_instance();

        for($i=0; $i<4; $i++)
        {
            $the_fog = str_replace($this->replacing_str[$i], $this->needle[$i], $the_fog);
        }

        $the_message = $CI->encrypt->decode($the_fog);

    	return $the_message;
    }

    function cekAcl(){
        $CI =& get_instance();

        $s_group_code = $CI->session->userdata('s_id_group_user');
        if(empty($s_group_code)){
            $url = base_url();
            redirect($url);
            exit();
        }

        $s_url_menu = $CI->uri->segment('1');

        $CI->db->select("s_id_menu");
        $CI->db->from("tm_menu tmu");
        $CI->db->where("tmu.s_url_menu",$s_url_menu);
        $query = $CI->db->get();
        $ret = $query->row();
        if(isset($ret)){
            // get s_id_menu
            $s_id_menu = $ret->s_id_menu;

            if(empty($s_id_menu)){
                show_404();
            }

            // cek sub menu
            $s_url_menu2 = $CI->uri->segment('2');
            $child_s_url_menu = $s_url_menu.'/'.$s_url_menu2;
            //echo $s_url_menu2;die;
            $CI->db->select("s_id_menu_child");
            $CI->db->from("td_menu_child tdmc");
            $CI->db->where("tdmc.s_url_menu",$child_s_url_menu);
            $query2 = $CI->db->get();
            $ret2 = $query2->row();
            if(isset($ret2)){
                // get s_id_menu
                $s_id_menu_child = $ret2->s_id_menu_child;

                if($s_id_menu_child){
                    //cek hak aksesnya
                    $CI->db->select("count(*) as jumlah");
                    $CI->db->from("tm_acl tma");
                    $CI->db->where("tma.s_id_menu",$s_id_menu);
                    $CI->db->where("tma.s_group_code",$s_group_code);
                    $CI->db->where("tma.s_id_menu_child",$s_id_menu_child);
                    $CI->db->where("tma.n_istatus",1);
                    $query2 = $CI->db->get();
                    $ret2 = $query2->row();

                    $jumlah = $ret2->jumlah;
                    //echo $jumlah;die;
                    if($jumlah <= 0){
                        show_404();
                    }
                }
            }
        }
        // End cek sub menu

    }
}
