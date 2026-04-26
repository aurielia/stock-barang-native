export_stok_excel.php<?php
require 'function.php';
require 'cek.php';

// Header untuk export Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=laporan_stok_" . date('Y-m-d') . ".xls");

// Filter yang sama seperti di laporan
$filter_sql = "1=1";
if(isset($_GET['filter'])) {
    if($_GET['filter'] == 'low') {
        $filter_sql = "stock <= 5";
    } elseif($_GET['filter'] == 'critical') {
        $filter_sql = "stock <= 2";
    } elseif($_GET['filter'] == 'high') {
        $filter_sql = "stock >= 20";
    }
}

if(isset($_GET['search']) && !empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $filter_sql .= " AND namabarang LIKE '%$search%'";
}

$query = "SELECT * FROM stock WHERE $filter_sql ORDER BY namabarang ASC";
$result = mysqli_query($conn, $query);
?>

<table border="1">
    <thead>
        <tr>
            <th colspan="6" style="text-align: center; font-size: 16px;">
                LAPORAN STOK BARANG<br>
                Richard's Lab<br>
                Tanggal: <?= date('d-m-Y H:i:s'); ?>
            </th>
        </tr>
        <tr>
            <th>No</th>
            <th>ID Barang</th>
            <th>Nama Barang</th>
            <th>Deskripsi</th>
            <th>Stok</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $total_stok = 0;
        while($data = mysqli_fetch_assoc($result)):
            $total_stok += $data['stock'];
            
            if($data['stock'] <= 2) {
                $status = "KRITIS (≤2)";
            } elseif($data['stock'] <= 5) {
                $status = "MENIPIS (≤5)";
            } else {
                $status = "AMAN";
            }
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $data['id']; ?></td>
            <td><?= $data['namabarang']; ?></td>
            <td><?= $data['deskripsi']; ?></td>
            <td><?= $data['stock']; ?></td>
            <td><?= $status; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" style="text-align: right;">TOTAL STOK KESELURUHAN:</th>
            <th colspan="2"><?= $total_stok; ?> unit</th>
        </tr>
        <tr>
            <th colspan="6" style="text-align: center;">
                Dicetak pada: <?= date('d-m-Y H:i:s'); ?>
            </th>
        </tr>
    </tfoot>
</table>