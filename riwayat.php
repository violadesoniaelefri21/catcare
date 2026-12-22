<?php
require 'inc/fungsi.php';
require 'inc/layout.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    // Pengguna hanya bisa menghapus riwayat miliknya sendiri
    q('DELETE FROM diagnosa WHERE id = ? AND token = ?', [(int)input('id'), $_COOKIE['catcare_user']]);
    pesan('Riwayat dihapus.');
    pindah('riwayat.php');
}
kepala('Riwayat Diagnosis', 'riwayat');
$data = q('SELECT * FROM diagnosa WHERE token = ? ORDER BY id DESC', [$_COOKIE['catcare_user']])->fetchAll();
?>
<h1>Riwayat Diagnosis</h1>
<div class="kartu">
    <div class="alat"><input type="search" placeholder="Cari nama kucing atau hasil diagnosis..." data-cari="tbody tr"></div>
    <table>
        <thead><tr><th>Tanggal</th><th>Nama Kucing</th><th>Hasil</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php foreach ($data as $d): ?>
            <tr><td><?= tgl($d['tanggal']) ?></td><td><?= e($d['nama_kucing']) ?></td><td><?= e($d['hasil']) ?></td>
                <td><?= e($d['status']) ?></td><td style="white-space:nowrap"><a href="hasil.php?id=<?= $d['id'] ?>">Detail</a>
                    <form method="post" onsubmit="return confirm('Hapus riwayat diagnosis ini?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $d['id'] ?>"><button class="link">Hapus</button></form></td></tr>
        <?php endforeach ?>
        <?php if (!$data): ?><tr><td colspan="5">Belum ada riwayat diagnosis.</td></tr><?php endif ?>
        </tbody>
    </table>
</div>
<?php kaki();
