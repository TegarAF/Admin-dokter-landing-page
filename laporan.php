<?php
session_start();
if(!isset($_SESSION['status']) || $_SESSION['status'] != "login"){
  header("location:login.php?pesan=belum_login");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan | Admin SIMRS</title>

  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">

  <!-- jQuery untuk AJAX -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="bg-light">

<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Laporan SIMRS</h4>
    <a href="admin_dashboard.php" class="btn btn-secondary btn-sm">Kembali</a>
  </div>

  <!-- ===== RINGKASAN LAPORAN ===== -->
  <div class="row g-3">

    <!-- TOTAL KUNJUNGAN -->
    <div class="col-md-4">
      <div class="card shadow-sm border-start border-4 border-primary">
        <div class="card-body">
          <h6 class="text-muted">Total Kunjungan</h6>
          <h3 id="total-kunjungan" class="fw-bold text-primary">0</h3>
        </div>
      </div>
    </div>

    <!-- PASIEN PER POLI -->
    <div class="col-md-4">
      <div class="card shadow-sm border-start border-4 border-success">
        <div class="card-body">
          <h6 class="text-muted">Pasien Per Poli</h6>
          <ul class="list-group list-group-flush small" id="laporan-poli">
            <li class="list-group-item text-muted">Memuat data...</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- STATUS ANTRIAN -->
    <div class="col-md-4">
      <div class="card shadow-sm border-start border-4 border-warning">
        <div class="card-body">
          <h6 class="text-muted">Status Antrian</h6>
          <ul class="list-group list-group-flush small" id="laporan-status">
            <li class="list-group-item text-muted">Memuat data...</li>
          </ul>
        </div>
      </div>
    </div>

  </div>

  <div class="alert alert-info mt-4">
    <strong>Catatan:</strong> Data laporan terintegrasi langsung dengan riwayat pasien dan diperbarui secara realtime.
  </div>
</div>

<!-- ===== SCRIPT REALTIME ===== -->
<script>
function loadLaporan(){
  $.getJSON('get_laporan_data.php', function(res){

    // TOTAL KUNJUNGAN
    $('#total-kunjungan').text(res.total);

    // PASIEN PER POLI
    let poliHtml = '';
    res.poli.forEach(p => {
      poliHtml += `
        <li class="list-group-item d-flex justify-content-between">
          ${p.poli}
          <span class="badge bg-success">${p.jumlah}</span>
        </li>`;
    });
    $('#laporan-poli').html(poliHtml);

    // STATUS ANTRIAN
    let statusHtml = '';
    res.status.forEach(s => {
      statusHtml += `
        <li class="list-group-item d-flex justify-content-between">
          ${s.status_antrian}
          <span class="badge bg-warning text-dark">${s.jumlah}</span>
        </li>`;
    });
    $('#laporan-status').html(statusHtml);

  });
}

// load awal
loadLaporan();

// realtime setiap 5 detik
setInterval(loadLaporan, 5000);
</script>

</body>
</html>
