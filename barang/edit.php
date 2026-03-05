<?php 
session_start();
// Proteksi halaman: Jika belum login, tendang ke login.php
if(!isset($_SESSION['username'])){ 
    header("location:../auth/login.php"); 
    exit;
}

include '../config/koneksi.php';

// 1. Tangkap ID dari URL (Diterima dari tombol edit di dashboard/index.php)
if(!isset($_GET['id'])){
    header("location:../index.php");
    exit;
}

$id = $_GET['id'];

// Validasi sederhana: pastikan id berupa angka
if(!ctype_digit($id)){
    header("location:../index.php");
    exit;
}

// 2. Ambil data lama dari MariaDB Debian berdasarkan ID menggunakan prepared statement
$stmt_select = mysqli_prepare($koneksi, "SELECT * FROM perangkat_it WHERE id = ?");
if($stmt_select){
    mysqli_stmt_bind_param($stmt_select, "i", $id);
    mysqli_stmt_execute($stmt_select);
    $result = mysqli_stmt_get_result($stmt_select);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt_select);
} else {
    echo "Terjadi kesalahan pada server.";
    exit;
}

// Jika ID tidak ditemukan di database Debian
if(!$data){
    echo "<script>alert('Data tidak ditemukan di server Debian!'); window.location='../index.php';</script>";
    exit;
}

// 3. Proses Update Data saat tombol diklik
if(isset($_POST['update'])){
    $nama      = $_POST['nama_perangkat'];
    $status    = $_POST['status'];
    $deskripsi = isset($_POST['deskripsi']) ? $_POST['deskripsi'] : '';

    // Update data menggunakan prepared statement (termasuk deskripsi)
    $stmt_update = mysqli_prepare($koneksi, "UPDATE perangkat_it SET nama_perangkat = ?, status = ?, deskripsi = ? WHERE id = ?");
    if($stmt_update){
        $id_int = (int)$id;
        mysqli_stmt_bind_param($stmt_update, "sssi", $nama, $status, $deskripsi, $id_int);
        mysqli_stmt_execute($stmt_update);
        mysqli_stmt_close($stmt_update);

        echo "<script>alert('Data berhasil diperbarui di server!'); window.location='../index.php';</script>";
    } else {
        echo "Terjadi kesalahan pada server. Data tidak dapat diperbarui.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Perangkat - InvenVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .main-header { background: #343a40; color: white; padding: 15px; margin-bottom: 30px; }
        .card { border: none; border-radius: 10px; }
        .card-header { background: #343a40; color: white; border-radius: 10px 10px 0 0 !important; }
        .btn-update { background: #343a40; color: white; border-radius: 20px; padding: 10px 30px; border: none; font-weight: bold; transition: 0.3s; }
        .btn-update:hover { background: #23272b; transform: scale(1.02); color: white; }
    </style>
</head>
<body>

    <div class="main-header shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <h5><i class="fas fa-edit"></i> Edit Data Inventaris</h5>
            <small>Server: 192.168.18.225 (Debian)</small>
        </div>
    </div>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header font-weight-bold">
                        Form Perubahan Data #<?php echo $id; ?>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Nama Perangkat</label>
                                    <input type="text" name="nama_perangkat" class="form-control" 
                                        value="<?php echo htmlspecialchars($data['nama_perangkat'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>
                            
                            <div class="form-group">
                                <label>Status Saat Ini</label>
                                <select name="status" class="form-control">
                                    <option value="Aktif" <?php if($data['status'] == 'Aktif') echo 'selected'; ?>>Aktif</option>
                                    <option value="Maintenance" <?php if($data['status'] == 'Maintenance') echo 'selected'; ?>>Maintenance</option>
                                    <option value="Rusak" <?php if($data['status'] == 'Rusak') echo 'selected'; ?>>Rusak</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Deskripsi Perangkat</label>
                                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan keterangan atau spesifikasi singkat perangkat..."><?php echo htmlspecialchars($data['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea>
                            </div>
                            
                            <hr>
                            <div class="d-flex justify-content-between">
                                <a href="../index.php" class="btn btn-light text-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                                <button type="submit" name="update" class="btn btn-update shadow-sm">
                                    <i class="fas fa-save"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <p class="text-center text-secondary mt-4 small">
                    &copy; 2026 Admin Angga - Praktikum Pemrograman Web
                </p>
            </div>
        </div>
    </div>

</body>
</html>