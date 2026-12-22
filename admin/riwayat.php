<?php
require 'init.php';
wajib_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    q('DELETE FROM diagnosa WHERE id = ?', [(int)input('id')]);
    catat('Hapus riwayat diagnosis');
    pesan('Riwayat dihapus.');
    pindah('riwayat.php');
}
kepala('Riwayat Diagnosis', 'riwayat', true);
$detail = isset($_GET['id']) ? ambil_diagnosa($_GET['id'], false) : null;
if ($detail):
    kartu_hasil($detail, '../'); ?>
    <div class="aksi"><a class="btn garis" href="riwayat.php">← Kembali</a><button class="btn" onclick="window.print()">Cetak</button></div>
<?php else: ?>
<div class="kartu">
    <h1>Riwayat Diagnosis</h1><p class="redup">Riwayat pemeriksaan pengguna</p>
    <div class="alat"><input type="search" placeholder="Cari riwayat diagnosis..." data-cari="tbody tr"></div>
    <table>
        <thead><tr><th>No</th><th>Tanggal</th><th>Pemilik</th><th>Kucing</th><th>Hasil</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        <?php $no = 1; foreach (q('SELECT * FROM diagnosa ORDER BY tanggal DESC, id DESC') as $d): ?>
            <tr><td><?= $no++ ?></td><td><?= tgl($d['tanggal']) ?></td><td><?= e($d['pemilik']) ?></td><td><?= e($d['nama_kucing']) ?></td>
                <td><?= e($d['hasil']) ?></td><td><?= e($d['status']) ?></td><td style="white-space:nowrap"><a href="?id=<?= $d['id'] ?>">Detail</a>
                    <form method="post" onsubmit="return confirm('Hapus riwayat diagnosis ini?')"><?= csrf() ?><input type="hidden" name="id" value="<?= $d['id'] ?>"><button class="link">Hapus</button></form></td></tr>
        <?php endforeach ?>
        </tbody>
    </table>
</div>
<?php endif;
kaki();
