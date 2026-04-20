<?php
class Guru extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // CEK LOGIN
        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        // CEK ROLE
        if($this->session->userdata('role') != 'guru'){
            redirect('auth');
        }

        $this->load->model('Kelas_model');
        $this->load->model('Jenis_model');
        $this->load->model('Tugas_model');
    }

    public function dashboard() {

    $guru_id = $this->session->userdata('id');

    // jumlah tugas
    $data['total_tugas'] = $this->db
        ->where('guru_id', $guru_id)
        ->count_all_results('tugas');

    // jumlah pengumpulan
    $data['total_pengumpulan'] = $this->db
        ->join('tugas','tugas.id = pengumpulan.tugas_id')
        ->where('tugas.guru_id', $guru_id)
        ->count_all_results('pengumpulan');

    // menunggu penilaian
    $data['menunggu'] = $this->db
        ->join('tugas','tugas.id = pengumpulan.tugas_id')
        ->where('tugas.guru_id', $guru_id)
        ->where('pengumpulan.status','dikirim')
        ->count_all_results('pengumpulan');

    // revisi
    $data['revisi'] = $this->db
        ->join('tugas','tugas.id = pengumpulan.tugas_id')
        ->where('tugas.guru_id', $guru_id)
        ->where('pengumpulan.status','direvisi')
        ->count_all_results('pengumpulan');

    // selesai
    $data['selesai'] = $this->db
        ->join('tugas','tugas.id = pengumpulan.tugas_id')
        ->where('tugas.guru_id', $guru_id)
        ->where('pengumpulan.status','disetujui')
        ->count_all_results('pengumpulan');

    // tugas terbaru
    $data['tugas_terbaru'] = $this->db
        ->where('guru_id',$guru_id)
        ->order_by('id','DESC')
        ->limit(5)
        ->get('tugas')
        ->result();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/dashboard', $data);
    $this->load->view('templates/footer');
}
    public function tugas() {

    $guru_id = $this->session->userdata('id');

    $this->db->select('
        tugas.*,
        jenis_tugas.nama_jenis,
        GROUP_CONCAT(kelas.nama_kelas SEPARATOR ", ") as kelas
    ');
    $this->db->from('tugas');
    $this->db->join('jenis_tugas','jenis_tugas.id = tugas.jenis_id','left');
    $this->db->join('tugas_kelas','tugas_kelas.tugas_id = tugas.id','left');
    $this->db->join('kelas','kelas.id = tugas_kelas.kelas_id','left');

    $this->db->where('tugas.guru_id', $guru_id);
    $this->db->group_by('tugas.id');

    $data['tugas'] = $this->db->get()->result();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/tugas', $data);
    $this->load->view('templates/footer');
}
public function tambah_tugas(){

    if($this->input->post()){

        $data = [
            'judul'     => $this->input->post('judul'),
            'jenis_id'  => $this->input->post('jenis_id'),
            'deskripsi' => $this->input->post('deskripsi'),
            'deadline'  => $this->input->post('deadline'),
            'guru_id'   => $this->session->userdata('id')
        ];

        $this->db->insert('tugas', $data);
        $tugas_id = $this->db->insert_id();

        // relasi ke banyak kelas
        foreach($this->input->post('kelas_id') as $kelas){
            $this->db->insert('tugas_kelas', [
                'tugas_id'=>$tugas_id,
                'kelas_id'=>$kelas
            ]);
        }

        redirect('guru/tugas');
    }

    $data['jenis'] = $this->db->get('jenis_tugas')->result();
    $data['kelas'] = $this->db->get('kelas')->result();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/tambah_tugas', $data);
    $this->load->view('templates/footer');
}
public function klasifikasi() {

    $this->load->model('Klasifikasi_model');
    $data['klasifikasi'] = $this->Klasifikasi_model->get_all();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/klasifikasi', $data);
    $this->load->view('templates/footer');
}
public function tambah_klasifikasi() {

    if($this->input->post()){
        $this->db->insert('kode_klasifikasi', [
            'kode'=>$this->input->post('kode'),
            'nama'=>$this->input->post('nama'),
            'keterangan'=>$this->input->post('keterangan')
        ]);

        redirect('guru/klasifikasi');
    }

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/tambah_klasifikasi');
    $this->load->view('templates/footer');
}
public function edit_klasifikasi($id) {

    $this->load->model('Klasifikasi_model');

    if($this->input->post()){
        $this->Klasifikasi_model->update($id, [
            'kode'=>$this->input->post('kode'),
            'nama'=>$this->input->post('nama'),
            'keterangan'=>$this->input->post('keterangan')
        ]);

        redirect('guru/klasifikasi');
    }

    $data['k'] = $this->Klasifikasi_model->get_by_id($id);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/edit_klasifikasi', $data);
    $this->load->view('templates/footer');
}
public function hapus_klasifikasi($id) {
    $this->db->delete('kode_klasifikasi',['id'=>$id]);
    redirect('guru/klasifikasi');
}
public function pengumpulan(){

    $kelas   = $this->input->get('kelas');
    $siswa   = $this->input->get('siswa');
    $status  = $this->input->get('status');

    $this->db->select('pengumpulan.*, users.nama as siswa, tugas.judul, kelas.nama_kelas');
    $this->db->from('pengumpulan');

    $this->db->join('users','users.id = pengumpulan.siswa_id');
    $this->db->join('tugas','tugas.id = pengumpulan.tugas_id');

    // 🔥 TAMBAHAN PENTING
    $this->db->join('siswa_kelas','siswa_kelas.user_id = users.id');

    $this->db->join('tugas_kelas','tugas_kelas.tugas_id = tugas.id');
    $this->db->join('kelas','kelas.id = tugas_kelas.kelas_id');

    // 🔥 KUNCI PERBAIKAN
    $this->db->where('siswa_kelas.kelas_id = tugas_kelas.kelas_id');

    $this->db->where('tugas.guru_id', $this->session->userdata('id'));

    if($kelas){
        $this->db->where('kelas.id', $kelas);
    }

    if($siswa){
        $this->db->like('users.nama', $siswa);
    }

    if($status){
        $this->db->where('pengumpulan.status', $status);
    }

    $data['data'] = $this->db->get()->result();

    // dropdown
    $data['kelas_list'] = $this->db->get('kelas')->result();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/pengumpulan', $data);
    $this->load->view('templates/footer');
}
public function detail_pengumpulan($id){

    $data['data'] = $this->db
        ->select('pengumpulan.*, users.nama as siswa, tugas.judul, tugas.jenis_id')
        ->from('pengumpulan')
        ->join('users','users.id = pengumpulan.siswa_id')
        ->join('tugas','tugas.id = pengumpulan.tugas_id')
        ->where('pengumpulan.id',$id)
        ->get()
        ->row();

    // cek data
    if(!$data['data']){
        show_404();
    }

    // 🔥 decode JSON
    $data['json'] = json_decode($data['data']->data_json, true);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/detail_pengumpulan', $data);
    $this->load->view('templates/footer');
}
public function proses_nilai($id){

    $this->db->update('pengumpulan', [
        'nilai' => $this->input->post('nilai'),
        'catatan' => $this->input->post('catatan'),
        'status' => $this->input->post('status')
    ], ['id'=>$id]);

    redirect('guru/pengumpulan');
}
public function progres_tugas(){

    $guru_id = $this->session->userdata('id');

    $this->db->select('
        tugas.id,
        tugas.judul,
        kelas.id as kelas_id,
        kelas.nama_kelas
    ');
    $this->db->from('tugas');
    $this->db->join('tugas_kelas','tugas_kelas.tugas_id = tugas.id');
    $this->db->join('kelas','kelas.id = tugas_kelas.kelas_id');

    $this->db->where('tugas.guru_id',$guru_id);

    $data['data'] = $this->db->get()->result();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/progres_tugas', $data);
    $this->load->view('templates/footer');
}
public function detail_progres($tugas_id, $kelas_id){

    // ambil nama kelas & tugas
    $data['info'] = $this->db
        ->select('tugas.judul, kelas.nama_kelas')
        ->from('tugas')
        ->join('tugas_kelas','tugas_kelas.tugas_id = tugas.id')
        ->join('kelas','kelas.id = tugas_kelas.kelas_id')
        ->where('tugas.id',$tugas_id)
        ->where('kelas.id',$kelas_id)
        ->get()
        ->row();

    // ambil siswa dalam kelas tersebut
    $this->db->select('users.id, users.nama');
    $this->db->from('siswa_kelas');
    $this->db->join('users','users.id = siswa_kelas.user_id');
    $this->db->where('siswa_kelas.kelas_id',$kelas_id);

    $siswa = $this->db->get()->result();

    // ambil pengumpulan
    $pengumpulan = $this->db
        ->where('tugas_id',$tugas_id)
        ->get('pengumpulan')
        ->result();

    // mapping status
    $status_map = [];
    foreach($pengumpulan as $p){
        $status_map[$p->siswa_id] = $p->status;
    }

    // gabungkan status
    foreach($siswa as $s){
        $s->status = $status_map[$s->id] ?? 'belum';
    }

    $data['siswa'] = $siswa;

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_guru');
    $this->load->view('templates/topbar');
    $this->load->view('guru/detail_progres', $data);
    $this->load->view('templates/footer');
}
}