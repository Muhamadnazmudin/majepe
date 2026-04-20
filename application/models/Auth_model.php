<?php
class Auth_model extends CI_Model {

    public function cek_login($email, $password) {
        return $this->db->get_where('users', [
            'email' => $email,
            'password' => $password
        ])->row();
    }

}