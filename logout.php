<?php
session_start();
session_destroy(); // Hapus semua session
echo "<script>alert('Anda telah logout!'); window.location.href = 'dashboard.php';</script>";
?>