<?php

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        
        // Pengecekan login admin setiap kali controller diakses
        // Pastikan fungsi admin_login() di rental_model sudah mengarah ke redirect('auth/login') jika session kosong
        $this->rental_model->admin_login();
    }

    public function index()
    {
        // 1. Ambil Statistik untuk baris kotak-kotak atas (Dashboard)
        $data['total_data'] = [
            'total_mobil'             => $this->rental_model->get_data('mobil')->num_rows(),
            'total_customer'          => $this->rental_model->get_data('customer')->num_rows(),
            'total_transaksi'         => $this->rental_model->get_data('transaksi')->num_rows(),
            'total_transaksi_selesai' => $this->db->get_where('transaksi', ['status_rental' => 'Selesai'])->num_rows()
        ];

        // 2. Ambil Transaksi Terbaru (Join table agar nama customer dan merk mobil muncul)
        $this->db->select('transaksi.*, customer.nama, mobil.merk');
        $this->db->from('transaksi');
        $this->db->join('customer', 'transaksi.id_customer = customer.id_customer');
        $this->db->join('mobil', 'transaksi.id_mobil = mobil.id_mobil');
        $this->db->order_by('id_rental', 'DESC');
        $this->db->limit(5); 
        $data['transaksi'] = $this->db->get()->result();

        // 3. Masukkan variabel $data ke dalam view dashboard
        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/dashboard', $data); // Data dikirim ke sini
        $this->load->view('templates_admin/footer');
    }

    public function search()
    {
        $keyword = $this->input->get('keyword');
        if (!$keyword) {
            redirect('admin/dashboard');
        }

        // Mencari di tabel mobil (kolom: merk, no_plat, warna)
        $this->db->select('*');
        $this->db->from('mobil');
        $this->db->like('merk', $keyword);
        $this->db->or_like('no_plat', $keyword);
        $this->db->or_like('warna', $keyword);
        $data['mobil'] = $this->db->get()->result();

        // Mencari di tabel customer (kolom: nama, alamat, no_telepon)
        $this->db->select('*');
        $this->db->from('customer');
        $this->db->like('nama', $keyword);
        $this->db->or_like('alamat', $keyword);
        $data['customer'] = $this->db->get()->result();

        // Mencari di tabel transaksi (kolom: status_rental, status_pengembalian)
        $this->db->select('*');
        $this->db->from('transaksi');
        $this->db->like('status_rental', $keyword);
        $this->db->or_like('status_pengembalian', $keyword);
        $data['transaksi'] = $this->db->get()->result();

        $data['keyword'] = $keyword;

        $this->load->view('templates_admin/header');
        $this->load->view('templates_admin/sidebar');
        $this->load->view('admin/hasil_search', $data);
        $this->load->view('templates_admin/footer');
    }
}