<?php
require __DIR__ . '/../inc/fungsi.php';
require __DIR__ . '/../inc/layout.php';

// "Ingat Saya": masuk otomatis memakai token di cookie
if (empty($_SESSION['admin']) && !empty($_COOKIE['catcare_ingat'])) {
    $a = q('SELECT id, username FROM admin WHERE token_ingat = ?', [hash('sha256', $_COOKIE['catcare_ingat'])])->fetch();
    if ($a) $_SESSION['admin'] = $a;
}
function wajib_login() {
    if (empty($_SESSION['admin'])) pindah('login.php');
    if ($_SERVER['REQUEST_METHOD'] === 'POST') cek_csrf();
}
