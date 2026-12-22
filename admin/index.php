<?php
require 'init.php';
wajib_login();
kepala('Dashboard', 'index', true);
$total = ['penyakit' => 'Total Penyakit', 'gejala' => 'Total Gejala', 'aturan' => 'Total Aturan', 'diagnosa' => 'Total Diagnosis'];

// Jumlah diagnosis 6 bulan terakhir
$nama = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
$bulan = [];
for ($i = 5; $i >= 0; $i--) {
    $t = strtotime(date('Y-m-01') . " -$i month");
    $bulan[$nama[date('n', $t) - 1]] = (int)q('SELECT COUNT(*) FROM diagnosa WHERE tanggal >= ? AND tanggal < ?',
        [date('Y-m-01', $t), date('Y-m-01', strtotime('+1 month', $t))])->fetchColumn();
}
$maks = max(5, max($bulan));
$titik = [];
foreach (array_values($bulan) as $i => $n) $titik[] = [50 + $i * 105, 220 - round($n / $maks * 190), $n];
?>
<h1>Dashboard</h1>
<div class="grid">
<?php foreach ($total as $tabel => $label): ?>
    <div class="kartu statistik"><?= $label ?><b><?= (int)q("SELECT COUNT(*) FROM $tabel")->fetchColumn() ?></b></div>
<?php endforeach ?>
</div>
<div class="dua">
    <div class="kartu">
        <h3>Tren Diagnosis</h3><p class="redup">Jumlah diagnosis per bulan</p>
        <svg class="grafik" viewBox="0 0 620 250">
            <polyline fill="none" stroke="#0a78fa" stroke-width="3" points="<?php foreach ($titik as $t) echo "$t[0],$t[1] " ?>"/>
            <?php foreach (array_keys($bulan) as $i => $b): [$x, $y, $n] = $titik[$i]; ?>
            <circle cx="<?= $x ?>" cy="<?= $y ?>" r="5" fill="#0a78fa"/>
            <text x="<?= $x - 4 ?>" y="<?= $y - 10 ?>"><?= $n ?></text>
            <text x="<?= $x - 10 ?>" y="245"><?= $b ?></text>
            <?php endforeach ?>
        </svg>
    </div>
    <div class="kartu">
        <h3>Aktivitas Terbaru</h3>
        <?php foreach (q('SELECT * FROM aktivitas ORDER BY id DESC LIMIT 5') as $a): ?>
        <p style="margin-top:20px"><b><?= e($a['keterangan']) ?></b><br><span class="redup"><?= date('d/m/Y, H.i', strtotime($a['waktu'])) ?></span></p>
        <?php endforeach ?>
    </div>
</div>
<?php kaki();
