<?php
class Siswa extends CI_Controller {

    public function __construct() {
        parent::__construct();

        if(!$this->session->userdata('login')){
            redirect('auth');
        }

        if($this->session->userdata('role') != 'siswa'){
            redirect('auth');
        }

        $this->load->model('Siswa_model');
    }

    public function dashboard() {

    $siswa_id = $this->session->userdata('id');

    // semua tugas siswa
    $this->db->select('tugas.*, pengumpulan.status');
    $this->db->from('tugas');
    $this->db->join('tugas_kelas','tugas.id = tugas_kelas.tugas_id');
    $this->db->join('siswa_kelas','tugas_kelas.kelas_id = siswa_kelas.kelas_id');
    $this->db->join('pengumpulan','pengumpulan.tugas_id = tugas.id AND pengumpulan.siswa_id = '.$siswa_id,'left');
    $this->db->where('siswa_kelas.user_id',$siswa_id);

    $tugas = $this->db->get()->result();

    // hitung statistik
    $data['total'] = count($tugas);
    $data['belum'] = 0;
    $data['menunggu'] = 0;
    $data['revisi'] = 0;
    $data['selesai'] = 0;

    foreach($tugas as $t){
        if(!$t->status){
            $data['belum']++;
        } elseif($t->status == 'dikirim'){
            $data['menunggu']++;
        } elseif($t->status == 'direvisi'){
            $data['revisi']++;
        } elseif($t->status == 'disetujui'){
            $data['selesai']++;
        }
    }

    // tugas terbaru
    $data['tugas_terbaru'] = array_slice($tugas, 0, 5);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_siswa');
    $this->load->view('templates/topbar');
    $this->load->view('siswa/dashboard', $data);
    $this->load->view('templates/footer');
}
    public function tugas() {

    $siswa_id = $this->session->userdata('id');
    $data['tugas'] = $this->Siswa_model->get_tugas_siswa($siswa_id);

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_siswa');
    $this->load->view('templates/topbar');
    $this->load->view('siswa/tugas', $data);
    $this->load->view('templates/footer');
}
public function kerjakan($id) {

    $data['tugas'] = $this->db->get_where('tugas',['id'=>$id])->row();
    $data['klasifikasi'] = $this->db->get('kode_klasifikasi')->result();

    // default view
    $view = 'siswa/kerjakan';

    // cek jenis tugas
    if($data['tugas']->jenis_id == 1){
        $view = 'siswa/form_surat_masuk';

    } elseif($data['tugas']->jenis_id == 2){
        $view = 'siswa/form_surat_keluar';

    } elseif($data['tugas']->jenis_id == 3){
        $view = 'siswa/form_notulen';

    } elseif($data['tugas']->jenis_id == 4){
        $view = 'siswa/form_keuangan';
    }

    // load view
    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_siswa');
    $this->load->view('templates/topbar');
    $this->load->view($view, $data);
    $this->load->view('templates/footer');
}

public function submit() {

    $config['upload_path'] = './uploads/';
    $config['allowed_types'] = 'pdf|doc|docx|jpg|png';

    $this->load->library('upload', $config);

    $file = '';

    if($this->upload->do_upload('file')){
        $file = $this->upload->data('file_name');
    }

    $cek = $this->db->get_where('pengumpulan', [
        'tugas_id' => $this->input->post('tugas_id'),
        'siswa_id' => $this->session->userdata('id')
    ])->row();

    if($cek){
        $this->db->update('pengumpulan', [
            'isi'=>$this->input->post('isi'),
            'file_path'=>$file ?: $cek->file_path,
            'status'=>'dikirim'
        ], ['id'=>$cek->id]);
    } else {
        $this->db->insert('pengumpulan', [
            'tugas_id'=>$this->input->post('tugas_id'),
            'siswa_id'=>$this->session->userdata('id'),
            'file_path'=>$file,
            'isi'=>$this->input->post('isi'),
            'status'=>'dikirim'
        ]);
    }

    redirect('siswa/tugas');
}
public function submit_surat_masuk() {

    // ambil data tugas
    $tugas = $this->db->get_where('tugas', [
        'id' => $this->input->post('tugas_id')
    ])->row();

    // tentukan folder
    if($tugas->jenis_id == 1){
        $folder = 'surat_masuk';
    } elseif($tugas->jenis_id == 2){
        $folder = 'surat_keluar';
    } elseif($tugas->jenis_id == 3){
        $folder = 'keuangan';
    } else {
        $folder = 'lainnya';
    }

    $upload_path = './uploads/'.$folder.'/';

    if(!is_dir($upload_path)){
        mkdir($upload_path, 0777, true);
    }

    $config['upload_path']   = $upload_path;
    $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload', $config);

    $file = '';

    if($this->upload->do_upload('file')){
        $upload_data = $this->upload->data();
        $file = $folder.'/'.$upload_data['file_name'];
    }

    // data form JSON
    $data_form = [
        'nomor_agenda'      => $this->input->post('nomor_agenda'),
        'kode_klasifikasi'  => $this->input->post('kode_klasifikasi'),
        'indeks_berkas'     => $this->input->post('indeks_berkas'),
        'asal_surat'        => $this->input->post('asal_surat'),
        'nomor_surat'       => $this->input->post('nomor_surat'),
        'tanggal_surat'     => $this->input->post('tanggal_surat'),
        'tanggal_diterima'  => $this->input->post('tanggal_diterima'),
        'isi_ringkasan'     => $this->input->post('isi_ringkasan'),
        'keterangan'        => $this->input->post('keterangan')
    ];

    // 🔥 CEK SUDAH ADA ATAU BELUM
    $cek = $this->db->get_where('pengumpulan', [
        'tugas_id' => $this->input->post('tugas_id'),
        'siswa_id' => $this->session->userdata('id')
    ])->row();

    if($cek){
        // 🔁 UPDATE (REVISI)
        $this->db->update('pengumpulan', [
            'file_path'  => $file ?: $cek->file_path,
            'data_json'  => json_encode($data_form),
            'status'     => 'dikirim',
            'updated_at' => date('Y-m-d H:i:s')
        ], ['id'=>$cek->id]);

    } else {
        // ➕ INSERT (PERTAMA)
        $this->db->insert('pengumpulan', [
            'tugas_id'   => $this->input->post('tugas_id'),
            'siswa_id'   => $this->session->userdata('id'),
            'file_path'  => $file,
            'data_json'  => json_encode($data_form),
            'status'     => 'dikirim',
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }

    redirect('siswa/tugas');
}
public function edit($id){

    $data['data'] = $this->db->get_where('pengumpulan',['id'=>$id])->row();

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_siswa');
    $this->load->view('templates/topbar');
    $this->load->view('siswa/edit', $data);
    $this->load->view('templates/footer');
}
public function update($id){

    $config['upload_path'] = './uploads/';
    $config['allowed_types'] = 'pdf|doc|docx|jpg|png';

    $this->load->library('upload', $config);

    $file = $this->input->post('file_lama');

    if($this->upload->do_upload('file')){
        $file = $this->upload->data('file_name');
    }

    $this->db->update('pengumpulan', [
        'isi'=>$this->input->post('isi'),
        'file_path'=>$file,
        'status'=>'dikirim'
    ], ['id'=>$id]);

    redirect('siswa/tugas');
}
public function detail($id){

    $data['pengumpulan'] = $this->db
        ->select('pengumpulan.*, tugas.judul')
        ->from('pengumpulan')
        ->join('tugas','tugas.id = pengumpulan.tugas_id')
        ->where('pengumpulan.id',$id)
        ->get()
        ->row();

    if(!$data['pengumpulan']){
        show_404();
    }

    $this->load->view('templates/header');
    $this->load->view('templates/sidebar_siswa');
    $this->load->view('templates/topbar');
    $this->load->view('siswa/detail', $data);
    $this->load->view('templates/footer');
}
public function submit_surat_keluar() {

    $tugas_id = $this->input->post('tugas_id');

    // folder
    $folder = 'surat_keluar';
    $upload_path = './uploads/'.$folder.'/';

    if(!is_dir($upload_path)){
        mkdir($upload_path, 0777, true);
    }

    $config['upload_path']   = $upload_path;
    $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload', $config);

    $file = '';

    if($this->upload->do_upload('file')){
        $upload_data = $this->upload->data();
        $file = $folder.'/'.$upload_data['file_name'];
    }

    // JSON DATA
    $data_form = [
        'nomor_surat'       => $this->input->post('nomor_surat'),
        'tujuan_surat'      => $this->input->post('tujuan_surat'),
        'perihal'           => $this->input->post('perihal'),
        'isi_surat'         => $this->input->post('isi_surat'),
        'kode_klasifikasi'  => $this->input->post('kode_klasifikasi'),
        'tanggal_surat'     => $this->input->post('tanggal_surat'),
        'keterangan'        => $this->input->post('keterangan')
    ];

    // cek existing
    $cek = $this->db->get_where('pengumpulan', [
        'tugas_id'=>$tugas_id,
        'siswa_id'=>$this->session->userdata('id')
    ])->row();

    if($cek){
        // UPDATE
        $this->db->update('pengumpulan', [
            'file_path'  => $file ?: $cek->file_path,
            'data_json'  => json_encode($data_form),
            'status'     => 'dikirim',
            'updated_at' => date('Y-m-d H:i:s')
        ], ['id'=>$cek->id]);
    } else {
        // INSERT
        $this->db->insert('pengumpulan', [
            'tugas_id'=>$tugas_id,
            'siswa_id'=>$this->session->userdata('id'),
            'file_path'=>$file,
            'data_json'=>json_encode($data_form),
            'status'=>'dikirim',
            'created_at'=>date('Y-m-d H:i:s')
        ]);
    }

    redirect('siswa/tugas');
}
public function submit_notulen(){

    $data = $this->input->post();

    $this->db->insert('pengumpulan', [
        'tugas_id'   => $data['tugas_id'],
        'siswa_id'   => $this->session->userdata('id'),
        'data_json'  => json_encode($data),
        'status'     => 'dikirim'
    ]);

    redirect('siswa/tugas');
}
public function submit_keuangan(){

    $tugas_id = $this->input->post('tugas_id');

    $folder = 'keuangan';
    $upload_path = './uploads/'.$folder.'/';

    if(!is_dir($upload_path)){
        mkdir($upload_path, 0777, true);
    }

    $config['upload_path']   = $upload_path;
    $config['allowed_types'] = 'xls|xlsx|pdf';
    $config['max_size']      = 2048; // 2MB
    $config['encrypt_name']  = TRUE;

    $this->load->library('upload', $config);

    // 🔥 WAJIB: kalau gagal upload, hentikan
    if(!$this->upload->do_upload('file')){
        
        echo "<h3>Upload Gagal</h3>";
        echo $this->upload->display_errors();
        die;
    }

    // kalau berhasil
    $upload_data = $this->upload->data();
    $file = $folder.'/'.$upload_data['file_name'];

    // simpan ke DB
    $this->db->insert('pengumpulan', [
        'tugas_id'   => $tugas_id,
        'siswa_id'   => $this->session->userdata('id'),
        'file_path'  => $file,
        'data_json'  => json_encode([
            'keterangan' => $this->input->post('keterangan')
        ]),
        'status'     => 'dikirim',
        'created_at' => date('Y-m-d H:i:s')
    ]);

    redirect('siswa/tugas');
}
}