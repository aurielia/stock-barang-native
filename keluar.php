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
        <title>Barang Keluar</title>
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
                        <h1 class="mt-4">Barang Keluar</h1>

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
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                                    <i class="fas fa-minus-circle"></i> Tambah Barang Keluar
                                </button>
                            </div>
                            <div class="card-body">
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Barang</th>
                                            <th>Qty Keluar</th>
                                            <th>Penerima</th>
                                            <th>Tanggal Keluar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $ambilsemuadatakeluar = mysqli_query($conn, "SELECT keluar.*, stock.namabarang FROM keluar JOIN stock ON keluar.idbarang = stock.id ORDER BY keluar.tanggal DESC");
                                            $no = 1;
                                            while($data = mysqli_fetch_array($ambilsemuadatakeluar)){
                                        ?>
                                            <tr>
                                                <td><?= $no++; ?></td>
                                                <td><?= $data['namabarang']; ?></td>
                                                <td><?= $data['qty']; ?></td>
                                                <td><?= $data['penerima']; ?></td>
                                                <td><?= date('d-m-Y H:i', strtotime($data['tanggal'])); ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editKeluar<?= $data['idkeluar']; ?>">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteKeluar<?= $data['idkeluar']; ?>">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </td>
                                            </tr>
                                            
                                            <!-- MODAL EDIT BARANG KELUAR -->
                                            <div class="modal fade" id="editKeluar<?= $data['idkeluar']; ?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="post">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Edit Barang Keluar</h5>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <select name="barangnya" class="form-control" required>
                                                                    <option value="">-- Pilih Barang --</option>
                                                                    <?php
                                                                    $ambilsemuadatanya = mysqli_query($conn, "SELECT * FROM stock ORDER BY namabarang ASC");
                                                                    while($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
                                                                        $namabarang = $fetcharray['namabarang'];
                                                                        $idbarang = $fetcharray['id'];
                                                                        $selected = ($idbarang == $data['idbarang']) ? 'selected' : '';
                                                                    ?>
                                                                        <option value="<?= $idbarang; ?>" <?= $selected; ?>><?= $namabarang; ?> (Stok: <?= $fetcharray['stock']; ?>)</option>
                                                                    <?php
                                                                    }
                                                                    ?>
                                                                </select>
                                                                <br>
                                                                <input type="number" name="qty" class="form-control" placeholder="Quantity" value="<?= $data['qty']; ?>" required>
                                                                <br>
                                                                <input type="text" name="penerima" class="form-control" placeholder="Penerima" value="<?= $data['penerima']; ?>" required>
                                                                <br>
                                                                <input type="hidden" name="idkeluar" value="<?= $data['idkeluar']; ?>">
                                                                <input type="hidden" name="idbarang_lama" value="<?= $data['idbarang']; ?>">
                                                                <input type="hidden" name="qty_lama" value="<?= $data['qty']; ?>">
                                                                <div class="alert alert-info">
                                                                    <strong>Info:</strong> Edit akan menyesuaikan stok barang secara otomatis!
                                                                </div>
                                                                <button type="submit" class="btn btn-primary" name="editbarangkeluar">Update</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- MODAL DELETE BARANG KELUAR -->
                                            <div class="modal fade" id="deleteKeluar<?= $data['idkeluar']; ?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <form method="post">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title">Hapus Barang Keluar</h5>
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Yakin hapus data barang keluar <b><?= $data['namabarang']; ?></b>?</p>
                                                                <ul>
                                                                    <li>Quantity: <b><?= $data['qty']; ?></b></li>
                                                                    <li>Penerima: <b><?= $data['penerima']; ?></b></li>
                                                                </ul>
                                                                <p class="text-danger"><strong>Peringatan:</strong> Stok barang akan bertambah <?= $data['qty']; ?>!</p>
                                                                <input type="hidden" name="idkeluar" value="<?= $data['idkeluar']; ?>">
                                                                <input type="hidden" name="idbarang" value="<?= $data['idbarang']; ?>">
                                                                <input type="hidden" name="qty" value="<?= $data['qty']; ?>">
                                                                <br>
                                                                <button type="submit" class="btn btn-danger" name="hapusbarangkeluar">Hapus</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                            }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </div>

        <!-- MODAL TAMBAH BARANG KELUAR -->
        <div class="modal fade" id="myModal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">Tambah Barang Keluar</h4>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <form method="post">
                            <select name="barangnya" class="form-control" required>
                                <option value="">-- Pilih Barang --</option>
                                <?php
                                $ambilsemuadatanya = mysqli_query($conn, "SELECT * FROM stock ORDER BY namabarang ASC");
                                while($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
                                    $namabarang = $fetcharray['namabarang'];
                                    $idbarang = $fetcharray['id'];
                                    $stock = $fetcharray['stock'];
                                ?>
                                    <option value="<?= $idbarang; ?>"><?= $namabarang; ?> (Stok: <?= $stock; ?>)</option>
                                <?php
                                }
                                ?>
                            </select>
                            <br>
                            <input type="number" name="qty" class="form-control" placeholder="Quantity" required>
                            <br>
                            <input type="text" name="penerima" class="form-control" placeholder="Penerima" required>
                            <br>
                            <button type="submit" class="btn btn-primary" name="barangkeluar">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script src="js/datatables-simple-demo.js"></script>
        
        <!-- jQuery & Bootstrap JS untuk modal -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html> 