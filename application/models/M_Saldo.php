<?php
class M_Saldo extends CI_Model {
    
    public function get_saldo() {
        return $this->db->get_where('saldo_utama', ['id' => 1])->row();
    }

    public function tambah_saldo($nominal, $tanggal) {
        $this->db->set('total_modal', 'total_modal + ' . (double)$nominal, FALSE);
        $this->db->where('id', 1);
        $this->db->update('saldo_utama');

        $log = [
            'nominal' => $nominal,
            'tanggal_masuk' => $tanggal,
            'keterangan' => 'Top-up Modal oleh Direktur'
        ];
        return $this->db->insert('log_saldo', $log);
    }

    public function kurangi_saldo($nominal) {
        $this->db->set('total_modal', 'total_modal - ' . (double)$nominal, FALSE);
        $this->db->where('id', 1);
        return $this->db->update('saldo_utama');
    }
}