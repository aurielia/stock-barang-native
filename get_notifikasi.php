<?php
require 'function.php';
session_start();

header('Content-Type: application/json');

$unread_count = 0;
$notifikasi_list = [];

// Query notifikasi terbaru
$query = mysqli_query($conn, "SELECT * FROM notifikasi ORDER BY tanggal DESC LIMIT 10");

while($notif = mysqli_fetch_assoc($query)) {
    $notifikasi_list[] = [
        'idnotifikasi' => $notif['idnotifikasi'],
        'judul' => $notif['judul'],
        'pesan' => $notif['pesan'],
        'jenis' => $notif['jenis'],
        'status' => $notif['status'],
        'tanggal' => $notif['tanggal'],
        'tanggal_formatted' => date('d-m-Y H:i', strtotime($notif['tanggal']))
    ];
    if($notif['status'] == 'belum_dibaca') {
        $unread_count++;
    }
}

echo json_encode([
    'unread_count' => $unread_count,
    'notifikasi' => $notifikasi_list
]);
?>