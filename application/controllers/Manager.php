<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Manager extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if($this->session->userdata('role') != 'manager') redirect('auth');
    }

    public function dashboard() {
        $id_m = $this->session->userdata('id_user');
        $this->db->order_by('tgl_pengajuan', 'DESC');
        $data['pengajuan'] = $this->db->get_where('transaksi', ['id_manager' => $id_m])->result();
        $this->load->view('manager/v_dashboard', $data);
    }

    public function submit_request() {
        $data = [
            'id_transaksi'      => 'PC-' . date('YmdHis'),
            'id_manager'        => $this->session->userdata('id_user'),
            'nominal_pengajuan' => $this->input->post('nominal'),
            'keterangan'        => $this->input->post('keterangan'),
            'status'            => 'proposed',
            'tgl_pengajuan'     => $this->input->post('tanggal')
        ];
        $this->db->insert('transaksi', $data);
        $this->session->set_flashdata('success', 'Pengajuan Terkirim!');
        redirect('manager/dashboard');
    }
}