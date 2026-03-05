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
require_once '../app/Controllers/BarangController.php';

$status_aksi = ""; 
// Inisialisasi controller Barang
$barangController = new BarangController($koneksi);

// --- 1. PROSES SIMPAN ---
if(isset($_POST['simpan_barang'])){
    if($barangController->store($_POST)){
        $status_aksi = "simpan_sukses";
    }
}

// --- 2. PROSES UPDATE ---
if(isset($_POST['update_barang'])){
    if($barangController->update($_POST)){
        $status_aksi = "update_sukses";
    }
}

// --- 3. PROSES HAPUS ---
if(isset($_GET['hapus'])){
    if($barangController->destroy($_GET['hapus'])){
        $status_aksi = "hapus_sukses";
    }
}

// Ambil data statistik + list barang dari controller
$qParam = isset($_GET['q']) ? $_GET['q'] : null;
$statusFilterParam = isset($_GET['status_filter']) ? $_GET['status_filter'] : null;

$indexData   = $barangController->index($qParam, $statusFilterParam);
$total_barang = $indexData['total_barang'];
$total_user   = $indexData['total_user'];
$listBarang   = $indexData['barang_list'];

// Render view
include '../views/barang/index.php';