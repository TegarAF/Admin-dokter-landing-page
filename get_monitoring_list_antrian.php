<?php
include 'koneksi.php';

$q = mysqli_query($koneksi, "
  SELECT no_antrian, poli, status_antrian
  FROM pasien
  ORDER BY waktu_daftar ASC
  LIMIT 5
");

if(mysqli_num_rows($q) == 0){
  echo '<li class="list-group-item text-muted">Belum ada antrian</li>';
  exit;
}

while($d = mysqli_fetch_assoc($q)){
  $badge = 'secondary';
  if($d['status_antrian']=='Menunggu') $badge='warning';
  if($d['status_antrian']=='Dipanggil') $badge='success';
  if($d['status_antrian']=='Selesai') $badge='secondary';

  echo '
  <li class="list-group-item d-flex justify-content-between align-items-center">
    '.$d['no_antrian'].' · '.$d['poli'].'
    <span class="badge bg-'.$badge.'">'.$d['status_antrian'].'</span>
  </li>';
}
