<?php
include 'koneksi.php';
header('Content-Type: application/json');

// Total kunjungan
$total = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT COUNT(*) as total FROM pasien")
);

// Pasien per poli
$poli = mysqli_query($koneksi, "
    SELECT poli, COUNT(*) as jumlah 
    FROM pasien 
    GROUP BY poli
");

// Status antrian
$status = mysqli_query($koneksi, "
    SELECT status_antrian, COUNT(*) as jumlah 
    FROM pasien 
    GROUP BY status_antrian
");

$data = [
    'total' => $total['total'],
    'poli' => [],
    'status' => []
];

while($p = mysqli_fetch_assoc($poli)){
    $data['poli'][] = $p;
}

while($s = mysqli_fetch_assoc($status)){
    $data['status'][] = $s;
}

echo json_encode($data);
