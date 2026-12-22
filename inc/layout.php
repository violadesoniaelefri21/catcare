<?php
function logo() {
    return '<svg class="paw" viewBox="0 0 70 70"><circle cx="9" cy="22" r="6"/><circle cx="28" cy="13" r="6"/><circle cx="47" cy="19" r="6"/><circle cx="59" cy="34" r="6"/><circle cx="26" cy="36" r="9"/><ellipse cx="33" cy="51" rx="20" ry="17"/></svg>';
}

function kepala($judul, $aktif, $admin = false) {
    $root = $admin ? '../' : '';
    $menu = $admin
        ? ['index' => '⌂ Dashboard', 'penyakit' => '▣ Data Penyakit', 'gejala' => '✚ Data Gejala', 'aturan' => '◉ Basis Aturan',
           'riwayat' => '◈ Riwayat Diagnosis', 'pengaturan' => '⚙ Pengaturan', 'logout' => '↪ Logout']
        : ['index' => '⌂ Beranda', 'informasi' => '▣ Informasi Penyakit', 'diagnosa' => '✚ Diagnosis Kucing',
           'riwayat' => '◉ Riwayat Diagnosis', 'tentang' => '◈ Tentang Sistem'];
    ?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - SPDPK</title>
<link rel="stylesheet" href="<?= $root ?>assets/style.css">
</head>
<body>
<aside class="sidebar">
    <div class="brand"><?= logo() ?><h2>SPDPK</h2><small>CatCare Expert System</small></div>
    <nav>
    <?php foreach ($menu as $file => $label): ?>
        <a href="<?= $file ?>.php" class="<?= $file === $aktif ? 'aktif' : '' ?>"><?= $label ?></a>
    <?php endforeach ?>
    </nav>
    <?php if (!$admin): ?>
    <div class="profil"><span>🐱</span><div><b>Pengguna</b><br>User</div></div>
    <a class="keluar" href="admin/login.php">⏻ Logout</a>
    <?php endif ?>
</aside>
<main>
    <header class="topbar">
        <button type="button" onclick="document.body.classList.toggle('tutup')">≡</button>
        <span><?= $admin ? 'Dashboard' : 'Beranda › ' . e($judul) ?></span>
        <b>● <?= $admin ? e($_SESSION['admin']['username']) : 'User' ?></b>
    </header>
    <?= pesan() ?>
<?php }

function kaki() { ?>
</main>
<script>
// Kotak pencarian: menyaring baris tabel / kartu
document.querySelectorAll('[data-cari]').forEach(function (kotak) {
    var kategori = document.querySelector('[data-kategori-pilih]');
    function saring() {
        document.querySelectorAll(kotak.dataset.cari).forEach(function (el) {
            var cocok = el.textContent.toLowerCase().indexOf(kotak.value.toLowerCase()) > -1;
            if (kategori && kategori.value) cocok = cocok && el.dataset.kategori === kategori.value;
            el.style.display = cocok ? '' : 'none';
        });
    }
    kotak.addEventListener('input', saring);
    if (kategori) kategori.addEventListener('change', saring);
});
</script>
</body>
</html>
<?php }

// Tampilan detail satu hasil diagnosis (dipakai pengguna dan admin)
function kartu_hasil($d, $root = '') {
    $gambar = $root . 'assets/maskot.png';
    if ($d['status'] === 'Selesai') {
        // Gambar sesuai penyakit (termasuk foto yang diupload admin)
        $p = q('SELECT id, nama FROM penyakit WHERE nama = ?', [$d['hasil']])->fetch();
        $gambar = gambar_penyakit($p ?: ['id' => 0, 'nama' => $d['hasil']], $root);
    } ?>
<div class="kartu hasil">
    <img src="<?= e($gambar) ?>" alt="<?= e($d['hasil']) ?>">
    <div>
        <p class="redup"><?= tgl($d['tanggal']) ?> · Pemilik: <?= e($d['pemilik']) ?> · Kucing: <?= e($d['nama_kucing']) ?> (<?= e($d['umur']) ?>, <?= e($d['jenis_kelamin']) ?>)</p>
        <h2><?= e($d['hasil']) ?></h2>
        <p class="redup"><?= e($d['deskripsi']) ?></p>
        <h4>Gejala yang Dipilih:</h4><p class="redup"><?= e($d['gejala_dipilih']) ?></p>
        <?php if ($d['aturan']): ?>
        <h4>Gejala yang Cocok:</h4>
        <ul><?php foreach (explode(', ', $d['gejala_cocok']) as $g): ?><li><?= e($g) ?></li><?php endforeach ?></ul>
        <h4>Aturan yang Terpenuhi: <?= e($d['aturan']) ?></h4>
        <h4>Penanganan Awal:</h4><p class="redup"><?= e($d['penanganan']) ?></p>
        <?php if ($d['kemungkinan_lain']): ?><h4>Kemungkinan Lain:</h4><p class="redup"><?= e($d['kemungkinan_lain']) ?></p><?php endif ?>
        <?php endif ?>
        <p class="catatan">Hasil ini hanya diagnosis awal. Segera bawa kucing ke dokter hewan, terutama bila kondisinya memburuk.</p>
    </div>
</div>
<?php }

function ambil_diagnosa($id, $hanya_milik = true) {
    $sql = 'SELECT * FROM diagnosa WHERE id = ?';
    $p = [(int)$id];
    if ($hanya_milik) { $sql .= ' AND token = ?'; $p[] = $_COOKIE['catcare_user']; }
    return q($sql, $p)->fetch();
}
