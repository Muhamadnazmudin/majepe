<?php
class Klasifikasi_model extends CI_Model {

    public function get_all() {
        return $this->db->get('kode_klasifikasi')->result();
    }

    public function insert($data) {
        return $this->db->insert('kode_klasifikasi', $data);
    }

    public function get_by_id($id) {
        return $this->db->get_where('kode_klasifikasi',['id'=>$id])->row();
    }

    public function update($id,$data) {
        return $this->db->update('kode_klasifikasi',$data,['id'=>$id]);
    }

    public function delete($id) {
        return $this->db->delete('kode_klasifikasi',['id'=>$id]);
    }

}