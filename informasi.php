<?php
require 'inc/fungsi.php';
require 'inc/layout.php';
kepala('Informasi Penyakit', 'informasi');
$detail = isset($_GET['id']) ? q('SELECT * FROM penyakit WHERE id = ?', [(int)$_GET['id']])->fetch() : null;
if ($detail):
    $gejala = q('SELECT DISTINCT g.nama FROM gejala g JOIN aturan_detail d ON d.gejala_id = g.id
                 JOIN aturan a ON a.id = d.aturan_id WHERE a.penyakit_id = ? ORDER BY g.nama', [$detail['id']])->fetchAll(PDO::FETCH_COLUMN);
?>
<div class="kartu hasil">
    <img src="<?= e(gambar_penyakit($detail)) ?>" alt="<?= e($detail['nama']) ?>">
    <div>
        <h2><?= e($detail['nama']) ?></h2>
        <p class="redup"><?= e($detail['deskripsi']) ?></p>
        <h4>Kategori</h4><p class="redup"><?= e($detail['kategori']) ?></p>
        <h4>Gejala Umum</h4>
        <ul><?php foreach ($gejala as $g): ?><li><?= e($g) ?></li><?php endforeach ?></ul>
        <h4>Penanganan Awal</h4><p class="redup"><?= e($detail['penanganan']) ?></p>
    </div>
</div>
<div class="aksi"><a class="btn garis" href="informasi.php">← Kembali</a></div>
<?php else:
    $data = q('SELECT * FROM penyakit ORDER BY kode')->fetchAll();
    $kategori = array_unique(array_column($data, 'kategori'));
?>
<h1>Informasi Penyakit</h1>
<p class="redup">Kenali berbagai penyakit pada kucing</p>
<div class="alat">
    <input type="search" placeholder="Cari penyakit..." data-cari=".grid .kartu">
    <select data-kategori-pilih><option value="">Semua Kategori</option>
        <?php foreach ($kategori as $k): ?><option><?= e($k) ?></option><?php endforeach ?>
    </select>
</div>
<div class="grid">
<?php foreach ($data as $p): ?>
    <div class="kartu" data-kategori="<?= e($p['kategori']) ?>">
        <img class="gambar" src="<?= e(gambar_penyakit($p)) ?>" alt="<?= e($p['nama']) ?>">
        <h3><?= e($p['nama']) ?></h3>
        <p class="redup"><?= e($p['deskripsi']) ?></p>
        <div class="aksi"><a class="btn" href="informasi.php?id=<?= $p['id'] ?>">Lihat Detail</a></div>
    </div>
<?php endforeach ?>
</div>
<?php endif;
kaki();
