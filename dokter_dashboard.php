<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Dokter</title>
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .pasien-item { cursor: pointer; transition: 0.2s; border-left: 4px solid transparent; }
        .pasien-item:hover { background-color: #e9ecef; border-left: 4px solid #0d6efd; }
        .pasien-item.active { background-color: #cfe2ff; border-left: 4px solid #0d6efd; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary shadow mb-4">
    <div class="container-fluid px-4">
        <span class="navbar-brand fw-bold">
            <i class="fa-solid fa-user-doctor me-2"></i>DASHBOARD DOKTER
        </span>
        <a href="index.html" class="btn btn-outline-light btn-sm">Keluar</a>
    </div>
</nav>

<div class="container-fluid px-4">
    <div class="row">

        <!-- ===== LIST ANTRIAN ===== -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-bold text-primary">
                    <i class="fa-solid fa-list-ul me-2"></i> Antrian Masuk
                </div>
                <div class="card-body p-0">
                    <div id="list-antrian" class="list-group list-group-flush">
                        <div class="text-center py-4 text-muted">Memuat antrian...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ===== FORM PEMERIKSAAN ===== -->
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white fw-bold text-success d-flex justify-content-between">
                    <span>
                        <i class="fa-solid fa-stethoscope me-2"></i> Pemeriksaan Pasien
                    </span>
                    <span class="fw-bold text-danger" id="timer">00:00:00</span>
                </div>

                <div class="card-body" id="area-form">
                    <div class="text-center py-5 text-muted">
                        <i class="fa-solid fa-user-nurse fa-3x mb-3 opacity-50"></i>
                        <h5>Belum ada pasien dipilih</h5>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let timerInterval;
let seconds = 0;

/* ===============================
   AUTO REFRESH LIST ANTRIAN
================================ */
function loadListAntrian() {
    $("#list-antrian").load("get_list_antrian.php");
}
setInterval(loadListAntrian, 3000);
loadListAntrian();

/* ===============================
   KLIK PASIEN → TIMER LANGSUNG JALAN
================================ */
$(document).on('click', '.btn-periksa', function(){
    const idPasien = $(this).data('id');

    $('.pasien-item').removeClass('active');
    $(this).closest('.pasien-item').addClass('active');

    resetTimer();
    startTimer();

    $("#area-form").html(`
        <input type="hidden" id="durasi_pemeriksaan" value="0">

        <div id="formContent" class="mb-3 text-muted">
            Memuat data medis...
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Penjelasan Pemeriksaan</label>
            <textarea class="form-control" id="penjelasan" rows="4"
                placeholder="Tuliskan penjelasan hasil pemeriksaan..."></textarea>
        </div>

        <button class="btn btn-success w-100" id="btnSimpan">
            <i class="fa-solid fa-floppy-disk me-1"></i>
            Simpan Pemeriksaan
        </button>
    `);

    $("#formContent").load("get_form_pemeriksaan.php?id=" + idPasien);

    // SIMPAN PEMERIKSAAN
    $(document).off('click', '#btnSimpan').on('click', '#btnSimpan', function(){
        stopTimer();
        $('#durasi_pemeriksaan').val(seconds);

        alert(
            'Pemeriksaan disimpan\n' +
            'Durasi: ' + formatTime(seconds)
        );

        // NANTI: AJAX save ke proses_dokter.php
    });
});

/* ===============================
   TIMER FUNCTION
================================ */
function startTimer(){
    timerInterval = setInterval(() => {
        seconds++;
        $('#timer').text(formatTime(seconds));
    }, 1000);
}

function stopTimer(){
    clearInterval(timerInterval);
}

function resetTimer(){
    clearInterval(timerInterval);
    seconds = 0;
    $('#timer').text('00:00:00');
}

function formatTime(sec){
    const h = String(Math.floor(sec / 3600)).padStart(2, '0');
    const m = String(Math.floor((sec % 3600) / 60)).padStart(2, '0');
    const s = String(sec % 60).padStart(2, '0');
    return `${h}:${m}:${s}`;
}
</script>

</body>
</html>
