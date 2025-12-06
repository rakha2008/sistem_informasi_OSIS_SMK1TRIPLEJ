<?php
session_start();

// Hapus semua session admin
session_unset();
session_destroy();

// Cegah kembali ke halaman admin lewat tombol back
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Expires: 0");

// Redirect ke halaman login admin
header("Location: login_admin.php");
exit;
?>
