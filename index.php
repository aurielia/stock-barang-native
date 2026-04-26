<?php
require 'function.php';
require 'cek.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Stock Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        .barang-foto {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .foto-preview {
            max-width: 150px;
            max-height: 150px;
            margin-top: 10px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .btn-group-sm > .btn, .btn-sm {
            margin: 2px;
        }
    </style>
</head>
<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.php">Richard's Lab</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
    </nav>
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Core</div>
                        <a class="nav-link" href="dashboard.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        <a class="nav-link active" href="index.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                            Stok Barang
                        </a>
                        <a class="nav-link" href="kategori.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tags"></i></div>
                            Kategori
                        </a>
                        <a class="nav-link" href="masuk.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-arrow-down"></i></div>
                            Barang Masuk
                        </a>
                        <a class="nav-link" href="keluar.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-arrow-up"></i></div>
                            Barang Keluar
                        </a>
                        <a class="nav-link" href="laporan_stok.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                            Laporan Stok
                        </a>
                        <a class="nav-link" href="notifikasi.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-bell"></i></div>
                            Notifikasi
                            <?php
                            $count_unread = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM notifikasi WHERE status = 'belum_dibaca'"))['total'];
                            if($count_unread > 0) {
                                echo '<span class="badge bg-danger ms-2">' . $count_unread . '</span>';
                            }
                            ?>
                        </a>
                        <a class="nav-link" href="Logout.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-sign-out-alt"></i></div>
                            Logout
                        </a>
                    </div>  
                </div>
            </nav>
        </div>
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <h1 class="mt-4">Stock Barang</h1>
                    
                    <?php if(isset($_SESSION['pesan'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['pesan']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php 
                    unset($_SESSION['pesan']);
                    endif; 
                    ?>

                    <?php if(isset($_SESSION['foto_error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i> <?= $_SESSION['foto_error']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php 
                    unset($_SESSION['foto_error']);
                    endif; 
                    ?>

                    <div class="card mb-4">
                        <div class="card-header">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                <i class="fas fa-plus"></i> Tambah Barang
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="datatablesSimple" class="table table-bordered table-hover">
                                    <thead>
                                        <tr>
                                            <th style="width: 5%">No</th>
                                            <th style="width: 10%">Foto</th>
                                            <th style="width: 20%">Nama Barang</th>
                                            <th style="width: 12%">Kategori</th>
                                            <th style="width: 28%">Deskripsi</th>
                                            <th style="width: 10%">Stock</th>
                                            <th style="width: 15%">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $ambilsemuadatastock = mysqli_query($conn, "SELECT stock.*, kategori.nama_kategori 
                                                                                  FROM stock 
                                                                                  LEFT JOIN kategori ON stock.id_kategori = kategori.id_kategori 
                                                                                  ORDER BY stock.id DESC");
                                        $i = 1;
                                        while($data = mysqli_fetch_array($ambilsemuadatastock)){
                                        ?>
                                            <tr>
                                                <td class="align-middle"><?= $i++; ?></td>
                                                <td class="align-middle text-center">
                                                    <?php if($data['foto'] && file_exists("uploads/barang/" . $data['foto'])): ?>
                                                        <img src="uploads/barang/<?= $data['foto']; ?>" class="barang-foto" alt="Foto <?= htmlspecialchars($data['namabarang']); ?>">
                                                    <?php else: ?>
                                                        <div class="bg-light rounded p-2 d-inline-block">
                                                            <i class="fas fa-image fa-2x text-muted"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle"><strong><?= htmlspecialchars($data['namabarang']); ?></strong></td>
                                                <td class="align-middle">
                                                    <?php if($data['nama_kategori']): ?>
                                                        <span class="badge bg-secondary"><?= htmlspecialchars($data['nama_kategori']); ?></span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark">Tanpa Kategori</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle"><?= htmlspecialchars($data['deskripsi']); ?></td>
                                                <td class="align-middle">
                                                    <?php 
                                                    $stock = $data['stock'];
                                                    if($stock <= 2) {
                                                        echo '<span class="badge bg-danger fs-6">' . number_format($stock) . '</span>';
                                                    } elseif($stock <= 5) {
                                                        echo '<span class="badge bg-warning fs-6">' . number_format($stock) . '</span>';
                                                    } else {
                                                        echo '<span class="badge bg-success fs-6">' . number_format($stock) . '</span>';
                                                    }
                                                    ?>
                                                </td>
                                                <td class="align-middle">
                                                    <div class="btn-group" role="group">
                                                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewFoto<?= $data['id']; ?>" title="Lihat Foto">
                                                            <i class="fas fa-eye"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $data['id']; ?>" title="Edit Barang">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?= $data['id']; ?>" title="Hapus Barang">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>

                                            <!-- MODAL VIEW FOTO -->
                                            <div class="modal fade" id="viewFoto<?= $data['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header bg-info text-white">
                                                            <h5 class="modal-title">
                                                                <i class="fas fa-image me-2"></i> 
                                                                Foto <?= htmlspecialchars($data['namabarang']); ?>
                                                            </h5>
                                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <?php if($data['foto'] && file_exists("uploads/barang/" . $data['foto'])): ?>
                                                                <img src="uploads/barang/<?= $data['foto']; ?>" class="img-fluid rounded" style="max-height: 400px;" alt="Foto">
                                                                <div class="mt-3">
                                                                    <a href="uploads/barang/<?= $data['foto']; ?>" class="btn btn-primary btn-sm" target="_blank">
                                                                        <i class="fas fa-download"></i> Lihat Full Ukuran
                                                                    </a>
                                                                </div>
                                                            <?php else: ?>
                                                                <div class="py-5">
                                                                    <i class="fas fa-image fa-5x text-muted mb-3"></i>
                                                                    <p class="text-muted">Belum ada foto untuk barang ini</p>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- MODAL EDIT BARANG -->
                                            <div class="modal fade" id="edit<?= $data['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <form method="post" enctype="multipart/form-data">
                                                            <div class="modal-header bg-warning text-white">
                                                                <h5 class="modal-title">
                                                                    <i class="fas fa-edit me-2"></i>
                                                                    Edit Barang
                                                                </h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-bold">Nama Barang *</label>
                                                                            <input type="text" name="namabarang" value="<?= htmlspecialchars($data['namabarang']); ?>" class="form-control" required>
                                                                        </div>
                                                                        
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-bold">Kategori *</label>
                                                                            <select name="id_kategori" class="form-control" required>
                                                                                <option value="">-- Pilih Kategori --</option>
                                                                                <?php
                                                                                $query_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                                                                while($kategori = mysqli_fetch_assoc($query_kategori)){
                                                                                    $selected = ($kategori['id_kategori'] == $data['id_kategori']) ? 'selected' : '';
                                                                                    echo '<option value="'.$kategori['id_kategori'].'" '.$selected.'>'.htmlspecialchars($kategori['nama_kategori']).'</option>';
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                        </div>
                                                                        
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-bold">Stok *</label>
                                                                            <input type="number" name="stock" value="<?= $data['stock']; ?>" class="form-control" required>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-md-6">
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-bold">Foto Barang</label>
                                                                            <?php if($data['foto'] && file_exists("uploads/barang/" . $data['foto'])): ?>
                                                                                <div class="mb-2 text-center">
                                                                                    <img src="uploads/barang/<?= $data['foto']; ?>" class="foto-preview" alt="Current Foto">
                                                                                    <p class="small text-muted mt-1">Foto saat ini</p>
                                                                                </div>
                                                                            <?php endif; ?>
                                                                            <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewEditFoto(this, <?= $data['id']; ?>)">
                                                                            <div id="previewEdit<?= $data['id']; ?>" class="mt-2"></div>
                                                                            <small class="text-muted">Max 2MB (JPG, PNG, GIF, WEBP). Kosongkan jika tidak ingin mengganti foto.</small>
                                                                        </div>
                                                                    </div>
                                                                    
                                                                    <div class="col-12">
                                                                        <div class="mb-3">
                                                                            <label class="form-label fw-bold">Deskripsi *</label>
                                                                            <textarea name="deskripsi" class="form-control" rows="4" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                
                                                                <input type="hidden" name="idb" value="<?= $data['id']; ?>">
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" name="updatebarang" class="btn btn-warning">
                                                                    <i class="fas fa-save"></i> Update Barang
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- MODAL DELETE BARANG -->
                                            <div class="modal fade" id="delete<?= $data['id']; ?>" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <form method="post">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title">
                                                                    <i class="fas fa-trash me-2"></i>
                                                                    Hapus Barang
                                                                </h5>
                                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                                                                <p>Apakah Anda yakin ingin menghapus barang <strong><?= htmlspecialchars($data['namabarang']); ?></strong>?</p>
                                                                <p class="text-danger small">* Semua data barang masuk dan keluar yang terkait juga akan terpengaruh!</p>
                                                                <input type="hidden" name="idb" value="<?= $data['id']; ?>">
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                <button type="submit" name="hapusbarang" class="btn btn-danger">
                                                                    <i class="fas fa-trash"></i> Ya, Hapus
                                                                </button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        
                                        <?php if(mysqli_num_rows($ambilsemuadatastock) == 0): ?>
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                                                    <p class="text-muted">Belum ada data barang. Silahkan tambah barang terlebih dahulu.</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- MODAL TAMBAH BARANG -->
    <div class="modal fade" id="myModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="post" enctype="multipart/form-data">
                    <div class="modal-header bg-primary text-white">
                        <h4 class="modal-title">
                            <i class="fas fa-plus-circle me-2"></i>
                            Tambah Barang Baru
                        </h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Nama Barang *</label>
                                    <input type="text" name="namabarang" placeholder="Masukkan nama barang" class="form-control" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Kategori *</label>
                                    <select name="id_kategori" class="form-control" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php
                                        $query_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                        while($kategori = mysqli_fetch_assoc($query_kategori)){
                                            echo '<option value="'.$kategori['id_kategori'].'">'.htmlspecialchars($kategori['nama_kategori']).'</option>';
                                        }
                                        ?>
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Stok Awal *</label>
                                    <input type="number" name="stock" class="form-control" placeholder="Jumlah stok" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Foto Barang</label>
                                    <input type="file" name="foto" class="form-control" accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewTambahFoto(this)">
                                    <div id="previewTambah" class="mt-2"></div>
                                    <small class="text-muted">Max 2MB (JPG, PNG, GIF, WEBP). Kosongkan jika tidak ingin upload foto.</small>
                                </div>
                            </div>
                            
                            <div class="col-12">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">Deskripsi *</label>
                                    <textarea name="deskripsi" placeholder="Deskripsi barang" class="form-control" rows="4" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="addnewbarang" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Barang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
    
    <script>
    // Preview foto untuk tambah barang
    function previewTambahFoto(input) {
        var preview = document.getElementById('previewTambah');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" class="foto-preview" alt="Preview"><p class="small text-muted mt-1">Preview foto baru</p>';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.innerHTML = '';
        }
    }
    
    // Preview foto untuk edit barang
    function previewEditFoto(input, idBarang) {
        var previewDiv = document.getElementById('previewEdit' + idBarang);
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                previewDiv.innerHTML = '<img src="' + e.target.result + '" class="foto-preview" alt="Preview"><p class="small text-muted mt-1">Preview foto baru (akan mengganti foto lama)</p>';
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            previewDiv.innerHTML = '';
        }
    }
    </script>
</body>
</html>