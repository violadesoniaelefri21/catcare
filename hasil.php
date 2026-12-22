<?php
require 'inc/fungsi.php';
require 'inc/layout.php';
$d = ambil_diagnosa($_GET['id'] ?? 0);
if (!$d) pindah('riwayat.php');
kepala('Diagnosis Kucing', 'diagnosa');

if ($d['status'] === 'Gagal'): ?>
<h1>♧ Proses Diagnosis</h1>
<div class="gagal-box">
    <img src="assets/gagal.png" alt="Kucing bingung" style="display:block;width:100%;max-width:620px;height:auto;margin:0 auto">
    <div class="alert gagal"><h2>Diagnosis Belum Dapat Ditentukan</h2>
        <p>Gejala yang dipilih belum cocok dengan aturan yang tersedia dalam basis pengetahuan.</p>
        <p>Jika kucing tampak sakit, tetap periksakan ke dokter hewan.</p></div>
    <div class="aksi" style="justify-content:center">
        <a class="btn" href="diagnosa.php">⟳ Periksa Kembali Gejala</a>
        <a class="btn garis" href="diagnosa.php?baru=1">↺ Ulangi Diagnosis</a>
        <a class="btn garis" href="index.php">⌂ Kembali ke Beranda</a>
    </div>
</div>
<?php else: ?>
<h1>Hasil Diagnosis</h1>
<div class="alert sukses"><b>✓ Hasil Diagnosis Awal</b></div>
<?php kartu_hasil($d); ?>
<div class="aksi">
    <button class="btn garis" onclick="window.print()">Cetak Hasil</button>
    <a class="btn garis" href="unduh.php?id=<?= $d['id'] ?>">Unduh PDF</a>
    <a class="btn garis" href="diagnosa.php?baru=1">Diagnosis Ulang</a>
    <a class="btn" href="index.php" style="margin-left:auto">Kembali ke Beranda</a>
</div>
<?php endif;
kaki();
