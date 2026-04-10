<?php
class M_Transaksi extends CI_Model {

    // Menampilkan data untuk Admin (Antrean Validasi)
    public function get_antrean_admin() {
        $this->db->select('transaksi.*, users.nama_lengkap as nama_pengaju');
        $this->db->from('transaksi');
        $this->db->join('users', 'transaksi.id_manager = users.id_user');
        $this->db->where('status', 'proposed');
        return $this->db->get()->result();
    }

    // Update status (ACC/Reject dari Admin)
    public function update_status($id, $status) {
        $this->db->where('id_transaksi', $id);
        return $this->db->update('transaksi', ['status' => $status]);
    }
    public function acc_pengajuan($id) {
    if($this->M_Transaksi->update_status($id, 'approved')) {
        $this->session->set_flashdata('success', 'Pengajuan Berhasil Disetujui');
    }
    redirect('admin/dashboard');
}
}