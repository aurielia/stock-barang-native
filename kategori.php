<?php
require 'function.php';
require 'cek.php';

// Cek apakah user adalah admin (opsional, tapi disarankan)
// if($_SESSION['role'] != 'admin') {
//     header('location:dashboard.php');
//     exit;
// }

// Tambah Kategori
if(isset($_POST['tambahkategori'])){
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $query = "INSERT INTO kategori (nama_kategori, deskripsi) VALUES ('$nama_kategori', '$deskripsi')";
    if(mysqli_query($conn, $query)){
        $_SESSION['pesan'] = "Kategori berhasil ditambahkan!";
    } else {
        $_SESSION['pesan'] = "Gagal menambahkan kategori!";
    }
    header('location:kategori.php');
    exit;
}

// Edit Kategori
if(isset($_POST['editkategori'])){
    $id_kategori = $_POST['id_kategori'];
    $nama_kategori = mysqli_real_escape_string($conn, $_POST['nama_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    
    $query = "UPDATE kategori SET nama_kategori='$nama_kategori', deskripsi='$deskripsi' WHERE id_kategori='$id_kategori'";
    if(mysqli_query($conn, $query)){
        $_SESSION['pesan'] = "Kategori berhasil diupdate!";
    } else {
        $_SESSION['pesan'] = "Gagal mengupdate kategori!";
    }
    header('location:kategori.php');
    exit;
}

// Hapus Kategori
if(isset($_POST['hapuskategori'])){
    $id_kategori = $_POST['id_kategori'];
    
    // Cek apakah ada barang yang menggunakan kategori ini
    $check = mysqli_query($conn, "SELECT COUNT(*) as total FROM stock WHERE id_kategori='$id_kategori'");
    $data = mysqli_fetch_assoc($check);
    
    if($data['total'] > 0){
        $_SESSION['pesan'] = "Tidak bisa hapus! Masih ada ".$data['total']." barang menggunakan kategori ini.";
    } else {
        $query = "DELETE FROM kategori WHERE id_kategori='$id_kategori'";
        if(mysqli_query($conn, $query)){
            $_SESSION['pesan'] = "Kategori berhasil dihapus!";
        } else {
            $_SESSION['pesan'] = "Gagal menghapus kategori!";
        }
    }
    header('location:kategori.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Manajemen Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>
<body class="sb-nav-fixed">
    <!-- Navbar dan Sidebar (copy dari index.php) -->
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
                        <a class="nav-link" href="index.php">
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
                    <h1 class="mt-4">Manajemen Kategori</h1>
                    
                    <?php if(isset($_SESSION['pesan'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <?= $_SESSION['pesan']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php unset($_SESSION['pesan']); endif; ?>

                    <div class="row">
                        <!-- Form Tambah Kategori -->
                        <div class="col-md-4">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <i class="fas fa-plus me-1"></i>
                                    Tambah Kategori Baru
                                </div>
                                <div class="card-body">
                                    <form method="post">
                                        <div class="mb-3">
                                            <label for="nama_kategori" class="form-label">Nama Kategori *</label>
                                            <input type="text" class="form-control" id="nama_kategori" name="nama_kategori" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="deskripsi" class="form-label">Deskripsi</label>
                                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"></textarea>
                                        </div>
                                        <button type="submit" name="tambahkategori" class="btn btn-primary">Simpan</button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Kategori -->
                        <div class="col-md-8">
                            <div class="card mb-4">
                                <div class="card-header bg-success text-white">
                                    <i class="fas fa-list me-1"></i>
                                    Daftar Kategori
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="datatablesSimple">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>Nama Kategori</th>
                                                    <th>Deskripsi</th>
                                                    <th>Jumlah Barang</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query = "SELECT k.*, COUNT(s.id) as jumlah_barang 
                                                          FROM kategori k 
                                                          LEFT JOIN stock s ON k.id_kategori = s.id_kategori 
                                                          GROUP BY k.id_kategori 
                                                          ORDER BY k.nama_kategori ASC";
                                                $result = mysqli_query($conn, $query);
                                                $no = 1;
                                                while($row = mysqli_fetch_assoc($result)):
                                                ?>
                                                <tr>
                                                    <td><?= $no++; ?></td>
                                                    <td><strong><?= htmlspecialchars($row['nama_kategori']); ?></strong></td>
                                                    <td><?= htmlspecialchars($row['deskripsi']); ?></td>
                                                    <td>
                                                        <span class="badge bg-info"><?= $row['jumlah_barang']; ?> barang</span>
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $row['id_kategori']; ?>">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteModal<?= $row['id_kategori']; ?>">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </button>
                                                    </td>
                                                </tr>

                                                <!-- MODAL EDIT -->
                                                <div class="modal fade" id="editModal<?= $row['id_kategori']; ?>">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form method="post">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Edit Kategori</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <input type="hidden" name="id_kategori" value="<?= $row['id_kategori']; ?>">
                                                                    <div class="mb-3">
                                                                        <label>Nama Kategori</label>
                                                                        <input type="text" name="nama_kategori" class="form-control" value="<?= htmlspecialchars($row['nama_kategori']); ?>" required>
                                                                    </div>
                                                                    <div class="mb-3">
                                                                        <label>Deskripsi</label>
                                                                        <textarea name="deskripsi" class="form-control" rows="3"><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" name="editkategori" class="btn btn-primary">Update</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- MODAL DELETE -->
                                                <div class="modal fade" id="deleteModal<?= $row['id_kategori']; ?>">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form method="post">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Hapus Kategori</h5>
                                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Yakin hapus kategori <strong><?= htmlspecialchars($row['nama_kategori']); ?></strong>?</p>
                                                                    <?php if($row['jumlah_barang'] > 0): ?>
                                                                        <div class="alert alert-danger">
                                                                            <i class="fas fa-exclamation-triangle"></i> 
                                                                            Kategori ini masih digunakan oleh <strong><?= $row['jumlah_barang']; ?> barang</strong>. Tidak bisa dihapus!
                                                                        </div>
                                                                    <?php endif; ?>
                                                                    <input type="hidden" name="id_kategori" value="<?= $row['id_kategori']; ?>">
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                    <?php if($row['jumlah_barang'] == 0): ?>
                                                                        <button type="submit" name="hapuskategori" class="btn btn-danger">Hapus</button>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php endwhile; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
</body>
</html>