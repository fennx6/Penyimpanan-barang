<?php 
include '../config/koneksi.php';

if(isset($_POST['signup'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password']; // AMBIL LANGSUNG, JANGAN DI-HASH!

    // Cek dulu apakah username sudah ada
    $cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username = '$username'");
    if(mysqli_num_rows($cek) > 0){
        $error = "Username sudah terdaftar!";
    } else {
        // SIMPAN LANGSUNG tanpa password_hash()
        $query = mysqli_query($koneksi, "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'User')");
        
        if($query){
            echo "<script>alert('Berhasil Daftar!'); window.location.href='login.php';</script>";
        } else {
            $error = "Gagal mendaftar!";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sign Up - InvenVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f4f6f9; height: 100vh; display: flex; align-items: center; justify-content: center; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .login-container { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 15px 30px rgba(0,0,0,0.1); width: 850px; max-width: 95%; display: flex; min-height: 550px; flex-direction: row-reverse; } /* Posisinya dibalik */
        
        .login-form { flex: 1; padding: 50px; display: flex; flex-direction: column; justify-content: center; text-align: center; }
        .login-info { flex: 1; background: #343a40; color: white; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 40px; text-align: center; }
        
        .form-control { background: #f1f1f1; border: none; border-radius: 5px; padding: 12px 15px; margin: 8px 0; width: 100%; height: auto; }
        
        .btn-signup-action { background: #343a40; border: 2px solid #343a40; border-radius: 25px; color: white; font-size: 13px; font-weight: bold; padding: 12px 50px; text-transform: uppercase; cursor: pointer; margin-top: 20px; transition: 0.3s; width: 100%; }
        .btn-signup-action:hover { background: #23272b; transform: scale(1.05); }
        
        .btn-signin-link { background: transparent; border: 2px solid white; border-radius: 25px; color: white; font-size: 13px; font-weight: bold; padding: 12px 50px; text-transform: uppercase; margin-top: 20px; text-decoration: none; transition: 0.3s; }
        .btn-signin-link:hover { background: white; color: #343a40; text-decoration: none; }

        h1 { font-weight: bold; margin-bottom: 15px; color: #333; }
        .login-info h1 { color: white; }
        p { font-size: 14px; line-height: 24px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="login-container">
    <div class="login-form">
        <h1>Buat Akun</h1>
        <p class="text-secondary">Daftarkan diri anda untuk akses sistem</p>
        
        <?php if(isset($error)): ?>
            <div class="alert alert-danger py-2" style="font-size: 12px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Username Baru" class="form-control" required>
            <input type="password" name="password" placeholder="Password" class="form-control" required>
            <input type="password" name="confirm_password" placeholder="Ulangi Password" class="form-control" required>
            
            <button type="submit" name="signup" class="btn-signup-action shadow-sm">Daftar</button>
        </form>
    </div>

    <div class="login-info">
        <h1>Selamat Datang Kembali!</h1>
        <p>Sudah punya akun? Langsung saja masuk untuk mengelola data inventaris.</p>
        <a href="login.php" class="btn-signin-link">Sign In</a>
    </div>
</div>

</body>
</html>