<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {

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
		/*
		$this->load->model('mmaster');
		$this->load->model('macl');
		$this->load->library('datatables');
		
		*/
		$this->load->model('muser');
		$this->load->library('template');
		$this->load->library('enc');
		//$this->load->library('m_pdf');
		$this->load->library('pdfgenerator');
		//$this->load->model('login_model');
		// proteksi untuk cek session
		$this->enc->cekAcl();
		if(! $this->session->userdata('validated')){
            redirect('login');
        }
	}
	
	public function index(){
		//$data['getJabatan'] = $this->muser->mgetJabatan();
		//$data['getStruktur'] = $this->muser->mgetStruktur();
		$data['getGroup'] = $this->muser->mgetGroup();
		$data['getMenu'] = $this->macl->mgetMenu();
		$this->template->load('template/template', 'user/add_user', $data);
	}

	public function readApi(){
		// 1. Tentukan URL API
        $url = 'https://api.restful-api.dev/objects';

        // 2. Inisialisasi cURL
        $ch = curl_init(); 
        
        // 3. Atur Opsi cURL
        curl_setopt($ch, CURLOPT_URL, $url);
        // Mengatur agar cURL mengembalikan hasilnya sebagai string, bukan menampilkannya langsung
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // Mengatur batas waktu (opsional, untuk mencegah skrip berjalan terlalu lama)
        curl_setopt($ch, CURLOPT_TIMEOUT, 30); 
        // Mengikuti redirect (opsional)
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE); 
        // Mengatur header (opsional, jika API memerlukan API Key atau Token)
        // curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer YOUR_TOKEN')); 

        // 4. Jalankan cURL dan ambil respons
        $response = curl_exec($ch);

        // 5. Cek jika terjadi error cURL
        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            
            // Tampilkan error atau log
            echo "Error cURL: " . $error_msg;
            return;
        }

        // 6. Tutup koneksi cURL
        curl_close($ch);

        // 7. Proses Data
        // API ini mengembalikan JSON, jadi kita perlu mendecode-nya
        $data_users = json_decode($response);
        //print_r($data_users	);
        // Cek jika proses decode JSON berhasil
        if ($data_users === NULL && json_last_error() !== JSON_ERROR_NONE) {
            echo "Gagal memproses respons JSON.";
            return;
        }

        // 8. Tampilkan atau Proses Data
        
        // Data siap untuk diolah, ditampilkan di View, atau disimpan di database
        
        $data['users'] = $data_users;

        // Contoh: Tampilkan data mentah
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'data' => $data_users]);
	}
	
	public function save_user(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_email_user = $this->input->post('s_email_user',TRUE);
			$this->form_validation->set_rules(
                's_nama_user', 'Nama User',
                'required|max_length[30]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
					'max_length' => '<font color="red"/>%s maksimal 30 karakter</font>',
                )
            );

			$this->form_validation->set_rules(
                's_id_group_user', 'Group User',
                'required',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                )
            );
			
			$this->form_validation->set_rules(
                's_password', 'Password',
                'required|min_length[6]|max_length[12]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'min_length' => '<font color="red"/>%s minimal 6 karakter</font>',
                    'max_length' => '<font color="red"/>%s maksimal 12 karakter</font>',
                )
            );
			
			$this->form_validation->set_rules(
                's_confirm_password', 'Confirm Password',
                'required|matches[s_password]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'matches' => '<font color="red"/>%s tidak sama</font>',
                )
            );
			
			$this->form_validation->set_rules(
                's_email_user', 'Email',
                'required|valid_email|is_unique[tm_user.s_email_user]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'valid_email' => '<font color="red"/>%s tidak valid</font>',
                    'is_unique' => '<font color="red"/>%s sudah teradaftar</font>',
                )
            );
			
            if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Tambah User dengan email ".$s_email_user." karena tidak lolos form validasi";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				//echo validation_errors();die;
				//echo"tidak lolos validasi";die;
				$data['getJabatan'] = $this->muser->mgetJabatan();
				$data['getStruktur'] = $this->muser->mgetStruktur();
				$data['getGroup'] = $this->muser->mgetGroup();
				$data['getMenu'] = $this->macl->mgetMenu();
				$this->template->load('template/template', 'user/add_user', $data);
			}else{
				//echo"lolos validasi";die;
				$save = $this->muser->msave_user();
                if($save > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses Tambah User dengan email ".$s_email_user;
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
                    <div class="row-fluid">
                        <div class="alert alert-success">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            Sukses tambah data</p>
                    </div>
                    ');
                    redirect('user/data_user');
                }else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal Tambah User dengan email ".$s_email_user." karena proses simpan gagal";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
                    $this->session->set_flashdata('message', 
                    '
                    <div class="row-fluid">
                        <div class="alert alert-danger">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            Gagal tambah data. Silahkan ulangi kembali.</p>
                    </div>
                    ');
                    redirect('user');
                }
			}
		}else{
			show_404();
		}	
			
	}
	
	public function data_user(){
		$data['getMenu'] = $this->macl->mgetMenu();
		$data['getUser'] = $this->muser->mgetUser();
		$this->template->load('template/template', 'user/data_user', $data);
	}
	
	public function edit_user($s_id_user = null){
		$enc_s_id_user = $this->enc->defog($s_id_user);
		// Jika Decrypt Id Valid
		if($enc_s_id_user != 0){
			$data['getMenu'] = $this->macl->mgetMenu();
			$data['getGroup'] = $this->muser->mgetGroup();
			$data['editUser'] = $this->muser->meditUser($s_id_user);
			$count = count($data['editUser']);
			//echo $count;die;
			if($count > 0){
				$this->template->load('template/template', 'user/edit_user', $data);
			}else{
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Data tidak ditemukan</p>
				</div>
				');
				redirect('user/data_user');
			}
		}else{
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Data tidak ditemukan</p>
			</div>
			');
			redirect('user/data_user');
		}
	}
	
	public function save_edit_user(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_email_user = $this->input->post('s_email_user',TRUE);
			$s_id_user = $this->input->post('s_id_user',TRUE);
			$enc_s_id_user = $this->enc->defog($s_id_user);
			// Jika Decrypt Id Valid
			if($enc_s_id_user != 0){
				
				$this->form_validation->set_rules(
					's_id_user', 'ID User',
					'required',
					array(
						'required' => '<font color="red"/>%s tidak boleh kosong</font>',
					)
				);
				
				$this->form_validation->set_rules(
					's_nama_user', 'Nama User',
					'required|max_length[12]',
					array(
						'required' => '<font color="red"/>%s tidak boleh kosong</font>',
						'max_length' => '<font color="red"/>%s maksimal 12 karakter</font>',
					)
				);
				
				$this->form_validation->set_rules(
					's_id_group_user', 'Group User',
					'required',
					array(
						'required' => '<font color="red"/>%s tidak boleh kosong</font>',
					)
				);
				
				$this->form_validation->set_rules(
					's_email_user', 'Email',
					'required|valid_email',
					array(
						'required' => '<font color="red"/>%s tidak boleh kosong</font>',
						'valid_email' => '<font color="red"/>%s tidak valid</font>',
					)
				);
			   
				if ($this->form_validation->run() == FALSE){
					//echo validation_errors();die;
					//echo"tidak lolos validasi";die;
					$data['getMenu'] = $this->macl->mgetMenu();
					$data['getGroup'] = $this->muser->mgetGroup();
					$data['editUser'] = $this->muser->meditUser($s_id_user);
					$count = count($data['editUser']);
					if($count > 0){
						// Start Catat Log Activity
						$s_url_menu = base_url(uri_string());
						$n_status = 2; // 1 =  Sukses , 2 = Gagal
						$s_activity = "Gagal Edit User dengan email ".$s_email_user." karena tidak lolos form validasi";
						$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
						// End Catat Log Activity
						$this->template->load('template/template', 'user/edit_user', $data);
					}else{
						// Start Catat Log Activity
						$s_url_menu = base_url(uri_string());
						$n_status = 2; // 1 =  Sukses , 2 = Gagal
						$s_activity = "Gagal Edit User dengan email ".$s_email_user." karena data tidak ditemukan";
						$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
						// End Catat Log Activity
						$this->session->set_flashdata('message', 
						'
						<div class="row-fluid">
							<div class="alert alert-danger">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Data tidak ditemukan</p>
						</div>
						');
						redirect('user/data_user');
					}
				}else{
					//echo"lolos validasi";die;
					$update = $this->muser->msave_edit_user();
					if($update > 0){
						// Start Catat Log Activity
						$s_url_menu = base_url(uri_string());
						$n_status = 1; // 1 =  Sukses , 2 = Gagal
						$s_activity = "Sukses Edit User dengan email ".$s_email_user;
						$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
						// End Catat Log Activity
						$this->session->set_flashdata('message', 
						'
						<div class="row-fluid">
							<div class="alert alert-success">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Sukses Edit Data</p>
						</div>
						');
						redirect('user/data_user');
					}else{
						// Start Catat Log Activity
						$s_url_menu = base_url(uri_string());
						$n_status = 2; // 1 =  Sukses , 2 = Gagal
						$s_activity = "Gagal Edit User dengan email ".$s_email_user." karena proses simpan gagal";
						$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
						// End Catat Log Activity
						$this->session->set_flashdata('message', 
						'
						<div class="row-fluid">
							<div class="alert alert-danger">
								<button type="button" class="close" data-dismiss="alert">&times;</button>
								Gagal Edit Data. Silahkan Ulangi Kembali.</p>
						</div>
						');
						redirect('user/data_user');
					}
				}
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Edit User dengan email ".$s_email_user." karena data tidak ditemukan";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal Edit Data. Silahkan ulangi kembali.</p>
				</div>
				');
				redirect('user/data_user');
			}	
		}else{
			show_404();
		}
	}
	
	public function delete_user($s_id_user = null){
		$enc_s_id_user = $this->enc->defog($s_id_user);
		// Jika Decrypt Id Valid
		if($enc_s_id_user != 0){
			$delete = $this->muser->mdelete_user($s_id_user);
			$count = count($delete);
			//echo $count;die;
			if($count > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Delete User dengan id user ".$enc_s_id_user;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Berhasil Delete User</p>
				</div>
				');
				redirect('user/data_user');
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Delete User dengan id user ".$enc_s_id_user." karena proses delete gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal Delete User</p>
				</div>
				');
				redirect('user/data_user');
			}
		}else{
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Gagal Delete User dengan id user ".$enc_s_id_user." karena data tidak ditemukan";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Data tidak ditemukan</p>
			</div>
			');
			redirect('user/data_user');
		}
	}
	
	public function manage_supervisor($s_id_user = null,$s_id_detail = null,$s_nama_user = null,$s_id_group_user = null){
		$enc_s_id_user = $this->enc->defog($s_id_user);
		$enc_s_id_detail = $this->enc->defog($s_id_detail);
		$enc_s_nama_user = $this->enc->defog($s_nama_user);
		$enc_s_id_group_user = $this->enc->defog($s_id_group_user);
		// Jika Decrypt Id Valid
		if($enc_s_id_user != 0 or $enc_s_id_detail != 0 or $enc_s_nama_user != 0 or $enc_s_id_group_user != 0){
			$data['s_nama_user'] = $enc_s_nama_user;
			$data['s_id_user'] = $s_id_user;
			$data['s_id_detail'] = $s_id_detail;
			$data['getSupervisor'] = $this->muser->mgetOldSupervisor($enc_s_id_user);
			$data['getMenu'] = $this->macl->mgetMenu();
			$data['detail'] = $this->muser->manage_supervisor($enc_s_id_user,$enc_s_id_detail,$enc_s_id_group_user);
			$count = count($data['detail']);
			//print_r($data['getSupervisor']);die;
			//echo $count;die;
			if($count > 0){
				$this->template->load('template/template', 'user/manage_supervisor', $data);
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Proses Manage Supervisor gagal karena data tidak ditemukan";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Data tidak ditemukan</p>
				</div>
				');
				redirect('user/data_user');
			}
		}else{
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Proses Manage Supervisor gagal karena hasil decrypt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Data tidak ditemukan</p>
			</div>
			');
			redirect('user/data_user');
		}
	}
	
	public function save_manage_supervisor(){
		$s_id_user = $this->input->post('s_id_user');
		$s_id_detail = $this->input->post('s_id_detail');
		$enc_s_id_user = $this->enc->defog($s_id_user);
		$enc_s_id_detail = $this->enc->defog($s_id_detail);
		$this->form_validation->set_rules(
			's_supervisor', 'Supervisor',
			'required',
			array(
				'required' => '<font color="red"/>%s tidak boleh kosong</font>',
			)
		);
		
		$this->form_validation->set_rules(
			's_id_user', 'ID User',
			'required',
			array(
				'required' => '<font color="red"/>%s tidak boleh kosong</font>',
			)
		);
	   
		if ($this->form_validation->run() == FALSE){
			// Jika Decrypt Id Valid
			if($enc_s_id_user != 0 or $enc_s_id_detail != 0){
				$data['s_id_user'] = $s_id_user;
				$data['s_id_detail'] = $s_id_detail;
				$data['getMenu'] = $this->macl->mgetMenu();
				$data['detail'] = $this->muser->manage_supervisor($enc_s_id_user,$enc_s_id_detail);
				$count = count($data['detail']);
				//echo $count;die;
				if($count > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Proses Manage Supervisor gagal karena tidak lolos validasi";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->template->load('template/template', 'user/manage_supervisor', $data);
				}else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Proses Manage Supervisor gagal karena data tidak ditemukan";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message', 
					'
					<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Data tidak ditemukan1</p>
					</div>
					');
					redirect('user/data_user');
				}
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Proses Manage Supervisor gagal karena hasil decrypt tidak valid";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Data tidak ditemukan2</p>
				</div>
				');
				redirect('user/data_user');
			}
		}else{ // Jika lolos validasi
			$save = $this->muser->msave_manage_supervisor();
			if($save > 0){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 1; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Sukses Manage Supervisor dengan s_id_user ".$enc_s_id_user;
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-success">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Sukses Manage Supervisor</p>
				</div>
				');
				redirect('user/data_user');
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal Manage Supervisor dengan s_id_user ".$enc_s_id_user." karena proses Simpan gagal";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Gagal Manage Supervisor. Silahkan Ulangi Kembali.</p>
				</div>
				');
				redirect('user/data_user');
			}
		}	
	}
	
	public function ganti_password($s_id_user = null, $s_nama_user = null){
		$enc_s_id_user = $this->enc->defog($s_id_user);
		$enc_s_nama_user = $this->enc->defog($s_nama_user);

		// Jika Decrypt Id Valid
		if($enc_s_id_user != 0 or $enc_s_nama_user != 0){
			$data['s_nama_user'] = $enc_s_nama_user;
			$data['s_id_user'] = $s_id_user;
			$data['getPassword'] = $this->muser->mganti_password($enc_s_id_user);
			$data['getMenu'] = $this->macl->mgetMenu();
			$count = count($data['getPassword']);
			//print_r($data['getSupervisor']);die;
			//echo $count;die;
			if($count > 0){
				$this->template->load('template/template', 'user/ganti_password', $data);
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Proses Ganti Password gagal karena data tidak ditemukan";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Data tidak ditemukan</p>
				</div>
				');
				redirect('user/data_user');
			}
		}else{
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Proses Ganti Password gagal karena hasil decrypt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Data tidak ditemukan</p>
			</div>
			');
			redirect('user/data_user');
		}
	}
	
	public function save_ganti_password(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_nama_user = $this->input->post('s_nama_user',TRUE);
			$s_id_user = $this->input->post('s_id_user',TRUE);
			$enc_s_id_user = $this->enc->defog($s_id_user);
			
			$this->form_validation->set_rules(
                's_password', 'Password',
                'required|min_length[6]|max_length[12]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'min_length' => '<font color="red"/>%s minimal 6 karakter</font>',
                    'max_length' => '<font color="red"/>%s maksimal 12 karakter</font>',
                )
            );
			
			$this->form_validation->set_rules(
                's_confirm_password', 'Confirm Password',
                'required|matches[s_password]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'matches' => '<font color="red"/>%s tidak sama</font>',
                )
            );
			
			if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal ganti password User dengan s_id_user ".$enc_s_id_user." karena tidak lolos form validasi";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$data['s_nama_user'] = $s_nama_user;
				$data['s_id_user'] = $s_id_user;
				$data['getPassword'] = $this->muser->mganti_password($enc_s_id_user);
				$data['getMenu'] = $this->macl->mgetMenu();
				$this->template->load('template/template', 'user/ganti_password', $data);
			}else{
				//echo"lolos validasi";die;
				$update = $this->muser->msave_ganti_password();
				if($update > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses ubah password dengan s_id_user ".$enc_s_id_user;
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message', 
					'
					<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Sukses ubah password</p>
					</div>
					');
					redirect('user/data_user');
				}else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal ubah password dengan s_id_user ".$enc_s_id_user." karena proses Simpan gagal";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message', 
					'
					<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal ubah password. Silahkan Ulangi Kembali.</p>
					</div>
					');
					redirect('user/data_user');
				}
			}
		}else{
			show_404();
		}
	}
	
	
	public function ganti_password_personal($s_id_user = null, $s_nama_user = null){
		$enc_s_id_user = $this->enc->defog($s_id_user);
		$enc_s_nama_user = $this->enc->defog($s_nama_user);

		// Jika Decrypt Id Valid
		if($enc_s_id_user != 0 or $enc_s_nama_user != 0){
			$data['s_nama_user'] = $enc_s_nama_user;
			$data['s_id_user'] = $s_id_user;
			$data['getPassword'] = $this->muser->mganti_password($enc_s_id_user);
			$data['getMenu'] = $this->macl->mgetMenu();
			$count = count($data['getPassword']);
			//print_r($data['getSupervisor']);die;
			//echo $count;die;
			if($count > 0){
				$this->template->load('template/template', 'user/ganti_password_personal', $data);
			}else{
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Proses Ganti Password gagal karena data tidak ditemukan";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$this->session->set_flashdata('message', 
				'
				<div class="row-fluid">
					<div class="alert alert-danger">
						<button type="button" class="close" data-dismiss="alert">&times;</button>
						Data tidak ditemukan</p>
				</div>
				');
				redirect('user/data_user');
			}
		}else{
			// Start Catat Log Activity
			$s_url_menu = base_url(uri_string());
			$n_status = 2; // 1 =  Sukses , 2 = Gagal
			$s_activity = "Proses Ganti Password gagal karena hasil decrypt tidak valid";
			$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
			// End Catat Log Activity
			$this->session->set_flashdata('message', 
			'
			<div class="row-fluid">
				<div class="alert alert-danger">
					<button type="button" class="close" data-dismiss="alert">&times;</button>
					Data tidak ditemukan</p>
			</div>
			');
			redirect('user/data_user');
		}
	}
	
	public function save_ganti_password_personal(){
		if ($_SERVER['REQUEST_METHOD'] == 'POST'){
			$s_nama_user = $this->input->post('s_nama_user',TRUE);
			$s_id_user = $this->input->post('s_id_user',TRUE);
			$enc_s_id_user = $this->enc->defog($s_id_user);
			
			$this->form_validation->set_rules(
                's_password', 'Password',
                'required|min_length[6]|max_length[12]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'min_length' => '<font color="red"/>%s minimal 6 karakter</font>',
                    'max_length' => '<font color="red"/>%s maksimal 12 karakter</font>',
                )
            );
			
			$this->form_validation->set_rules(
                's_confirm_password', 'Confirm Password',
                'required|matches[s_password]',
                array(
                    'required' => '<font color="red"/>%s tidak boleh kosong</font>',
                    'matches' => '<font color="red"/>%s tidak sama</font>',
                )
            );
			
			if ($this->form_validation->run() == FALSE){
				// Start Catat Log Activity
				$s_url_menu = base_url(uri_string());
				$n_status = 2; // 1 =  Sukses , 2 = Gagal
				$s_activity = "Gagal ganti password User Personal dengan s_id_user ".$enc_s_id_user." karena tidak lolos form validasi";
				$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
				// End Catat Log Activity
				$data['s_nama_user'] = $s_nama_user;
				$data['s_id_user'] = $s_id_user;
				$data['getPassword'] = $this->muser->mganti_password($enc_s_id_user);
				$data['getMenu'] = $this->macl->mgetMenu();
				$this->template->load('template/template', 'user/ganti_password_personal', $data);
			}else{
				//echo"lolos validasi";die;
				$update = $this->muser->msave_ganti_password();
				if($update > 0){
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 1; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Sukses ubah password Personal dengan s_id_user ".$enc_s_id_user;
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message', 
					'
					<div class="row-fluid">
						<div class="alert alert-success">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Sukses ubah password</p>
					</div>
					');
					redirect('dashboard/index');
					exit();
				}else{
					// Start Catat Log Activity
					$s_url_menu = base_url(uri_string());
					$n_status = 2; // 1 =  Sukses , 2 = Gagal
					$s_activity = "Gagal ubah password Personal dengan s_id_user ".$enc_s_id_user." karena proses Simpan gagal";
					$this->mmaster->msave_log($s_url_menu,$n_status,$s_activity);
					// End Catat Log Activity
					$this->session->set_flashdata('message', 
					'
					<div class="row-fluid">
						<div class="alert alert-danger">
							<button type="button" class="close" data-dismiss="alert">&times;</button>
							Gagal ubah password. Silahkan Ulangi Kembali.</p>
					</div>
					');
					redirect('dashboard/index');
					exit();
				}
			}
		}else{
			show_404();
		}
	}
	
	// Start AJAX Response
	public function getLocation(){
        echo json_encode($this->muser->mgetLocation());
	}
	
	public function getSupervisor(){
        echo json_encode($this->muser->mgetSupervisor());
	}

	// test mpdf
	public function pdf(){
		$data = []; //load the view and saved it into $html variable 
        
        $html=$this->load->view('welcome_message', $data, true); 
 
        //this the the PDF filename that user will get to download
		$pdfFilePath = "output_pdf_name.pdf";
		
				//load mPDF library
		$this->load->library('m_pdf');
		
			//generate the PDF from the given html
		$this->m_pdf->pdf->WriteHTML($html);
		
				//download it.
		$this->m_pdf->pdf->Output($pdfFilePath, "D");
	}

	public function pdfview(){
		//$this->load->library('pdfgenerator');
		/*
		$data['users']=array(
			array('firstname'=>'Agung','lastname'=>'Setiawan','email'=>'ag@setiawan.com'),
			array('firstname'=>'Hauril','lastname'=>'Maulida Nisfar','email'=>'hm@setiawan.com'),
			array('firstname'=>'Akhtar','lastname'=>'Setiawan','email'=>'akh@setiawan.com'),
			array('firstname'=>'Gitarja','lastname'=>'Setiawan','email'=>'git@setiawan.com')
		);
		*/
		// (Optional) Setup the paper size and orientation
		//$this->pdfgenerator->set_paper('A4', 'landscape');
		
		$data['sendal'] = "Sendal";
	    $html = $this->load->view('welcome/table_report', $data, true);

	    $this->pdfgenerator->generate($html,'contoh');
		
	}

}
