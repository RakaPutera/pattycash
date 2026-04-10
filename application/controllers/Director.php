<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Director extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if($this->session->userdata('role') != 'director') {
            redirect('auth');
        }
        // Pastikan Model di-load
        $this->load->model('M_Saldo');
    }

    public function dashboard() {
        // Ambil data saldo utama
        $data['saldo'] = $this->M_Saldo->get_saldo();
        
        // Ambil riwayat log saldo terbaru untuk ditampilkan di dashboard (opsional)
        $data['riwayat'] = $this->db->order_by('id_log', 'DESC')->limit(5)->get('log_saldo')->result();

        if (!$data['saldo']) {
            $data['saldo'] = (object) ['total_modal' => 0];
        }

        $this->load->view('director/v_dashboard', $data);
    }

    public function top_up() {
        $nominal = $this->input->post('nominal');
        $tanggal = $this->input->post('tanggal'); // Pastikan input tanggal ada di form
        
        if ($nominal > 0) {
            $this->M_Saldo->tambah_saldo($nominal, $tanggal);
            $this->session->set_flashdata('success', 'Saldo berhasil dicatat!');
        }
        redirect('director/dashboard');
    }
}