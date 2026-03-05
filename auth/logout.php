<?php
// 1. Jalankan session
session_start();

// 2. Hapus semua data session yang tersimpan (username, role, dll)
session_unset();

// 3. Hancurkan sesi secara total
session_destroy();

// 4. Arahkan kembali ke halaman login
header("Location: login.php");
exit;
?>