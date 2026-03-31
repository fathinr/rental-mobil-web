<?php 
	class Laporan extends CI_Controller{

		public function index(){
			$this->rental_model->admin_login();

			$dari   = $this->input->post('dari');
			$sampai = $this->input->post('sampai');
			
			// Kita jalankan validasi hanya JIKA ada data yang di-post
			if($_POST){
				$this->_rules();
			}

			if($this->form_validation->run() == FALSE && empty($dari)){
				// KONDISI 1: JIKA BARU BUKA MENU (BELUM FILTER)
				// Tampilkan data otomatis bulan berjalan (Baris & Kolom bulan ini saja)
				$bulan_ini = date('m');
				$tahun_ini = date('Y');

				$data['laporan'] = $this->db->query("SELECT * FROM transaksi tr, mobil mb, customer cs 
					WHERE tr.id_mobil=mb.id_mobil 
					AND tr.id_customer=cs.id_customer 
					AND MONTH(tanggal_rental) = '$bulan_ini' 
					AND YEAR(tanggal_rental) = '$tahun_ini'")->result();

				$this->load->view('templates_admin/header');
				$this->load->view('templates_admin/sidebar');
				// Langsung tampilkan laporan (bukan hanya form filter saja)
				$this->load->view('admin/tampilkan_laporan', $data); 
				$this->load->view('templates_admin/footer');

			} else {
				// KONDISI 2: JIKA ADMIN MENGGUNAKAN FILTER TANGGAL
				$data['laporan'] = $this->db->query("SELECT * FROM transaksi tr, mobil mb, customer cs 
					WHERE tr.id_mobil=mb.id_mobil 
					AND tr.id_customer=cs.id_customer 
					AND date(tanggal_rental) >= '$dari' 
					AND date(tanggal_rental) <= '$sampai'")->result();

				$this->load->view('templates_admin/header');
				$this->load->view('templates_admin/sidebar');
				$this->load->view('admin/tampilkan_laporan', $data);
				$this->load->view('templates_admin/footer');
			} 
		}

		public function print_laporan(){
			$this->rental_model->admin_login();
			$dari 		= $this->input->get('dari');
			$sampai 	= $this->input->get('sampai');

			$data['title']	 = "Print Laporan Transaksi";
			$data['laporan'] = $this->db->query("SELECT * FROM transaksi tr, mobil mb, customer cs WHERE tr.id_mobil=mb.id_mobil AND tr.id_customer=cs.id_customer AND date(tanggal_rental) >= '$dari' AND date(tanggal_rental) <= '$sampai'")->result();

				$this->load->view('templates_admin/header');
				$this->load->view('admin/print_laporan',$data);
		}

		public function _rules(){
			$this->form_validation->set_rules('dari', 'Dari Tanggal','required');
			$this->form_validation->set_rules('sampai', 'Sampai Tanggal','required');
		}
	}
?>