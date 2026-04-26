<?php
// Fungsi upload foto
function uploadFoto($file, $id_barang) {
    $target_dir = "uploads/barang/";
    
    // Buat folder jika belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_name = time() . "_" . $id_barang . "_" . basename($file["name"]);
    $target_file = $target_dir . $file_name;
    $uploadOk = 1;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Cek apakah file gambar
    $check = getimagesize($file["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        $_SESSION['foto_error'] = "File bukan gambar!";
        return false;
    }
    
    // Cek ukuran file (max 2MB)
    if ($file["size"] > 2000000) {
        $_SESSION['foto_error'] = "Ukuran file terlalu besar (max 2MB)!";
        return false;
    }
    
    // Format yang diizinkan
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif") {
        $_SESSION['foto_error'] = "Hanya format JPG, JPEG, PNG & GIF yang diizinkan!";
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
    
    if($data['foto'] && file_exists("uploads/barang/" . $data['foto'])) {
        unlink("uploads/barang/" . $data['foto']);
    }
}
?>