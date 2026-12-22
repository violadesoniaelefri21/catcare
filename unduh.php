<?php
// Membuat file PDF sederhana tanpa library tambahan
require 'inc/fungsi.php';
require 'inc/layout.php';
$d = ambil_diagnosa($_GET['id'] ?? 0);
if (!$d) pindah('riwayat.php');

$teks = ['HASIL DIAGNOSIS AWAL - SPDPK', '',
    'Tanggal: ' . tgl($d['tanggal']), 'Pemilik: ' . $d['pemilik'],
    'Kucing: ' . $d['nama_kucing'] . ' (' . $d['umur'] . ', ' . $d['jenis_kelamin'] . ')', '',
    'Hasil: ' . $d['hasil'], $d['deskripsi'], '',
    'Gejala dipilih: ' . $d['gejala_dipilih'], 'Gejala cocok: ' . $d['gejala_cocok'],
    'Aturan terpenuhi: ' . $d['aturan'], 'Penanganan awal: ' . $d['penanganan'],
    'Kemungkinan lain: ' . ($d['kemungkinan_lain'] ?: '-'), '',
    'Hasil ini hanya diagnosis awal. Periksakan kucing ke dokter hewan.'];

$isi = "BT /F1 12 Tf 16 TL 50 790 Td\n";
foreach ($teks as $t) {
    $t = function_exists('iconv') ? iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $t) : $t;
    foreach (explode("\n", wordwrap($t, 80, "\n", true)) as $baris)
        $isi .= '(' . str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $baris) . ") Tj T*\n";
}
$isi .= 'ET';

$obj = ['<< /Type /Catalog /Pages 2 0 R >>',
    '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
    '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>',
    '<< /Length ' . strlen($isi) . " >>\nstream\n$isi\nendstream",
    '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>'];
$pdf = "%PDF-1.4\n";
$posisi = [];
foreach ($obj as $i => $o) { $posisi[] = strlen($pdf); $pdf .= ($i + 1) . " 0 obj\n$o\nendobj\n"; }
$xref = strlen($pdf);
$pdf .= "xref\n0 6\n0000000000 65535 f \n";
foreach ($posisi as $p) $pdf .= sprintf("%010d 00000 n \n", $p);
$pdf .= "trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="hasil-diagnosis-' . $d['id'] . '.pdf"');
echo $pdf;
