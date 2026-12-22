<?php
require 'init.php';
wajib_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = q('SELECT * FROM admin WHERE id = ?', [$_SESSION['admin']['id']])->fetch();
    $user = input('username');
    $baru = (string)($_POST['baru'] ?? '');
    if (!password_verify((string)($_POST['lama'] ?? ''), $a['password'])) pesan('Password lama salah.', 'gagal');
    elseif ($user === '' || strlen($baru) < 8) pesan('Username wajib diisi dan password baru minimal 8 karakter.', 'gagal');
    else {
        q('UPDATE admin SET username = ?, password = ?, token_ingat = NULL WHERE id = ?', [$user, password_hash($baru, PASSWORD_DEFAULT), $a['id']]);
        $_SESSION['admin']['username'] = $user;
        pesan('Akun diperbarui.');
    }
    pindah('pengaturan.php');
}
kepala('Pengaturan', 'pengaturan', true);
?>
<form method="post" class="kartu" style="max-width:520px">
    <h1>Pengaturan Akun</h1>
    <?= csrf() ?>
    <div class="form-grid" style="grid-template-columns:1fr">
        <label>Username<input type="text" name="username" maxlength="50" required value="<?= e($_SESSION['admin']['username']) ?>"></label>
        <label>Password Lama<input type="password" name="lama" required></label>
        <label>Password Baru (minimal 8 karakter)<input type="password" name="baru" minlength="8" required></label>
    </div>
    <button class="btn">Simpan</button>
</form>
<?php kaki();
