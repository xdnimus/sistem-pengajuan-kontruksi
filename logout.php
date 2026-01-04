<?php
session_start();

// Hapus semua variabel sesi
$_SESSION = [];

// Hancurkan sesi
session_destroy();

// Redirect kembali ke halaman login utama
header("Location: index.php");
exit;
?>