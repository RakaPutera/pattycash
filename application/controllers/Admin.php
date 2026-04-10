<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if($this->session->userdata('role') != 'admin') redirect('auth');
        $this->load->model('M_Saldo');
    }

    public function dashboard() {
        $data['saldo'] = $this->M_Saldo->get_saldo();
        $this->db->select('transaksi.*, users.nama_lengkap as nama_manager');
        $this->db->from('transaksi');
        $this->db->join('users', 'transaksi.id_manager = users.id_user');
        $this->db->where('status', 'proposed');
        $data['antrean'] = $this->db->get()->result();

        $this->load->view('admin/v_dashboard', $data);
    }

   public function proses_validasi($id, $aksi) {
    if ($aksi == 'setuju') {
        $transaksi = $this->db->get_where('transaksi', ['id_transaksi' => $id])->row();
        if ($transaksi) {
            $this->load->model('M_Saldo');
            $this->M_Saldo->kurangi_saldo($transaksi->nominal_pengajuan);
            
            // Update status DAN isi tgl_acc dengan waktu sekarang
            $data_update = [
                'status' => 'approved',
                'tgl_acc' => date('Y-m-d H:i:s') 
            ];
            
            $this->db->where('id_transaksi', $id)->update('transaksi', $data_update);
            $this->session->set_flashdata('success', 'Pengajuan Disetujui pada ' . date('H:i'));
        }
    } else {
        $this->db->where('id_transaksi', $id)->update('transaksi', ['status' => 'rejected']);
    }
    redirect('admin/dashboard');
    }

    // Tambahkan fungsi baru untuk melihat riwayat
    public function history_pengajuan() {
        $this->db->select('transaksi.*, users.nama_lengkap as nama_manager');
        $this->db->from('transaksi');
        $this->db->join('users', 'transaksi.id_manager = users.id_user');
        $this->db->where_in('status', ['approved', 'rejected']); // Hanya yang sudah selesai
        $this->db->order_by('tgl_acc', 'DESC');
        $data['history'] = $this->db->get()->result();
        
        $this->load->view('admin/v_history_pengajuan', $data);
    }

    public function riwayat_modal() {
        $data['logs'] = $this->db->order_by('tanggal_masuk', 'DESC')->get('log_saldo')->result();
        $this->load->view('admin/v_riwayat_modal', $data);
    }
    
    public function laporan_nota() {
    $this->db->select('transaksi.*, users.nama_lengkap as nama_manager');
    $this->db->from('transaksi');
    $this->db->join('users', 'transaksi.id_manager = users.id_user');
    $this->db->where('status', 'closed'); // Mengambil yang sudah ada notanya
    $this->db->order_by('tgl_acc', 'DESC');
    $data['laporan'] = $this->db->get()->result();
    
    $this->load->view('admin/v_laporan_nota', $data);
    }
}