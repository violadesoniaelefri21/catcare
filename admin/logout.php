<?php
require 'init.php';
if (!empty($_SESSION['admin'])) q('UPDATE admin SET token_ingat = NULL WHERE id = ?', [$_SESSION['admin']['id']]);
setcookie('catcare_ingat', '', time() - 3600, '/');
unset($_SESSION['admin']);
session_regenerate_id(true);
pindah('login.php');
