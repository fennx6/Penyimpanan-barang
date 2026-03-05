<?php 
session_start();
// Proteksi akses dashboard dan arahkan ke folder auth (relative dari root)
if(!isset($_SESSION['username'])){ header("location:auth/login.php"); exit; }
// index.php sekarang di root, config ada di folder config sejajar
include 'config/koneksi.php';

$rowBarang = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM perangkat_it"));
$total_barang = $rowBarang ? (int)$rowBarang['total'] : 0;

$rowUser = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM users"));
$total_user = $rowUser ? (int)$rowUser['total'] : 0;

$rowSupplier = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM supplier"));
$total_supplier = $rowSupplier ? (int)$rowSupplier['total'] : 0;

$whereDash = " WHERE 1=1";
if(isset($_GET['q']) && $_GET['q'] !== ''){
    $qDash = mysqli_real_escape_string($koneksi, $_GET['q']);
    $whereDash .= " AND nama_perangkat LIKE '%$qDash%'";
}
if(isset($_GET['status_filter']) && $_GET['status_filter'] !== ''){
    $sfDash = mysqli_real_escape_string($koneksi, $_GET['status_filter']);
    $whereDash .= " AND status = '$sfDash'";
}

$orderLimitDash = " ORDER BY id DESC";
if(!(isset($_GET['q']) && $_GET['q'] !== '') && !(isset($_GET['status_filter']) && $_GET['status_filter'] !== '')){
    $orderLimitDash .= " LIMIT 5";
}

