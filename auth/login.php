<?php 
session_start();
include '../config/koneksi.php';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Ambil data user berdasarkan USERNAME saja dengan prepared statement
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM users WHERE username = ?");
    if($stmt){
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if($result && mysqli_num_rows($result) > 0){
            $data = mysqli_fetch_assoc($result);

            // Tetap gunakan perbandingan langsung (tanpa password_verify) sesuai permintaan
            if($password == $data['password']){ 
                $_SESSION['user_id'] = $data['id'];
                $_SESSION['username'] = $data['username'];
                $_SESSION['role'] = $data['role']; 
                header("location:../index.php");
                exit;
            } else {
                $error = "Password salah!";
            }
        } else {
            $error = "Username tidak ditemukan!";
        }

        mysqli_stmt_close($stmt);
    } else {
        $error = "Terjadi kesalahan pada server. Coba lagi beberapa saat.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign In - InvenVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        /* Menggunakan warna #343a40 agar sama dengan header index.php */
        body { background: #f4f6f9; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .login-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); width: 850px; max-width: 95%; display: flex; min-height: 500px; }
        .login-form { flex: 1; padding: 60px; display: flex; flex-direction: column; justify-content: center; text-align: center; }
        
        /* Bagian kanan mengikuti warna header dashboard */
        .login-info { flex: 1; background: #343a40; color: white; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; text-align: center; }
        
        .form-control { background: #f1f1f1; border: none; border-radius: 5px; padding: 12px 15px; margin: 10px 0; width: 100%; height: auto; }
        
        /* Tombol Sign In warna gelap */
        .btn-signin { background: #343a40; border: 2px solid #343a40; border-radius: 25px; color: white; font-size: 13px; font-weight: bold; padding: 12px 50px; text-transform: uppercase; cursor: pointer; margin-top: 25px; transition: 0.3s; }
        .btn-signin:hover { background: #23272b; transform: scale(1.05); }
        
        .btn-signup { background: transparent; border: 2px solid white; border-radius: 25px; color: white; font-size: 13px; font-weight: bold; padding: 12px 50px; text-transform: uppercase; margin-top: 20px; text-decoration: none; transition: 0.3s; }
        .btn-signup:hover { background: white; color: #343a40; }

        h1 { font-weight: bold; margin-bottom: 20px; color: #333; }
        .login-info h1 { color: white; }
        p { font-size: 14px; line-height: 24px; margin-bottom: 30px; }
        .forgot { font-size: 13px; color: #666; text-decoration: none; margin-top: 10px; display: block; }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-form">
        <h1>Masuk ke InvenVault</h1>
        <p class="text-secondary">Login untuk mengelola inventaris perangkat Anda</p>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2" style="font-size: 12px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username" class="form-control" required>
            <input type="password" name="password" placeholder="Password" class="form-control" required>
            <a href="#" class="forgot">Lupa kata sandi anda?</a>
            <div>
                <button type="submit" name="login" class="btn-signin shadow-sm">Sign In</button>
            </div>
        </form>
    </div>

    <div class="login-info">
        <h1>Selamat Datang di InvenVault</h1>
        <p>Sistem inventaris perangkat terhubung ke server Debian Anda. Silakan masuk dengan akun yang sudah terdaftar.</p>
        <a href="registrasi.php" class="btn-signup">Sign Up</a>
    </div>
</div>

</body>
</html>