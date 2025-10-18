<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Mtransaksi extends CI_Model{
    function __construct(){
        parent::__construct();
        $this->load->library('bcrypt');
        $this->load->library('enc');
    }

	public function mproses_transaksi(){
		$s_id_pesanan = uniqid();
        $s_id_mp ="Lazada";
		$s_no_pesanan = $this->input->post('s_no_pesanan',TRUE);
        $s_id_metode = $this->input->post('s_id_metode',TRUE);
        $s_id_status_pesanan = $this->input->post('s_id_status_pesanan',TRUE);
        $n_jumlah_pesanan = $this->input->post('n_jumlah_pesanan',TRUE);
        $d_harga_ritel = $this->input->post('d_harga_ritel',TRUE);
        $d_tanggal_pesanan = $this->input->post('d_tanggal_pesanan',TRUE);
        $s_nama_pembeli = $this->input->post('s_nama_pembeli',TRUE);
        $s_no_telp = $this->input->post('s_no_telp',TRUE);
        $d_tanggal_kirim = $this->input->post('d_tanggal_kirim',TRUE);

		$s_created_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_created_on = $date.' '.$time;

        $this->db->trans_start();

        $data = array(
            's_id_pesanan'=>$s_id_pesanan,
            's_id_mp'=>$s_id_mp,
            's_nama_pembeli'=>$s_nama_pembeli,
            's_no_telp'=>$s_no_telp,
            's_no_pesanan'=>$s_no_pesanan,
            's_id_metode'=>$s_id_metode,
            's_id_status_pesanan'=>$s_id_status_pesanan,
            'n_jumlah_pesanan'=>$n_jumlah_pesanan,
            'd_harga_ritel'=> $d_harga_ritel,
            'd_tanggal_kirim'=>$d_tanggal_kirim,
            'd_tanggal_pesanan'=>$d_tanggal_pesanan,
            's_created_by'=>$s_created_by,
            'd_created_on'=>$d_created_on,
        );
        //print_r($data);die;
        $this->db->insert('tm_penjualan',$data);

        $data = array(
            's_id_pesanan'=>$s_id_pesanan,
            's_id_status_pesanan'=>$s_id_status_pesanan,
            'd_tanggal_update'=>$d_tanggal_pesanan,
            's_created_by'=>$s_created_by,
            'd_created_on'=>$d_created_on,
        );
        //print_r($data);die;
        $this->db->insert('td_penjualan',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
	}

	public function mgetMetodePembayaran(){
        $n_status = array('1');
        $this->db->select("*");
        $this->db->from("tm_metode_pembayaran tmpn");
        $this->db->where_in("tmpn.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

    public function mgetMpType(){
      $n_status = array('1');
      $this->db->select("*");
      $this->db->from("tm_mp_type tmpte");
      $this->db->where_in("tmpte.n_istatus",$n_status);
      $query = $this->db->get();
      return $query->result();
    }

    public function mgetStatusPesanan(){
        $n_status = array('1');
        $this->db->select("*");
        $this->db->from("tm_status_pesanan tmsp");
        $this->db->where_not_in("tmsp.s_id_status_pesanan","5c797632d9775");
        $this->db->where_in("tmsp.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

    public function mgetStatusPesanan2(){
        $n_status = array('1');
        $this->db->select("*");
        $this->db->from("tm_status_pesanan tmsp");
        $this->db->where_not_in("tmsp.s_id_status_pesanan","5c797632d9775");
        $this->db->where_in("tmsp.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

    public function mdataPenjualan(){
        $n_status = array('1','2');
        $this->db->select("
            tmpn.s_id_pesanan,
            tmpn.s_id_mp,
            tmpn.s_no_pesanan,
            tmpn.d_tanggal_pesanan,
            tmpn.s_nama_pembeli,
            tmpn.s_no_telp,
            tmpn.d_harga_ritel,
            tmpn.n_jumlah_pesanan,
            tmdpn.s_desc as metode_pembayaran,
            tmspn.s_desc as status_pesanan,
            tmpn.n_istatus as statusAkhir
        ");
        $this->db->from("tm_penjualan tmpn");
        $this->db->join("tm_metode_pembayaran tmdpn","tmdpn.s_id_metode = tmpn.s_id_metode");
        $this->db->join("tm_status_pesanan  tmspn","tmspn.s_id_status_pesanan = tmpn.s_id_status_pesanan");
        $this->db->where_in("tmpn.n_istatus",$n_status);
        $query = $this->db->get();
        return $query->result();
    }

    public function meditStatusPesanan($defog_s_id_pesanan){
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

    public function meditDataPenjualan2($s_order_number){
        $n_status = array('1');
        $this->db->select("
          tmsn.s_desc as status_pesanan,
          tmmft.s_order_number as s_order_number,
          tmmft.s_package_tracking_number as s_package_tracking_number,
          tmmft.n_pieces_number as n_pieces_number,
          tmmft.s_id_status_pesanan,
          tmmft.d_tanggal_manifest as d_tanggal_manifest
        ");
        $this->db->from("tm_manifest tmmft");
        $this->db->join('tm_status_pesanan tmsn','tmsn.s_id_status_pesanan = tmmft.s_id_status_pesanan');
        $this->db->where_in("tmmft.n_istatus",$n_status);
        $this->db->where("tmmft.s_order_number",$s_order_number);
        $query = $this->db->get();
        return $query->result();
    }

    public function mupdateStatusPesanan2(){
        $s_order_number = $this->input->post('s_order_number',TRUE);
        $d_tanggal_update_pesanan = $this->input->post('d_tanggal_update_pesanan',TRUE);
        //$pesananSelesai = array("5c797632d9783", "5c797632d9782", "5c797632d9781");
        // 5c797632d9782 Pesanan selesai dan dibayarkan Lazada
        // 5c797632d9781 Pesanan dikembalikan oleh Lazada
        // 5c797632d9783 Pengajuan Claim dibayarkan oleh Lazada
        /*
        if (in_array($s_id_status_pesanan, $pesananSelesai)){
    			$n_istatus = '2';
    		}
    		else{
    			$n_istatus = '1';
    		}
        */

        $s_id_status_pesanan = $this->input->post('s_id_status_pesanan',TRUE);

        $s_updated_by = $this->session->userdata('s_email_user');
        $s_created_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;
        $d_created_on = $date.' '.$time;

        $this->db->trans_start();

        $data = array(
            's_id_status_pesanan'=>$s_id_status_pesanan,
            's_updated_by'=>$s_updated_by,
            'd_updated_on'=>$d_updated_on,
        );
        //print_r($data);die;
        $this->db->where("s_order_number",$s_order_number);
        $this->db->update('tm_manifest',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
    }

    public function mupdateStatusPesanan(){
        $s_id_pesanan = $this->input->post('s_id_pesanan',TRUE);

        $s_id_status_pesanan = $this->input->post('s_id_status_pesanan',TRUE);
        $pesananSelesai = array("5c797632d9783", "5c797632d9782", "5c797632d9781");
        // 5c797632d9782 Pesanan selesai dan dibayarkan Lazada
        // 5c797632d9781 Pesanan dikembalikan oleh Lazada
        // 5c797632d9783 Pengajuan Claim dibayarkan oleh Lazada
        if (in_array($s_id_status_pesanan, $pesananSelesai)){
			$n_istatus = '2';
		}
		else{
			$n_istatus = '1';
		}

        $d_tanggal_update_pesanan = $this->input->post('d_tanggal_update_pesanan',TRUE);
        $defog_s_id_pesanan = $this->enc->defog($s_id_pesanan);

        $s_updated_by = $this->session->userdata('s_email_user');
        $s_created_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;
        $d_created_on = $date.' '.$time;

        $this->db->trans_start();

        $data = array(
            's_id_status_pesanan'=>$s_id_status_pesanan,
            's_updated_by'=>$s_updated_by,
            'd_updated_on'=>$d_updated_on,
            'n_istatus'=>$n_istatus
        );
        //print_r($data);die;
        $this->db->where("s_id_pesanan",$defog_s_id_pesanan);
        $this->db->update('tm_penjualan',$data);

        $data = array(
            's_id_pesanan'=>$defog_s_id_pesanan,
            's_id_status_pesanan'=>$s_id_status_pesanan,
            'd_tanggal_update'=>$d_tanggal_update_pesanan,
            's_created_by'=>$s_created_by,
            'd_created_on'=>$d_created_on,
        );
        //print_r($data);die;
        $this->db->insert('td_penjualan',$data);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE){
            // generate an error... or use the log_message() function to log your error
            return false;
        }else{
            // jika sukses insert token
            return true;
        }
    }

    public function mprosesImportPaymentLazada($data = array()){

        $s_updated_by = $this->session->userdata('s_email_user');
        $s_created_by = $this->session->userdata('s_email_user');
        $date = date('Y-m-d');
        $time = gmdate("H:i:s", time()+60*60*7);
        $d_updated_on = $date.' '.$time;
        $d_created_on = $date.' '.$time;

        $this->db->trans_start();

        $jumlah = count($data);
        //print_r($jumlah);die;
        if ($jumlah > 0){
            $this->db->insert_batch('th_lazada_payment', $data);
        }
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

    public function mprosesImportManifestLazada($data = array()){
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
            's_id_manifest'=>$data[$i]['s_id_manifest'],
            's_order_number'=>$data[$i]['s_order_number'],
            's_package_tracking_number'=>$data[$i]['s_package_tracking_number'],
            'n_pieces_number'=>$data[$i]['n_pieces_number'],
            's_id_status_pesanan'=>$data[$i]['s_id_status_pesanan'],
            'd_tanggal_manifest'=>$data[$i]['d_tanggal_manifest'],
            's_id_mp_type'=>$data[$i]['s_id_mp_type'],
            'd_created_on'=>$d_created_on,
            's_created_by'=>$s_created_by,

          );
          $this->db->insert('tm_manifest',$array);

          $arrayDetail = array(
            's_order_number'=>$data[$i]['s_order_number'],
            's_id_status_pesanan'=>$data[$i]['s_id_status_pesanan'],
            'd_created_on'=>$d_created_on,
            's_created_by'=>$s_created_by,
          );
          //print_r($data);die;
          $this->db->insert('th_manifest',$arrayDetail);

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

}
