<?php
session_start();
// Membuat koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "stokbarang");

// ========== FUNGSI UPLOAD FOTO ==========
function uploadFoto($file, $id_barang) {
    $target_dir = "uploads/barang/";
    
    // Buat folder jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $file_name = time() . "_" . $id_barang . "_" . uniqid() . "." . $file_extension;
    $target_file = $target_dir . $file_name;
    
    // Cek apakah file gambar
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        $_SESSION['foto_error'] = "File bukan gambar!";
        return false;
    }
    
    // Cek ukuran file (max 2MB)
    if ($file["size"] > 2000000) {
        $_SESSION['foto_error'] = "Ukuran file terlalu besar (max 2MB)!";
        return false;
    }
    
    // Format yang diizinkan
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if(!in_array($file_extension, $allowed)) {
        $_SESSION['foto_error'] = "Hanya format JPG, JPEG, PNG, WEBP & GIF yang diizinkan!";
        return false;
    }
    
    // Upload file
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $file_name;
    } else {
        $_SESSION['foto_error'] = "Terjadi kesalahan saat upload!";
        return false;
    }
}

// Fungsi hapus foto
function hapusFoto($conn, $id_barang) {
    $query = mysqli_query($conn, "SELECT foto FROM stock WHERE id = '$id_barang'");
    $data = mysqli_fetch_assoc($query);
    
    if($data && $data['foto'] && file_exists("uploads/barang/" . $data['foto'])) {
        unlink("uploads/barang/" . $data['foto']);
    }
}

