<?php 
session_start();
if(!isset($_SESSION['username'])){ header("location:../auth/login.php"); }
include '../config/koneksi.php';

if(isset($_POST['simpan'])){
    $nama = $_POST['nama'];
    $status = $_POST['status'];

    // Ambil deskripsi (boleh kosong)
    $deskripsi = isset($_POST['deskripsi']) ? $_POST['deskripsi'] : '';

    // Gunakan prepared statement untuk mencegah SQL Injection
        $stmt = mysqli_prepare($koneksi, "INSERT INTO perangkat_it (nama_perangkat, status, deskripsi) VALUES (?, ?, ?)");
    if($stmt){
        mysqli_stmt_bind_param($stmt, "sss", $nama, $status, $deskripsi);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    			header("location:../index.php");
        exit;
    } else {
        echo "Terjadi kesalahan pada server. Data tidak dapat disimpan.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tambah Perangkat - InvenVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; }
        .main-header { background: #343a40; color: white; padding: 15px; margin-bottom: 30px; }
        .card { border: none; border-radius: 10px; }
        .card-header { background: #343a40; color: white; border-radius: 10px 10px 0 0 !important; }
        .btn-primary { background: #343a40; border: none; }
        .btn-primary:hover { background: #23272b; }
    </style>
</head>
<body>
    <div class="main-header shadow-sm">
        <div class="container"><h5><i class="fas fa-plus-circle"></i> Tambah Data Inventaris</h5></div>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header"><strong>Form Input Barang</strong></div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label><i class="fas fa-desktop"></i> Nama Perangkat</label>
                                <input type="text" name="nama" class="form-control" placeholder="Contoh: Cisco Router 2911" required>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-info-circle"></i> Status Perangkat</label>
                                <select name="status" class="form-control">
                                    <option value="Aktif">Aktif</option>
                                    <option value="Maintenance">Maintenance</option>
                                    <option value="Rusak">Rusak</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label><i class="fas fa-align-left"></i> Deskripsi Perangkat</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan keterangan atau spesifikasi singkat perangkat..."></textarea>
                            </div>
                            <hr>
                            <button type="submit" name="simpan" class="btn btn-primary btn-block">Simpan ke Server Debian</button>
							<a href="../index.php" class="btn btn-light btn-block text-secondary">Batal & Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>