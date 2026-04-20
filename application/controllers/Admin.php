<?php
class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // CEK LOGIN
        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        // CEK ROLE
        if($this->session->userdata('role') != 'admin'){
            redirect('auth');
        }
    }

    public function dashboard() {
    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/dashboard');
    $this->load->view('templates/footer');
}
public function users() {
    $this->load->model('User_model');
    $data['users'] = $this->User_model->get_all();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/users', $data);
    $this->load->view('templates/footer');
}
public function tambah_user() {

    if($this->input->post()){

        $role = $this->input->post('role');
        $password = $this->input->post('password');

        $data = [
            'nama'  => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'role'  => $role,
            'nip'   => $this->input->post('nip'),
            'nisn'  => $this->input->post('nisn'),
        ];

        // 🔥 set username otomatis
        if($role == 'siswa'){
            $data['username'] = $this->input->post('nisn');
        } else {
            $data['username'] = $this->input->post('email');
        }

        // 🔐 password hash
        $data['password'] = password_hash($password, PASSWORD_DEFAULT);

        $this->db->insert('users', $data);

        redirect('admin/users');
    }

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/tambah_user');
    $this->load->view('templates/footer');
}
public function edit_user($id) {

    $this->load->model('User_model');

    if($this->input->post()){

        $role = $this->input->post('role');

        $data = [
            'nama'  => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'role'  => $role,
            'nip'   => $this->input->post('nip'),
            'nisn'  => $this->input->post('nisn'),
        ];

        // 🔥 update username sesuai role
        if($role == 'siswa'){
            $data['username'] = $this->input->post('nisn');
        } else {
            $data['username'] = $this->input->post('email');
        }

        // 🔐 jika password diisi
        if($this->input->post('password')){
            $data['password'] = password_hash(
                $this->input->post('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->User_model->update($id, $data);

        redirect('admin/users');
    }

    $data['user'] = $this->User_model->get_by_id($id);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/edit_user', $data);
    $this->load->view('templates/footer');
}
public function hapus_user($id) {
    $this->load->model('User_model');
    $this->User_model->delete($id);
    redirect('admin/users');
}
public function kelas() {
    $this->load->model('Kelas_model');
    $data['kelas'] = $this->Kelas_model->get_all();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/kelas', $data);
    $this->load->view('templates/footer');
}
public function tambah_kelas() {
    if($this->input->post()){
        $this->db->insert('kelas', [
            'nama_kelas'=>$this->input->post('nama_kelas')
        ]);
        redirect('admin/kelas');
    }

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/tambah_kelas');
    $this->load->view('templates/footer');
}
public function edit_kelas($id) {
    $this->load->model('Kelas_model');

    if($this->input->post()){
        $this->Kelas_model->update($id, [
            'nama_kelas'=>$this->input->post('nama_kelas')
        ]);
        redirect('admin/kelas');
    }

    $data['kelas'] = $this->Kelas_model->get_by_id($id);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/edit_kelas', $data);
    $this->load->view('templates/footer');
}
public function hapus_kelas($id) {
    $this->db->delete('kelas',['id'=>$id]);
    redirect('admin/kelas');
}
public function detail_kelas($id) {
    $this->load->model('Kelas_model');

    $data['kelas'] = $this->Kelas_model->get_by_id($id);
    $data['siswa'] = $this->Kelas_model->get_siswa();
    $data['anggota'] = $this->Kelas_model->get_siswa_kelas($id);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/detail_kelas', $data);
    $this->load->view('templates/footer');
}
public function assign_siswa() {
    $this->load->model('Kelas_model');

    $this->Kelas_model->assign_siswa(
        $this->input->post('kelas_id'),
        $this->input->post('siswa_id')
    );

    redirect('admin/detail_kelas/'.$this->input->post('kelas_id'));
}
public function hapus_siswa_kelas($id, $kelas_id) {
    $this->load->model('Kelas_model');
    $this->Kelas_model->hapus_siswa($id);
    redirect('admin/detail_kelas/'.$kelas_id);
}
public function jenis_tugas() {
    $this->load->model('Jenis_model');
    $data['jenis'] = $this->Jenis_model->get_all();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/jenis_tugas', $data);
    $this->load->view('templates/footer');
}
public function tambah_jenis() {
    if($this->input->post()){
        $this->db->insert('jenis_tugas', [
            'nama_jenis'=>$this->input->post('nama_jenis')
        ]);
        redirect('admin/jenis_tugas');
    }

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/tambah_jenis');
    $this->load->view('templates/footer');
}
public function edit_jenis($id) {
    $this->load->model('Jenis_model');

    if($this->input->post()){
        $this->Jenis_model->update($id, [
            'nama_jenis'=>$this->input->post('nama_jenis')
        ]);
        redirect('admin/jenis_tugas');
    }

    $data['jenis'] = $this->Jenis_model->get_by_id($id);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/edit_jenis', $data);
    $this->load->view('templates/footer');
}
public function hapus_jenis($id) {
    $this->db->delete('jenis_tugas',['id'=>$id]);
    redirect('admin/jenis_tugas');
}
public function siswa(){

    $this->db->select('users.*, kelas.nama_kelas');
    $this->db->from('users');
    $this->db->join('siswa_kelas','siswa_kelas.user_id = users.id','left');
    $this->db->join('kelas','kelas.id = siswa_kelas.kelas_id','left');
    $this->db->where('users.role','siswa');

    $data['siswa'] = $this->db->get()->result();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/siswa', $data);
    $this->load->view('templates/footer');
}
public function tambah_siswa(){

    if($this->input->post()){

        $nama  = $this->input->post('nama');
        $nisn  = $this->input->post('nisn');
        $kelas = $this->input->post('kelas');

        // cek username sudah ada
        $cek = $this->db->get_where('users',['username'=>$nisn])->row();
        if($cek){
            echo "<script>alert('NISN sudah digunakan');window.history.back();</script>";
            return;
        }

        // insert users
        $this->db->insert('users', [
            'nama'     => $nama,
            'username' => $nisn,
            'password' => password_hash($nisn, PASSWORD_DEFAULT),
            'role'     => 'siswa',
            'nisn'     => $nisn
        ]);

        $user_id = $this->db->insert_id();

        // insert ke kelas
        $this->db->insert('siswa_kelas', [
            'user_id' => $user_id,
            'kelas_id'=> $kelas
        ]);

        redirect('admin/siswa');
    }

    // ambil data kelas
    $data['kelas'] = $this->db->get('kelas')->result();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar');
    $this->load->view('templates/topbar');
    $this->load->view('admin/tambah_siswa', $data);
    $this->load->view('templates/footer');
}

}