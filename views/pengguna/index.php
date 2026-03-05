<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pengguna - InvenVault</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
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
        .small-box { border-radius: 8px; position: relative; display: block; margin-bottom: 20px; color: #fff; padding: 20px; overflow: hidden; border: none; }
        .small-box h3 { font-size: 30px; font-weight: bold; margin: 0; position: relative; z-index: 5; }
        .small-box .icon { position: absolute; top: 10px; right: 15px; font-size: 50px; color: rgba(0,0,0,0.15); }
    </style>
</head>
<body>

<div class="sidebar shadow">
    <div class="sidebar-header">InvenVault</div>
        <div class="sidebar-menu">
		<a href="../index.php"><i class="fas fa-tachometer-alt mr-2"></i> DASHBOARD</a>
        <button class="dropdown-btn" style="color:white;"><i class="fas fa-folder mr-2"></i> EDIT DATA <i class="fa fa-caret-down float-right mt-1"></i></button>
        <div class="dropdown-container">
            <a href="data_barang.php"><i class="far fa-circle mr-2"></i> DATA BARANG</a>
            <a href="data_supplier.php"><i class="far fa-circle mr-2"></i> DATA SUPPLIER</a>
            <a href="data_pengguna.php" style="color:white; font-weight:bold;"><i class="far fa-circle mr-2"></i> DATA PENGGUNA</a>
        </div>
        <a href="../auth/logout.php" class="text-danger mt-3"><i class="fas fa-sign-out-alt mr-2"></i> LOGOUT</a>
    </div>
</div>

<div class="main-content">
    <div class="top-nav shadow-sm">
        <div class="nav-title"><h4 class="m-0 text-dark font-weight-bold">Data Pengguna</h4></div>
        <div class="user-profile">
            <span class="username-dinamis mr-2"><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span> 
            <span class="role-badge"><?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') : 'Administrator'; ?></span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="small-box bg-warning shadow text-dark">
                <div class="inner"><h3><?php echo $total_user; ?></h3><p>Total Pengguna</p></div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-secondary">List User Sistem</h5>
            <button class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#mTambah">
                <i class="fas fa-user-plus mr-1"></i> Tambah User
            </button>
        </div>
        <div class="card-body p-0 text-center">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr><th>ID</th><th>Username</th><th>Level/Role</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($users as $row){ ?>
                    <tr>
                        <td class="align-middle">#<?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="align-middle"><strong><?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td class="align-middle"><span class="badge badge-info px-3 py-2"><?php echo htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8'); ?></span></td>
                        <td class="align-middle">
                            <button class="btn btn-sm btn-outline-warning" data-toggle="modal" data-target="#mEdit" 
                                    data-id="<?php echo $row['id']; ?>" data-user="<?php echo htmlspecialchars($row['username'], ENT_QUOTES, 'UTF-8'); ?>" data-role="<?php echo htmlspecialchars($row['role'], ENT_QUOTES, 'UTF-8'); ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="hapusUser(<?php echo $row['id']; ?>)">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="mTambah" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0">
      <div class="modal-header bg-dark text-white"><h5 class="modal-title">Tambah Pengguna</h5></div>
      <form method="POST">
        <div class="modal-body">
            <div class="form-group"><label>Username</label><input type="text" name="username" class="form-control" placeholder="Input username..." required></div>
            <div class="form-group"><label>Password</label><input type="password" name="password" class="form-control" placeholder="Input password..." required></div>
            <div class="form-group"><label>Role</label>
                <select name="role" class="form-control">
                    <option value="Admin">Admin</option>
                    <option value="User">User</option>
                </select>
            </div>
        </div>
        <div class="modal-footer"><button type="submit" name="simpan_user" class="btn btn-primary btn-block">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="mEdit" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-warning text-white"><h5 class="modal-title">Edit User</h5></div>
      <form method="POST">
        <div class="modal-body">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group"><label>Username</label><input type="text" name="username" id="edit-user" class="form-control" required></div>
            <div class="form-group"><label>Password Baru <small class="text-danger">(Kosongkan jika tidak ganti)</small></label><input type="password" name="password" class="form-control"></div>
            <div class="form-group"><label>Role</label>
                <select name="role" id="edit-role" class="form-control">
                    <option value="Admin">Admin</option>
                    <option value="User">User</option>
                </select>
            </div>
        </div>
        <div class="modal-footer"><button type="submit" name="update_user" class="btn btn-warning btn-block">Update Data</button></div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            var dropdownContent = this.nextElementSibling;
            dropdownContent.style.display = (dropdownContent.style.display === "block") ? "none" : "block";
        });
    }

    $('#mEdit').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var user = button.data('user');
        var role = button.data('role');
        var modal = $(this);
        modal.find('#edit-id').val(id);
        modal.find('#edit-user').val(user);
        modal.find('#edit-role').val(role);
    });

    <?php if($status_aksi == "simpan_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'User baru telah didaftarkan.', timer: 1500, showConfirmButton: false });
    <?php elseif($status_aksi == "simpan_gagal"): ?>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'User baru tidak dapat disimpan.', timer: 2000, showConfirmButton: false });
    <?php elseif($status_aksi == "update_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Updated!', text: 'Data user berhasil diperbarui.', timer: 1500, showConfirmButton: false });
    <?php elseif($status_aksi == "update_gagal"): ?>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Data user tidak dapat diperbarui.', timer: 2000, showConfirmButton: false });
    <?php elseif($status_aksi == "hapus_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Dihapus!', text: 'User telah dihapus dari sistem.', timer: 1500, showConfirmButton: false });
    <?php elseif($status_aksi == "hapus_gagal"): ?>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'User tidak dapat dihapus.', timer: 2000, showConfirmButton: false });
    <?php elseif($status_aksi == "gagal_hapus_diri"): ?>
        Swal.fire({ icon: 'error', title: 'Tidak Diizinkan!', text: 'Anda tidak dapat menghapus akun Anda sendiri.', timer: 2000, showConfirmButton: false });
    <?php endif; ?>

    function hapusUser(id) {
        Swal.fire({
            title: 'Hapus User?', text: "Akun ini tidak akan bisa login lagi!", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then((result) => { if (result.isConfirmed) { window.location.href = "data_pengguna.php?hapus=" + id; } })
    }
</script>
</body>
</html>
