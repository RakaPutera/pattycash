<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index() {
        // Jika sudah login, langsung lempar ke dashboard
        if($this->session->userdata('role')) {
            redirect($this->session->userdata('role') . '/dashboard');
        }
        $this->load->view('login');
    }

    public function login_process() {
        $user = $this->input->post('username');
        $pass = $this->input->post('password');

        // Ambil data user dari database
        $cek = $this->db->get_where('users', ['username' => $user])->row_array();

        if ($cek) {
            // Cek Password (Gunakan password_verify jika di-hash)
            if ($pass == $cek['password']) { 
                $data_session = [
                    'id_user' => $cek['id_user'],
                    'nama'    => $cek['nama_lengkap'],
                    'role'    => $cek['role'],
                    'logged_in' => TRUE
                ];
                $this->session->set_userdata($data_session);

                // Redirect sesuai Role di desain Anda
                redirect($cek['role'] . '/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Password Salah!');
                redirect('auth');
            }
        } else {
            $this->session->set_flashdata('error', 'Username tidak terdaftar!');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}