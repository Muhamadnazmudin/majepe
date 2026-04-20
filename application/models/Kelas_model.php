<?php
class Kelas_model extends CI_Model {

    public function get_all() {
        return $this->db->get('kelas')->result();
    }

    public function insert($data) {
        return $this->db->insert('kelas', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('kelas', ['id'=>$id])->row();
    }

    public function update($id, $data) {
        return $this->db->update('kelas', $data, ['id'=>$id]);
    }

    public function delete($id) {
        return $this->db->delete('kelas', ['id'=>$id]);
    }

    // ambil siswa
    public function get_siswa() {
        return $this->db->get_where('users', ['role'=>'siswa'])->result();
    }

    // ambil siswa dalam kelas
    public function get_siswa_kelas($kelas_id) {
        $this->db->select('users.*');
        $this->db->from('siswa_kelas');
        $this->db->join('users','users.id=siswa_kelas.user_id');
        $this->db->where('kelas_id',$kelas_id);
        return $this->db->get()->result();
    }

    // assign siswa ke kelas
    public function assign_siswa($kelas_id, $siswa_id) {
        return $this->db->insert('siswa_kelas', [
            'kelas_id'=>$kelas_id,
            'user_id'=>$siswa_id
        ]);
    }

    // hapus siswa dari kelas
    public function hapus_siswa($id) {
        return $this->db->delete('siswa_kelas',['id'=>$id]);
    }
}