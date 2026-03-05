<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
        <title>Data Supplier - InvenVault</title>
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
                <a href="data_supplier.php" style="color:white; font-weight:bold;"><i class="far fa-circle mr-2"></i> DATA SUPPLIER</a>
            <a href="data_pengguna.php"><i class="far fa-circle mr-2"></i> DATA PENGGUNA</a>
        </div>
        <a href="../auth/logout.php" class="text-danger mt-3"><i class="fas fa-sign-out-alt mr-2"></i> LOGOUT</a>
    </div>
</div>

<div class="main-content">
    <div class="top-nav shadow-sm">
        <div class="nav-title"><h4 class="m-0 text-dark font-weight-bold">Data Supplier</h4></div>
        <div class="user-profile">
            <span class="username-dinamis mr-2"><?php echo $_SESSION['username']; ?></span> 
            <span class="role-badge"><?php echo isset($_SESSION['role']) ? $_SESSION['role'] : 'Administrator'; ?></span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="small-box bg-danger shadow">
                <div class="inner"><h3><?php echo $total_supplier; ?></h3><p>Vendor Terdaftar</p></div>
                <div class="icon"><i class="fas fa-truck"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box bg-success shadow text-white">
                <div class="inner"><h3><?php echo $total_barang; ?></h3><p>Model Barang</p></div>
                <div class="icon"><i class="fas fa-boxes"></i></div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-secondary">List Master Supplier</h5>
            <button type="button" class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalSupplier">
                <i class="fas fa-plus mr-1"></i> Tambah Supplier
            </button>
        </div>
        <div class="card-body p-0">
            <div class="p-3 pb-0">
                <form class="form-inline" method="GET">
                    <input type="text" name="q" class="form-control form-control-sm mr-2" placeholder="Cari nama supplier..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                    <button type="submit" class="btn btn-sm btn-outline-secondary">Cari</button>
                </form>
            </div>
            <table class="table table-hover mb-0 text-center">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th><th>Nama Supplier</th><th>Kontak</th><th>Alamat</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($supplier_list as $row){ ?>
                    <tr>
                        <td class="align-middle">#<?php echo htmlspecialchars($row['id_supplier'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="align-middle text-left pl-4"><strong><?php echo htmlspecialchars($row['nama_supplier'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td class="align-middle"><?php echo htmlspecialchars($row['kontak'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="align-middle text-muted small"><?php echo htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="align-middle">
                            <button class="btn btn-sm btn-outline-warning" data-toggle="modal" data-target="#modalEditSupplier"
                                    data-id="<?php echo $row['id_supplier']; ?>" data-nama="<?php echo htmlspecialchars($row['nama_supplier'], ENT_QUOTES, 'UTF-8'); ?>" data-kontak="<?php echo htmlspecialchars($row['kontak'], ENT_QUOTES, 'UTF-8'); ?>" data-alamat="<?php echo htmlspecialchars($row['alamat'], ENT_QUOTES, 'UTF-8'); ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="hapusSupplier(<?php echo $row['id_supplier']; ?>)">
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

<div class="modal fade" id="modalSupplier" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content shadow-lg border-0">
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title font-weight-bold">Registrasi Supplier Baru</h5>
      </div>
      <form method="POST">
        <div class="modal-body">
            <div class="form-group">
                <label class="font-weight-bold">Nama Perusahaan</label>
                <input type="text" name="nama_supplier" class="form-control" placeholder="PT. ABC IT Solution" required>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">WhatsApp / Kontak</label>
                <input type="text" name="kontak" class="form-control" placeholder="081234xxxx" required>
            </div>
            <div class="form-group">
                <label class="font-weight-bold">Alamat Kantor</label>
                <textarea name="alamat" class="form-control" rows="3" required></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
            <button type="submit" name="simpan_supplier" class="btn btn-primary px-4 shadow">Simpan Data</button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEditSupplier" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title font-weight-bold">Edit Data Supplier</h5>
            </div>
            <form method="POST">
                <div class="modal-body">
                        <input type="hidden" name="id_supplier" id="edit-id-supplier">
                        <div class="form-group">
                                <label class="font-weight-bold">Nama Perusahaan</label>
                                <input type="text" name="nama_supplier" id="edit-nama-supplier" class="form-control" required>
                        </div>
                        <div class="form-group">
                                <label class="font-weight-bold">WhatsApp / Kontak</label>
                                <input type="text" name="kontak" id="edit-kontak" class="form-control" required>
                        </div>
                        <div class="form-group">
                                <label class="font-weight-bold">Alamat Kantor</label>
                                <textarea name="alamat" id="edit-alamat" class="form-control" rows="3" required></textarea>
                        </div>
                </div>
                <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                        <button type="submit" name="update_supplier" class="btn btn-warning px-4 text-white shadow">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Sidebar Dropdown
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            var dropdownContent = this.nextElementSibling;
            dropdownContent.style.display = (dropdownContent.style.display === "block") ? "none" : "block";
        });
    }

    // SweetAlert Notifikasi
    <?php if($status_aksi == "simpan_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Tersimpan!', text: 'Supplier baru telah masuk ke database.', showConfirmButton: false, timer: 1500 });
    <?php elseif($status_aksi == "validasi_kontak"): ?>
        Swal.fire({ icon: 'warning', title: 'Format Kontak Salah', text: 'Kontak hanya boleh berisi angka, spasi, + dan -. Periksa kembali.', showConfirmButton: true });
    <?php elseif($status_aksi == "simpan_gagal"): ?>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Supplier baru tidak dapat disimpan.', showConfirmButton: false, timer: 1800 });
    <?php elseif($status_aksi == "update_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Updated!', text: 'Data supplier berhasil diperbarui.', showConfirmButton: false, timer: 1500 });
    <?php elseif($status_aksi == "update_gagal"): ?>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Data supplier tidak dapat diperbarui.', showConfirmButton: false, timer: 1800 });
    <?php elseif($status_aksi == "hapus_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Terhapus!', text: 'Data supplier telah dibersihkan.', showConfirmButton: false, timer: 1500 });
    <?php elseif($status_aksi == "hapus_gagal"): ?>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Data supplier tidak dapat dihapus.', showConfirmButton: false, timer: 1800 });
    <?php endif; ?>

    // Modal Edit Supplier
    $('#modalEditSupplier').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var nama = button.data('nama');
        var kontak = button.data('kontak');
        var alamat = button.data('alamat');
        var modal = $(this);
        modal.find('#edit-id-supplier').val(id);
        modal.find('#edit-nama-supplier').val(nama);
        modal.find('#edit-kontak').val(kontak);
        modal.find('#edit-alamat').val(alamat);
    });

    function hapusSupplier(id) {
        Swal.fire({
            title: 'Hapus Supplier?',
            text: "Data vendor ini bakal hilang dari sistem!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74c3c',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "data_supplier.php?hapus=" + id;
            }
        })
    }
</script>
</body>
</html>
