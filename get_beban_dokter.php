<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
    echo json_encode([]);
    exit;
}

$tanggal = date('Y-m-d');

$query = mysqli_query($koneksi, "
    SELECT 
        dokter_tujuan as dokter,
        poli,
        COUNT(*) AS total_pasien
    FROM pasien
    WHERE DATE(tgl_kunjungan) = '$tanggal'
    GROUP BY dokter, poli
    ORDER BY total_pasien DESC
");

$data = [];
while($row = mysqli_fetch_assoc($query)){
    $data[] = $row;
}

echo json_encode($data);
