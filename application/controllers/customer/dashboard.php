<?php
	
	class Dashboard extends CI_Controller{
		
		public function index(){

			// $data['mobil'] = $this->rental_model->get_data('mobil')->result();
			$data['mobil'] = $this->db->query("SELECT * FROM mobil mb, type tp WHERE mb.kode_type=tp.kode_type")->result();

			// Hanya ambil nama_rental dari baris yang role_id nya adalah 3 (Mitra)
$data['rental'] = $this->db->query("SELECT nama_rental FROM customer WHERE role_id = '3' AND nama_rental != '' AND nama_rental != '-'")->result();

			$data['type'] = $this->rental_model->get_data('type')->result();
			$data['total_mobil'] = $this->db->query("SELECT * FROM mobil WHERE status = '1'")->num_rows();
			$data['total_customer'] = $this->db->query("SELECT * FROM customer WHERE role_id = '2'")->num_rows();
			$data['total_rental'] = $this->db->query("SELECT * FROM customer WHERE role_id = '3'")->num_rows();

			$this->load->view('templates_customer/header');
			$this->load->view('customer/dashboard', $data);
			$this->load->view('templates_customer/footer');
		}

		public function detail_mobil($id){

			$data['detail'] = $this->rental_model->ambil_id_mobil($id);
			$this->load->view('templates_customer/header');
			$this->load->view('customer/detail_mobil', $data);
			$this->load->view('templates_customer/footer');
		}
	}
?>