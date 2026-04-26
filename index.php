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
                    <h1 class="mt-4">Stock Barang</h1>
                    
                    <?php if(isset($_SESSION['pesan'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            <?= $_SESSION['pesan']; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php 
                    unset($_SESSION['pesan']);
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
                                <table id="datatablesSimple" class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Barang</th>
                                            <th>Kategori</th>
                                            <th>Deskripsi</th>
                                            <th>Stock</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // PERBAIKAN: Query JOIN dengan kategori
                                        $ambilsemuadatastock = mysqli_query($conn, "SELECT stock.*, kategori.nama_kategori 
                                                                                  FROM stock 
                                                                                  LEFT JOIN kategori ON stock.id_kategori = kategori.id_kategori 
                                                                                  ORDER BY stock.id DESC");
                                        $i = 1;
                                        while($data = mysqli_fetch_array($ambilsemuadatastock)){
                                        ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= htmlspecialchars($data['namabarang']); ?></td>
                                                <td>
                                                    <?php if($data['nama_kategori']): ?>
                                                        <span class="badge bg-secondary"><?= htmlspecialchars($data['nama_kategori']); ?></span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark">Tanpa Kategori</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($data['deskripsi']); ?></td>
                                                <td><?= number_format($data['stock']); ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit<?= $data['id']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#delete<?= $data['id']; ?>">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>

                                            <!-- MODAL EDIT -->
                                            <div class="modal fade" id="edit<?= $data['id']; ?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="post">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Barang</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <input type="text" name="namabarang" value="<?= htmlspecialchars($data['namabarang']); ?>" class="form-control" required>
                                                                <br>
                                                                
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
                                                                <br>
                                                                
                                                                <textarea name="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($data['deskripsi']); ?></textarea>
                                                                <br>
                                                                
                                                                <input type="number" name="stock" value="<?= $data['stock']; ?>" class="form-control" required>
                                                                <br>
                                                                
                                                                <input type="hidden" name="idb" value="<?= $data['id']; ?>">
                                                                <button type="submit" name="updatebarang" class="btn btn-primary">Update</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- MODAL DELETE -->
                                            <div class="modal fade" id="delete<?= $data['id']; ?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="post">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Hapus Barang</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Yakin hapus <strong><?= htmlspecialchars($data['namabarang']); ?></strong>?</p>
                                                                <input type="hidden" name="idb" value="<?= $data['id']; ?>">
                                                                <button type="submit" name="hapusbarang" class="btn btn-danger">Hapus</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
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
    <div class="modal fade" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Barang</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="post">
                        <input type="text" name="namabarang" placeholder="Nama Barang" class="form-control" required>
                        <br>
                        
                        <select name="id_kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php
                            $query_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                            while($kategori = mysqli_fetch_assoc($query_kategori)){
                                echo '<option value="'.$kategori['id_kategori'].'">'.htmlspecialchars($kategori['nama_kategori']).'</option>';
                            }
                            ?>
                        </select>
                        <br>
                        
                        <textarea name="deskripsi" placeholder="Deskripsi Barang" class="form-control" rows="3" required></textarea>
                        <br>
                        
                        <input type="number" name="stock" class="form-control" placeholder="Stock" required>
                        <br>
                        
                        <button type="submit" name="addnewbarang" class="btn btn-primary">Submit</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="js/datatables-simple-demo.js"></script>
</body>
</html>