<?php
error_reporting(0);
header('Content-Type: application/json');
include 'koneksi.php';

$result = [
    'total_patients' => 0,
    'dipanggil' => 0,
    'menunggu' => 0,
    'igd' => 0,
    'bor_percent' => null,
    'last_updated' => date('Y-m-d H:i:s')
];

// safe helper to run count queries
function safe_count($koneksi, $sql) {
    $q = @mysqli_query($koneksi, $sql);
    if(!$q) return 0;
    $r = mysqli_fetch_row($q);
    return (int)$r[0];
}

$result['total_patients'] = safe_count($koneksi, "SELECT COUNT(*) FROM pasien");
$result['dipanggil'] = safe_count($koneksi, "SELECT COUNT(*) FROM pasien WHERE status_antrian = 'Dipanggil'");
$result['menunggu'] = safe_count($koneksi, "SELECT COUNT(*) FROM pasien WHERE status_antrian = 'Menunggu'");
$result['igd'] = safe_count($koneksi, "SELECT COUNT(*) FROM pasien WHERE poli LIKE '%IGD%' OR poli LIKE '%Gawat%'");

// Attempt BOR calculation if 'kamar' table exists and status_rawat column used for inpatient
$t = @mysqli_query($koneksi, "SHOW TABLES LIKE 'kamar'");
if($t && mysqli_num_rows($t) > 0){
    $totalBeds = safe_count($koneksi, "SELECT COUNT(*) FROM kamar");
    $occupied = safe_count($koneksi, "SELECT COUNT(*) FROM pasien WHERE status_rawat IN ('Rawat Inap','Inap','RI')");
    if($totalBeds > 0) $result['bor_percent'] = round(($occupied / $totalBeds) * 100);
}

echo json_encode($result);
?>