// ========== FUNGSI NOTIFIKASI ==========
// Cek dan buat tabel notifikasi jika belum ada
$cek_tabel_notif = mysqli_query($conn, "SHOW TABLES LIKE 'notifikasi'");
if(mysqli_num_rows($cek_tabel_notif) == 0) {
    mysqli_query($conn, "CREATE TABLE `notifikasi` (
        `idnotifikasi` int NOT NULL AUTO_INCREMENT,
        `judul` varchar(100) NOT NULL,
        `pesan` text NOT NULL,
        `jenis` varchar(30) NOT NULL,
        `status` varchar(20) DEFAULT 'belum_dibaca',
        `tanggal` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (`idnotifikasi`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}

// Fungsi untuk menambah notifikasi
function tambahNotifikasi($conn, $judul, $pesan, $jenis) {
    $judul = mysqli_real_escape_string($conn, $judul);
    $pesan = mysqli_real_escape_string($conn, $pesan);
    $jenis = mysqli_real_escape_string($conn, $jenis);
    
    $query = "INSERT INTO notifikasi (judul, pesan, jenis) VALUES ('$judul', '$pesan', '$jenis')";
    return mysqli_query($conn, $query);
}

// Fungsi cek stok dan buat notifikasi otomatis
function cekStokDanNotifikasi($conn) {
    // Cek stok habis (0)
    $stok_habis = mysqli_query($conn, "SELECT * FROM stock WHERE stock = 0");
    while($barang = mysqli_fetch_assoc($stok_habis)) {
        $cek_notif = mysqli_query($conn, "SELECT * FROM notifikasi WHERE jenis = 'stok_habis' AND pesan LIKE '%{$barang['namabarang']}%' AND tanggal > DATE_SUB(NOW(), INTERVAL 1 HOUR)");
        if(mysqli_num_rows($cek_notif) == 0) {
            tambahNotifikasi($conn, "⚠️ STOK HABIS!", "Stok barang '{$barang['namabarang']}' sudah habis (0). Segera lakukan pengadaan!", "stok_habis");
        }
    }
    
    // Cek stok kritis (1-2)
    $stok_kritis = mysqli_query($conn, "SELECT * FROM stock WHERE stock BETWEEN 1 AND 2");
    while($barang = mysqli_fetch_assoc($stok_kritis)) {
        $cek_notif = mysqli_query($conn, "SELECT * FROM notifikasi WHERE jenis = 'stok_kritis' AND pesan LIKE '%{$barang['namabarang']}%' AND tanggal > DATE_SUB(NOW(), INTERVAL 1 HOUR)");
        if(mysqli_num_rows($cek_notif) == 0) {
            tambahNotifikasi($conn, "⚠️ STOK KRITIS!", "Stok barang '{$barang['namabarang']}' tersisa {$barang['stock']} unit. Segera lakukan pengadaan!", "stok_kritis");
        }
    }
    
    // Cek stok menipis (3-5)
    $stok_menipis = mysqli_query($conn, "SELECT * FROM stock WHERE stock BETWEEN 3 AND 5");
    while($barang = mysqli_fetch_assoc($stok_menipis)) {
        $cek_notif = mysqli_query($conn, "SELECT * FROM notifikasi WHERE jenis = 'stok_menipis' AND pesan LIKE '%{$barang['namabarang']}%' AND tanggal > DATE_SUB(NOW(), INTERVAL 4 HOUR)");
        if(mysqli_num_rows($cek_notif) == 0) {
            tambahNotifikasi($conn, "⚠️ STOK MENIPIS", "Stok barang '{$barang['namabarang']}' tersisa {$barang['stock']} unit. Segera lakukan pengadaan!", "stok_menipis");
        }
    }
}

// Jalankan pengecekan stok setiap halaman dimuat
cekStokDanNotifikasi($conn);

// ========== CRUD BARANG DENGAN FOTO ==========

// menambah barang baru 
if(isset($_POST['addnewbarang'])){
    $namabarang = mysqli_real_escape_string($conn, $_POST['namabarang']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    
    // Upload foto
    $foto_name = null;
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0 && $_FILES['foto']['size'] > 0) {
        $foto_name = uploadFoto($_FILES['foto'], 0);
        if($foto_name === false) {
            header('location:index.php');
            exit;
        }
    }
    
    // Insert dengan atau tanpa foto
    if($foto_name) {
        $query = "INSERT INTO stock (namabarang, id_kategori, deskripsi, stock, foto) 
                  VALUES ('$namabarang', '$id_kategori', '$deskripsi', '$stock', '$foto_name')";
    } else {
        $query = "INSERT INTO stock (namabarang, id_kategori, deskripsi, stock) 
                  VALUES ('$namabarang', '$id_kategori', '$deskripsi', '$stock')";
    }
    
    $addtotable = mysqli_query($conn, $query);
    
    if($addtotable){
        // Rename foto dengan id yang benar jika ada foto
        if($foto_name) {
            $last_id = mysqli_insert_id($conn);
            $file_extension = pathinfo($foto_name, PATHINFO_EXTENSION);
            $new_foto_name = time() . "_" . $last_id . "_" . uniqid() . "." . $file_extension;
            
            if(file_exists("uploads/barang/" . $foto_name)) {
                rename("uploads/barang/" . $foto_name, "uploads/barang/" . $new_foto_name);
                mysqli_query($conn, "UPDATE stock SET foto='$new_foto_name' WHERE id='$last_id'");
            }
        }
        $_SESSION['pesan'] = "Barang berhasil ditambahkan!";
        header('location:index.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menambahkan barang: " . mysqli_error($conn);
        header('location:index.php');
        exit;
    }
}

// UPDATE BARANG (DENGAN FOTO)
if(isset($_POST['updatebarang'])){
    $idb = $_POST['idb'];
    $namabarang = mysqli_real_escape_string($conn, $_POST['namabarang']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);
    
    // Cek apakah ada file foto yang diupload
    $foto_name = null;
    $update_foto = false;
    
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0 && $_FILES['foto']['size'] > 0) {
        // Hapus foto lama
        hapusFoto($conn, $idb);
        // Upload foto baru
        $foto_name = uploadFoto($_FILES['foto'], $idb);
        if($foto_name) {
            $update_foto = true;
        }
    }
    
    // Update data
    if($update_foto) {
        $query = "UPDATE stock SET namabarang='$namabarang', id_kategori='$id_kategori', deskripsi='$deskripsi', stock='$stock', foto='$foto_name' WHERE id='$idb'";
    } else {
        $query = "UPDATE stock SET namabarang='$namabarang', id_kategori='$id_kategori', deskripsi='$deskripsi', stock='$stock' WHERE id='$idb'";
    }
    
    $update = mysqli_query($conn, $query);
    
    if($update){
        $_SESSION['pesan'] = "Barang berhasil diupdate!";
        header('location:index.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal mengupdate barang: " . mysqli_error($conn);
        header('location:index.php');
        exit;
    }
}

// DELETE BARANG
if(isset($_POST['hapusbarang'])){
    $idb = $_POST['idb'];
    
    // Hapus foto terlebih dahulu
    hapusFoto($conn, $idb);
    
    $hapus = mysqli_query($conn, "DELETE FROM stock WHERE id='$idb'");
    
    if($hapus){
        $_SESSION['pesan'] = "Barang berhasil dihapus!";
        header('location:index.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menghapus barang!";
        header('location:index.php');
        exit;
    }
}

// ========== CRUD BARANG MASUK ==========

// BARANG MASUK TAMBAH
if(isset($_POST['barangmasuk'])){
    $barangnya = $_POST['barangnya'];
    $keterangan = $_POST['keterangan'];
    $qty = $_POST['qty'];
    
    if(empty($barangnya) || empty($qty) || $qty <= 0){
        $_SESSION['pesan'] = "Data tidak valid!";
        header('location:masuk.php');
        exit;
    }
    
    $cekstocksekarang = mysqli_query($conn, "SELECT * FROM stock WHERE id='$barangnya'");
    if(mysqli_num_rows($cekstocksekarang) == 0){
        $_SESSION['pesan'] = "Barang tidak ditemukan!";
        header('location:masuk.php');
        exit;
    }
    
    $ambildatanya = mysqli_fetch_array($cekstocksekarang);
    $stocksekarang = $ambildatanya['stock'];
    $tambahkanstocksekarangdenganquantity = $stocksekarang + $qty;
    
    $addtomasuk = mysqli_query($conn, "INSERT INTO masuk (idbarang, keterangan, qty) VALUES('$barangnya','$keterangan','$qty')");
    $updatestockmasuk = mysqli_query($conn, "UPDATE stock SET stock='$tambahkanstocksekarangdenganquantity' WHERE id='$barangnya'");
    
    if($addtomasuk && $updatestockmasuk){    
        tambahNotifikasi($conn, "📦 Barang Masuk", "$qty unit '{$ambildatanya['namabarang']}' telah ditambahkan ke stok. Stok sekarang: " . ($stocksekarang + $qty) . " unit", "barang_masuk");
        
        $_SESSION['pesan'] = "$qty barang berhasil ditambahkan!";
        header('location:masuk.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menambahkan barang!";
        header('location:masuk.php');
        exit;
    }
}

// EDIT BARANG MASUK
if(isset($_POST['editbarangmasuk'])){
    $idmasuk = $_POST['idmasuk'];
    $barang_baru = $_POST['barangnya'];
    $qty_baru = $_POST['qty'];
    $keterangan_baru = $_POST['keterangan'];
    $idbarang_lama = $_POST['idbarang_lama'];
    $qty_lama = $_POST['qty_lama'];
    
    $cek_stok_lama = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$idbarang_lama'");
    $stok_lama_arr = mysqli_fetch_array($cek_stok_lama);
    $stok_setelah_dikembalikan = $stok_lama_arr['stock'] - $qty_lama;
    mysqli_query($conn, "UPDATE stock SET stock='$stok_setelah_dikembalikan' WHERE id='$idbarang_lama'");
    
    $cek_stok_baru = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$barang_baru'");
    $stok_baru_arr = mysqli_fetch_array($cek_stok_baru);
    $stok_setelah_ditambah = $stok_baru_arr['stock'] + $qty_baru;
    mysqli_query($conn, "UPDATE stock SET stock='$stok_setelah_ditambah' WHERE id='$barang_baru'");
    
    $update = mysqli_query($conn, "UPDATE masuk SET idbarang='$barang_baru', qty='$qty_baru', keterangan='$keterangan_baru' WHERE idmasuk='$idmasuk'");
    
    if($update){
        $_SESSION['pesan'] = "Data barang masuk berhasil diupdate! Stok telah disesuaikan.";
        header('location:masuk.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal mengupdate data!";
        header('location:masuk.php');
        exit;
    }
}

// DELETE BARANG MASUK
if(isset($_POST['hapusbarangmasuk'])){
    $idmasuk = $_POST['idmasuk'];
    $idbarang = $_POST['idbarang'];
    $qty = $_POST['qty'];
    
    $cek_stok = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$idbarang'");
    $stok_sekarang = mysqli_fetch_array($cek_stok);
    $stok_baru = $stok_sekarang['stock'] - $qty;
    
    $update_stok = mysqli_query($conn, "UPDATE stock SET stock='$stok_baru' WHERE id='$idbarang'");
    $hapus = mysqli_query($conn, "DELETE FROM masuk WHERE idmasuk='$idmasuk'");
    
    if($hapus && $update_stok){
        $_SESSION['pesan'] = "Data barang masuk berhasil dihapus! Stok berkurang $qty.";
        header('location:masuk.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menghapus data!";
        header('location:masuk.php');
        exit;
    }
}

// ========== CRUD BARANG KELUAR ==========

// BARANG KELUAR TAMBAH
if(isset($_POST['barangkeluar'])){
    $barangnya = $_POST['barangnya'];
    $penerima = $_POST['penerima'];
    $qty = $_POST['qty'];
    
    if(empty($barangnya) || empty($qty) || $qty <= 0){
        $_SESSION['pesan'] = "Data tidak valid!";
        header('location:keluar.php');
        exit;
    }
    
    $cekstocksekarang = mysqli_query($conn, "SELECT * FROM stock WHERE id='$barangnya'");
    if(mysqli_num_rows($cekstocksekarang) == 0){
        $_SESSION['pesan'] = "Barang tidak ditemukan!";
        header('location:keluar.php');
        exit;
    }
    
    $ambildatanya = mysqli_fetch_array($cekstocksekarang);
    $stocksekarang = $ambildatanya['stock'];
    
    if($stocksekarang < $qty){
        $_SESSION['pesan'] = "Stok tidak mencukupi! Stok tersedia: $stocksekarang";
        header('location:keluar.php');
        exit;
    }
    
    $kurangistock = $stocksekarang - $qty;
    
    $addtokeluar = mysqli_query($conn, "INSERT INTO keluar (idbarang, penerima, qty) VALUES('$barangnya','$penerima','$qty')");
    $updatestockkeluar = mysqli_query($conn, "UPDATE stock SET stock='$kurangistock' WHERE id='$barangnya'");
    
    if($addtokeluar && $updatestockkeluar){    
        tambahNotifikasi($conn, "📤 Barang Keluar", "$qty unit '{$ambildatanya['namabarang']}' telah dikeluarkan. Sisa stok: $kurangistock unit", "barang_keluar");
        
        $_SESSION['pesan'] = "$qty barang berhasil dikeluarkan!";
        header('location:keluar.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal mengeluarkan barang!";
        header('location:keluar.php');
        exit;
    }
}

// EDIT BARANG KELUAR
if(isset($_POST['editbarangkeluar'])){
    $idkeluar = $_POST['idkeluar'];
    $barang_baru = $_POST['barangnya'];
    $qty_baru = $_POST['qty'];
    $penerima_baru = $_POST['penerima'];
    $idbarang_lama = $_POST['idbarang_lama'];
    $qty_lama = $_POST['qty_lama'];
    
    $cek_stok_lama = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$idbarang_lama'");
    $stok_lama_arr = mysqli_fetch_array($cek_stok_lama);
    $stok_setelah_dikembalikan = $stok_lama_arr['stock'] + $qty_lama;
    mysqli_query($conn, "UPDATE stock SET stock='$stok_setelah_dikembalikan' WHERE id='$idbarang_lama'");
    
    $cek_stok_baru = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$barang_baru'");
    $stok_baru_arr = mysqli_fetch_array($cek_stok_baru);
    
    if($stok_baru_arr['stock'] < $qty_baru){
        mysqli_query($conn, "UPDATE stock SET stock='$stok_lama_arr[stock]' WHERE id='$idbarang_lama'");
        $_SESSION['pesan'] = "Stok tidak cukup untuk update! Stok: {$stok_baru_arr['stock']}";
        header('location:keluar.php');
        exit;
    }
    
    $stok_setelah_dikurang = $stok_baru_arr['stock'] - $qty_baru;
    mysqli_query($conn, "UPDATE stock SET stock='$stok_setelah_dikurang' WHERE id='$barang_baru'");
    
    $update = mysqli_query($conn, "UPDATE keluar SET idbarang='$barang_baru', qty='$qty_baru', penerima='$penerima_baru' WHERE idkeluar='$idkeluar'");
    
    if($update){
        $_SESSION['pesan'] = "Data barang keluar berhasil diupdate!";
        header('location:keluar.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal mengupdate data!";
        header('location:keluar.php');
        exit;
    }
}

// DELETE BARANG KELUAR
if(isset($_POST['hapusbarangkeluar'])){
    $idkeluar = $_POST['idkeluar'];
    $idbarang = $_POST['idbarang'];
    $qty = $_POST['qty'];
    
    $cek_stok = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$idbarang'");
    $stok_sekarang = mysqli_fetch_array($cek_stok);
    $stok_baru = $stok_sekarang['stock'] + $qty;
    
    $update_stok = mysqli_query($conn, "UPDATE stock SET stock='$stok_baru' WHERE id='$idbarang'");
    $hapus = mysqli_query($conn, "DELETE FROM keluar WHERE idkeluar='$idkeluar'");
    
    if($hapus && $update_stok){
        $_SESSION['pesan'] = "Data barang keluar berhasil dihapus! Stok bertambah $qty.";
        header('location:keluar.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menghapus data!";
        header('location:keluar.php');
        exit;
    }
}

// ========== CRUD KATEGORI ==========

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