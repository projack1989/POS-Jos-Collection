<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mreport extends CI_Model{

    function __construct(){
        parent::__construct();
    		$this->load->library('bcrypt');
    		$this->load->library('enc');
    }

	public function mpaymentLazada(){
		$s_id_status_pesanan = array("5c797632d9775");
		$n_status = array('1');
        $this->db->select("
            thlp.s_id_import_payment,
            tmpn.s_nama_pembeli,
            thlp.s_periode_pembayaran_akhir,
            thlp.s_periode_pembayaran_awal,
            thlp.s_order_number,
            SUM(thlp.d_amount) as subTotal,
            count(*) as jumlahPembelian
        ");
        $this->db->from("th_lazada_payment thlp");
        $this->db->join("tm_penjualan tmpn","tmpn.s_no_pesanan = thlp.s_order_number");
        $this->db->group_by("
          thlp.s_id_import_payment,
          thlp.s_order_number,
          thlp.s_periode_pembayaran_akhir,
          thlp.s_periode_pembayaran_awal  ,
          tmpn.s_nama_pembeli
        ");
        $this->db->where_not_in("tmpn.s_id_status_pesanan",$s_id_status_pesanan);
        $this->db->where_in("thlp.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
	}

    public function mviewUnrecord(){
        $s_id_import_payment = $this->input->post('s_id_import_payment');
        //print_r($s_id_import_payment);die;
        $s_id_status_pesanan = array("5c797632d9775");
        $n_status = array('1');
        $this->db->select("
            thlp.s_order_number as lazada_number,
            tmmf.s_order_number as s_no_pesanan
        ");
        $this->db->from("th_lazada_payment thlp");
        //$this->db->join("tm_penjualan tmpn","tmpn.s_no_pesanan = thlp.s_order_number","left");
        $this->db->join("th_manifest tmmf","tmmf.s_order_number = thlp.s_order_number","left");
        $this->db->group_by("
            thlp.s_order_number,
            tmmf.s_order_number
        ");
        $this->db->where_in("thlp.s_id_import_payment",$s_id_import_payment);
        $query = $this->db->get();
        return $query->result();
    }

  public function mtransaksiSelesai(){
		//$s_id_status_pesanan = array("5c797632d9775");
        $n_status = array('2');
        $this->db->select("
            tmpn.s_nama_pembeli,
            thlp.s_periode_pembayaran_akhir,
            thlp.s_periode_pembayaran_awal,
            thlp.s_order_number,
            SUM(thlp.d_amount) as subTotal,
            count(*) as jumlahPembelian,
            tmpn.s_id_status_pesanan,
            tmpn.s_no_pesanan,
            tmsp.s_desc as status_pesanan
        ");
        $this->db->from("th_lazada_payment thlp");
        $this->db->join("tm_penjualan tmpn","tmpn.s_no_pesanan = thlp.s_order_number","RIGHT");
        $this->db->join("tm_status_pesanan  tmsp","tmsp.s_id_status_pesanan = tmpn.s_id_status_pesanan");
        $this->db->group_by("
          thlp.s_order_number,
          thlp.s_periode_pembayaran_akhir,
          thlp.s_periode_pembayaran_awal  ,
          tmpn.s_nama_pembeli,
          tmpn.s_id_status_pesanan,
			tmpn.s_no_pesanan
        ");
        $this->db->where_in("tmpn.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
  }

  public function mDalamPengiriman(){
        $n_status = array('1');
        $s_id_status_pesanan = array('5c797632d9778');
        $this->db->select("
            tmpn.s_id_pesanan,
            tmpn.s_id_mp,
            tmpn.s_no_pesanan ,
            tmpn.d_tanggal_pesanan,
            tmpn.s_nama_pembeli,
            tmpn.s_no_telp,
            tmpn.d_harga_ritel,
            tmpn.n_jumlah_pesanan,
            tmdpn.s_desc as metode_pembayaran,
            tmspn.s_desc as status_pesanan
        ");
        $this->db->from("tm_penjualan tmpn");
        $this->db->join("tm_metode_pembayaran tmdpn","tmdpn.s_id_metode = tmpn.s_id_metode");
        $this->db->join("tm_status_pesanan  tmspn","tmspn.s_id_status_pesanan = tmpn.s_id_status_pesanan");
        $this->db->where_in("tmpn.n_istatus",$n_status);
        $this->db->where_in("tmpn.s_id_status_pesanan",$s_id_status_pesanan);
        $query = $this->db->get();
        return $query->result();
    }

    public function mGagalKirim(){
        $n_status = array('1');
        $s_id_status_pesanan = array('5c797632d9780');
        $this->db->select("
            tmpn.s_id_pesanan,
            tmpn.s_id_mp,
            tmpn.s_no_pesanan ,
            tmpn.d_tanggal_pesanan,
            tmpn.s_nama_pembeli,
            tmpn.s_no_telp,
            tmpn.d_harga_ritel,
            tmpn.n_jumlah_pesanan,
            tmdpn.s_desc as metode_pembayaran,
            tmspn.s_desc as status_pesanan
        ");
        $this->db->from("tm_penjualan tmpn");
        $this->db->join("tm_metode_pembayaran tmdpn","tmdpn.s_id_metode = tmpn.s_id_metode");
        $this->db->join("tm_status_pesanan  tmspn","tmspn.s_id_status_pesanan = tmpn.s_id_status_pesanan");
        $this->db->where_in("tmpn.n_istatus",$n_status);
        $this->db->where_in("tmpn.s_id_status_pesanan",$s_id_status_pesanan);
        $query = $this->db->get();
        return $query->result();
    }

    public function mupdateGagalKirim($defog_s_id_pesanan){
        $n_status = array('1');
        $this->db->select("
            tmpn.s_id_pesanan,
            tmpn.s_id_mp,
            tmpn.s_no_pesanan,
            tmpn.d_tanggal_pesanan,
            tmpn.s_nama_pembeli,
            tmpn.s_no_telp,
            tmpn.d_harga_ritel,
            tmpn.n_jumlah_pesanan,
            tmpn.s_id_metode,
            tmpn.s_id_status_pesanan,
            tmdpn.s_desc as metode_pembayaran,
            tmspn.s_desc as status_pesanan
        ");
        $this->db->from("tm_penjualan tmpn");
        $this->db->join("tm_metode_pembayaran tmdpn","tmdpn.s_id_metode = tmpn.s_id_metode");
        $this->db->join("tm_status_pesanan  tmspn","tmspn.s_id_status_pesanan = tmpn.s_id_status_pesanan");
        $this->db->where_in("tmpn.n_istatus",$n_status);
        $this->db->where("tmpn.s_id_pesanan",$defog_s_id_pesanan);
        $query = $this->db->get();
        return $query->result();
    }

    public function mgroupPembayaran(){
        $n_status = array('1');
        $this->db->select("
            thlp.s_id_import_payment,
            thlp.s_periode_pembayaran_akhir,
            thlp.s_periode_pembayaran_awal
        ");
        $this->db->from("th_lazada_payment thlp");
        $this->db->group_by("
            thlp.s_id_import_payment,
			thlp.s_periode_pembayaran_akhir,
            thlp.s_periode_pembayaran_awal
        ");
        //$this->db->where_in("thlp.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

	public function mvalidatePembayaranLazada(){
		$s_order_number = $this->input->post('s_order_number',TRUE);
		$banyaknya = count($s_order_number);
		//print_r($s_order_number);die;
		$s_id_status_pesanan = "5c797632d9782"; // dibayarkan oleh Lazada

		$s_updated_by = $this->session->userdata('s_email_user');
        $s_created_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;
        $d_created_on = $date.' '.$time;

        $this->db->trans_begin();

		for ($i=0; $i<$banyaknya; $i++){
			// ambil s_id_pesanan berdasarkan s_order_number
			$getOrderNumber = $this->mgetOrderNumber($s_order_number[$i]);
			//print_r($getOrderNumber);die;
			// tm penjualan
			$data = array(
				's_id_status_pesanan'=>$s_id_status_pesanan,
				's_updated_by'=>$s_updated_by,
				'd_updated_on'=>$s_created_by,
				'n_istatus'=>2

			);
			$this->db->where('s_no_pesanan',$s_order_number[$i]);
			$this->db->update('tm_penjualan',$data);

			// insert untuk History pada td penjualan
			$data2 = array(
				's_id_pesanan'=>$getOrderNumber,
				's_id_status_pesanan'=>$s_id_status_pesanan,
				'd_tanggal_update'=>$d_updated_on,
				'd_created_on'=>$d_created_on,
				's_created_by'=>$s_created_by,

			);
			$this->db->insert('td_penjualan',$data2);

			// update table pembayaran Lazada agar tidak tampil jika sudah diverifikasi
			$data3 = array(
				's_updated_by'=>$s_updated_by,
				'd_updated_on'=>$s_created_by,
				'n_istatus'=>2

			);
			$this->db->where('s_order_number',$s_order_number[$i]);
			$this->db->update('th_lazada_payment',$data3);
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

	public function mgetOrderNumber($s_order_number){
        $this->db->select("tmpn.s_id_pesanan");
        $this->db->from("tm_penjualan tmpn");
        $this->db->where("tmpn.s_no_pesanan",$s_order_number);
        $this->db->where("tmpn.n_istatus = '1'");
        $query = $this->db->get();
        $ret = $query->row();
		if(!empty($ret)){
			$s_id_pesanan = $ret->s_id_pesanan;
			return $s_id_pesanan;
		}else{
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal validasi pembayaran dari Lazada karena No. Pesanan ".$s_order_number." tidak Valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
			<div class="alert alert-danger">
				<button type="button" class="close" data-dismiss="alert">&times;</button>
				Gagal svalidasi pembayaran dari Lazada. Silahkan ulangi kembali</p>
			</div>
			');
			redirect('report/dibayarkan');
			exit();
		}
    }

    // revisi aplikasi

    public function mverifikasiPembayaran(){
  		$s_id_status_pesanan = array("5c797632d9775"); // status pesanan telah selesai
  		$n_status = array('1');
          $this->db->select("
              thlp.s_id_import_payment,
              thlp.s_periode_pembayaran_akhir,
              thlp.s_periode_pembayaran_awal,
              thlp.s_order_number,
              SUM(thlp.d_amount) as subTotal,

              tmmft.s_package_tracking_number,
              tmmft.n_pieces_number
          ");
          $this->db->from("th_lazada_payment thlp");
          $this->db->join("tm_manifest tmmft","tmmft.s_order_number = thlp.s_order_number");
          $this->db->group_by("
            thlp.s_id_import_payment,
            thlp.s_order_number,
            thlp.s_periode_pembayaran_akhir,
            thlp.s_periode_pembayaran_awal,
            tmmft.s_package_tracking_number,
            tmmft.n_pieces_number
          ");
          $this->db->where_not_in("tmmft.s_id_status_pesanan",$s_id_status_pesanan);
          $this->db->where_in("thlp.n_istatus",$n_status);
          $query = $this->db->get();
          return $query->result();
  	}

    public function mprosesVerifikasiPembayaran(){
      $s_order_number = $this->input->post('s_order_number',TRUE);
      $banyaknya = count($s_order_number);
      //print_r($s_order_number);die;
      $s_id_status_pesanan = "5c797632d9782"; // dibayarkan oleh Lazada

      $s_updated_by = $this->session->userdata('s_email_user');
      $s_created_by = $this->session->userdata('s_email_user');
      $date = date('Y-m-d');
      $time = gmdate("H:i:s", time()+60*60*7);
      $d_updated_on = $date.' '.$time;
      $d_created_on = $date.' '.$time;

      $this->db->trans_begin();

      for ($i=0; $i<$banyaknya; $i++){
        // ambil s_id_pesanan berdasarkan s_order_number
        //$getOrderNumber = $this->mgetOrderNumber($s_order_number[$i]);
        //print_r($getOrderNumber);die;
        // tm penjualan
        $data = array(
          's_id_status_pesanan'=>$s_id_status_pesanan,
          's_updated_by'=>$s_updated_by,
          'd_updated_on'=>$s_created_by,
          'n_istatus'=>2

        );
        $this->db->where('s_order_number',$s_order_number[$i]);
        $this->db->update('tm_manifest',$data);

        // insert untuk History pada td penjualan
        $data2 = array(
          's_order_number'=>$s_order_number[$i],
          's_id_status_pesanan'=>$s_id_status_pesanan,
          //'d_tanggal_update'=>$d_updated_on,
          'd_created_on'=>$d_created_on,
          's_created_by'=>$s_created_by,
          'n_istatus'=>2 // ditambahkan 2 Februari 2022

        );
        $this->db->insert('th_manifest',$data2);

        // update table pembayaran Lazada agar tidak tampil jika sudah diverifikasi
        $data3 = array(
          's_updated_by'=>$s_updated_by,
          'd_updated_on'=>$s_created_by,
          'n_istatus'=>2

        );
        $this->db->where('s_order_number',$s_order_number[$i]);
        $this->db->update('th_lazada_payment',$data3);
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

    public function mgenerateXlsBarangHilang(){
        $idParam = '5ece4797eaf50';
		$getParamWaktu = $this->getparam->getValueParam($idParam);
		//$paramWaktu = 300;
		$this->load->library('datatables');
    	$this->db->select('
			tmte.s_desc as s_desc_marketPlace,
			tmsn.s_desc as status_pesanan,
			tmmft.s_order_number as s_order_number,
			tmmft.s_package_tracking_number as s_package_tracking_number,
			tmmft.n_pieces_number as n_pieces_number,
			tmmft.d_tanggal_manifest as d_tanggal_manifest,
			DATEDIFF( CURDATE(),`tmmft`.`d_tanggal_manifest`) as waktuPengiriman 
			'
		);
    	$this->db->from('tm_manifest tmmft');
		$this->db->join('tm_status_pesanan tmsn','tmsn.s_id_status_pesanan = tmmft.s_id_status_pesanan');
		$this->db->join('tm_mp_type tmte','tmte.s_id_mp_type = tmmft.s_id_mp_type');
		$this->db->where('DATEDIFF( CURDATE(),`tmmft`.`d_tanggal_manifest`) >'.$getParamWaktu);
		$this->db->where('tmmft.s_id_status_pesanan','5c797632d9778');
        $query = $this->db->get();
        return $query->result();
    }
}
