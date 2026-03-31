<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function index()
    {
        // Jalankan validasi
        $this->_rules();

        if ($this->form_validation->run() == FALSE) {
            // Tampilan (pakai tema auth seperti yang kamu mau)
            $this->load->view('auth_header'); 
            $this->load->view('register_form');
        } else {
            // Ambil data dari form
            $data = array(
                'nama'          => $this->input->post('nama'),
                'username'      => $this->input->post('username'),
                'alamat'        => $this->input->post('alamat'),
                'gender'        => $this->input->post('gender'),
                'no_telepon'    => $this->input->post('no_telepon'),
                'no_ktp'        => $this->input->post('no_ktp'),
                'password'      => md5($this->input->post('password')),
                'role_id'       => '2', // default customer
                'nama_rental'   => '-'  // supaya tidak NULL
            );

            // Simpan ke database
            $this->rental_model->insert_data($data, 'customer');

            // Notifikasi sukses
            $this->session->set_flashdata('pesan','
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Berhasil Register, Silakan Login!
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            ');

            redirect('auth');
        }
    }

    public function _rules()
    {
        // VALIDASI YANG BENAR & RAPI
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        
        $this->form_validation->set_rules(
            'username', 
            'Username', 
            'required|is_unique[customer.username]',
            [
                'is_unique' => 'Username ini sudah terdaftar!'
            ]
        );

        $this->form_validation->set_rules('alamat', 'Alamat', 'required');
        $this->form_validation->set_rules('gender', 'Gender', 'required');
        $this->form_validation->set_rules('no_telepon', 'No. Telepon', 'required|numeric');
        $this->form_validation->set_rules('no_ktp', 'No. KTP', 'required|numeric|min_length[16]');
        $this->form_validation->set_rules('password', 'Password', 'required');

        // ❌ TIDAK PERLU:
        // nama_rental (karena tidak ada di form)
    }
}
?>