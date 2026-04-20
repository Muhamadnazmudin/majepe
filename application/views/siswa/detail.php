<div class="container-fluid">

<!-- 🔙 Tombol Kembali -->
<a href="<?= base_url('siswa/tugas') ?>" class="btn btn-secondary mb-3">
    ← Kembali ke Tugas
</a>

<h2>Detail Tugas</h2>

<div class="card shadow">
<div class="card-body">

    <h5><?= $pengumpulan->judul ?></h5>

    <!-- 🔥 DESKRIPSI -->
    <p class="text-muted">
        <?= $pengumpulan->deskripsi ?? '-' ?>
    </p>

    <p>Status:
        <?php if($pengumpulan->status == 'dikirim'): ?>
            <span class="badge badge-warning">Menunggu</span>
        <?php elseif($pengumpulan->status == 'direvisi'): ?>
            <span class="badge badge-danger">Revisi</span>
        <?php elseif($pengumpulan->status == 'disetujui'): ?>
            <span class="badge badge-success">Disetujui</span>
        <?php elseif($pengumpulan->status == 'ditolak'): ?>
            <span class="badge badge-dark">Ditolak</span>
        <?php endif; ?>
    </p>

    <hr>

    <h6>Data Jawaban</h6>

<?php 
    $json = json_decode($pengumpulan->data_json, true);
?>

<?php if($json): ?>

    <?php if(isset($json['uraian']) && is_array($json['uraian'])): ?>

        <!-- 🔥 KHUSUS KEUANGAN LAMA -->
        <table class="table table-bordered">
            <tr>
                <th>Tanggal</th>
                <th>Uraian</th>
                <th>Debit</th>
                <th>Kredit</th>
            </tr>

            <?php for($i=0; $i<count($json['uraian']); $i++): ?>
            <tr>
                <td><?= $json['tanggal'][$i] ?? '-' ?></td>
                <td><?= $json['uraian'][$i] ?? '-' ?></td>
                <td><?= $json['debit'][$i] ?? '-' ?></td>
                <td><?= $json['kredit'][$i] ?? '-' ?></td>
            </tr>
            <?php endfor; ?>

        </table>

    <?php else: ?>

        <!-- 🔥 NORMAL (SURAT / NOTULEN) -->
        <table class="table table-bordered">
            <?php foreach($json as $key => $value): ?>
                <tr>
                    <th><?= ucwords(str_replace('_',' ',$key)) ?></th>
                    <td><?= is_array($value) ? '-' : ($value ?: '-') ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

    <?php endif; ?>

<?php else: ?>

    <p><b>Isi Jawaban:</b></p>
    <p><?= $pengumpulan->isi ?: '-' ?></p>

<?php endif; ?>

    <hr>

    <h6>File Lampiran</h6>

<?php if($pengumpulan->file_path): ?>

    <a href="<?= base_url('uploads/'.$pengumpulan->file_path) ?>" 
       target="_blank" class="btn btn-info btn-sm">
        <i class="fas fa-eye"></i> Lihat File
    </a>

    <a href="<?= base_url('uploads/'.$pengumpulan->file_path) ?>" 
       download class="btn btn-success btn-sm">
        <i class="fas fa-download"></i> Download
    </a>

<?php else: ?>
    <p>Tidak ada file</p>
<?php endif; ?>

    <hr>

    <h6>Penilaian Guru</h6>

    <!-- <p><b>Nilai:</b> <?= $pengumpulan->nilai ?: '-' ?></p> -->
     <p><b>Nilai:</b> <?= 'Nilai tidak ditampilkan' ?></p>
    <p><b>Catatan:</b> <?= $pengumpulan->catatan ?: '-' ?></p>

</div>
</div>

</div>