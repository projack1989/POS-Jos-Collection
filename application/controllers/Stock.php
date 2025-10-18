<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock extends CI_Controller {

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */

	function __construct(){
		parent::__construct();
		$this->load->model('mstock');
		$this->load->library('template');
		$this->load->library('enc');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		$this->enc->cekAcl();
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}

	public function index(){
		$data['getMerek'] = $this->mstock->mgetMerek();
		$data['getModel'] = $this->mstock->mgetModel();
		$data['getWarna'] = $this->mstock->mgetWarna();
		$data['getUkuran'] = $this->mstock->mgetUkuran();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'stock/index', $data);
	}

	public function addStock(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_email_user = $this->input->post('s_email_user',TRUE);
			$this->form_validation->set_rules(
            's_id_kode_merek', 'Merek',
						'required',
            array(
                'required' => '<font color="red"/>%s tidak boleh kosong</font>',
            )
      );
			  
				$s_barcode = $this->input->post('s_barcode',TRUE);
				$this->form_validation->set_rules(
				's_barcode', 'Barcode',
							'required',
				array(
					'required' => '<font color="red"/>%s tidak boleh kosong</font>',
				)
			);


			$this->form_validation->set_rules(
            's_id_warna', 'Warna',
						'required',
            array(
                'required' => '<font color="red"/>%s tidak boleh kosong</font>',
            )
      );

			$this->form_validation->set_rules(
            's_id_proses', 'Stock',
						'required',
            array(
                'required' => '<font color="red"/>%s tidak boleh kosong</font>',
            )
      );

			$this->form_validation->set_rules(
            's_id_kode_model', 'Model',
						'required',
            array(
                'required' => '<font color="red"/>%s tidak boleh kosong</font>',
            )
      );

			$this->form_validation->set_rules(
          's_id_ukuran', 'Ukuran',
          'required',
          array(
              'required' => '<font color="red"/>%s tidak boleh kosong</font>',
          )
      );

			$this->form_validation->set_rules(
          'n_jumlah', 'Jumlah',
          'required',
          array(
              'required' => '<font color="red"/>%s tidak boleh kosong</font>',
          )
      );

      if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Tambah User dengan email ".$s_email_user." karena tidak lolos form validasi";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$data['getMerek'] = $this->mstock->mgetMerek();
				$data['getModel'] = $this->mstock->mgetModel();
				$data['getWarna'] = $this->mstock->mgetWarna();
				$data['getUkuran'] = $this->mstock->mgetUkuran();
				$data['getMenu'] = $this->macl->mgetMenu();
				$this->template->load('template/template', 'stock/index', $data);
			}else{
					//echo"lolos validasi";die;
					$save = $this->mstock->mAddStock();
          if($save > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses Tambah Stock dengan email ".$s_email_user;
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
            $this->session->set_flashdata('message',
            '
            <div class="row-fluid">
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    Sukses tambah Stock</p>
            </div>
            ');
            redirect('stock/index');
          }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal Tambah Stock dengan email ".$s_email_user." karena proses simpan gagal";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
              $this->session->set_flashdata('message',
              '
              <div class="row-fluid">
                  <div class="alert alert-danger">
                      <button type="button" class="close" data-dismiss="alert">&times;</button>
                      Gagal tambah Stock. Silahkan ulangi kembali.</p>
              </div>
              ');
              redirect('stock/index');
          }
			}
		}else{
			show_404();
		}
	}

	public function dataStock(){
		$data['dataStock'] = $this->mstock->mdataStock();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'stock/dataStock', $data);
	}

	// Server Side Data Stock
	public function serverSideDataStock(){
		$n_status = '1';
		$this->load->library('datatables');
    	$this->datatables->select('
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
			'
		);
    	$this->datatables->from("tm_stock_barang tmsbg");
		$this->datatables->join("tm_kode_merek tmkmk","tmkmk.s_id_kode_merek = tmsbg.s_id_kode_merek");
		$this->datatables->join("tm_kode_model tmkml","tmkml.s_id_kode_model = tmsbg.s_id_kode_model");
		$this->datatables->join("tm_kode_warna tmkwa","tmkwa.s_id_warna = tmsbg.s_id_warna");
		$this->datatables->join("tm_kode_ukuran tmkun","tmkun.s_id_kode_ukuran = tmsbg.s_id_ukuran");
		$this->datatables->where("tmsbg.n_istatus",$n_status);
		$this->datatables->add_column('action', anchor('stock/updateStock/$1','Edit',array('class'=>'btn btn-danger btn-sm')), 's_id_stock_barang');
		//$this->datatables->add_column('action', anchor('report/editDataBarangHilang/$1','Edit Status Pengiriman',array('class'=>'btn btn-danger btn-sm')), 's_order_number');
		//return print_r($this->datatables->generate());
		echo $this->datatables->generate();
	}

	public function updateStock($s_id_stock_barang = null){
		$enc_s_id_stock_barang = $this->enc->defog($s_id_stock_barang);
		//print_r($enc_s_id_stock_barang);die;
		// Jika Decrypt Id Valid
		if($enc_s_id_stock_barang == TRUE){
			$data['getMerek'] = $this->mstock->mgetMerek();
			$data['getModel'] = $this->mstock->mgetModel();
			$data['getWarna'] = $this->mstock->mgetWarna();
			$data['getUkuran'] = $this->mstock->mgetUkuran();
			$data['getMenu'] = $this->macl->mgetMenu();

			$data['updateStock'] = $this->mstock->mupdateStock($enc_s_id_stock_barang);
			//echo $count;die;
			$this->template->load('template/template', 'stock/updateStock', $data);
		}else{
			$this->session->set_flashdata('message',
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Data tidak ditemukan</p>
			</div>
			');
			redirect('stock/dataStock');
		}
	}

	public function prosesUpdateStock(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
				$s_id_stock_barang = $this->input->post('s_id_stock_barang',TRUE);
				$defog_s_id_stock_barang = $this->enc->defog($s_id_stock_barang);
				//echo $defog_s_id_stock_barang;die;

				$this->form_validation->set_rules(
					's_id_stock_barang', 's_id_stock_barang',
					'required',
					array(
						'required' => '<font color="red"/>%s tidak boleh kosong</font>',
					)
				);


				$this->form_validation->set_rules(
					's_id_proses', 'Proses',
					'required',
					array(
						'required' => '<font color="red"/>%s tidak boleh kosong</font>',
					)
				);

				$this->form_validation->set_rules(
					's_barcode', 'Barcode',
					'required',
					array(
						'required' => '<font color="red"/>%s tidak boleh kosong</font>',
					)
				);

				$this->form_validation->set_rules(
					'n_jumlah', 'Jumlah',
					'required|numeric',
					array(
							'required' => '<font color="red"/>%s tidak boleh kosong</font>',
							'numeric' => '<font color="red"/>%s hanya boleh angka</font>',
					)
				);

        	if ($this->form_validation->run() == FALSE){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal Edit jumlah Stock karena tidak lolos form validasi";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
							<div class="alert alert-danger">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									Gagal Edit jumlah Stock. Silahkan lengkapi data</p>
					</div>
					');
					redirect($_SERVER['HTTP_REFERER']);
			}else{
					//echo"lolos validasi";die;
					$save = $this->mstock->mprosesUpdateStock();
          if($save > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses Edit Stock";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
						// End Catat Log Activity
            $this->session->set_flashdata('message',
            '
            <div class="row-fluid">
                <div class="alert alert-success">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    Sukses Edit Stock</p>
            </div>
            ');
            redirect('stock/dataStock');
        	}else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal Edit Stock karena proses simpan gagal";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
            $this->session->set_flashdata('message',
            '
            <div class="row-fluid">
                <div class="alert alert-danger">
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                    Gagal Edit data. Silahkan ulangi kembali.</p>
            </div>
            ');
            redirect($_SERVER['HTTP_REFERER']);
        }
			}
		}else{
			show_404();
		}

	}
	
	public function batchUpdate(){
		$data['batchUpdate'] = $this->mstock->mbatchUpdate();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'stock/batchUpdate', $data);
	}

	public function prosesBatchUpdate(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$save = $this->mstock->mprosesBatchUpdate();
			if($save > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Edit Stock";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
						<div class="alert alert-success">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Sukses Edit Stock</p>
				</div>
				');
				redirect('stock/dataStock');
		}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Edit Stock karena proses simpan gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
							<div class="alert alert-danger">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									Gagal Edit data. Silahkan ulangi kembali.</p>
					</div>
					');
					redirect($_SERVER['HTTP_REFERER']);
			}
		}else{
			show_404();
		}
	}
	
	// penambahan modul
	public function multipleUpdate(){
		$data['getUkuran'] = $this->mstock->mgetUkuran2();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'stock/formMultipleUpdate', $data);
	}

	public function getLastStock(){
		$s_id_kode_ukuran = $this->input->post('s_id_kode_ukuran',true);
		$this->db->select("tmku.s_kode_ukuran");
        $this->db->from("tm_kode_ukuran tmku");
        $this->db->where("tmku.s_id_kode_ukuran",$s_id_kode_ukuran);
        $this->db->where("tmku.n_istatus = '1'");
        $query = $this->db->get();
        $ret = $query->row();
		if(!empty($ret)){
			$s_kode_ukuran = $ret->s_kode_ukuran;
		}
		$s_status_stock = $this->input->post('s_status_stock');

		$data = array(
			's_kode_ukuran'=> $s_kode_ukuran,
			's_status_stock'=> $s_status_stock,
			's_id_kode_ukuran'=> $s_id_kode_ukuran,
		);

		$data['getLastStock'] = $this->mstock->mgetLastStock();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'stock/getLastStock', $data);		
	}

	public function prosesLastStock(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_id_kode_ukuran = $this->input->post('s_id_kode_ukuran',true);
			
			$this->form_validation->set_rules(
				'd_tanggal_transaksi', 'Tanggal Transaksi',
					'required',
				array(
					'required' => '<font color="red"/>%s tidak boleh kosong</font>',
				)
			);
			
			if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Update Stock Barang karena tidak lolos form validasi";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Edit Stock karena proses simpan gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message',
				'
				<div class="row-fluid">
						<div class="alert alert-danger">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Gagal update Stock Barang. Tanggal transaksi wajib diisi</p>
				</div>
				');
				$s_id_kode_ukuran = $this->input->post('s_id_kode_ukuran',true);
				$this->db->select("tmku.s_kode_ukuran");
				$this->db->from("tm_kode_ukuran tmku");
				$this->db->where("tmku.s_id_kode_ukuran",$s_id_kode_ukuran);
				$this->db->where("tmku.n_istatus = '1'");
				$query = $this->db->get();
				$ret = $query->row();
				if(!empty($ret)){
					$s_kode_ukuran = $ret->s_kode_ukuran;
				}
				$s_status_stock = $this->input->post('s_status_stock');

				$data = array(
					's_kode_ukuran'=> $s_kode_ukuran,
					's_status_stock'=> $s_status_stock,
					's_id_kode_ukuran'=> $s_id_kode_ukuran,
				);

				$data['getLastStock'] = $this->mstock->mgetLastStock();
				$data['getMenu'] = $this->macl->mgetMenu();
				$this->template->load('template/template', 'stock/getLastStock', $data);	
			}else{
				//echo"lolos validasi";die;
					
				$save = $this->mstock->mprosesLastStock();
				if($save > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses Edit Stock";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
							<div class="alert alert-success">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									Sukses Edit Stock</p>
					</div>
					');
					redirect('stock/dataStock');
					
				}else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal Edit Stock karena proses simpan gagal";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message',
					'
					<div class="row-fluid">
							<div class="alert alert-danger">
									<button type="button" class="close" data-dismiss="alert">&times;</button>
									Gagal Edit data. Silahkan ulangi kembali.</p>
					</div>
					');
					redirect($_SERVER['HTTP_REFERER']);
				}
			}
		}else{
			show_404();
		}
	}

}
