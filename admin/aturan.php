<?php
require 'init.php';
wajib_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (isset($_POST['hapus'])) {
        q('DELETE FROM aturan WHERE id = ?', [$id]);
        catat('Hapus aturan');
        pesan('Aturan dihapus.');
        pindah('aturan.php');
    }
    $kode = strtoupper(input('kode'));
    $penyakit = (int)($_POST['penyakit_id'] ?? 0);
    $gejala = array_unique(array_map('intval', (array)($_POST['gejala'] ?? [])));
    $status = input('status') === 'Nonaktif' ? 'Nonaktif' : 'Aktif';
    if ($kode === '' || !$penyakit || !$gejala) {
        pesan('Isi kode, minimal satu gejala, dan penyakit.', 'gagal');
    } elseif (q('SELECT COUNT(*) FROM aturan WHERE kode = ? AND id <> ?', [$kode, $id])->fetchColumn()) {
        pesan('Kode sudah dipakai.', 'gagal');
    } else {
        $db->beginTransaction();
        if ($id) {
            q('UPDATE aturan SET kode = ?, penyakit_id = ?, status = ? WHERE id = ?', [$kode, $penyakit, $status, $id]);
            q('DELETE FROM aturan_detail WHERE aturan_id = ?', [$id]);
        } else {
            q('INSERT INTO aturan (kode, penyakit_id, status) VALUES (?, ?, ?)', [$kode, $penyakit, $status]);
            $id = $db->lastInsertId();
        }
        foreach ($gejala as $g) q('INSERT INTO aturan_detail (aturan_id, gejala_id) VALUES (?, ?)', [$id, $g]);
        $db->commit();
        catat('Update aturan');
        pesan('Aturan disimpan.');
    }
    pindah('aturan.php');
}

$edit = q('SELECT * FROM aturan WHERE id = ?', [(int)($_GET['edit'] ?? 0)])->fetch();
$dipilih = $edit ? q('SELECT gejala_id FROM aturan_detail WHERE aturan_id = ?', [$edit['id']])->fetchAll(PDO::FETCH_COLUMN) : [];
$premis = [];
foreach (q('SELECT d.aturan_id, g.nama FROM aturan_detail d JOIN gejala g ON g.id = d.gejala_id ORDER BY g.kode') as $r) $premis[$r['aturan_id']][] = $r['nama'];
kepala('Basis Aturan', 'aturan', true);
?>
<div class="kartu">
    <h1>Basis Aturan</h1><p class="redup">Aturan Forward Chaining untuk diagnosis penyakit</p>
    <div class="alat"><input type="search" placeholder="Cari basis aturan..." data-cari="tbody tr"><a class="btn" href="aturan.php#form">Tambah Aturan</a></div>
    <table>
        <thead><tr><th>Kode</th><th>Premis Gejala</th><th>Penyakit</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach (q('SELECT a.*, p.nama FROM aturan a JOIN penyakit p ON p.id = a.penyakit_id ORDER BY a.kode') as $r): ?>
            <tr><td><?= e($r['kode']) ?></td><td><?= e(implode(', ', $premis[$r['id']] ?? [])) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['status']) ?></td>
                <td style="white-space:nowrap"><a href="?edit=<?= $r['id'] ?>#form">Lihat / Ubah</a>
                    <form method="post" onsubmit="return confirm('Hapus aturan ini?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="link" name="hapus">Hapus</button></form></td></tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<form method="post" class="kartu" id="form">
    <h3>Tambah / Edit Aturan</h3>
    <?= csrf() ?><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
    <div class="form-grid">
        <label>Kode Aturan<input type="text" name="kode" maxlength="10" required value="<?= e($edit['kode'] ?? kode_baru('aturan', 'A')) ?>"></label>
        <label>Pilih Penyakit<select name="penyakit_id" required><option value="">-- pilih --</option>
            <?php foreach (q('SELECT id, nama FROM penyakit ORDER BY nama') as $p): ?>
            <option value="<?= $p['id'] ?>" <?= ($edit['penyakit_id'] ?? 0) == $p['id'] ? 'selected' : '' ?>><?= e($p['nama']) ?></option>
            <?php endforeach ?></select></label>
        <label>Status<select name="status"><option>Aktif</option><option <?= ($edit['status'] ?? '') === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option></select></label>
    </div>
    <label>Pilih Gejala</label>
    <div class="cek">
    <?php foreach (q('SELECT id, kode, nama FROM gejala ORDER BY kode') as $g): ?>
        <label><input type="checkbox" name="gejala[]" value="<?= $g['id'] ?>" <?= in_array($g['id'], $dipilih) ? 'checked' : '' ?>> <?= e($g['kode'] . ' ' . $g['nama']) ?></label>
    <?php endforeach ?>
    </div>
    <div class="aksi kanan"><button class="btn">Simpan</button></div>
</form>
<?php kaki();
