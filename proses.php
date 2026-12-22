<?php
require 'inc/fungsi.php';
require 'inc/layout.php';
if (empty($_SESSION['siap'])) pindah('diagnosa.php');
unset($_SESSION['siap']);
$isi = $_SESSION['isian'];
$fakta = $isi['gejala'];

$nama_gejala = [];
foreach (q('SELECT id, nama FROM gejala') as $g) $nama_gejala[$g['id']] = $g['nama'];
function gabung_nama($ids, $nama) { return implode(', ', array_map(function ($i) use ($nama) { return $nama[$i]; }, $ids)); }

$hasil = forward_chaining($fakta);
$data = ['hasil' => 'Belum Dapat Ditentukan', 'deskripsi' => '', 'penanganan' => '', 'cocok' => '', 'aturan' => '', 'lain' => '', 'status' => 'Gagal'];
if ($hasil) {
    $utama = $hasil[0];
    $p = q('SELECT * FROM penyakit WHERE id = ?', [$utama['penyakit_id']])->fetch();
    $lain = [];
    foreach ($hasil as $a) {
        if ($a['penyakit_id'] != $utama['penyakit_id'])
            $lain[$a['penyakit_id']] = q('SELECT nama FROM penyakit WHERE id = ?', [$a['penyakit_id']])->fetchColumn();
    }
    $data = ['hasil' => $p['nama'], 'deskripsi' => $p['deskripsi'], 'penanganan' => $p['penanganan'],
             'cocok' => gabung_nama($utama['premis'], $nama_gejala), 'aturan' => $utama['kode'],
             'lain' => implode(', ', $lain), 'status' => 'Selesai'];
}
q('INSERT INTO diagnosa (token, tanggal, pemilik, nama_kucing, umur, jenis_kelamin, gejala_dipilih, gejala_cocok, hasil, deskripsi, penanganan, aturan, kemungkinan_lain, status)
   VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)', [
    $_COOKIE['catcare_user'], date('Y-m-d H:i:s'), $isi['pemilik'], $isi['nama_kucing'], $isi['umur'], $isi['jenis_kelamin'],
    gabung_nama($fakta, $nama_gejala), $data['cocok'], $data['hasil'], $data['deskripsi'], $data['penanganan'], $data['aturan'], $data['lain'], $data['status']]);
$id = $db->lastInsertId();
catat('Diagnosis baru');

kepala('Diagnosis Kucing', 'diagnosa');
?>
<h1>Proses Forward Chaining</h1>
<div class="kartu tengah">
    <div class="putar"></div>
    <h2>Sistem Sedang Menganalisis...</h2>
    <p class="redup">Mencocokkan fakta gejala dengan aturan dalam basis pengetahuan.</p>
    <div class="langkah"><div class="on"><i>⌕</i>Gejala</div><div class="on"><i>▤</i>Aturan</div><div class="on"><i>♧</i>Kesimpulan</div></div>
</div>
<script>setTimeout(function () { location.replace('hasil.php?id=<?= (int)$id ?>'); }, 2500);</script>
<?php kaki();
