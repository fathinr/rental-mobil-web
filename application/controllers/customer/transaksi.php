<?php 

	class Transaksi extends CI_Controller{

		public function __construct() {
			parent::__construct();
			// Memastikan hanya Role 2 (Customer) yang bisa buka halaman ini
			$this->rental_model->customer_login();
		}
		public function index(){

			$customer = $this->session->userdata('id_customer');
			$data['transaksi'] = $this->db->query("SELECT * FROM transaksi tr, mobil mb, customer cs WHERE tr.id_mobil=mb.id_mobil AND tr.id_customer=cs.id_customer AND cs.id_customer='$customer' ORDER BY id_rental ASC")->result();
			$this->load->view('templates_customer/header');
			$this->load->view('customer/transaksi',$data);
			$this->load->view('templates_customer/footer');
		}

		public function pembayaran($id)
{
    // 1. Ganti nama variabel dari $data['pembayaran'] menjadi $data['transaksi']
    // Karena di view kamu memanggilnya dengan <?php foreach($transaksi as $tr)
    $data['transaksi'] = $this->db->query("SELECT * FROM transaksi tr, mobil mb, customer cs WHERE tr.id_mobil=mb.id_mobil AND tr.id_customer=cs.id_customer AND tr.id_rental='$id'")->result();

    // 2. Tambahkan variabel 'payment' yang dicari oleh view
    // Pastikan kamu punya tabel bernama 'payment' di database
    $data['payment'] = $this->db->get('payment')->result();

    $this->load->view('templates_customer/header');
    $this->load->view('customer/pembayaran', $data);
    $this->load->view('templates_customer/footer');
}

		public function pembayaran_aksi(){
			$id 				= $this->input->post('id_rental');
			$bukti_pembayaran	= $_FILES['bukti_pembayaran']['name'];
			
			if($bukti_pembayaran){
				$config['upload_path']		= './assets/upload';
				$config['allowed_types']	= 'jpg|jpeg|png|tiff|pdf|webp';

				$this->load->library('upload', $config);

				if($this->upload->do_upload('bukti_pembayaran')){
					$bukti_pembayaran = $this->upload->data('file_name');
					$this->db->set('bukti_pembayaran', $bukti_pembayaran);
				}else{
					echo $this->upload->display_errors();
				}
			}

			$data = array(
				'bukti_pembayaran' => $bukti_pembayaran
			);

			$where = array(
				'id_rental'			=> $id
			);

			$this->rental_model->update_data('transaksi', $data, $where);

			$this->session->set_flashdata('pesan','<div class="alert alert-success alert-dismissible fade show" role="alert">
				  Bukti Pembayaran Anda Berhasil di Upload
				  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
				    <span aria-hidden="true">&times;</span>
				  </button>
				</div>');
			redirect('customer/transaksi');

		}

		public function cetak_invoice($id) {
			$kondisi = array('id_rental' => $id);

			// Ambil data transaksi + JOIN ke mobil dan customer agar kolom nama & merk ada
			$this->db->select('*');
			$this->db->from('transaksi');
			$this->db->join('mobil', 'mobil.id_mobil = transaksi.id_mobil');
			$this->db->join('customer', 'customer.id_customer = transaksi.id_customer');
			$this->db->where('transaksi.id_rental', $id);
			$data['transaksi'] = $this->db->get()->result();

			// Ambil data identitas rental (Pastikan nama tabelmu benar, misal: 'identitas' atau 'rental')
			$data['rental'] = $this->db->get('rental')->row(); 
			
			// Ambil data payment
			$data['payment'] = $this->db->get('payment')->result();

			$this->load->view('customer/cetak_invoice', $data);
		}

		public function batal_transaksi($id){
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
			redirect('customer/transaksi');

		}
	}

?>