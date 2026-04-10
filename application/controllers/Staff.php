<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Staff extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if($this->session->userdata('role') != 'staff') redirect('auth');
    }

    public function dashboard() {
        // Ambil pengajuan yang sudah di-ACC Admin
        $this->db->where('status', 'approved');
        $data['cair'] = $this->db->get('transaksi')->result();
        
        $this->load->view('staff/v_dashboard', $data);
    }

    public function upload_nota($id) {
        $config['upload_path']          = './uploads/nota/';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        $config['file_name']            = 'NOTA-' . $id;

        $this->load->library('upload', $config);

        if ($this->upload->do_upload('foto')) {
            $fileData = $this->upload->data();
            $data = [
                'foto_nota' => $fileData['file_name'],
                'status'    => 'closed' // Transaksi selesai
            ];
            $this->db->where('id_transaksi', $id)->update('transaksi', $data);
            $this->session->set_flashdata('success', 'Nota berhasil diunggah! Transaksi ditutup.');
        }
        redirect('staff/dashboard');
    }
}