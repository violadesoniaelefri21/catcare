<?php
date_default_timezone_set('Asia/Jakarta');
session_name('CATCARESESSID');
session_start();
require __DIR__ . '/../config/koneksi.php';

// Penanda browser pengguna, agar riwayat hanya menampilkan miliknya sendiri
if (empty($_COOKIE['catcare_user']) || !preg_match('/^[a-f0-9]{32}$/', $_COOKIE['catcare_user'])) {
    $_COOKIE['catcare_user'] = bin2hex(random_bytes(16));
    setcookie('catcare_user', $_COOKIE['catcare_user'], time() + 365 * 86400, '/', '', false, true);
}
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));

function e($teks) { return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8'); }

function q($sql, $param = []) {
    global $db;
    $st = $db->prepare($sql);
    $st->execute($param);
    return $st;
}

function csrf() { return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">'; }

function cek_csrf() {
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) die('Sesi formulir tidak valid. Muat ulang halaman.');
}

// Ambil isian teks dari formulir
function input($nama) { return is_string($_POST[$nama] ?? null) ? trim($_POST[$nama]) : ''; }

function pindah($url) { header("Location: $url"); exit; }

function pesan($teks = null, $jenis = 'sukses') {
    if ($teks !== null) { $_SESSION['pesan'] = [$jenis, $teks]; return ''; }
    if (empty($_SESSION['pesan'])) return '';
    [$jenis, $teks] = $_SESSION['pesan'];
    unset($_SESSION['pesan']);
    return '<div class="alert ' . e($jenis) . '">' . e($teks) . '</div>';
}

function catat($teks) { q('INSERT INTO aktivitas (keterangan, waktu) VALUES (?, ?)', [$teks, date('Y-m-d H:i:s')]); }

function tgl($t) { return date('d/m/Y', strtotime($t)); }

// Kode otomatis berikutnya, contoh: P013
function kode_baru($tabel, $huruf) {
    $maks = 0;
    foreach (q("SELECT kode FROM $tabel") as $r) $maks = max($maks, (int)substr($r['kode'], 1));
    return $huruf . str_pad($maks + 1, 3, '0', STR_PAD_LEFT);
}

// Gambar penyakit: foto yang diupload admin, lalu ilustrasi bawaan, lalu maskot
function gambar_penyakit($p, $root = '') {
    $dasar = __DIR__ . '/../';
    foreach (['jpg', 'png', 'webp'] as $ext) {
        $file = "assets/upload/penyakit-{$p['id']}.$ext";
        if (is_file($dasar . $file)) return $root . $file . '?v=' . filemtime($dasar . $file);
    }
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($p['nama'])), '-');
    $file = "assets/penyakit/$slug.svg";
    return $root . (is_file($dasar . $file) ? $file : 'assets/maskot.png');
}

function hapus_gambar($id) {
    foreach (['jpg', 'png', 'webp'] as $ext) {
        $file = __DIR__ . '/../assets/upload/penyakit-' . (int)$id . ".$ext";
        if (is_file($file)) unlink($file);
    }
}

/*
 * FORWARD CHAINING
 * Fakta = gejala yang dipilih. Sebuah aturan terpenuhi bila SEMUA premisnya ada di fakta.
 * Jika lebih dari satu aturan terpenuhi, yang premisnya paling banyak (paling spesifik) diutamakan.
 */
function forward_chaining(array $fakta) {
    $aturan = [];
    $sql = "SELECT a.id, a.kode, a.penyakit_id, d.gejala_id FROM aturan a
            JOIN aturan_detail d ON d.aturan_id = a.id
            WHERE a.status = 'Aktif' ORDER BY a.kode";
    foreach (q($sql) as $r) {
        $aturan[$r['id']]['kode'] = $r['kode'];
        $aturan[$r['id']]['penyakit_id'] = $r['penyakit_id'];
        $aturan[$r['id']]['premis'][] = (int)$r['gejala_id'];
    }
    $terpenuhi = array_filter($aturan, function ($a) use ($fakta) {
        return !array_diff($a['premis'], $fakta);
    });
    usort($terpenuhi, function ($x, $y) {
        return [count($y['premis']), $x['kode']] <=> [count($x['premis']), $y['kode']];
    });
    return $terpenuhi;
}
