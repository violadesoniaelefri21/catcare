<?php
// Dipakai bersama oleh Data Penyakit dan Data Gejala (tambah, lihat, ubah, hapus)
require 'init.php';
wajib_login();
if (empty($T)) pindah('index.php');
$tabel = $T['tabel'];
$halaman = "$tabel.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['hapus'])) {
        // Gejala yang dipakai aturan tidak boleh dihapus, agar aturan tidak berubah diam-diam
        if ($tabel === 'gejala' && q('SELECT COUNT(*) FROM aturan_detail WHERE gejala_id = ?', [$id])->fetchColumn()) {
            pesan('Gejala masih dipakai pada Basis Aturan. Ubah aturannya terlebih dahulu.', 'gagal');
        } else {
            q("DELETE FROM $tabel WHERE id = ?", [$id]);
            if ($tabel === 'penyakit') hapus_gambar($id);
            catat('Hapus data ' . $tabel);
            pesan('Data dihapus.');
        }
        pindah($halaman);
    }
    $nilai = [strtoupper(input('kode'))];
    foreach ($T['kolom'] as $k => $label) $nilai[] = input($k);
    $nama_kolom = array_merge(['kode'], array_keys($T['kolom']));
    if (in_array('', $nilai, true)) {
        pesan('Semua kolom wajib diisi.', 'gagal');
    } elseif (q("SELECT COUNT(*) FROM $tabel WHERE kode = ? AND id <> ?", [$nilai[0], $id])->fetchColumn()) {
        pesan('Kode sudah dipakai.', 'gagal');
    } else {
        if ($id) {
            $set = implode(' = ?, ', $nama_kolom) . ' = ?';
            q("UPDATE $tabel SET $set WHERE id = ?", array_merge($nilai, [$id]));
        } else {
            $tanya = implode(',', array_fill(0, count($nilai), '?'));
            q("INSERT INTO $tabel (" . implode(',', $nama_kolom) . ") VALUES ($tanya)", $nilai);
        }
        $pesan_gambar = '';
        $f = $_FILES['gambar'] ?? null;
        if ($tabel === 'penyakit' && $f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
            $id_gambar = $id ?: (int)$db->lastInsertId();
            $info = $f['error'] === UPLOAD_ERR_OK ? getimagesize($f['tmp_name']) : false;
            $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? '';
            if (!$ext || $f['size'] > 2 * 1024 * 1024) {
                $pesan_gambar = 'Gambar harus JPG, PNG, atau WEBP dan maksimal 2 MB.';
            } else {
                $folder = __DIR__ . '/../assets/upload';
                if (!is_dir($folder)) mkdir($folder, 0755, true);
                hapus_gambar($id_gambar);
                if (!move_uploaded_file($f['tmp_name'], "$folder/penyakit-$id_gambar.$ext")) $pesan_gambar = 'Gambar gagal disimpan.';
            }
        }
        catat(($id ? 'Update data ' : 'Tambah data ') . $tabel);
        if ($pesan_gambar) pesan('Data disimpan, tetapi gambar tidak. ' . $pesan_gambar, 'gagal');
        else pesan('Data disimpan.');
    }
    pindah($halaman);
}

$lihat = isset($_GET['lihat']);
$edit = q("SELECT * FROM $tabel WHERE id = ?", [(int)($_GET['edit'] ?? $_GET['lihat'] ?? 0)])->fetch();
kepala('Data ' . $T['judul'], $tabel, true);
?>
<div class="kartu">
    <h1>Data <?= $T['judul'] ?></h1><p class="redup"><?= $T['sub'] ?></p>
    <div class="alat"><input type="search" placeholder="Cari data..." data-cari="tbody tr"><a class="btn" href="<?= $halaman ?>#form">Tambah <?= $T['judul'] ?></a></div>
    <table>
        <thead><tr><th>Kode</th><th><?= $T['kolom']['nama'] ?></th><th>Deskripsi</th><th>Kategori</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach (q("SELECT * FROM $tabel ORDER BY kode") as $r): ?>
            <tr><td><?= e($r['kode']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['deskripsi']) ?></td><td><?= e($r['kategori']) ?></td>
                <td style="white-space:nowrap"><a href="?lihat=<?= $r['id'] ?>#form">Lihat</a> · <a href="?edit=<?= $r['id'] ?>#form">Ubah</a>
                    <form method="post" onsubmit="return confirm('Hapus data ini?<?= $tabel === 'penyakit' ? ' Aturan untuk penyakit ini ikut terhapus.' : '' ?>')">
                        <?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="link" name="hapus">Hapus</button></form></td></tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<form method="post" class="kartu" id="form" enctype="multipart/form-data">
    <h3><?= $lihat ? 'Detail' : 'Tambah / Edit' ?> <?= $T['judul'] ?></h3>
    <?= csrf() ?><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
    <fieldset <?= $lihat ? 'disabled' : '' ?> style="border:0">
        <div class="form-grid">
            <label>Kode <?= $T['judul'] ?> *<input type="text" name="kode" maxlength="10" required value="<?= e($edit['kode'] ?? kode_baru($tabel, $T['huruf'])) ?>"></label>
            <?php foreach ($T['kolom'] as $k => $label): ?>
            <label><?= $label ?> *<?php if ($k === 'penanganan'): ?><textarea name="<?= $k ?>" rows="3" required><?= e($edit[$k] ?? '') ?></textarea>
                <?php else: ?><input type="text" name="<?= $k ?>" maxlength="<?= $k === 'deskripsi' ? 255 : 100 ?>" required value="<?= e($edit[$k] ?? '') ?>"><?php endif ?></label>
            <?php endforeach ?>
            <?php if ($tabel === 'penyakit'): ?>
            <label>Gambar (JPG/PNG/WEBP, maks 2 MB)<input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                <?php if ($edit): ?><img src="<?= e(gambar_penyakit($edit, '../')) ?>" alt="" style="width:120px;display:block;margin-top:10px"><?php endif ?></label>
            <?php endif ?>
        </div>
        <div class="aksi kanan"><button class="btn">Simpan</button></div>
    </fieldset>
</form>
<?php kaki();
