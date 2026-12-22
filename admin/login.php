<?php
require 'init.php';
if (!empty($_SESSION['admin'])) pindah('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();
    $a = q('SELECT * FROM admin WHERE username = ?', [input('username')])->fetch();
    if ($a && password_verify((string)($_POST['password'] ?? ''), $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = ['id' => $a['id'], 'username' => $a['username']];
        if (!empty($_POST['ingat'])) {
            $token = bin2hex(random_bytes(32));
            q('UPDATE admin SET token_ingat = ? WHERE id = ?', [hash('sha256', $token), $a['id']]);
            setcookie('catcare_ingat', $token, time() + 30 * 86400, '/', '', false, true);
        }
        pindah('index.php');
    }
    $error = 'Username atau password salah.';
}
?><!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Administrator - SPDPK</title><link rel="stylesheet" href="../assets/style.css"></head>
<body>
<div class="login">
    <div class="gbr"><img src="../assets/kucing.png" alt="Anak kucing"></div>
    <form method="post">
        <?= csrf() ?>
        <div style="display:flex;gap:40px;align-items:center"><?= logo() ?><h1>SPDPK</h1></div>
        <h1>Login Administrator</h1>
        <p class="redup">Masuk untuk mengelola sistem</p>
        <?php if ($error): ?><div class="alert gagal"><?= e($error) ?></div><?php endif ?>
        <input type="text" name="username" placeholder="Username" required>
        <div style="display:flex;gap:8px"><input type="password" name="password" id="pw" placeholder="Password" required>
            <button type="button" class="btn garis" title="Lihat password" onclick="pw.type = pw.type === 'password' ? 'text' : 'password'">◉</button></div>
        <label style="font-weight:normal"><input type="checkbox" name="ingat" value="1"> Ingat Saya</label>
        <button class="btn">➜ Masuk</button>
        <a href="../index.php">← Ke halaman pengguna</a>
        <p class="redup tengah">© <?= date('Y') ?> SPDPK. All Rights Reserved.</p>
    </form>
</div>
</body>
</html>
