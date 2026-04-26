<?php
require 'function.php';
require 'cek.php';

// Hapus notifikasi jika sudah dibaca
if(isset($_GET['hapus_notif'])) {
    $id_notif = $_GET['hapus_notif'];
    mysqli_query($conn, "DELETE FROM notifikasi WHERE idnotifikasi = '$id_notif'");
    header('location:notifikasi.php');
    exit;
}

if(isset($_GET['hapus_semua'])) {
    mysqli_query($conn, "DELETE FROM notifikasi");
    header('location:notifikasi.php');
    exit;
}

// Tandai sebagai sudah dibaca
if(isset($_GET['baca_notif'])) {
    $id_notif = $_GET['baca_notif'];
    mysqli_query($conn, "UPDATE notifikasi SET status = 'dibaca' WHERE idnotifikasi = '$id_notif'");
    header('location:notifikasi.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Notifikasi - Stok Barang</title>
        <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
        <style>
            .notif-item {
                transition: all 0.3s ease;
                border-left: 4px solid transparent;
            }
            .notif-item:hover {
                transform: translateX(5px);
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            .notif-danger {
                border-left-color: #dc3545;
                background-color: #fff5f5;
            }
            .notif-warning {
                border-left-color: #ffc107;
                background-color: #fffef5;
            }
            .notif-success {
                border-left-color: #28a745;
                background-color: #f5fff5;
            }
            .notif-info {
                border-left-color: #17a2b8;
                background-color: #f0f9ff;
            }
            .notif-badge {
                position: relative;
                top: -8px;
                right: 5px;
                padding: 2px 6px;
                border-radius: 50%;
                background-color: #dc3545;
                color: white;
                font-size: 10px;
            }
            .dropdown-notif {
                width: 350px;
                max-height: 400px;
                overflow-y: auto;
            }
            .read-notif {
                opacity: 0.6;
                background-color: #f8f9fa;
            }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3" href="dashboard.php">Richard's Lab</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            
            <!-- Navbar Notifikasi -->
            <div class="ms-auto me-3 no-print">
                <div class="dropdown">
                    <button class="btn btn-dark dropdown-toggle" type="button" id="dropdownNotif" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="notif-badge" id="notifCount">0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end dropdown-notif" aria-labelledby="dropdownNotif">
                        <div class="dropdown-header bg-primary text-white">
                            <strong>Notifikasi</strong>
                            <a href="notifikasi.php?hapus_semua=1" class="text-white float-end small" onclick="return confirm('Hapus semua notifikasi?')">Hapus Semua</a>
                        </div>
                        <div id="dropdownNotifList">
                            <!-- Isi dari AJAX -->
                            <div class="text-center p-3">Memuat...</div>
                        </div>
                        <div class="dropdown-footer text-center">
                            <a href="notifikasi.php" class="small">Lihat Semua Notifikasi</a>
                        </div>
                    </div>
                </div>
            </div>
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
                                Laporan
                            </a>
                            <a class="nav-link active" href="notifikasi.php">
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
                        <h1 class="mt-4">Notifikasi</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Peringatan stok menipis dan riwayat notifikasi</li>
                        </ol>

                        <!-- ALERT STOK KRITIS (Banner) -->
                        <?php
                        $cek_stok_kritis = mysqli_query($conn, "SELECT * FROM stock WHERE stock <= 2");
                        $cek_stok_menipis = mysqli_query($conn, "SELECT * FROM stock WHERE stock BETWEEN 3 AND 5");
                        $stok_habis = mysqli_query($conn, "SELECT * FROM stock WHERE stock = 0");
                        ?>
                        
                        <?php if(mysqli_num_rows($stok_habis) > 0): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-skull-crosswalk me-2"></i>
                                <strong>URGENT!</strong> Terdapat <?= mysqli_num_rows($stok_habis); ?> barang dengan stok HABIS!
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(mysqli_num_rows($cek_stok_kritis) > 0): ?>
                            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Peringatan!</strong> Terdapat <?= mysqli_num_rows($cek_stok_kritis); ?> barang dengan stok kritis (≤2)!
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(mysqli_num_rows($cek_stok_menipis) > 0): ?>
                            <div class="alert alert-info alert-dismissible fade show" role="alert">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Info:</strong> Terdapat <?= mysqli_num_rows($cek_stok_menipis); ?> barang dengan stok menipis (3-5)!
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>

                        <!-- DAFTAR NOTIFIKASI -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-bell me-1"></i>
                                Riwayat Notifikasi
                                <div class="float-end">
                                    <a href="notifikasi.php?hapus_semua=1" class="btn btn-danger btn-sm" onclick="return confirm('Hapus semua notifikasi?')">
                                        <i class="fas fa-trash"></i> Hapus Semua
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <?php
                                $notif_query = mysqli_query($conn, "SELECT * FROM notifikasi ORDER BY tanggal DESC");
                                if(mysqli_num_rows($notif_query) > 0):
                                    while($notif = mysqli_fetch_assoc($notif_query)):
                                        $row_class = '';
                                        $icon = '';
                                        
                                        if($notif['jenis'] == 'stok_kritis') {
                                            $row_class = 'notif-danger';
                                            $icon = '<i class="fas fa-skull-crosswalk text-danger me-2"></i>';
                                        } elseif($notif['jenis'] == 'stok_menipis') {
                                            $row_class = 'notif-warning';
                                            $icon = '<i class="fas fa-exclamation-triangle text-warning me-2"></i>';
                                        } elseif($notif['jenis'] == 'stok_habis') {
                                            $row_class = 'notif-danger';
                                            $icon = '<i class="fas fa-times-circle text-danger me-2"></i>';
                                        } elseif($notif['jenis'] == 'barang_masuk') {
                                            $row_class = 'notif-success';
                                            $icon = '<i class="fas fa-arrow-down text-success me-2"></i>';
                                        } elseif($notif['jenis'] == 'barang_keluar') {
                                            $row_class = 'notif-info';
                                            $icon = '<i class="fas fa-arrow-up text-info me-2"></i>';
                                        } else {
                                            $icon = '<i class="fas fa-bell me-2"></i>';
                                        }
                                        
                                        $status_class = ($notif['status'] == 'belum_dibaca') ? '' : 'read-notif';
                                ?>
                                    <div class="notif-item p-3 mb-2 rounded <?= $row_class; ?> <?= $status_class; ?>">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <?= $icon; ?>
                                                <strong><?= htmlspecialchars($notif['judul']); ?></strong>
                                                <p class="mb-0 small text-muted"><?= htmlspecialchars($notif['pesan']); ?></p>
                                                <small class="text-muted">
                                                    <i class="far fa-clock"></i> <?= date('d-m-Y H:i', strtotime($notif['tanggal'])); ?>
                                                </small>
                                            </div>
                                            <div class="btn-group">
                                                <?php if($notif['status'] == 'belum_dibaca'): ?>
                                                    <a href="notifikasi.php?baca_notif=<?= $notif['idnotifikasi']; ?>" class="btn btn-sm btn-outline-primary" title="Tandai dibaca">
                                                        <i class="fas fa-check"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="notifikasi.php?hapus_notif=<?= $notif['idnotifikasi']; ?>" class="btn btn-sm btn-outline-danger" title="Hapus" onclick="return confirm('Hapus notifikasi ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                                <?php else: ?>
                                    <div class="text-center p-5">
                                        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                                        <p class="text-muted">Belum ada notifikasi</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- CARD STOK BARANG DENGAN STATUS -->
                        <div class="row">
                            <div class="col-xl-12">
                                <div class="card mb-4">
                                    <div class="card-header">
                                        <i class="fas fa-boxes me-1"></i>
                                        Status Stok Barang Saat Ini
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Nama Barang</th>
                                                        <th>Stok</th>
                                                        <th>Status</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $semua_stok = mysqli_query($conn, "SELECT * FROM stock ORDER BY stock ASC");
                                                    $no = 1;
                                                    while($brg = mysqli_fetch_assoc($semua_stok)):
                                                        if($brg['stock'] == 0) {
                                                            $status = '<span class="badge bg-danger">⚠️ HABIS</span>';
                                                            $row_class = 'table-danger';
                                                        } elseif($brg['stock'] <= 2) {
                                                            $status = '<span class="badge bg-danger">⚠️ KRITIS</span>';
                                                            $row_class = 'table-danger';
                                                        } elseif($brg['stock'] <= 5) {
                                                            $status = '<span class="badge bg-warning">⚠️ MENIPIS</span>';
                                                            $row_class = 'table-warning';
                                                        } else {
                                                            $status = '<span class="badge bg-success">✓ AMAN</span>';
                                                            $row_class = '';
                                                        }
                                                    ?>
                                                        <tr class="<?= $row_class; ?>">
                                                            <td><?= $no++; ?></td>
                                                            <td><?= htmlspecialchars($brg['namabarang']); ?></td>
                                                            <td><strong><?= number_format($brg['stock']); ?></strong></td>
                                                            <td><?= $status; ?></td>
                                                            <td>
                                                                <a href="index.php" class="btn btn-sm btn-primary">
                                                                    <i class="fas fa-edit"></i> Update Stok
                                                                </a>
                                                            </td>
                                                        </tr>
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

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        
        <script>
        // Fungsi untuk update notifikasi di dropdown secara realtime
        function updateDropdownNotif() {
            fetch('get_notifikasi.php')
                .then(response => response.json())
                .then(data => {
                    const notifList = document.getElementById('dropdownNotifList');
                    const notifCount = document.getElementById('notifCount');
                    
                    notifCount.innerText = data.unread_count;
                    
                    if(data.notifikasi.length > 0) {
                        let html = '';
                        data.notifikasi.slice(0, 5).forEach(notif => {
                            let iconClass = '';
                            if(notif.jenis === 'stok_kritis') iconClass = 'text-danger';
                            else if(notif.jenis === 'stok_menipis') iconClass = 'text-warning';
                            else if(notif.jenis === 'barang_masuk') iconClass = 'text-success';
                            else iconClass = 'text-info';
                            
                            html += `
                                <a href="notifikasi.php?baca_notif=${notif.idnotifikasi}" class="dropdown-item notif-item">
                                    <div>
                                        <i class="fas fa-bell ${iconClass} me-2"></i>
                                        <strong>${notif.judul}</strong><br>
                                        <small class="text-muted">${notif.pesan.substring(0, 50)}${notif.pesan.length > 50 ? '...' : ''}</small>
                                        <br>
                                        <small class="text-muted"><i class="far fa-clock"></i> ${notif.tanggal_formatted}</small>
                                    </div>
                                </a>
                                <div class="dropdown-divider"></div>
                            `;
                        });
                        notifList.innerHTML = html;
                    } else {
                        notifList.innerHTML = '<div class="text-center p-3">Tidak ada notifikasi</div>';
                    }
                })
                .catch(error => console.error('Error:', error));
        }
        
        // Update setiap 10 detik
        setInterval(updateDropdownNotif, 10000);
        updateDropdownNotif();
        </script>
    </body>
</html>