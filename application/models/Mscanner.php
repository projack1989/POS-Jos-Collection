<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mscanner extends CI_Model{

    function __construct(){
        parent::__construct();
    		$this->load->library('bcrypt');
    		$this->load->library('enc');
    }

	   public function mdataTempPenjualan(){
        $n_status = array('1');
        $this->db->select("
          ttmp.s_barcode,
          ttmp.d_created_on as tanggalTransaksi,
          tmsb.n_jumlah as stockAkhir,
          ttmp.n_jumlah as jumlahTerjual,
          tmsb.s_id_stock_barang,
          tmkm.s_desc as merek,
          tmkml.s_kode_model,
          tmkwa.s_desc as warna,
          tmkun.s_kode_ukuran
        ");
        $this->db->from("tm_temporary_penjualan ttmp");
        $this->db->join("tm_stock_barang tmsb","tmsb.s_barcode = ttmp.s_barcode");
        $this->db->join("tm_kode_merek tmkm","tmkm.s_id_kode_merek = tmsb.s_id_kode_merek");
        $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsb.s_id_kode_model");
        $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsb.s_id_warna");
        $this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsb.s_id_ukuran");
        $this->db->where("tmsb.n_istatus","1");
        $query = $this->db->get();
        return $query->result();
    }

    public function mprosesTempPenjualan(){
      //$newCurrentStock = $this->input->post('newCurrentStock',TRUE);
      $s_barcode = $this->input->post('s_barcode',TRUE);
      $d_tanggal_transaksi = $this->input->post('d_tanggal_transaksi',TRUE);
      $banyaknya = count($s_barcode);
      //print_r($d_tanggal_transaksi);die;

      $s_updated_by = $this->session->userdata('s_email_user');
      $s_created_by = $this->session->userdata('s_email_user');
      $date = date('Y-m-d');
      $time = gmdate("H:i:s", time()+60*60*7);
      $d_updated_on = $date.' '.$time;
      $d_created_on = $date.' '.$time;

      $this->db->trans_begin();

      for ($i=0; $i<$banyaknya; $i++){
        //$lastStock = $this->getLastStock($s_barcode[$i]);
        //$newStock = $lastStock - $jumlahTerjual[$i];
        //echo $lastStock;echo"-";echo $jumlahTerjual[$i];
        $explode = explode('-',$s_barcode[$i]);

        $getBarcode = $explode[0];
        $getNewCurrentStock = $explode[2];
        $getjumlahTerjual = $explode[1];
        //print_r($explode);echo"<br>";
        //print_r($getBarcode);echo"<br>";
        //$getJumlahTerjual
        //print_r($newCurrentStock[$i]);die;
        // update table pembayaran Lazada agar tidak tampil jika sudah diverifikasi
        $data = array(
            'n_jumlah'=>$getNewCurrentStock,
            's_updated_by'=>$s_updated_by,
            'd_updated_on'=>$d_updated_on,
        );
        //print_r($data);die;
        $this->db->where('s_barcode',$getBarcode);
        $this->db->update('tm_stock_barang',$data);

        // insert ke th stock untuk pencatatan history Penjualan
        $historyStock = array(
            's_barcode'=>$getBarcode,
            'd_tanggal_transaksi'=>$d_tanggal_transaksi,
            'n_terjual'=>$getjumlahTerjual,
        );
        //print_r($data);die;
        $this->db->insert('th_penjualan',$historyStock);

        // hapus data pada temp penjualan berdasarkan kode barcode
        $this->db->where('s_barcode',$getBarcode);
        $this->db->delete('tm_temporary_penjualan');
      }

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE){
          // generate an error... or use the log_message() function to log your error
      $this->db->trans_rollback();
            return false;
      }else{
          // jika sukses insert token
          $this->db->trans_commit();
          return true;
      }
    }

    function getLastStock($s_barcode = null){
      $this->db->select("tmsb.n_jumlah");
      $this->db->from("tm_stock_barang tmsb");
      $this->db->where("tmsb.s_barcode",$s_barcode);
      $this->db->where("tmsb.n_istatus = '1'");
      $query = $this->db->get();
      $ret = $query->row();
      if(!empty($ret)){
        $n_jumlah = $ret->n_jumlah;
        return $n_jumlah;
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

    public function mprosesImportBarcode($data = array()){
        //print_r($data[1]);die;
        $s_updated_by = $this->session->userdata('s_email_user');
        $s_created_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;
        $d_created_on = $date.' '.$time;

        $this->db->trans_start();

        $jumlah = count($data);
        //print_r($jumlah);die;
        for ($i=0; $i<$jumlah; $i++){
          $array = array(
            's_barcode'=>$data[$i]['s_barcode'],

          );
          $this->db->insert('th_barcode',$array);

        }
        /*
        if ($jumlah > 0){
            $this->db->insert_batch('tm_manifest', $data);
        }
        */
        //print_r($data);die;

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
    }

    public function mgetDataBarcode_2(){
      $n_status = array('1');
      $this->db->select("*");
      $this->db->from("th_barcode");
      $query = $this->db->get();
      return $query->result();
    }

    public function mclearBarcode(){
      $this->db->trans_start();

      //print_r($data);die;
      $query = $this->db->truncate('th_barcode');
      $this->db->trans_complete();
  
      if ($this->db->trans_status() === FALSE){
          // generate an error... or use the log_message() function to log your error
          return false;
      }else{
          // jika sukses insert token
          return true;
      }

      //return $query->result();
    }
    
    public function mgetDataBarcode(){
      $n_status = array('1');
      $this->db->select("
        thbe.s_barcode,
        tmkm.s_kode_model as model,
        tmkw.s_desc as warna,
        tmku.s_kode_ukuran as ukuran
      ");
      $this->db->from("th_barcode thbe");
      $this->db->join("tm_stock_barang tmsb","tmsb.s_barcode = thbe.s_barcode");
      $this->db->join("tm_kode_model tmkm","tmkm.s_id_kode_model = tmsb.s_id_kode_model");
      $this->db->join("tm_kode_warna tmkw","tmkw.s_id_warna = tmsb.s_id_warna");
      $this->db->join("tm_kode_ukuran tmku","tmku.s_id_kode_ukuran = tmsb.s_id_ukuran");
      //$this->db->where("thbe.s_barcode","JCVLNHTM39");
      //$this->db->limit('10');
      $query = $this->db->get();
      return $query->result();
    }
    
    public function mtempBarcode(){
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
  
        tmkun.s_kode_ukuran,
        count(tmsbg.s_barcode) as jumlahCetak
        "
      );
      $this->db->from("tm_stock_barang tmsbg");
      $this->db->join("th_barcode thbcd","thbcd.s_barcode = tmsbg.s_barcode");
      $this->db->join("tm_kode_merek tmkmk","tmkmk.s_id_kode_merek = tmsbg.s_id_kode_merek");
      $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsbg.s_id_kode_model");
      $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsbg.s_id_warna");
      $this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsbg.s_id_ukuran");
      $this->db->where_in("tmsbg.n_istatus",$n_status);
      $this->db->group_by("
      tmsbg.s_id_stock_barang,
      tmsbg.s_id_kode_merek,
      tmsbg.s_barcode,
      tmsbg.s_id_kode_model,
      tmsbg.s_id_warna,
      tmsbg.s_id_ukuran,
      tmsbg.n_jumlah,

      tmkmk.s_desc_kode_merek,
      tmkmk.s_desc,

      tmkml.s_kode_model,

      tmkwa.s_desc,

      tmkun.s_kode_ukuran
      ");
      $query = $this->db->get();
      return $query->result();
    }

    public function mhapusTempBarcode(){
      $s_barcode = $this->input->post('s_barcode');
  
      $count1 = count($s_barcode);
      //print_r($s_barcode);die;
      $s_updated_by = $this->session->userdata('s_email_user',TRUE);
      $date = date('Y-m-d');
      $time = gmdate("H:i:s", time()+60*60*7);
      $d_updated_on = $date.' '.$time;
  
      $this->db->trans_start();
      //die;
      for($i=0; $i<$count1; $i++){
          if (isset($s_barcode[$i])) {
              $this->db->where('s_barcode',$s_barcode[$i]);
              $this->db->delete('th_barcode');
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

    public function meditTempStock($s_barcode = null){
      $this->db->select('
        ttmp.s_barcode as s_barcode,
        ttmp.d_updated_on as tanggalTransaksi,
        tmsb.n_jumlah as stockAkhir,
        ttmp.n_jumlah as jumlahTerjual,
        tmsb.s_id_stock_barang,
        tmkm.s_desc as merek,
        tmkml.s_kode_model,
        tmkwa.s_desc as warna,
        tmkun.s_kode_ukuran,
        ttmp.d_updated_on
        '
      );
      $this->db->from("tm_temporary_penjualan ttmp");
      $this->db->join("tm_stock_barang tmsb","tmsb.s_barcode = ttmp.s_barcode");
      $this->db->join("tm_kode_merek tmkm","tmkm.s_id_kode_merek = tmsb.s_id_kode_merek");
      $this->db->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsb.s_id_kode_model");
      $this->db->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsb.s_id_warna");
      $this->db->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsb.s_id_ukuran");
      $this->db->where("ttmp.s_barcode",$s_barcode);
      $query = $this->db->get();
      return $query->result();
    }
    
    public function mprosesUpdateStock(){
      $s_barcode = $this->input->post('s_barcode',TRUE);
      $defog_s_barcode = $this->enc->defog($s_barcode);
      $n_jumlah = $this->input->post('n_jumlah',TRUE);
  
      $s_updated_by = $this->session->userdata('s_email_user',TRUE);
      $date = date('Y-m-d');
      $time = gmdate("H:i:s", time()+60*60*7);
      $d_updated_on = $date.' '.$time;
  
  
      $this->db->trans_start();

      $data = array(
          'n_jumlah'=>$n_jumlah,
          's_updated_by'=>$s_updated_by,
          'd_updated_on'=>$d_updated_on,
      );
      //print_r($data);die;
      $this->db->where('s_barcode',$defog_s_barcode);
      $this->db->update('tm_temporary_penjualan',$data);
  
  
      $this->db->trans_complete();
  
      if ($this->db->trans_status() === FALSE){
          // generate an error... or use the log_message() function to log your error
          return false;
      }else{
          // jika sukses insert token
          return true;
      }
    }

    public function mdeleteTempStock($defog_s_barcode = null){
  
      $s_updated_by = $this->session->userdata('s_email_user',TRUE);
      $date = date('Y-m-d');
      $time = gmdate("H:i:s", time()+60*60*7);
      $d_updated_on = $date.' '.$time;
  
  
      $this->db->trans_start();

      //print_r($data);die;
      $this->db->where('s_barcode',$defog_s_barcode);
      $this->db->delete('tm_temporary_penjualan'  );
  
  
      $this->db->trans_complete();
  
      if ($this->db->trans_status() === FALSE){
          // generate an error... or use the log_message() function to log your error
          return false;
      }else{
          // jika sukses insert token
          return true;
      }
    }

// ---------------------------------------------------------Penambahan Function Impor Temp Penjualan --------------------------------------------------//

  public function mimportTempPenjualan($data = array()){
      //print_r($data[1]);die;
      $s_updated_by = $this->session->userdata('s_email_user');
      $s_created_by = $this->session->userdata('s_email_user');
      $date = date('Y-m-d');
      $time = gmdate("H:i:s", time()+60*60*7);
      $d_updated_on = $date.' '.$time;
      $d_created_on = $date.' '.$time;

      $this->db->trans_start();

      $jumlah = count($data);
      //print_r($data);die;
      for ($i=0; $i<$jumlah; $i++){
        if($data[$i]['n_jumlah'] > 0){
          $array = array(
            's_barcode'=>$data[$i]['s_barcode'],
            'n_jumlah'=>$data[$i]['n_jumlah'],
            's_created_by'=>$data[$i]['s_created_by'],
            'd_created_on'=>$data[$i]['d_created_on'],
            'd_updated_on'=>$data[$i]['d_created_on'],
          );
          $this->db->insert('tm_temporary_penjualan',$array);
        }
      }
      /*
      if ($jumlah > 0){
          $this->db->insert_batch('tm_manifest', $data);
      }
      */
      //print_r($data);die;

      $this->db->trans_complete();

      if ($this->db->trans_status() === FALSE){
          // generate an error... or use the log_message() function to log your error
          return false;
      }else{
          // jika sukses insert token
          return true;
      }
  }

// ---------------------------------------------------------Penambahan Function Impor Temp Penjualan --------------------------------------------------//

}
