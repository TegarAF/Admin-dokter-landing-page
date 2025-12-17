<?php
error_reporting(0);
ini_set('display_errors', 0);

include 'koneksi.php';

/* 1. Antrian terakhir dipanggil */
$q_last = mysqli_query($koneksi, "
  SELECT poli, no_antrian, waktu_panggil
  FROM pasien
  WHERE status_antrian = 'Dipanggil'
  ORDER BY waktu_panggil DESC
  LIMIT 1
");
$last = mysqli_fetch_assoc($q_last);

/* 2. Jumlah pasien menunggu */
$q_wait = mysqli_query($koneksi, "
  SELECT COUNT(*) AS total
  FROM pasien
  WHERE status_antrian = 'Menunggu'
");
$wait = mysqli_fetch_assoc($q_wait);

/* 3. Jumlah pasien dilayani */
$q_served = mysqli_query($koneksi, "
  SELECT COUNT(*) AS total
  FROM pasien
  WHERE status_antrian = 'Dipanggil'
");
$served = mysqli_fetch_assoc($q_served);

echo json_encode([
  'last_called' => $last ? $last : null,
  'waiting' => (int)$wait['total'],
  'serving' => (int)$served['total'],
  'time' => date('H:i:s')
]);
