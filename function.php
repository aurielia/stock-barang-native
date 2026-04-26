<?php
session_start();
// Membuat koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "stokbarang");

// menambah barang baru 
if(isset($_POST['addnewbarang'])){
    $namabarang = mysqli_real_escape_string($conn, $_POST['namabarang']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);

    $addtotable = mysqli_query($conn,"INSERT INTO stock (namabarang, id_kategori, deskripsi, stock) 
                                      VALUES('$namabarang','$id_kategori','$deskripsi','$stock')");
    
    if($addtotable){
        $_SESSION['pesan'] = "Barang berhasil ditambahkan!";
        header('location:index.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menambahkan barang!";
        header('location:index.php');
        exit;
    }
}

// UPDATE BARANG (DENGAN KATEGORI)
if(isset($_POST['updatebarang'])){
    $idb = $_POST['idb'];
    $namabarang = mysqli_real_escape_string($conn, $_POST['namabarang']);
    $id_kategori = mysqli_real_escape_string($conn, $_POST['id_kategori']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $stock = mysqli_real_escape_string($conn, $_POST['stock']);

    $update = mysqli_query($conn, "UPDATE stock SET 
        namabarang='$namabarang',
        id_kategori='$id_kategori',
        deskripsi='$deskripsi',
        stock='$stock'
        WHERE id='$idb'
    ");

    if($update){
        $_SESSION['pesan'] = "Barang berhasil diupdate!";
        header('location:index.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal mengupdate barang!";
        header('location:index.php');
        exit;
    }
}


// DELETE BARANG
if(isset($_POST['hapusbarang'])){
    $idb = $_POST['idb'];

    $hapus = mysqli_query($conn, "DELETE FROM stock WHERE id='$idb'");

    if($hapus){
        $_SESSION['pesan'] = "Barang berhasil dihapus!";
        header('location:index.php');
        exit;
    } else {
        echo mysqli_error($conn);
    }
}

// if(isset($_POST['barangmasuk'])){
//     $barangnya = $_POST['barangnya'];
//     $penerima = $_POST['penerima'];
//     $qty = $_POST['qty'];

//     $cekstocksekarang = mysqli_query($conn,"SELECT * FROM stock WHERE id='$barangnya'");
//     $ambildatanya = mysqli_fetch_array($cekstocksekarang);

//     $stocksekarang = $ambildatanya['stock'];
//     $tambahkanstocksekarangdenganquantity = $stocksekarang + $qty;

//     $addtomasuk = mysqli_query($conn,"INSERT INTO masuk (idbarang, keterangan, qty) VALUES('$barangnya','$penerima','$qty')");
    
//     $updatestockmasuk = mysqli_query($conn,"UPDATE stock SET stock='$tambahkanstocksekarangdenganquantity' WHERE id='$barangnya'");

//     if($addtomasuk && $updatestockmasuk){    
//         header('location:index.php');
//         exit;
//     } else {
//         echo 'Gagal';
//         var_dump($addtomasuk, $updatestockmasuk);
//         die();
//     }
// }

// BARANG MASUK TAMBAH (dengan QTY)
if(isset($_POST['barangmasuk'])){
    $barangnya = $_POST['barangnya'];
    $keterangan = $_POST['keterangan'];
    $qty = $_POST['qty'];
    
    // Validasi
    if(empty($barangnya) || empty($qty) || $qty <= 0){
        $_SESSION['pesan'] = "Data tidak valid!";
        header('location:masuk.php');
        exit;
    }
    
    // Cek barang ada
    $cekstocksekarang = mysqli_query($conn, "SELECT * FROM stock WHERE id='$barangnya'");
    if(mysqli_num_rows($cekstocksekarang) == 0){
        $_SESSION['pesan'] = "Barang tidak ditemukan!";
        header('location:masuk.php');
        exit;
    }
    
    $ambildatanya = mysqli_fetch_array($cekstocksekarang);
    $stocksekarang = $ambildatanya['stock'];
    $tambahkanstocksekarangdenganquantity = $stocksekarang + $qty;
    
    // Insert ke tabel masuk
    $addtomasuk = mysqli_query($conn, "INSERT INTO masuk (idbarang, keterangan, qty) VALUES('$barangnya','$keterangan','$qty')");
    
    // Update stok di tabel stock
    $updatestockmasuk = mysqli_query($conn, "UPDATE stock SET stock='$tambahkanstocksekarangdenganquantity' WHERE id='$barangnya'");
    
    if($addtomasuk && $updatestockmasuk){    
        $_SESSION['pesan'] = "$qty barang berhasil ditambahkan!";
        header('location:masuk.php');
        exit;
    } else {
        $_SESSION['pesan'] = "Gagal menambahkan barang!";
        header('location:masuk.php');
        exit;
    }
}

// EDIT BARANG MASUK (dengan QTY)
if(isset($_POST['editbarangmasuk'])){
    $idmasuk = $_POST['idmasuk'];
    $barang_baru = $_POST['barangnya'];
    $qty_baru = $_POST['qty'];
    $keterangan_baru = $_POST['keterangan'];
    $idbarang_lama = $_POST['idbarang_lama'];
    $qty_lama = $_POST['qty_lama'];
    
    // 1. Kembalikan stok barang lama (kurangi dengan qty_lama)
    $cek_stok_lama = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$idbarang_lama'");
    $stok_lama_arr = mysqli_fetch_array($cek_stok_lama);
    $stok_setelah_dikembalikan = $stok_lama_arr['stock'] - $qty_lama;
    mysqli_query($conn, "UPDATE stock SET stock='$stok_setelah_dikembalikan' WHERE id='$idbarang_lama'");
    
    // 2. Tambah stok barang baru (tambah dengan qty_baru)
    $cek_stok_baru = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$barang_baru'");
    $stok_baru_arr = mysqli_fetch_array($cek_stok_baru);
    $stok_setelah_ditambah = $stok_baru_arr['stock'] + $qty_baru;
    mysqli_query($conn, "UPDATE stock SET stock='$stok_setelah_ditambah' WHERE id='$barang_baru'");
    
    // 3. Update data masuk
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

// DELETE BARANG MASUK (dengan QTY)
if(isset($_POST['hapusbarangmasuk'])){
    $idmasuk = $_POST['idmasuk'];
    $idbarang = $_POST['idbarang'];
    $qty = $_POST['qty'];
    
    // Kurangi stok karena data masuk dihapus (balikin seperti semula)
    $cek_stok = mysqli_query($conn, "SELECT stock FROM stock WHERE id='$idbarang'");
    $stok_sekarang = mysqli_fetch_array($cek_stok);
    $stok_baru = $stok_sekarang['stock'] - $qty;
    
    // Update stok
    $update_stok = mysqli_query($conn, "UPDATE stock SET stock='$stok_baru' WHERE id='$idbarang'");
    
    // Hapus data masuk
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

// BARANG KELUAR (TAMBAH)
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
?>