{{-- Footer BPKAD - Responsive --}}
<footer class="text-white" style="background-color: #1e3a8a; padding: 2px 0;">
  <div class="container-fluid px-0 px-md-2">
    <div class="row">
      
      {{-- Marquee --}}
      <div class="col-12 col-md-8 d-flex align-items-center mb-2 mb-md-0">
        <div class="marquee-container">
          <div class="marquee-track">
            <span class="fw-bold responsive-marquee">
              SELAMAT DATANG DI BADAN PENGELOLAAN KEUANGAN DAN ASET DAERAH
            </span>
            <span class="fw-bold responsive-marquee">
              SELAMAT DATANG DI BADAN PENGELOLAAN KEUANGAN DAN ASET DAERAH
            </span>
            <span class="fw-bold responsive-marquee">
              SELAMAT DATANG DI BADAN PENGELOLAAN KEUANGAN DAN ASET DAERAH
            </span>
          </div>
        </div>
      </div>

      {{-- Date Time --}}
      <div class="col-12 col-md-4 text-center text-md-end d-flex flex-column justify-content-center">
        <div class="fw-bold responsive-time" id="current-time"></div>
        <div class="responsive-date" id="current-date"></div>
      </div>
    </div>
  </div>
</footer>

{{-- CSS --}}
<style>
/* Marquee */
.marquee-container {
  overflow: hidden;
  position: relative;
  width: 100%;
}

.marquee-track {
  display: flex;         
  white-space: nowrap;
  animation: marquee 15s linear infinite;
}

.marquee-track span {
  margin: 0;
  padding-right: 50px;
  line-height: 1.2;
}

@keyframes marquee {
  0% { transform: translateX(100%); }
  100% { transform: translateX(-100%); }
}

/* Time & Date */
.responsive-time, 
.responsive-date {
  line-height: 1.2;
  display: block;
}

.responsive-date {
  margin-top: 2px;
}

/* Responsive Font Sizes */
@media (max-width: 576px) {
  .responsive-marquee { font-size: 12px !important; }
  .responsive-time { font-size: 14px !important; }
  .responsive-date { font-size: 11px !important; }
  .marquee-track { animation-duration: 12s; }
}

@media (min-width: 577px) and (max-width: 768px) {
  .responsive-marquee { font-size: 14px !important; }
  .responsive-time { font-size: 16px !important; }
  .responsive-date { font-size: 12px !important; }
}

@media (min-width: 769px) {
  .responsive-marquee { font-size: 16px !important; }
  .responsive-time { font-size: 16px !important; }
  .responsive-date { font-size: 13px !important; }
}
</style>

{{-- JavaScript untuk update waktu real-time --}}
<script>
function updateTime() {
  const now = new Date();
  const timeOptions = { hour: '2-digit', minute: '2-digit', hour12: true };
  const dateOptions = { day: '2-digit', month: 'long', year: 'numeric' };

  const timeElement = document.getElementById('current-time');
  const dateElement = document.getElementById('current-date');

  if (timeElement) {
    timeElement.textContent = now.toLocaleTimeString('id-ID', timeOptions);
  }
  if (dateElement) {
    dateElement.textContent = now.toLocaleDateString('id-ID', dateOptions).toUpperCase();
  }
}
setInterval(updateTime, 1000);
updateTime();
</script>
