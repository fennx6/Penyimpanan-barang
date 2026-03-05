<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Barang - InvenVault</title>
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
            <a href="data_barang.php" style="color:white; font-weight:bold;"><i class="far fa-circle mr-2"></i> DATA BARANG</a>
            <a href="data_supplier.php"><i class="far fa-circle mr-2"></i> DATA SUPPLIER</a>
            <a href="data_pengguna.php"><i class="far fa-circle mr-2"></i> DATA PENGGUNA</a>
        </div>
        <a href="../auth/logout.php" class="text-danger mt-3"><i class="fas fa-sign-out-alt mr-2"></i> LOGOUT</a>
    </div>
</div>

<div class="main-content">
    <div class="top-nav shadow-sm">
        <div class="nav-title"><h4 class="m-0 text-dark font-weight-bold">Data Barang</h4></div>
        <div class="user-profile">
            <span class="username-dinamis mr-2"><?php echo htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8'); ?></span> 
            <span class="role-badge"><?php echo isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role'], ENT_QUOTES, 'UTF-8') : 'Administrator'; ?></span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="small-box bg-success shadow">
                <div class="inner"><h3><?php echo $total_barang; ?></h3><p>Model Barang</p></div>
                <div class="icon"><i class="fas fa-laptop"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="small-box bg-warning shadow text-dark">
                <div class="inner"><h3><?php echo $total_user; ?></h3><p>Pengguna</p></div>
                <div class="icon"><i class="fas fa-user-plus"></i></div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 font-weight-bold text-secondary">List Inventaris Aset</h5>
            <div class="d-flex align-items-center">
                <form class="form-inline mr-2" method="GET">
                    <input type="text" name="q" class="form-control form-control-sm mr-2" placeholder="Cari nama perangkat..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES, 'UTF-8') : ''; ?>" onchange="this.form.submit()">
                    <select name="status_filter" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="Aktif" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] === 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                        <option value="Non-Aktif" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] === 'Non-Aktif') ? 'selected' : ''; ?>>Non-Aktif</option>
                        <option value="Perbaikan" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] === 'Perbaikan') ? 'selected' : ''; ?>>Perbaikan</option>
                    </select>
                </form>
                <button type="button" class="btn btn-primary btn-sm shadow-sm" data-toggle="modal" data-target="#modalTambah">
                    <i class="fas fa-plus mr-1"></i> Tambah Barang
                </button>
            </div>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0 text-center">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th><th>Nama Perangkat</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach($listBarang as $row){ 
                        $badge_class = "badge-secondary";
                        if($row['status'] == "Aktif") $badge_class = "badge-success";
                        elseif($row['status'] == "Non-Aktif") $badge_class = "badge-danger";
                        elseif($row['status'] == "Perbaikan") $badge_class = "badge-warning";
                    ?>
                    <tr>
                        <td class="align-middle">#<?php echo htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td class="align-middle text-left pl-4"><strong><?php echo htmlspecialchars($row['nama_perangkat'], ENT_QUOTES, 'UTF-8'); ?></strong></td>
                        <td class="align-middle">
                            <span class="badge <?php echo $badge_class; ?> px-3 py-2"><?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?></span>
                        </td>
                        <td class="align-middle">
                            <button class="btn btn-sm btn-outline-warning" data-toggle="modal" data-target="#modalEdit" 
                                    data-id="<?php echo $row['id']; ?>" data-nama="<?php echo htmlspecialchars($row['nama_perangkat'], ENT_QUOTES, 'UTF-8'); ?>" data-status="<?php echo htmlspecialchars($row['status'], ENT_QUOTES, 'UTF-8'); ?>" data-deskripsi="<?php echo htmlspecialchars($row['deskripsi'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-info" data-toggle="modal" data-target="#modalDeskripsi"
                                    data-nama="<?php echo htmlspecialchars($row['nama_perangkat'], ENT_QUOTES, 'UTF-8'); ?>" data-deskripsi="<?php echo htmlspecialchars($row['deskripsi'] ?? '-', ENT_QUOTES, 'UTF-8'); ?>">
                                <i class="fas fa-info-circle"></i> Deskripsi
                            </button>
                            <button class="btn btn-sm btn-outline-danger" onclick="hapusBarang(<?php echo $row['id']; ?>)">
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

