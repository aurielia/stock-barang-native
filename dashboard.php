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
        <title>Dashboard - Stok Barang</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <!-- Chart.js untuk grafik -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <!-- Navbar Brand-->
            <a class="navbar-brand ps-3" href="index.php">Richard's Lab</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Core</div>
                            <a class="nav-link active" href="dashboard.php">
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
                        <h1 class="mt-4">Dashboard</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Selamat datang di sistem manajemen stok barang</li>
                        </ol>

                        <!-- STATISTIK CARDS -->
                        <div class="row">
                            <!-- Total Barang -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-primary text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Total Barang</div>
                                                <div class="h2">
                                                    <?php
                                                    $query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM stock");
                                                    $total_barang = mysqli_fetch_assoc($query_total)['total'];
                                                    echo $total_barang;
                                                    ?>
                                                </div>
                                            </div>
                                            <div><i class="fas fa-boxes fa-3x opacity-50"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Stok -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-success text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Total Stok</div>
                                                <div class="h2">
                                                    <?php
                                                    $query_stok = mysqli_query($conn, "SELECT SUM(stock) as total FROM stock");
                                                    $total_stok = mysqli_fetch_assoc($query_stok)['total'];
                                                    echo number_format($total_stok);
                                                    ?>
                                                </div>
                                            </div>
                                            <div><i class="fas fa-cubes fa-3x opacity-50"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Barang Masuk (Hari Ini) -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-info text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Barang Masuk (Hari Ini)</div>
                                                <div class="h2">
                                                    <?php
                                                    $query_masuk = mysqli_query($conn, "SELECT SUM(qty) as total FROM masuk WHERE DATE(tanggal) = CURDATE()");
                                                    $masuk_hari_ini = mysqli_fetch_assoc($query_masuk)['total'] ?? 0;
                                                    echo number_format($masuk_hari_ini);
                                                    ?>
                                                </div>
                                            </div>
                                            <div><i class="fas fa-arrow-down fa-3x opacity-50"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Barang Keluar (Hari Ini) -->
                            <div class="col-xl-3 col-md-6">
                                <div class="card bg-warning text-white mb-4">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="small">Barang Keluar (Hari Ini)</div>
                                                <div class="h2">
                                                    <?php
                                                    $query_keluar = mysqli_query($conn, "SELECT SUM(qty) as total FROM keluar WHERE DATE(tanggal) = CURDATE()");
                                                    $keluar_hari_ini = mysqli_fetch_assoc($query_keluar)['total'] ?? 0;
                                                    echo number_format($keluar_hari_ini);
                                                    ?>
                                                </div>
                                            </div>
                                            <div><i class="fas fa-arrow-up fa-3x opacity-50"></i></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ROW KEDUA: GRAFIK + LOW STOCK -->
                        <div class="row">
                            <!-- Grafik 7 Hari Terakhir -->
                            <div class="col-xl-8 col-lg-7">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-line me-1"></i>
                                        Grafik Aktivitas Barang (7 Hari Terakhir)
                                    </div>
                                    <div class="card-body">
                                        <canvas id="aktivitasChart" width="100%" height="40"></canvas>
                                        <?php
                                        // Data untuk grafik
                                        $labels = [];
                                        $data_masuk = [];
                                        $data_keluar = [];
                                        
                                        for ($i = 6; $i >= 0; $i--) {
                                            $tanggal = date('Y-m-d', strtotime("-$i days"));
                                            $labels[] = date('d/m', strtotime($tanggal));
                                            
                                            $qty_masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(qty) as total FROM masuk WHERE DATE(tanggal) = '$tanggal'"))['total'] ?? 0;
                                            $qty_keluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(qty) as total FROM keluar WHERE DATE(tanggal) = '$tanggal'"))['total'] ?? 0;
                                            
                                            $data_masuk[] = $qty_masuk;
                                            $data_keluar[] = $qty_keluar;
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>

                            <!-- Low Stock Alert -->
                            <div class="col-xl-4 col-lg-5">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        Peringatan Stok Menipis
                                    </div>
                                    <div class="card-body">
                                        <?php
                                        $low_stock = mysqli_query($conn, "SELECT * FROM stock WHERE stock <= 5 ORDER BY stock ASC LIMIT 10");
                                        if(mysqli_num_rows($low_stock) > 0) {
                                            echo '<div class="alert alert-warning">';
                                            echo '<strong>⚠️ Perhatian!</strong> Berikut barang dengan stok ≤ 5:';
                                            echo '</div>';
                                            echo '<ul class="list-group">';
                                            while($barang = mysqli_fetch_assoc($low_stock)) {
                                                $status_class = $barang['stock'] <= 2 ? 'danger' : 'warning';
                                                echo '<li class="list-group-item d-flex justify-content-between align-items-center list-group-item-' . $status_class . '">';
                                                echo $barang['namabarang'];
                                                echo '<span class="badge bg-' . $status_class . ' rounded-pill">Stok: ' . $barang['stock'] . '</span>';
                                                echo '</li>';
                                            }
                                            echo '</ul>';
                                        } else {
                                            echo '<div class="alert alert-success">✅ Semua stok aman! Tidak ada barang yang menipis.</div>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ROW KETIGA: TOP STOK + TABEL AKTIVITAS TERBARU -->
                        <div class="row">
                            <!-- Top 5 Stok Terbanyak --><!-- Cari bagian ini dan tambahkan kolom foto -->
                            <div class="col-xl-6 col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-trophy me-1"></i>
                                        Top 5 Stok Terbanyak
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Foto</th>
                                                        <th>Nama Barang</th>
                                                        <th>Stok</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $top_stok = mysqli_query($conn, "SELECT * FROM stock ORDER BY stock DESC LIMIT 5");
                                                    $no = 1;
                                                    while($row = mysqli_fetch_assoc($top_stok)) {
                                                        echo '<tr>';
                                                        echo '<td>' . $no++ . '</td>';
                                                        echo '<td class="text-center">';
                                                        if($row['foto'] && file_exists("uploads/barang/" . $row['foto'])) {
                                                            echo '<img src="uploads/barang/' . $row['foto'] . '" style="width:40px;height:40px;object-fit:cover;border-radius:5px;">';
                                                        } else {
                                                            echo '<i class="fas fa-image text-muted"></i>';
                                                        }
                                                        echo '</td>';
                                                        echo '<td>' . $row['namabarang'] . '</td>';
                                                        echo '<td><span class="badge bg-success">' . $row['stock'] . '</span></td>';
                                                        echo '</tr>';
                                                    }
                                                    if($no == 1) {
                                                        echo '<tr><td colspan="4" class="text-center">Belum ada data</td></tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6 col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-chart-line me-1"></i>
                                        Top 5 Stok Tersedikit
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Foto</th>
                                                        <th>Nama Barang</th>
                                                        <th>Stok</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $min_stok = mysqli_query($conn, "SELECT * FROM stock ORDER BY stock ASC LIMIT 5");
                                                    $no = 1;
                                                    while($row = mysqli_fetch_assoc($min_stok)) {
                                                        $badge_class = $row['stock'] <= 2 ? 'danger' : ($row['stock'] <= 5 ? 'warning' : 'info');
                                                        echo '<tr>';
                                                        echo '<td>' . $no++ . '</td>';
                                                        echo '<td class="text-center">';
                                                        if($row['foto'] && file_exists("uploads/barang/" . $row['foto'])) {
                                                            echo '<img src="uploads/barang/' . $row['foto'] . '" style="width:40px;height:40px;object-fit:cover;border-radius:5px;">';
                                                        } else {
                                                            echo '<i class="fas fa-image text-muted"></i>';
                                                        }
                                                        echo '</td>';
                                                        echo '<td>' . $row['namabarang'] . '</td>';
                                                        echo '<td><span class="badge bg-' . $badge_class . '">' . $row['stock'] . '</span></td>';
                                                        echo '</tr>';
                                                    }
                                                    if($no == 1) {
                                                        echo '<tr><td colspan="4" class="text-center">Belum ada data</td></tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>  
                        </div>

                        <!-- ROW KEEMPAT: AKTIVITAS TERBARU -->
                        <div class="row">
                            <div class="col-xl-6 col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-clock me-1"></i>
                                        Aktivitas Barang Masuk Terbaru
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Barang</th>
                                                        <th>Qty</th>
                                                        <th>Keterangan</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $aktivitas_masuk = mysqli_query($conn, "
                                                        SELECT masuk.*, stock.namabarang 
                                                        FROM masuk 
                                                        JOIN stock ON masuk.idbarang = stock.id 
                                                        ORDER BY masuk.tanggal DESC 
                                                        LIMIT 5
                                                    ");
                                                    if(mysqli_num_rows($aktivitas_masuk) > 0) {
                                                        while($row = mysqli_fetch_assoc($aktivitas_masuk)) {
                                                            echo '<tr>';
                                                            echo '<td>' . date('d/m H:i', strtotime($row['tanggal'])) . '</td>';
                                                            echo '<td>' . $row['namabarang'] . '</td>';
                                                            echo '<td><span class="badge bg-info">+' . $row['qty'] . '</span></td>';
                                                            echo '<td>' . $row['keterangan'] . '</td>';
                                                            echo '</tr>';
                                                        }
                                                    } else {
                                                        echo '<tr><td colspan="4" class="text-center">Belum ada aktivitas</td></tr>';
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xl-6 col-md-6">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-clock me-1"></i>
                                        Aktivitas Barang Keluar Terbaru
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>Tanggal</th>
                                                        <th>Barang</th>
                                                        <th>Qty</th>
                                                        <th>Penerima</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $aktivitas_keluar = mysqli_query($conn, "
                                                        SELECT keluar.*, stock.namabarang 
                                                        FROM keluar 
                                                        JOIN stock ON keluar.idbarang = stock.id 
                                                        ORDER BY keluar.tanggal DESC 
                                                        LIMIT 5
                                                    ");
                                                    if(mysqli_num_rows($aktivitas_keluar) > 0) {
                                                        while($row = mysqli_fetch_assoc($aktivitas_keluar)) {
                                                            echo '<tr>';
                                                            echo '<td>' . date('d/m H:i', strtotime($row['tanggal'])) . '</td>';
                                                            echo '<td>' . $row['namabarang'] . '</td>';
                                                            echo '<td><span class="badge bg-warning">-' . $row['qty'] . '</span></td>';
                                                            echo '<td>' . $row['penerima'] . '</td>';
                                                            echo '</tr>';
                                                        }
                                                    } else {
                                                        echo '<tr><td colspan="4" class="text-center">Belum ada aktivitas</td></tr>';
                                                    }
                                                    ?>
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

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        
        <script>
        // Grafik aktivitas 7 hari
        const ctx = document.getElementById('aktivitasChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= json_encode($labels) ?>,
                datasets: [
                    {
                        label: 'Barang Masuk',
                        data: <?= json_encode($data_masuk) ?>,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.3,
                        fill: true
                    },
                    {
                        label: 'Barang Keluar',
                        data: <?= json_encode($data_keluar) ?>,
                        borderColor: 'rgb(245, 158, 11)',
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        tension: 0.3,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
        </script>
    </body>
</html>