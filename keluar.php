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
        <style>
            .table-foto-img {
                width: 45px;
                height: 45px;
                object-fit: cover;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            }
            .foto-placeholder {
                width: 45px;
                height: 45px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: #f8f9fa;
                border-radius: 8px;
                color: #adb5bd;
            }
            .modal-foto-preview {
                max-width: 200px;
                max-height: 200px;
                border-radius: 10px;
                box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            }
            .badge-stok-warning {
                background-color: #ffc107;
                color: #000;
            }
            .badge-stok-danger {
                background-color: #dc3545;
                color: #fff;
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
                            <a class="nav-link active" href="keluar.php">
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
                                <i class="fas fa-check-circle me-2"></i> <?= $_SESSION['pesan']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php 
                        unset($_SESSION['pesan']);
                        endif; 
                        ?>

                        <div class="card mb-4">
                            <div class="card-header">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#myModal">
                                    <i class="fas fa-minus-circle"></i> Tambah Barang Keluar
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
                                                <th style="width: 10%">Qty Keluar</th>
                                                <th style="width: 20%">Penerima</th>
                                                <th style="width: 15%">Tanggal Keluar</th>
                                                <th style="width: 20%">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $ambilsemuadatakeluar = mysqli_query($conn, "SELECT keluar.*, stock.namabarang, stock.foto, stock.stock as stok_tersedia FROM keluar JOIN stock ON keluar.idbarang = stock.id ORDER BY keluar.tanggal DESC");
                                                $no = 1;
                                                while($data = mysqli_fetch_array($ambilsemuadatakeluar)){
                                                    // Tentukan class badge untuk stok
                                                    $stok_tersedia = $data['stok_tersedia'];
                                                    if($stok_tersedia <= 2) {
                                                        $stok_badge = '<span class="badge bg-danger">Stok Tersedia: ' . $stok_tersedia . '</span>';
                                                    } elseif($stok_tersedia <= 5) {
                                                        $stok_badge = '<span class="badge bg-warning text-dark">Stok Tersedia: ' . $stok_tersedia . '</span>';
                                                    } else {
                                                        $stok_badge = '<span class="badge bg-success">Stok Tersedia: ' . $stok_tersedia . '</span>';
                                                    }
                                            ?>
                                                <tr>
                                                    <td class="align-middle"><?= $no++; ?></td>
                                                    <td class="align-middle text-center">
                                                        <?php if($data['foto'] && file_exists("uploads/barang/" . $data['foto'])): ?>
                                                            <img src="uploads/barang/<?= $data['foto']; ?>" class="table-foto-img" alt="Foto <?= htmlspecialchars($data['namabarang']); ?>">
                                                        <?php else: ?>
                                                            <div class="foto-placeholder">
                                                                <i class="fas fa-image fa-lg"></i>
                                                            </div>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="align-middle">
                                                        <strong><?= htmlspecialchars($data['namabarang']); ?></strong>
                                                        <br>
                                                        <small><?= $stok_badge; ?></small>
                                                    </td>
                                                    <td class="align-middle">
                                                        <span class="badge bg-warning text-dark fs-6">- <?= number_format($data['qty']); ?></span>
                                                    </td>
                                                    <td class="align-middle"><?= htmlspecialchars($data['penerima']); ?></td>
                                                    <td class="align-middle"><?= date('d-m-Y H:i', strtotime($data['tanggal'])); ?></td>
                                                    <td class="align-middle">
                                                        <div class="btn-group" role="group">
                                                            <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#viewFotoKeluar<?= $data['idkeluar']; ?>" title="Lihat Foto Barang">
                                                                <i class="fas fa-eye"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editKeluar<?= $data['idkeluar']; ?>" title="Edit Barang Keluar">
                                                                <i class="fas fa-edit"></i>
                                                            </button>
                                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteKeluar<?= $data['idkeluar']; ?>" title="Hapus Barang Keluar">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                                
                                                <!-- MODAL VIEW FOTO BARANG -->
                                                <div class="modal fade" id="viewFotoKeluar<?= $data['idkeluar']; ?>" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-info text-white">
                                                                <h5 class="modal-title">
                                                                    <i class="fas fa-image me-2"></i> 
                                                                    Foto Barang: <?= htmlspecialchars($data['namabarang']); ?>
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

                                                <!-- MODAL EDIT BARANG KELUAR -->
                                                <div class="modal fade" id="editKeluar<?= $data['idkeluar']; ?>" tabindex="-1">
                                                    <div class="modal-dialog">
                                                        <div class="modal-content">
                                                            <form method="post">
                                                                <div class="modal-header bg-warning text-white">
                                                                    <h5 class="modal-title">
                                                                        <i class="fas fa-edit me-2"></i>
                                                                        Edit Barang Keluar
                                                                    </h5>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold">Pilih Barang</label>
                                                                        <select name="barangnya" class="form-control" required>
                                                                            <option value="">-- Pilih Barang --</option>
                                                                            <?php
                                                                            $ambilsemuadatanya = mysqli_query($conn, "SELECT * FROM stock ORDER BY namabarang ASC");
                                                                            while($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
                                                                                $namabarang = $fetcharray['namabarang'];
                                                                                $idbarang = $fetcharray['id'];
                                                                                $stock = $fetcharray['stock'];
                                                                                $selected = ($idbarang == $data['idbarang']) ? 'selected' : '';
                                                                            ?>
                                                                                <option value="<?= $idbarang; ?>" <?= $selected; ?>>
                                                                                    <?= htmlspecialchars($namabarang); ?> (Stok: <?= number_format($stock); ?>)
                                                                                </option>
                                                                            <?php
                                                                            }
                                                                            ?>
                                                                        </select>
                                                                    </div>
                                                                    
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold">Quantity</label>
                                                                        <input type="number" name="qty" class="form-control" placeholder="Quantity" value="<?= $data['qty']; ?>" required>
                                                                    </div>
                                                                    
                                                                    <div class="mb-3">
                                                                        <label class="form-label fw-bold">Penerima</label>
                                                                        <input type="text" name="penerima" class="form-control" placeholder="Penerima" value="<?= htmlspecialchars($data['penerima']); ?>" required>
                                                                    </div>
                                                                    
                                                                    <input type="hidden" name="idkeluar" value="<?= $data['idkeluar']; ?>">
                                                                    <input type="hidden" name="idbarang_lama" value="<?= $data['idbarang']; ?>">
                                                                    <input type="hidden" name="qty_lama" value="<?= $data['qty']; ?>">
                                                                    
                                                                    <div class="alert alert-info">
                                                                        <i class="fas fa-info-circle me-2"></i>
                                                                        <strong>Info:</strong> Edit akan menyesuaikan stok barang secara otomatis!
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-warning" name="editbarangkeluar">
                                                                        <i class="fas fa-save"></i> Update
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- MODAL DELETE BARANG KELUAR -->
                                                <div class="modal fade" id="deleteKeluar<?= $data['idkeluar']; ?>" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <form method="post">
                                                                <div class="modal-header bg-danger text-white">
                                                                    <h5 class="modal-title">
                                                                        <i class="fas fa-trash me-2"></i>
                                                                        Hapus Barang Keluar
                                                                    </h5>
                                                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <div class="text-center mb-3">
                                                                        <i class="fas fa-exclamation-triangle fa-3x text-danger"></i>
                                                                    </div>
                                                                    <p class="text-center">Yakin hapus data barang keluar <strong><?= htmlspecialchars($data['namabarang']); ?></strong>?</p>
                                                                    <div class="alert alert-warning">
                                                                        <ul class="mb-0">
                                                                            <li>Quantity: <strong><?= number_format($data['qty']); ?></strong></li>
                                                                            <li>Penerima: <strong><?= htmlspecialchars($data['penerima']); ?></strong></li>
                                                                        </ul>
                                                                    </div>
                                                                    <div class="alert alert-success">
                                                                        <i class="fas fa-info-circle me-2"></i>
                                                                        <strong>Info:</strong> Stok barang akan bertambah <?= number_format($data['qty']); ?>!
                                                                    </div>
                                                                    <input type="hidden" name="idkeluar" value="<?= $data['idkeluar']; ?>">
                                                                    <input type="hidden" name="idbarang" value="<?= $data['idbarang']; ?>">
                                                                    <input type="hidden" name="qty" value="<?= $data['qty']; ?>">
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                                    <button type="submit" class="btn btn-danger" name="hapusbarangkeluar">
                                                                        <i class="fas fa-trash"></i> Ya, Hapus
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php
                                                }
                                            ?>
                                            
                                            <?php if(mysqli_num_rows($ambilsemuadatakeluar) == 0): ?>
                                                <tr>
                                                    <td colspan="7" class="text-center py-5">
                                                        <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                                                        <p class="text-muted">Belum ada data barang keluar</p>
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

        <!-- MODAL TAMBAH BARANG KELUAR -->
        <div class="modal fade" id="myModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h4 class="modal-title">
                            <i class="fas fa-minus-circle me-2"></i>
                            Tambah Barang Keluar
                        </h4>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Pilih Barang</label>
                                <select name="barangnya" id="selectBarang" class="form-control" required>
                                    <option value="">-- Pilih Barang --</option>
                                    <?php
                                    $ambilsemuadatanya = mysqli_query($conn, "SELECT stock.*, kategori.nama_kategori 
                                                                              FROM stock 
                                                                              LEFT JOIN kategori ON stock.id_kategori = kategori.id_kategori 
                                                                              ORDER BY stock.namabarang ASC");
                                    while($fetcharray = mysqli_fetch_array($ambilsemuadatanya)){
                                        $namabarang = $fetcharray['namabarang'];
                                        $idbarang = $fetcharray['id'];
                                        $stock = $fetcharray['stock'];
                                        $kategori = $fetcharray['nama_kategori'];
                                        $stok_class = ($stock <= 2) ? 'text-danger' : (($stock <= 5) ? 'text-warning' : 'text-success');
                                    ?>
                                        <option value="<?= $idbarang; ?>" data-stok="<?= $stock; ?>">
                                            <?= htmlspecialchars($namabarang); ?> 
                                            <?php if($kategori): ?>(<?= htmlspecialchars($kategori); ?>)<?php endif; ?> 
                                            - Stok: <?= number_format($stock); ?>
                                        </option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Quantity</label>
                                <input type="number" name="qty" id="qtyKeluar" class="form-control" placeholder="Masukkan jumlah barang" required>
                                <small id="stokWarning" class="text-danger d-none">Jumlah melebihi stok tersedia!</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold">Penerima</label>
                                <input type="text" name="penerima" class="form-control" placeholder="Nama penerima" required>
                            </div>
                            
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Peringatan:</strong> Pastikan stok mencukupi sebelum mengeluarkan barang!
                            </div>
                            
                            <div class="modal-footer px-0 pb-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary" name="barangkeluar" id="btnSubmit">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                            </div>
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
        
        <script>
            // Inisialisasi DataTable
            if (document.getElementById('datatablesSimple')) {
                new simpleDatatables.DataTable('#datatablesSimple', {
                    perPage: 10,
                    perPageSelect: [10, 25, 50, 100],
                    labels: {
                        placeholder: "Cari...",
                        perPage: "Data per halaman",
                        noRows: "Tidak ada data",
                        info: "Menampilkan {start} sampai {end} dari {rows} barang keluar"
                    }
                });
            }
            
            // Validasi stok sebelum submit
            document.addEventListener('DOMContentLoaded', function() {
                const selectBarang = document.getElementById('selectBarang');
                const qtyInput = document.getElementById('qtyKeluar');
                const stokWarning = document.getElementById('stokWarning');
                const btnSubmit = document.getElementById('btnSubmit');
                
                function validateStok() {
                    if (selectBarang && qtyInput) {
                        const selectedOption = selectBarang.options[selectBarang.selectedIndex];
                        const stokTersedia = selectedOption ? parseInt(selectedOption.getAttribute('data-stok')) : 0;
                        const qty = parseInt(qtyInput.value) || 0;
                        
                        if (qty > stokTersedia && stokTersedia > 0) {
                            stokWarning.classList.remove('d-none');
                            btnSubmit.disabled = true;
                        } else {
                            stokWarning.classList.add('d-none');
                            btnSubmit.disabled = false;
                        }
                    }
                }
                
                if (selectBarang) selectBarang.addEventListener('change', validateStok);
                if (qtyInput) qtyInput.addEventListener('keyup', validateStok);
                if (qtyInput) qtyInput.addEventListener('change', validateStok);
            });
        </script>
    </body>
</html>