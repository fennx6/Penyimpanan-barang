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
require_once '../app/Controllers/SupplierController.php';

$status_aksi = ""; 

// Inisialisasi controller Supplier
$supplierController = new SupplierController($koneksi);

// --- 1. PROSES SIMPAN SUPPLIER ---
if(isset($_POST['simpan_supplier'])){
    $currentUser = isset($_SESSION['username']) ? $_SESSION['username'] : 'system';
    $status_aksi = $supplierController->store($_POST, $currentUser);
}

// --- 2. PROSES UPDATE SUPPLIER ---
if(isset($_POST['update_supplier'])){
    $status_aksi = $supplierController->update($_POST);
}

// --- 3. PROSES HAPUS SUPPLIER ---
if(isset($_GET['hapus'])){
    $status_aksi = $supplierController->destroy($_GET['hapus']);
}

// Data statistik dan list supplier dari controller
$qParam = isset($_GET['q']) ? $_GET['q'] : null;
$indexData      = $supplierController->index($qParam);
$total_supplier = $indexData['total_supplier'];
$total_barang   = $indexData['total_barang'];
$supplier_list  = $indexData['supplier_list'];

// Render view
include '../views/supplier/index.php';