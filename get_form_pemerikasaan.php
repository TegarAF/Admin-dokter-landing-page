<!-- ===== TIMER PEMERIKSAAN ===== -->
<div class="d-flex justify-content-between align-items-center mb-3 p-3 border rounded bg-light">
  <div>
    <small class="text-muted">Durasi Pemeriksaan</small>
    <h4 class="fw-bold mb-0" id="timer">00:00:00</h4>
  </div>

  <div>
    <button class="btn btn-success btn-sm me-2" id="btnStart">
      <i class="fa-solid fa-play"></i> Start
    </button>
    <button class="btn btn-danger btn-sm" id="btnStop" disabled>
      <i class="fa-solid fa-stop"></i> Stop
    </button>
  </div>
</div>
<!-- ===== PENJELASAN PEMERIKSAAN ===== -->
<div id="penjelasanArea" class="mt-4 d-none">
  <label class="form-label fw-semibold">
    Penjelasan Pemeriksaan
  </label>
  <textarea name="penjelasan"
            class="form-control"
            rows="4"
            placeholder="Tuliskan penjelasan hasil pemeriksaan untuk pasien..."></textarea>
</div>
<script>
let timerInterval;
let seconds = 0;

function formatTime(sec){
  const h = String(Math.floor(sec / 3600)).padStart(2, '0');
  const m = String(Math.floor((sec % 3600) / 60)).padStart(2, '0');
  const s = String(sec % 60).padStart(2, '0');
  return `${h}:${m}:${s}`;
}

document.getElementById('btnStart').addEventListener('click', function(){
  this.disabled = true;
  document.getElementById('btnStop').disabled = false;

  timerInterval = setInterval(() => {
    seconds++;
    document.getElementById('timer').innerText = formatTime(seconds);
  }, 1000);
});

document.getElementById('btnStop').addEventListener('click', function(){
  clearInterval(timerInterval);
  this.disabled = true;

  // tampilkan form penjelasan
  document.getElementById('penjelasanArea').classList.remove('d-none');
});
</script>
