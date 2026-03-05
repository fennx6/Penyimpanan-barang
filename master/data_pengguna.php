<?php 
session_start();

// 1. Cek apakah sudah login
if(!isset($_SESSION['username'])){ 
    header("location:../auth/login.php"); 
    exit; 
}

// 2. Cek apakah rolenya 'Admin'. Kalau bukan (alias 'User'), tendang ke Dashboard
if($_SESSION['role'] !== 'Admin'){ 
    header("location:../index.php"); 
    exit; 
}

include '../config/koneksi.php';
require_once '../app/Controllers/PenggunaController.php';

$status_aksi = ""; 

// Inisialisasi controller Pengguna
$penggunaController = new PenggunaController($koneksi);

// --- 1. LOGIKA SIMPAN PENGGUNA ---
if(isset($_POST['simpan_user'])){
    $status_aksi = $penggunaController->store($_POST);
}

// --- 2. LOGIKA UPDATE PENGGUNA ---
if(isset($_POST['update_user'])){
    $status_aksi = $penggunaController->update($_POST);
}

// --- 3. LOGIKA HAPUS PENGGUNA ---
if(isset($_GET['hapus'])){
    $currentUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $status_aksi = $penggunaController->destroy($_GET['hapus'], $currentUserId);
}
$indexData  = $penggunaController->index();
$total_user = $indexData['total_user'];
$users      = $indexData['users'];

// Render view
include '../views/pengguna/index.php';