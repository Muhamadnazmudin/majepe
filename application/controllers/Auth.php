<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function index() {
        $this->load->view('auth/login');
    }

    public function proses_login(){

        $input    = trim($this->input->post('login'));
        $password = trim($this->input->post('password'));

        // 🔍 cari user (email / username)
        $user = $this->db
            ->group_start()
                ->where('email', $input)
                ->or_where('username', $input)
            ->group_end()
            ->get('users')
            ->row();

        if(!$user){
            $this->session->set_flashdata('error','User tidak ditemukan');
            redirect('auth');
        }

        // 🔥 CEK PASSWORD BCRYPT (BARU)
        if(password_verify($password, $user->password)){
            $this->set_session($user);
            $this->redirect_role($user->role);
        }

        // 🔥 CEK PASSWORD MD5 (LAMA)
        elseif(md5($password) === $user->password){

            // upgrade ke bcrypt
            $this->db->update('users', [
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ], ['id'=>$user->id]);

            $this->set_session($user);
            $this->redirect_role($user->role);
        }

        else{
            $this->session->set_flashdata('error','Password salah');
            redirect('auth');
        }
    }

    // 🔐 SET SESSION
    private function set_session($user){
        $this->session->set_userdata([
            'id'    => $user->id,
            'nama'  => $user->nama,
            'role'  => $user->role,
            'login' => true
        ]);
    }

    // 🔀 REDIRECT BERDASARKAN ROLE
    private function redirect_role($role){

        if($role == 'admin'){
            redirect('admin/dashboard');
        }
        elseif($role == 'guru'){
            redirect('guru/dashboard');
        }
        elseif($role == 'siswa'){
            redirect('siswa/dashboard');
        }
        else{
            redirect('auth');
        }
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect('auth');
    }
}