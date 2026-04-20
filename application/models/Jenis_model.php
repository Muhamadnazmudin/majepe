<?php
class Jenis_model extends CI_Model {

    public function get_all() {
        return $this->db->get('jenis_tugas')->result();
    }

    public function insert($data) {
        return $this->db->insert('jenis_tugas', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('jenis_tugas', ['id'=>$id])->row();
    }

    public function update($id, $data) {
        return $this->db->update('jenis_tugas', $data, ['id'=>$id]);
    }

    public function delete($id) {
        return $this->db->delete('jenis_tugas', ['id'=>$id]);
    }

}