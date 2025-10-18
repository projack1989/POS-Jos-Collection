<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class Mdashboard extends CI_Model{
	
    function __construct(){
        parent::__construct();
		$this->load->library('bcrypt');
		$this->load->library('enc');
    }
    
    public function mgetGrafik(){
    	$currDate = date('Y-m-d');
		$n_status = array('1');
        $this->db->select("
        	tmsb.s_id_stok_barang,
			tmsb.s_jenis_barang,
			sum(tdrc.n_jumlah) as n_jumlah
		");
        $this->db->from("tm_penjualan tmp");
		$this->db->join("td_transaction_cart tdrc","tdrc.s_cart_session = tmp.s_cart_session");
		$this->db->join("tm_stok_barang tmsb","tmsb.s_barcode = tdrc.s_barcode");
        $this->db->where_in("tmp.n_istatus",$n_status);
        $this->db->where("tmp.d_created_on >=",$currDate." 00:00:00");
        $this->db->where("tmp.d_created_on <=",$currDate." 23:59:59");
        $this->db->group_by("tmsb.s_id_stok_barang");
        $query = $this->db->get();
		return $query->result();
	}
	
	public function mgetTotPenjualan(){
		$currDate = date('Y-m-d');
		$n_status = array('1');
        $this->db->select("sum(tmp.n_grand_total_harga) AS total_penjualan");
        $this->db->from("tm_penjualan tmp");
        $this->db->where_in("tmp.n_istatus",$n_status);
        $this->db->where("tmp.d_created_on >=",$currDate." 00:00:00");
        $this->db->where("tmp.d_created_on <=",$currDate." 23:59:59");
        $query = $this->db->get();
        $ret = $query->row();
        $total_penjualan = $ret->total_penjualan;
		return $total_penjualan;
	}
	
	public function mgetBarangTerjual(){
		$currDate = date('Y-m-d');
		$n_status = array('1');
        $this->db->select("sum(tdtc.n_jumlah) as jumlah_barang_terjual");
        $this->db->from("td_transaction_cart tdtc");
        $this->db->where("tdtc.d_created_on",$currDate);
        $this->db->where_in("tdtc.n_istatus",$n_status);
        $query = $this->db->get();
        $ret = $query->row();
        $jumlah_barang_terjual = $ret->jumlah_barang_terjual;
		return $jumlah_barang_terjual;
	}
	
	// Jumlah Customer yang belanja
	public function mgetCustomer(){
		$currDate = date('Y-m-d');
		$n_status = array('1');
        $this->db->select("count(*) as jumlah");
        $this->db->from("tm_penjualan tmp");
        $this->db->where("tmp.d_created_on >=",$currDate." 00:00:00");
        $this->db->where("tmp.d_created_on <=",$currDate." 23:59:59");
        $this->db->where_in("tmp.n_istatus",$n_status);
        $query = $this->db->get();
        $ret = $query->row();
        $jumlah = $ret->jumlah;
		return $jumlah;
	}
	
	public function mgetGrafikStok(){
		$n_status = array('1');
        $this->db->select("
        	tmsb.s_id_stok_barang,
            tmsb.n_jumlah_barang,
			tmsb.s_jenis_barang
		");
        $this->db->from("tm_stok_barang tmsb");
        $this->db->where_in("tmsb.n_istatus",$n_status);
        $this->db->where('tmsb.n_jumlah_barang >',0);
        $this->db->group_by('tmsb.s_id_stok_barang');
        //$this->db->limit(50);
        $query = $this->db->get();
		return $query->result();
	}
	
}