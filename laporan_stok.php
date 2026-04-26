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
        <title>Laporan Stok Barang</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            @media print {
                .no-print, .sb-topnav, #layoutSidenav_nav, .card-header .btn, .aksi-print, .breadcrumb, footer {
                    display: none !important;
                }
                #layoutSidenav_content {
                    margin-left: 0 !important;
                }
                .card {
                    border: none !important;
                    box-shadow: none !important;
                }
                body {
                    padding: 0 !important;
                    margin: 0 !important;
                }
                .print-header {
                    display: block !important;
                    text-align: center;
                    margin-bottom: 20px;
                }
                table {
                    width: 100%;
                    border-collapse: collapse;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 8px;
                }
                .table-foto-img {
                    width: 30px;
                    height: 30px;
                }
            }
            .print-header {
                display: none;
            }
            .badge-stok-rendah {
                background-color: #dc3545;
                color: white;
                padding: 3px 8px;
                border-radius: 12px;
                font-size: 11px;
            }
            .badge-stok-cukup {
                background-color: #ffc107;
                color: black;
                padding: 3px 8px;
                border-radius: 12px;
                font-size: 11px;
            }
            .badge-stok-banyak {
                background-color: #28a745;
                color: white;
                padding: 3px 8px;
                border-radius: 12px;
                font-size: 11px;
            }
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
                display: flex;
                align-items: center;
                justify-content: center;
                background-color: #f8f9fa;
                border-radius: 8px;
                color: #adb5bd;
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark no-print">
            <a class="navbar-brand ps-3" href="dashboard.php">Richard's Lab</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav" class="no-print">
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
                            <a class="nav-link active" href="laporan_stok.php">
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
                        <div class="print-header">
                            <h2>LAPORAN STOK BARANG</h2>
                            <p>Richard's Lab</p>
                            <p>Tanggal: <?= date('d-m-Y H:i:s'); ?></p>
                            <hr>
                        </div>

                        <h1 class="mt-4">Laporan Stok Barang</h1>
                        <ol class="breadcrumb mb-4 no-print">
                            <li class="breadcrumb-item active">Laporan lengkap stok barang dengan fitur export dan print</li>
                        </ol>

                        <?php if(isset($_SESSION['pesan'])): ?>
                            <div class="alert alert-success alert-dismissible fade show mt-3 no-print" role="alert">
                                <?= $_SESSION['pesan']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php 
                        unset($_SESSION['pesan']);
                        endif; 
                        ?>

                        <!-- FILTER & EXPORT BUTTONS -->
                        <div class="card mb-4 no-print">
                            <div class="card-header">
                                <i class="fas fa-filter me-1"></i>
                                Filter & Export
                            </div>
                            <div class="card-body">
                                <form method="get" class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Filter Stok</label>
                                        <select name="filter" class="form-control">
                                            <option value="all" <?= (isset($_GET['filter']) && $_GET['filter'] == 'all') ? 'selected' : ''; ?>>Semua Barang</option>
                                            <option value="low" <?= (isset($_GET['filter']) && $_GET['filter'] == 'low') ? 'selected' : ''; ?>>Stok Menipis (≤5)</option>
                                            <option value="critical" <?= (isset($_GET['filter']) && $_GET['filter'] == 'critical') ? 'selected' : ''; ?>>Stok Kritis (≤2)</option>
                                            <option value="high" <?= (isset($_GET['filter']) && $_GET['filter'] == 'high') ? 'selected' : ''; ?>>Stok Banyak (≥20)</option>
                                        </select>
                                    </div>
                                    
                                    <!-- FILTER KATEGORI -->
                                    <div class="col-md-3">
                                        <label class="form-label">Filter Kategori</label>
                                        <select name="kategori" class="form-control">
                                            <option value="all">Semua Kategori</option>
                                            <?php
                                            $query_kategori = mysqli_query($conn, "SELECT * FROM kategori ORDER BY nama_kategori ASC");
                                            if(mysqli_num_rows($query_kategori) > 0){
                                                while($kat = mysqli_fetch_assoc($query_kategori)){
                                                    $selected = (isset($_GET['kategori']) && $_GET['kategori'] == $kat['id_kategori']) ? 'selected' : '';
                                                    echo '<option value="'.$kat['id_kategori'].'" '.$selected.'>'.htmlspecialchars($kat['nama_kategori']).'</option>';
                                                }
                                            } else {
                                                echo '<option value="">Belum ada kategori</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    
                                    <div class="col-md-2">
                                        <label class="form-label">Cari Barang</label>
                                        <input type="text" name="search" class="form-control" placeholder="Nama barang..." value="<?= isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary me-2">
                                            <i class="fas fa-search"></i> Filter
                                        </button>
                                        <a href="laporan_stok.php" class="btn btn-secondary">
                                            <i class="fas fa-sync"></i> Reset
                                        </a>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end justify-content-end">
                                        <button onclick="window.print()" class="btn btn-info me-2">
                                            <i class="fas fa-print"></i> Print
                                        </button>
                                        <a href="export_stok_excel.php?<?= isset($_GET['filter']) ? 'filter='.$_GET['filter'] : '' ?><?= isset($_GET['search']) ? '&search='.$_GET['search'] : '' ?><?= isset($_GET['kategori']) && $_GET['kategori'] != 'all' ? '&kategori='.$_GET['kategori'] : '' ?>" class="btn btn-success">
                                            <i class="fas fa-file-excel"></i> Export Excel
                                        </a>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <!-- CARD LAPORAN STOK -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-table me-1"></i>
                                Data Stok Barang
                                <span class="float-end">
                                    Total Barang: 
                                    <strong>
                                        <?php
                                        // MEMBANGUN FILTER SQL
                                        $filter_sql = "1=1";
                                        
                                        // Filter stok
                                        if(isset($_GET['filter'])) {
                                            if($_GET['filter'] == 'low') {
                                                $filter_sql = "stock <= 5";
                                            } elseif($_GET['filter'] == 'critical') {
                                                $filter_sql = "stock <= 2";
                                            } elseif($_GET['filter'] == 'high') {
                                                $filter_sql = "stock >= 20";
                                            }
                                        }
                                        
                                        // Filter kategori
                                        if(isset($_GET['kategori']) && $_GET['kategori'] != 'all') {
                                            $kategori = mysqli_real_escape_string($conn, $_GET['kategori']);
                                            $filter_sql .= " AND stock.id_kategori = '$kategori'";
                                        }
                                        
                                        // Filter pencarian
                                        if(isset($_GET['search']) && !empty($_GET['search'])) {
                                            $search = mysqli_real_escape_string($conn, $_GET['search']);
                                            $filter_sql .= " AND namabarang LIKE '%$search%'";
                                        }
                                        
                                        $query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM stock WHERE $filter_sql");
                                        $total_filtered = mysqli_fetch_assoc($query_total)['total'];
                                        echo $total_filtered;
                                        ?>
                                    </strong>
                                </span>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="laporanTable">
                                        <thead>
                                            <tr style="background-color: #0d6efd; color: white;">
                                                <th style="width: 5%">No</th>
                                                <th style="width: 8%">Foto</th>
                                                <th style="width: 8%">ID Barang</th>
                                                <th style="width: 20%">Nama Barang</th>
                                                <th style="width: 12%">Kategori</th>
                                                <th style="width: 25%">Deskripsi</th>
                                                <th style="width: 10%">Stok</th>
                                                <th style="width: 12%">Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        // Query utama DENGAN JOIN KATEGORI
                                        $query = "SELECT stock.*, kategori.nama_kategori 
                                                FROM stock 
                                                LEFT JOIN kategori ON stock.id_kategori = kategori.id_kategori 
                                                WHERE $filter_sql 
                                                ORDER BY 
                                                    CASE 
                                                        WHEN stock.stock <= 2 THEN 1
                                                        WHEN stock.stock <= 5 THEN 2
                                                        ELSE 3
                                                    END, 
                                                    stock.namabarang ASC";
                                        $result = mysqli_query($conn, $query);
                                        $no = 1;
                                        $total_stok_semua = 0;
                                        $total_barang_rendah = 0;
                                        $total_barang_kritis = 0;

                                        while($data = mysqli_fetch_assoc($result)):
                                            $total_stok_semua += $data['stock'];
                                            if($data['stock'] <= 5) $total_barang_rendah++;
                                            if($data['stock'] <= 2) $total_barang_kritis++;
                                            
                                            // Tentukan status dan badge
                                            if($data['stock'] <= 2) {
                                                $status = '<span class="badge-stok-rendah">⚠️ Kritis</span>';
                                                $row_class = 'table-danger';
                                            } elseif($data['stock'] <= 5) {
                                                $status = '<span class="badge-stok-cukup">⚠️ Menipis</span>';
                                                $row_class = 'table-warning';
                                            } else {
                                                $status = '<span class="badge-stok-banyak">✓ Aman</span>';
                                                $row_class = '';
                                            }
                                        ?>
                                            <tr class="<?= $row_class; ?>">
                                                <td class="align-middle"><?= $no++; ?></td>
                                                <td class="align-middle text-center">
                                                    <?php if($data['foto'] && file_exists("uploads/barang/" . $data['foto'])): ?>
                                                        <img src="uploads/barang/<?= $data['foto']; ?>" class="table-foto-img" alt="Foto <?= htmlspecialchars($data['namabarang']); ?>">
                                                    <?php else: ?>
                                                        <div class="foto-placeholder mx-auto">
                                                            <i class="fas fa-image fa-lg"></i>
                                                        </div>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle"><?= $data['id']; ?></td>
                                                <td class="align-middle"><strong><?= htmlspecialchars($data['namabarang']); ?></strong></td>
                                                <td class="align-middle">
                                                    <?php if($data['nama_kategori']): ?>
                                                        <span class="badge bg-secondary"><?= htmlspecialchars($data['nama_kategori']); ?></span>
                                                    <?php else: ?>
                                                        <span class="badge bg-light text-dark">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="align-middle"><?= htmlspecialchars($data['deskripsi']); ?></td>
                                                <td class="align-middle"><strong><?= number_format($data['stock']); ?></strong></td>
                                                <td class="align-middle"><?= $status; ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                        
                                        <?php if(mysqli_num_rows($result) == 0): ?>
                                            <tr>
                                                <td colspan="8" class="text-center py-5">
                                                    <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                                                    <p class="text-muted">Tidak ada data yang ditemukan</p>
                                                </td>
                                            </tr>
                                        <?php endif; ?>
                                        </tbody>
                                        <tfoot style="background-color: #f8f9fa;">
                                            <tr>
                                                <th colspan="6" class="text-end">TOTAL KESELURUHAN:</th>
                                                <th colspan="2"><?= number_format($total_stok_semua); ?> unit</th>
                                            </tr>
                                            <tr>
                                                <th colspan="6" class="text-end">Barang Stok Menipis (≤5):</th>
                                                <th colspan="2"><?= $total_barang_rendah; ?> barang</th>
                                            </tr>
                                            <tr>
                                                <th colspan="6" class="text-end">Barang Stok Kritis (≤2):</th>
                                                <th colspan="2" class="text-danger"><?= $total_barang_kritis; ?> barang</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- RINGKASAN STATISTIK -->
                        <div class="row no-print">
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Total Jenis Barang</div>
                                                <div class="h2"><?= $total_filtered; ?></div>
                                            </div>
                                            <div><i class="fas fa-boxes fa-2x"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Total Unit Stok</div>
                                                <div class="h2"><?= number_format($total_stok_semua); ?></div>
                                            </div>
                                            <div><i class="fas fa-cubes fa-2x"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Stok Menipis (≤5)</div>
                                                <div class="h2"><?= $total_barang_rendah; ?></div>
                                            </div>
                                            <div><i class="fas fa-exclamation-triangle fa-2x"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-danger text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Stok Kritis (≤2)</div>
                                                <div class="h2"><?= $total_barang_kritis; ?></div>
                                            </div>
                                            <div><i class="fas fa-skull-crosswalk fa-2x"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- FOOTER UNTUK PRINT -->
                        <div class="print-header" style="margin-top: 30px;">
                            <hr>
                            <p style="font-size: 12px;">Dicetak pada: <?= date('d-m-Y H:i:s'); ?> | Sistem Manajemen Stok Barang Richard's Lab</p>
                        </div>

                    </div>
                </main>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        
        <script>
            // Inisialisasi DataTable
            if (document.getElementById('laporanTable')) {
                new simpleDatatables.DataTable('#laporanTable', {
                    perPage: 25,
                    perPageSelect: [10, 25, 50, 100],
                    labels: {
                        placeholder: "Cari...",
                        perPage: "Data per halaman",
                        noRows: "Tidak ada data",
                        info: "Menampilkan {start} sampai {end} dari {rows} barang"
                    }
                });
            }
            
            // Konfirmasi sebelum print
            document.querySelectorAll('.btn-print').forEach(btn => {
                btn.addEventListener('click', function() {
                    window.print();
                });
            });
        </script>
    </body>
</html>