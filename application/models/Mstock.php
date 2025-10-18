<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mstock extends CI_Model{

    function __construct(){
        parent::__construct();
    		$this->load->library('bcrypt');
    		$this->load->library('enc');
    }

	   public function mgetMerek(){
        $n_status = array('1');
        $this->db->select("*");
        $this->db->from("tm_kode_merek tmkm");
        $this->db->where_in("tmkm.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

    public function mgetModel(){
       $n_status = array('1');
       $this->db->select("*");
       $this->db->from("tm_kode_model tkml");
       $this->db->where_in("tkml.n_istatus",$n_status);
       $query = $this->db->get();
       return $query->result();
   }

   public function mgetWarna(){
      $n_status = array('1');
      $this->db->select("*");
      $this->db->from("tm_kode_warna tmkw");
      $this->db->where_in("tmkw.n_istatus",$n_status);
      $query = $this->db->get();
      return $query->result();
  }

  public function mgetUkuran(){
     $n_status = array('1');
     $this->db->select("*");
     $this->db->from("tm_kode_ukuran tmku");
     $this->db->where_in("tmku.n_istatus",$n_status);
     $query = $this->db->get();
     return $query->result();
 }

 public function getCurrentStock(){

 }

 public function mAddStock(){
   $s_id_stock_barang = uniqid();

   $s_id_kode_merek = $this->input->post('s_id_kode_merek',TRUE);
   $s_id_kode_model = $this->input->post('s_id_kode_model',TRUE);
   $s_id_warna = $this->input->post('s_id_warna',TRUE);
   $s_id_ukuran = $this->input->post('s_id_ukuran',TRUE);
   $s_id_warna = $this->input->post('s_id_warna',TRUE);
   $n_jumlah = $this->input->post('n_jumlah',TRUE);
   $s_barcode = $this->input->post('s_barcode',TRUE);
   
   $s_id_proses = 1;
   $s_created_by = $this->session->userdata('s_email_user');
   $date = date('Y-m-d');
   $time = gmdate("H:i:s", time()+60*60*7);
   $d_created_on = $date.' '.$time;

   $this->db->trans_start();

   $data = array(
       's_id_stock_barang'=>$s_id_stock_barang,
       's_id_kode_merek'=>$s_id_kode_merek,
       's_id_kode_model'=>$s_id_kode_model,
       's_id_warna'=>$s_id_warna,
       's_id_ukuran'=>$s_id_ukuran,
       'n_jumlah'=>$n_jumlah,
       's_barcode'=>$s_barcode,
       's_created_by'=>$s_created_by,

       'd_created_on'=>$d_created_on,
   );
   //print_r($data);die;
   $this->db->insert('tm_stock_barang',$data);
    
    $historyStock = array(
       's_id_stock_barang'=>$s_id_stock_barang,
       'n_proses'=>$s_id_proses,
       'n_jumlah'=>$n_jumlah,
       's_created_by'=>$s_created_by,
       'd_created_on'=>$d_created_on,
   );    
   $this->db->insert('th_stock',$historyStock);

   $this->db->trans_complete();

   if ($this->db->trans_status() === FALSE){
       // generate an error... or use the log_message() function to log your error
       return false;
   }else{
       // jika sukses insert token
       return true;
   }
  }

  public function mdataStock(){
    $n_status = array('1');
    $this->db->select("
      tmsbg.s_id_stock_barang,
      tmsbg.s_id_kode_merek,
      tmsbg.s_barcode,
      tmsbg.s_id_kode_model,
      tmsbg.s_id_warna,
      tmsbg.s_id_ukuran,
      tmsbg.n_jumlah,

      tmkmk.s_desc_kode_merek,
      tmkmk.s_desc as merek,

      tmkml.s_kode_model,

      tmkwa.s_desc as warna,

      tmkun.s_kode_ukuran
      "
    );
    $this->db->from("tm_stock_barang tmsbg");
    $this->db->join("tm_kode_merek tmkmk","tmkmk.s_id_kode_merek = tmsbg.s_id_kode_merek");
    $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsbg.s_id_kode_model");
    $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsbg.s_id_warna");
    $this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsbg.s_id_ukuran");
    $this->db->where_in("tmsbg.n_istatus",$n_status);
    $query = $this->db->get();
    return $query->result();
  }

  public function mupdateStock($enc_s_id_stock_barang){
    $n_status = array('1');
    $this->db->select("
      tmsbg.s_id_stock_barang,
      tmsbg.s_id_kode_merek,
      tmsbg.s_barcode,
      tmsbg.s_id_kode_model,
      tmsbg.s_id_warna,
      tmsbg.s_id_ukuran,
      tmsbg.n_jumlah,

      tmkmk.s_desc_kode_merek,
      tmkmk.s_desc as merek,

      tmkml.s_kode_model,

      tmkwa.s_desc as warna,

      tmkun.s_kode_ukuran
      "
    );
    $this->db->from("tm_stock_barang tmsbg");
    $this->db->join("tm_kode_merek tmkmk","tmkmk.s_id_kode_merek = tmsbg.s_id_kode_merek");
    $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsbg.s_id_kode_model");
    $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsbg.s_id_warna");
    $this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsbg.s_id_ukuran");
    $this->db->where_in("tmsbg.s_id_stock_barang",$enc_s_id_stock_barang);
    $this->db->where_in("tmsbg.n_istatus",$n_status);
    $query = $this->db->get();
    return $query->result();
  }

  public function mprosesUpdateStock(){
    $s_id_stock_barang = $this->input->post('s_id_stock_barang',TRUE);
    $defog_s_id_stock_barang = $this->enc->defog($s_id_stock_barang);

    $s_id_proses = $this->input->post('s_id_proses');
    $n_jumlah = $this->input->post('n_jumlah');
    $s_barcode = $this->input->post('s_barcode');

    // get Current Stock by $s_id_stock_barang
    $currentStock = $this->mgetCurrentStock($defog_s_id_stock_barang);

    if($s_id_proses == 1){ // tambahkan
      $newStock = $currentStock + $n_jumlah;
    }else if($s_id_proses == 2){ // kurangi
      $newStock = $currentStock - $n_jumlah;
    }else{// selain itu gagalkan proses update Stock
      return false;
    }
    //echo $currentStock;die;
    $s_updated_by = $this->session->userdata('s_email_user',TRUE);
    $date = date('Y-m-d');
    $time = gmdate("H:i:s", time()+60*60*7);
    $d_updated_on = $date.' '.$time;


    $this->db->trans_start();
    // insert history penambahan Stock berdasarkan ID Stock
    $historyStock = array(
        's_id_stock_barang'=>$defog_s_id_stock_barang,
        'n_proses'=>$s_id_proses,
        'n_jumlah'=>$n_jumlah,
        's_created_by'=>$s_updated_by,
        'n_proses'=> 3, // artinya penambahan / pengurangan Stock yang bukan berasal dari penjualan
        'd_created_on'=>$d_updated_on,
    );
    //print_r($data);die;
    $this->db->insert('th_stock',$historyStock);

    $data = array(
        'n_jumlah'=>$newStock,
        's_barcode'=>$s_barcode,
        's_updated_by'=>$s_updated_by,
        'd_updated_on'=>$d_updated_on,
    );
    //print_r($data);die;
    $this->db->where('s_id_stock_barang',$defog_s_id_stock_barang);
    $this->db->update('tm_stock_barang',$data);


    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE){
        // generate an error... or use the log_message() function to log your error
        return false;
    }else{
        // jika sukses insert token
        return true;
    }
  }

  public function mgetCurrentStock($defog_s_id_stock_barang){
    $this->db->select("tmsbg.n_jumlah");
    $this->db->from("tm_stock_barang tmsbg");
    $this->db->where("tmsbg.s_id_stock_barang",$defog_s_id_stock_barang);
    $this->db->where("tmsbg.n_istatus = '1'");
    $query = $this->db->get();
    $ret = $query->row();
    if(!empty($ret)){
      $n_jumlah = $ret->n_jumlah;
      return $n_jumlah;
    }
  }
  
  public function mprosesBatchUpdate_awal(){
    $s_id_stock_barang = $this->input->post('s_id_stock_barang');
    $jumlahStock = $this->input->post('jumlahStock');

    $count1 = count($s_id_stock_barang);
    //print_r($jumlahStock);die;
    $s_updated_by = $this->session->userdata('s_email_user',TRUE);
    $date = date('Y-m-d');
    $time = gmdate("H:i:s", time()+60*60*7);
    $d_updated_on = $date.' '.$time;

    $this->db->trans_start();
    //die;
    for($i=0; $i<$count1; $i++){
        if (isset($s_id_stock_barang[$i])) {
            $data = array(
                'n_jumlah' => $jumlahStock[$i],
                's_updated_by'=>$s_updated_by,
                'd_updated_on'=>$d_updated_on
            );
            $this->db->where('s_id_stock_barang',$s_id_stock_barang[$i]);
            $this->db->update('tm_stock_barang',$data);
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
  
  public function mbatchUpdate(){
    $n_status = array('1');
    $this->db->select("
      tmsbg.s_id_stock_barang,
      tmsbg.s_id_kode_merek,
      tmsbg.s_barcode,
      tmsbg.s_id_kode_model,
      tmsbg.s_id_warna,
      tmsbg.s_id_ukuran,
      tmsbg.n_jumlah,

      tmkmk.s_desc_kode_merek,
      tmkmk.s_desc as merek,

      tmkml.s_kode_model,

      tmkwa.s_desc as warna,

      tmkun.s_kode_ukuran
      "
    );
    $this->db->from("tm_stock_barang tmsbg");
    $this->db->join("tm_kode_merek tmkmk","tmkmk.s_id_kode_merek = tmsbg.s_id_kode_merek");
    $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsbg.s_id_kode_model");
    $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsbg.s_id_warna");
    $this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsbg.s_id_ukuran");
    $this->db->order_by("tmkml.s_kode_model","asc");
    $this->db->order_by("tmkwa.s_desc","asc");
    $this->db->order_by("tmkun.s_kode_ukuran","asc");
    $this->db->where_in("tmsbg.n_istatus",$n_status);
    $query = $this->db->get();
    return $query->result();
  }
  
  public function mprosesBatchUpdateStock(){
    $s_id_stock_barang = $this->input->post('s_id_stock_barang');
    $jumlahStock = $this->input->post('jumlahStock');
    $s_barcode = $this->input->post('s_barcode');

    $count1 = count($s_barcode);
    //print_r($jumlahStock);die;
    $s_updated_by = $this->session->userdata('s_email_user',TRUE);
    $date = date('Y-m-d');
    $time = gmdate("H:i:s", time()+60*60*7);
    $d_updated_on = $date.' '.$time;

    $this->db->trans_start();
    //die;
    for($i=0; $i<$count1; $i++){
        if (isset($s_id_stock_barang[$i])) {
            $data = array(
                's_barcode' => $s_barcode[$i],
                's_updated_by'=>$s_updated_by,
                'd_updated_on'=>$d_updated_on
            );
            $this->db->where('s_id_stock_barang',$s_id_stock_barang[$i]);
            $this->db->update('tm_stock_barang',$data);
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
  
  public function mprosesBatchUpdate(){
    $s_id_stock_barang = $this->input->post('s_id_stock_barang');
    $jumlahStock = $this->input->post('jumlahStock');
    $s_barcode = $this->input->post('s_barcode');

    $count1 = count($s_barcode);
    //print_r($jumlahStock);die;
    $s_updated_by = $this->session->userdata('s_email_user',TRUE);
    $date = date('Y-m-d');
    $time = gmdate("H:i:s", time()+60*60*7);
    $d_updated_on = $date.' '.$time;

    $this->db->trans_start();
    //die;
    for($i=0; $i<$count1; $i++){
        if (isset($s_id_stock_barang[$i])) {
            $data = array(
                's_barcode' => $s_barcode[$i],
                's_updated_by'=>$s_updated_by,
                'd_updated_on'=>$d_updated_on
            );
            $this->db->where('s_id_stock_barang',$s_id_stock_barang[$i]);
            $this->db->update('tm_stock_barang',$data);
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
  
  // penambahan modul Batch Stock
  
  public function mgetUkuran2(){
    $n_status = array('1');
    $this->db->select("*");
    $this->db->from("tm_kode_ukuran tmku");
    $this->db->where_in("tmku.n_istatus",$n_status);
    $query = $this->db->get();
    return $query->result();
  }

  public function mgetLastStock(){
    $s_id_kode_ukuran = $this->input->post('s_id_kode_ukuran',true);
    $n_status = array('1');
    $this->db->select("
      tmsbg.s_id_stock_barang,
      tmsbg.s_id_kode_merek,
      tmsbg.s_barcode,
      tmsbg.s_id_kode_model,
      tmsbg.s_id_warna,
      tmsbg.s_id_ukuran,
      tmsbg.n_jumlah,

      tmkmk.s_desc_kode_merek,
      tmkmk.s_desc as merek,

      tmkml.s_kode_model,

      tmkwa.s_desc as warna,

      tmkun.s_kode_ukuran
      "
    );
    $this->db->from("tm_stock_barang tmsbg");
    $this->db->join("tm_kode_merek tmkmk","tmkmk.s_id_kode_merek = tmsbg.s_id_kode_merek");
    $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsbg.s_id_kode_model");
    $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsbg.s_id_warna");
    $this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsbg.s_id_ukuran");
    $this->db->where_in("tmsbg.n_istatus",$n_status);
    $this->db->where_in("tmkun.s_id_kode_ukuran",$s_id_kode_ukuran);
    $this->db->order_by("tmkml.s_kode_model");
    $query = $this->db->get();
    return $query->result();
  }

  public function mprosesLastStock(){
    $s_id_stock_barang = $this->input->post('s_id_stock_barang',true);
    $n_jumlah = $this->input->post('n_jumlah',true);
    $s_status_stock = $this->input->post('s_status_stock',true);
    $jumlahStock = $this->input->post('jumlahStock',true);
    $lastStock = $this->input->post('lastStock',true);
    $d_tanggal_transaksi = $this->input->post('d_tanggal_transaksi',true);
    $count1 = count($s_id_stock_barang);
    
    //print_r($jumlahStock);die;
    $s_updated_by = $this->session->userdata('s_email_user',TRUE);
    
    $date = date('Y-m-d');
    $time = gmdate("H:i:s", time()+60*60*7);
    $d_updated_on = $date.' '.$time;

    $this->db->trans_start();
    //die;
    for($i=0; $i<$count1; $i++){
        // cek jumlah Stock
        // Jika jumlah stock != 0 maka lakukan proses update
        if($jumlahStock[$i] != '0'){
           //print_r($jumlahStock);die;
          //echo"benar";die;
          
          // cek jumlah akhir Stock kemudian lakukan proses pengurangan / penambahan sesuai parameter yang diinput oleh User
          if($s_status_stock == '0'){
            /*
            echo"kurangi";
            print_r($jumlahStock[$i]);
            print_r($lastStock[$i]);
            */
            $cekStock = $lastStock[$i] - $jumlahStock[$i];
            
          }else{
            /*
            echo"tambahkan";
            print_r($jumlahStock[$i]);
            print_r($lastStock[$i]);
            */
            $cekStock = $lastStock[$i] + $jumlahStock[$i];
            
          }
          //print_r($cekStock);die;
          if (isset($s_id_stock_barang[$i])) {
              $data = array(
                  'n_jumlah' => $cekStock,
                  's_updated_by'=>$s_updated_by,
                  'd_updated_on'=>$d_updated_on
              );
              $this->db->where('s_id_stock_barang',$s_id_stock_barang[$i]);
              $this->db->update('tm_stock_barang',$data);
              
              // insert history penambahan Stock berdasarkan ID Stock
              // $s_status_stock == 0 artinya mengurangi Stock
              // $s_status_stock == 1 artinya menambahkan Stock
              $historyStock = array(
                  's_id_stock_barang'=>$s_id_stock_barang[$i],
                  'n_proses'=>$s_status_stock,
                  'n_jumlah'=>$jumlahStock[$i],
                  's_created_by'=>$s_updated_by,
                  'd_tanggal_transaksi'=>$d_tanggal_transaksi,
                  'd_created_on'=>$d_updated_on,
              );
              //print_r($data);die;
              $this->db->insert('th_stock',$historyStock);
          }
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

}
