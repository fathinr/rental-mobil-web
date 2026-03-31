<?php  


	class Transaksi extends CI_Controller{
		
		public function index(){
			$data['transaksi'] = $this->db->query("SELECT * FROM transaksi tr, mobil mb, customer cs WHERE tr.id_mobil=mb.id_mobil AND tr.id_customer=cs.id_customer")->result();
			$this->load->view('templates_admin/header');
			$this->load->view('templates_admin/sidebar');
			$this->load->view('admin/Data_transaksi',$data);
			$this->load->view('templates_admin/footer');
		}


		public function pembayaran($id){
			$where = array('id_rental' => $id);
			// Menggunakan query result agar data bisa di-loop di View konfirmasi_pembayaran
			$data['pembayaran'] = $this->db->query("SELECT * FROM transaksi WHERE id_rental='$id'")->result();
			
			$this->load->view('templates_admin/header');
			$this->load->view('templates_admin/sidebar');
			$this->load->view('admin/konfirmasi_pembayaran', $data);
			$this->load->view('templates_admin/footer');
		}

		public function cek_pembayaran(){
			$id                = $this->input->post('id_rental');
			$status_pembayaran = $this->input->post('status_pembayaran');

			$data  = array('status_pembayaran' => $status_pembayaran);
			$where = array('id_rental' => $id);

			$this->rental_model->update_data('transaksi', $data, $where);

			$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">
				Konfirmasi Pembayaran Berhasil Disimpan!
				<button type="button" class="close" data-dismiss="alert" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
				</div>');
			redirect('admin/transaksi');
		}

		public function download_pembayaran($id){
			$this->load->helper('download');
			$filePembayaran = $this->rental_model->downloadPembayaran($id);
			$file = 'assets/upload/' . $filePembayaran['bukti_pembayaran'];
			force_download($file, NULL);
		}

	// 1. Fungsi untuk MENAMPILKAN Form (Langkah Awal)
		public function transaksi_selesai($id) {
			// Menggunakan JOIN agar kolom 'nama' customer dan 'merk' mobil bisa terbaca di form
			$data['transaksi'] = $this->db->query("SELECT * FROM transaksi tr, mobil mb, customer cs 
				WHERE tr.id_mobil=mb.id_mobil 
				AND tr.id_customer=cs.id_customer 
				AND tr.id_rental='$id'")->result();

			$this->load->view('templates_admin/header');
			$this->load->view('templates_admin/sidebar');
			$this->load->view('admin/transaksi_selesai', $data);
			$this->load->view('templates_admin/footer');
		}

		// 2. Fungsi untuk MEMPROSES & MENGHITUNG Denda (Langkah Eksekusi)
		public function transaksi_selesai_aksi() {
			$this->rental_model->admin_login();
			$id                     = $this->input->post('id_rental');
			$tanggal_pengembalian   = $this->input->post('tanggal_pengembalian');
			$status_rental          = $this->input->post('status_rental');
			$status_pengembalian    = $this->input->post('status_pengembalian');
			$tanggal_kembali        = $this->input->post('tanggal_kembali');
			$denda                  = $this->input->post('denda');

			// Mengubah tanggal ke format detik (Unix Timestamp)
			$x = strtotime($tanggal_pengembalian);
			$y = strtotime($tanggal_kembali);
			
			// Menghitung selisih murni (tanpa abs) agar kembali awal tidak didenda
			$selisih = ($x - $y) / (60 * 60 * 24);
			
			// Logika Denda: Jika selisih hari lebih dari 0, bulatkan ke atas dengan ceil()
			if ($selisih > 0) {
				$total_denda = ceil($selisih) * $denda;
			} else {
				$total_denda = 0;
			}

			// Data untuk update tabel transaksi (Baris & Kolom Baru)
			$data = array(
				'tanggal_pengembalian'  => $tanggal_pengembalian,
				'status_rental'         => $status_rental,
				'status_pengembalian'   => $status_pengembalian,
				'total_denda'           => $total_denda
			);

			$where = array('id_rental' => $id);
			$this->rental_model->update_data('transaksi', $data, $where);
			
			// Jika status "Selesai", kembalikan status mobil jadi tersedia (1)
			if ($status_rental == 'Selesai') {
				$id_mobil = $this->input->post('id_mobil');
				$data2  = array('status' => '1');
				$where2 = array('id_mobil' => $id_mobil);
				$this->rental_model->update_data('mobil', $data2, $where2);
			}

			$this->session->set_flashdata('pesan', '<div class="alert alert-success">Transaksi Berhasil Diselesaikan!</div>');
			redirect('admin/transaksi');
		}
	
		public function batal_transaksi($id){
			$this->rental_model->admin_login();
			$where = array('id_rental' => $id);
			$data  = $this->rental_model->get_where($where, 'transaksi')->row();

			$where2 = array('id_mobil' => $data->id_mobil);
			$data2	= array('status'   => '1');

			$this->rental_model->update_data('mobil', $data2, $where2);
			$this->rental_model->delete_data($where, 'transaksi');

			$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">
				  Transaksi Berhasil dibatalkan
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
				    <span aria-hidden="true">&times;</span>
				  </button>
				</div>');
			redirect('admin/transaksi');

		}
	}

?>