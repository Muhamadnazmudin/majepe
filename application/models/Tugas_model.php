<?php
class Tugas_model extends CI_Model {

    public function get_all_by_guru($guru_id) {
        return $this->db->get_where('tugas', ['guru_id'=>$guru_id])->result();
    }

    public function insert($data) {
        return $this->db->insert('tugas', $data);
    }

}