<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-dark text-white"><h5 class="modal-title">Input Perangkat Baru</h5></div>
      <form method="POST">
        <div class="modal-body">
            <div class="form-group"><label>Nama Perangkat</label><input type="text" name="nama_perangkat" class="form-control" required></div>
                <div class="form-group"><label>Status</label>
				<select name="status" class="form-control"><option value="Aktif">Aktif</option><option value="Non-Aktif">Non-Aktif</option><option value="Perbaikan">Perbaikan</option></select>
                </div>
            <div class="form-group"><label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3" placeholder="Keterangan atau spesifikasi barang..."></textarea>
            </div>
        </div>
        <div class="modal-footer"><button type="submit" name="simpan_barang" class="btn btn-primary btn-block">Simpan</button></div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 shadow">
      <div class="modal-header bg-warning text-white"><h5 class="modal-title font-weight-bold">Edit Data Barang</h5></div>
      <form method="POST">
        <div class="modal-body">
            <input type="hidden" name="id" id="edit-id">
            <div class="form-group"><label>Nama Perangkat</label><input type="text" name="nama_perangkat" id="edit-nama" class="form-control" required></div>
            <div class="form-group"><label>Status</label>
                <select name="status" id="edit-status" class="form-control">
                    <option value="Aktif">Aktif</option><option value="Non-Aktif">Non-Aktif</option><option value="Perbaikan">Perbaikan</option>
                </select>
                        </div>
                        <div class="form-group"><label>Deskripsi</label>
                                <textarea name="deskripsi" id="edit-deskripsi" class="form-control" rows="3"></textarea>
            </div>
        </div>
        <div class="modal-footer"><button type="submit" name="update_barang" class="btn btn-warning btn-block text-white">Simpan Perubahan</button></div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Lihat Deskripsi -->
<div class="modal fade" id="modalDeskripsi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-info text-white"><h5 class="modal-title" id="detail-title">Deskripsi Barang</h5></div>
            <div class="modal-body">
                <h6 class="font-weight-bold" id="detail-nama"></h6>
                <p class="mt-2 mb-0" id="detail-deskripsi"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Logic Dropdown Sidebar
    var dropdown = document.getElementsByClassName("dropdown-btn");
    for (var i = 0; i < dropdown.length; i++) {
        dropdown[i].addEventListener("click", function() {
            var dropdownContent = this.nextElementSibling;
            dropdownContent.style.display = (dropdownContent.style.display === "block") ? "none" : "block";
        });
    }

    // Modal Edit Data
    $('#modalEdit').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var id = button.data('id');
        var nama = button.data('nama');
        var status = button.data('status');
        var deskripsi = button.data('deskripsi');
        var modal = $(this);
        modal.find('#edit-id').val(id);
        modal.find('#edit-nama').val(nama);
        modal.find('#edit-status').val(status);
        modal.find('#edit-deskripsi').val(deskripsi);
    });

    // Modal Deskripsi Barang
    $('#modalDeskripsi').on('show.bs.modal', function (event) {
        var button = $(event.relatedTarget);
        var nama = button.data('nama');
        var deskripsi = button.data('deskripsi');
        var modal = $(this);
        modal.find('#detail-nama').text(nama);
        modal.find('#detail-deskripsi').text(deskripsi && deskripsi !== '' ? deskripsi : '- Tidak ada deskripsi -');
    });

    // Notifikasi SweetAlert
    <?php if($status_aksi == "simpan_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data disimpan.', showConfirmButton: false, timer: 1500 });
    <?php elseif($status_aksi == "update_sukses"): ?>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Data diperbarui.', showConfirmButton: false, timer: 1500 });
    <?php endif; ?>

    function hapusBarang(id) {
        Swal.fire({
            title: 'Hapus data?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya, Hapus!'
        }).then((result) => { if (result.isConfirmed) { window.location.href = "data_barang.php?hapus=" + id; } })
    }
</script>
</body>
</html>