$barang_terbaru = mysqli_query($koneksi, "SELECT * FROM perangkat_it" . $whereDash . $orderLimitDash);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - InvenVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background: #343a40; color: #fff; z-index: 1000; }
        .sidebar-header { padding: 20px; background: #2c3136; text-align: center; font-weight: bold; font-size: 20px; }
        .sidebar-menu a, .dropdown-btn { padding: 12px 20px; color: #c2c7d0; display: block; text-decoration: none; border:none; background:none; width:100%; text-align:left; cursor:pointer; outline: none; }
        .sidebar-menu a:hover, .dropdown-btn:hover { background: #494e54; color: #fff; }
        .dropdown-container { background-color: #2c3136; padding-left: 10px; display: block; }
        .main-content { margin-left: 250px; padding: 20px; }
        .top-nav { background: #fff; padding: 12px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .username-dinamis { color: #007bff; font-weight: bold; }
        .role-badge { background-color: #ffc107; color: #000; font-weight: bold; padding: 4px 12px; border-radius: 6px; font-size: 0.85rem; }
        .small-box { border-radius: 8px; position: relative; display: block; margin-bottom: 20px; color: #fff; padding: 20px; overflow: hidden; }
        .small-box h3 { font-size: 35px; font-weight: bold; margin: 0; position: relative; z-index: 5; }
        .small-box .icon { position: absolute; top: 10px; right: 10px; font-size: 60px; color: rgba(0,0,0,0.15); }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="sidebar-header">InvenVault</div>
    <div class="sidebar-menu">
        <a href="index.php" style="color:white; font-weight:bold; background:#494e54;"><i class="fas fa-tachometer-alt mr-2"></i> DASHBOARD</a>
        <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'Admin'): ?>
            <button class="dropdown-btn"><i class="fas fa-folder mr-2"></i> EDIT DATA <i class="fa fa-caret-down float-right mt-1"></i></button>
            <div class="dropdown-container">
                <a href="master/data_barang.php"><i class="far fa-circle mr-2"></i> DATA BARANG</a>
                <a href="master/data_supplier.php"><i class="far fa-circle mr-2"></i> DATA SUPPLIER</a>
                <a href="master/data_pengguna.php"><i class="far fa-circle mr-2"></i> DATA PENGGUNA</a>
            </div>
        <?php endif; ?>
        <a href="auth/logout.php" class="text-danger mt-3"><i class="fas fa-sign-out-alt mr-2"></i> LOGOUT</a>
    </div>
</div>

<div class="main-content">
    <div class="top-nav shadow-sm">
        <div class="nav-title"><h4>Dashboard <small class="text-muted">Control panel</small></h4></div>
        <div class="user-profile">
            <span class="username-dinamis mr-2"><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span> 
            <span class="role-badge"><?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') : 'Administrator'; ?></span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="small-box bg-success shadow">
                <div class="inner"><h3><?php echo $total_barang; ?></h3><p>Model Barang</p></div>
                <div class="icon"><i class="fas fa-cubes"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box bg-warning shadow">
                <div class="inner"><h3><?php echo $total_user; ?></h3><p>Pengguna</p></div>
                <div class="icon"><i class="fas fa-user-plus"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box bg-danger shadow">
                <div class="inner"><h3><?php echo $total_supplier; ?></h3><p>Supplier</p></div>
                <div class="icon"><i class="fas fa-truck"></i></div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mt-3 border-0">
        <div class="card-header bg-white font-weight-bold">Detail Login</div>
        <div class="card-body p-0">
            <table class="table mb-0">
                <tr><td width="200">Nama</td><td>: <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><td>Username</td><td>: <?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></td></tr>
                <tr><td>Level Hak Akses</td><td>: <span class="badge badge-success px-3"><?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') : 'Administrator'; ?></span></td></tr>
            </table>
        </div>
    </div>

    <div class="card shadow-sm mt-3 border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="font-weight-bold">Daftar Barang Terbaru</span>
            <form class="form-inline" method="GET">
                <input type="text" name="q" class="form-control form-control-sm mr-2" placeholder="Cari nama perangkat..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES, 'UTF-8') : ''; ?>" onchange="this.form.submit()">
                <select name="status_filter" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Aktif" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] === 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                    <option value="Non-Aktif" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] === 'Non-Aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                    <option value="Perbaikan" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] === 'Perbaikan') ? 'selected' : ''; ?>>Perbaikan</option>
                </select>
            </form>
        </div>
        <div class="card-body p-0">
            <table class="table mb-0 table-hover text-center">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th><th>Nama Perangkat</th><th>Status</th><th>Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($barang_terbaru && mysqli_num_rows($barang_terbaru) > 0): ?>
                        <?php while($b = mysqli_fetch_assoc($barang_terbaru)): ?>
                            <?php
                                $badge_class = "badge-secondary";
                                if($b['status'] == "Aktif") $badge_class = "badge-success";
                                elseif($b['status'] == "Non-Aktif") $badge_class = "badge-danger";
                                elseif($b['status'] == "Perbaikan") $badge_class = "badge-warning";
                            ?>
                            <tr>
                                <td>#<?php echo htmlspecialchars($b['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td class="text-left pl-4"><?php echo htmlspecialchars($b['nama_perangkat'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <span class="badge <?php echo $badge_class; ?> px-3 py-2"><?php echo htmlspecialchars($b['status'], ENT_QUOTES, 'UTF-8'); ?></span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalDeskripsiDashboard"
                                            data-nama="<?php echo htmlspecialchars($b['nama_perangkat'], ENT_QUOTES, 'UTF-8'); ?>" data-deskripsi="<?php echo htmlspecialchars($b['deskripsi'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>">
                                        Lihat Deskripsi
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="4" class="text-muted">Belum ada data barang.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Gunakan event delegation agar tetap bekerja walau modal dirender setelah script ini
    $(document).on('show.bs.modal', '#modalDeskripsiDashboard', function (event) {
        var button = $(event.relatedTarget);
        var nama = button.data('nama');
        var deskripsi = button.data('deskripsi');
        var modal = $(this);
        modal.find('#dash-detail-nama').text(nama);
        modal.find('#dash-detail-deskripsi').text(deskripsi && deskripsi !== '' ? deskripsi : '- Tidak ada deskripsi -');
    });
</script>

<div class="modal fade" id="modalDeskripsiDashboard" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-info text-white"><h5 class="modal-title">Deskripsi Barang</h5></div>
      <div class="modal-body">
        <h6 class="font-weight-bold" id="dash-detail-nama"></h6>
        <p class="mt-2 mb-0" id="dash-detail-deskripsi"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
</body>
</html>