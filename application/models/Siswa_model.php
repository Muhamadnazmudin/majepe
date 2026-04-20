<?php
class Siswa_model extends CI_Model {

    // ambil kelas siswa
    public function get_kelas_siswa($siswa_id) {
        $this->db->select('kelas_id');
        $this->db->from('siswa_kelas');
        $this->db->where('user_id', $siswa_id);
        return $this->db->get()->result();
    }

    public function get_tugas_siswa($siswa_id) {

    $this->db->select('
        tugas.*, 
        users.nama as guru,
        pengumpulan.status, 
        pengumpulan.id as pengumpulan_id
    ');
    $this->db->from('tugas');
    $this->db->join('users','users.id = tugas.guru_id'); // 🔥 join guru
    $this->db->join('tugas_kelas','tugas.id = tugas_kelas.tugas_id');
    $this->db->join('siswa_kelas','tugas_kelas.kelas_id = siswa_kelas.kelas_id');
    $this->db->join(
        'pengumpulan',
        'pengumpulan.tugas_id = tugas.id AND pengumpulan.siswa_id = '.$siswa_id,
        'left'
    );

    $this->db->where('siswa_kelas.user_id', $siswa_id);

    return $this->db->get()->result();
}

    // cek sudah submit
    public function cek_pengumpulan($tugas_id, $siswa_id) {
        return $this->db->get_where('pengumpulan', [
            'tugas_id'=>$tugas_id,
            'siswa_id'=>$siswa_id
        ])->row();
    }

}