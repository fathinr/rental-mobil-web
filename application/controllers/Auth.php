<?php 

	class Auth extends CI_Controller{
		public function index(){

			$this->_rules();
			if($this->form_validation->run() == FALSE ){
				$this->load->view('auth_header');
				$this->load->view('form_login');
			}else{
				$username = $this->input->post('username');
				$password = md5($this->input->post('password'));	

				$cek = $this->rental_model->cek_login($username, $password);

				if($cek == FALSE){
					$this->session->set_flashdata('pesan','<div class="alert alert-danger alert-dismissible fade show" role="alert">
					  Username atau password salah! Silahkan hubungi admin (08975840098)!
					  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
					    <span aria-hidden="true">&times;</span>
					  </button>
					</div>');
					redirect('auth');
				}else{
					$this->session->set_userdata('username',$cek->username);
					$this->session->set_userdata('id_customer',$cek->id_customer);
					$this->session->set_userdata('role_id',$cek->role_id);
					$this->session->set_userdata('nama_rental',$cek->nama_rental);
					$this->session->set_userdata('nama',$cek->nama);
					switch ($cek->role_id) {
						case 1 : redirect('admin/dashboard');
								 break;
						case 2 : redirect('customer/dashboard');
								 break;
						case 3 : redirect('rental/dashboard');
								 break;
						default: break;
					}
				}
			}			
		}

		public function _rules(){
			$this->form_validation->set_rules('username','Username','required');
			$this->form_validation->set_rules('password','Password','required');
		}


		public function ganti_password(){
			// Ubah pemanggilan view menjadi seperti ini:
$this->load->view('auth_header'); // Memanggil CSS neon yang sudah kita buat
$this->load->view('ganti_password');
// footer admin bisa tetap atau ganti ke auth_footer jika ada
		}

		public function ganti_password_aksi(){
			$pass_baru		= $this->input->post('pass_baru');
			$ulang_pass		= $this->input->post('ulang_pass');

			$this->form_validation->set_rules('pass_baru','Password baru','required');
			$this->form_validation->set_rules('ulang_pass','Ulangi Password','required|matches[pass_baru]');

			if($this->form_validation->run() == FALSE){
				$this->load->view('auth_header');
				$this->load->view('ganti_password');
				$this->load->view('templates_admin/footer');
			}else{
				$data = array( 'password' => md5($pass_baru));
				$id   = array( 'id_customer' => $this->session->userdata('id_customer'));

				$this->rental_model->update_password($id, $data, 'customer');
				$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">
					  Password berhasil diupdate, silakan login!
					  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
					    <span aria-hidden="true">&times;</span>
					  </button>
					</div>');
				redirect('auth');
			}
		}

		public function logout() {
    $role = $this->session->userdata('role_id'); // Ambil role sebelum dihapus
    $this->session->sess_destroy();
    
    if($role == '2') { // Jika yang logout adalah Customer (asumsi role_id 2)
        redirect('customer/dashboard');
    } else { // Jika Admin
        redirect('auth');
    }
}
	}

 ?>