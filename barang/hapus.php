<?php
session_start();
// Proteksi: hanya user yang sudah login yang boleh menghapus data
if(!isset($_SESSION['username'])){
    header("location:../auth/login.php");
    exit;
}

include '../config/koneksi.php';

if(isset($_GET['id'])){
    $id = $_GET['id'];

    // Validasi sederhana: pastikan id berupa angka
    if(!ctype_digit($id)){
        header("location:../index.php");
        exit;
    }

    // Hapus data di MariaDB Debian dengan prepared statement
    $stmt = mysqli_prepare($koneksi, "DELETE FROM perangkat_it WHERE id = ?");
    if($stmt){
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        if(mysqli_stmt_affected_rows($stmt) > 0){
            mysqli_stmt_close($stmt);
            header("location:../index.php?pesan=hapus-berhasil");
            exit;
        } else {
            mysqli_stmt_close($stmt);
            echo "Gagal menghapus data.";
        }
    } else {
        echo "Terjadi kesalahan pada server.";
    }
} else {
    header("location:../index.php");
    exit;
}
?>