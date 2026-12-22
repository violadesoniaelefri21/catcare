<?php
require 'inc/fungsi.php';
require 'inc/layout.php';
$gejala = q('SELECT * FROM gejala ORDER BY kategori, kode')->fetchAll();
$kolom = ['pemilik' => 'Nama Pemilik', 'nama_kucing' => 'Nama Kucing', 'umur' => 'Umur Kucing'];
$isi = $_SESSION['isian'] ?? [];
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    foreach ($kolom as $k => $label) $isi[$k] = substr(input($k), 0, 100);
    $isi['jenis_kelamin'] = input('jenis_kelamin') === 'Betina' ? 'Betina' : 'Jantan';
    $pilih = array_map('intval', (array)($_POST['gejala'] ?? []));
    $isi['gejala'] = array_values(array_intersect($pilih, array_map('intval', array_column($gejala, 'id'))));
    $_SESSION['isian'] = $isi;

    if (in_array('', [$isi['pemilik'], $isi['nama_kucing'], $isi['umur']], true)) $error = 'Lengkapi identitas kucing.';
    elseif (!$isi['gejala']) $error = 'Pilih minimal satu gejala.';
    else { $_SESSION['siap'] = true; pindah('proses.php'); }
}
if (isset($_GET['baru'])) { unset($_SESSION['isian']); $isi = []; }

kepala('Diagnosis Kucing', 'diagnosa');
?>
<h1>Identitas dan Pemilihan Gejala</h1>
<div class="langkah"><div class="on"><i>1</i>Identitas</div><div class="on"><i>2</i>Gejala</div><div><i>3</i>Hasil</div></div>
<?php if ($error): ?><div class="alert gagal"><?= e($error) ?></div><?php endif ?>
<form method="post">
    <?= csrf() ?>
    <div class="kartu">
        <h2>Identitas Kucing</h2>
        <p class="redup">Lengkapi informasi sebelum memilih gejala</p>
        <div class="form-grid">
        <?php foreach ($kolom as $k => $label): ?>
            <label><?= $label ?> *<input type="text" name="<?= $k ?>" value="<?= e($isi[$k] ?? '') ?>" maxlength="100" required></label>
        <?php endforeach ?>
            <label>Jenis Kelamin *<select name="jenis_kelamin">
                <?php foreach (['Jantan', 'Betina'] as $j): ?><option <?= ($isi['jenis_kelamin'] ?? '') === $j ? 'selected' : '' ?>><?= $j ?></option><?php endforeach ?>
            </select></label>
        </div>
        <h3>Pilih Gejala yang Dialami</h3>
        <div class="cek">
        <?php foreach ($gejala as $g): ?>
            <label title="<?= e($g['deskripsi']) ?>"><input type="checkbox" name="gejala[]" value="<?= $g['id'] ?>" <?= in_array((int)$g['id'], $isi['gejala'] ?? [], true) ? 'checked' : '' ?>> <?= e($g['nama']) ?></label>
        <?php endforeach ?>
        </div>
    </div>
    <div class="aksi kanan"><button class="btn">Lanjutkan →</button></div>
</form>
<?php kaki();
