@extends('layouts.app')
@section('title', 'Log Pengaduan - RADNET-CSIRT Indonesia')
@section('content')

  <section class="lp-hero">
    <div class="container">
      <div class="lp-hero-top">
        <div>
          <span class="lp-eyebrow mono">LOG PENGADUAN</span>
          <h1>Log pengaduan insiden siber</h1>
          <p>Rekap seluruh laporan yang diterima CSIRT, lengkap dengan status penanganan dan tren bulanan.</p>
        </div>
        <div class="lp-hero-actions">
          <span class="lp-updated mono" id="lpUpdated"></span>
        
        </div>
      </div>
    </div>
  </section>

  <section class="lp-body">
    <div class="container">

      <!-- RINGKASAN: total, pending, selesai -->
      <div class="lp-kpis">
        <article class="lp-kpi">
          <div class="lp-kpi-top">
            <span class="lp-kpi-label">Total laporan masuk</span>
            <span class="lp-kpi-icon"><i class="fa-solid fa-inbox" aria-hidden="true"></i></span>
          </div>
          <div class="lp-kpi-value" id="kpiTotal">0</div>
          <div class="lp-kpi-sub" id="kpiTotalSub"></div>
        </article>

        <article class="lp-kpi is-pending">
          <div class="lp-kpi-top">
            <span class="lp-kpi-label">Laporan pending</span>
            <span class="lp-kpi-icon"><i class="fa-solid fa-hourglass-half" aria-hidden="true"></i></span>
          </div>
          <div class="lp-kpi-value" id="kpiPending">0</div>
          <div class="lp-bar" aria-hidden="true"><i id="barPending"></i></div>
          <div class="lp-kpi-sub" id="kpiPendingSub"></div>
        </article>

        <article class="lp-kpi is-done">
          <div class="lp-kpi-top">
            <span class="lp-kpi-label">Laporan selesai ditangani</span>
            <span class="lp-kpi-icon"><i class="fa-solid fa-circle-check" aria-hidden="true"></i></span>
          </div>
          <div class="lp-kpi-value" id="kpiDone">0</div>
          <div class="lp-bar" aria-hidden="true"><i id="barDone"></i></div>
          <div class="lp-kpi-sub" id="kpiDoneSub"></div>
        </article>
      </div>

      <!-- LOG -->
      <div class="lp-card">
        <div class="lp-card-head">
          <div>
            <span class="card-eyebrow">DAFTAR LAPORAN</span>
            <h2>Riwayat pengaduan</h2>
            <p>Laporan terbaru ditampilkan paling atas.</p>
          </div>
          <div class="lp-tools">
            <div class="search-box">
              <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
              <input type="search" id="lpSearch" placeholder="Cari ID, instansi, atau jenis insiden" aria-label="Cari laporan">
            </div>
            <div class="filter-pills" role="group" aria-label="Filter status laporan">
              <button type="button" class="filter-btn active" data-filter="all" aria-pressed="true">Semua <span id="cntAll"></span></button>
              <button type="button" class="filter-btn" data-filter="pending" aria-pressed="false">Pending <span id="cntPending"></span></button>
              <button type="button" class="filter-btn" data-filter="done" aria-pressed="false">Selesai <span id="cntDone"></span></button>
            </div>
          </div>
        </div>

        <div class="lp-table-wrap">
          <table class="lp-table">
            <thead>
              <tr>
                <th scope="col">ID laporan</th>
                <th scope="col">Tanggal</th>
                <th scope="col">Instansi pelapor</th>
                <th scope="col">Jenis insiden</th>
                <th scope="col">Prioritas</th>
                <th scope="col">Status</th>
              </tr>
            </thead>
            <tbody id="lpRows"></tbody>
          </table>
        </div>
        <div class="lp-empty" id="lpEmpty" hidden>
          <i class="fa-regular fa-folder-open" aria-hidden="true"></i>
          Tidak ada laporan yang cocok dengan pencarian.
        </div>
        <div class="lp-log-foot">
          <span id="lpShown"></span>
          <button type="button" class="btn-outline" id="lpMore">
            <i class="fa-solid fa-chevron-down" aria-hidden="true"></i> Tampilkan lebih banyak
          </button>
        </div>
      </div>

      <!-- BAGAN -->
      <div class="lp-charts-title">
        <span class="card-eyebrow">STATISTIK</span>
        <h2>Grafik pengaduan</h2>
        <p>Komposisi laporan berdasarkan status penanganan dan jenis insiden.</p>
      </div>

      <div class="lp-charts">
        <div class="lp-card lp-chart-card">
          <h3>Status penanganan</h3>
          <p class="lp-chart-sub">Perbandingan laporan selesai dan pending</p>
          <div class="lp-chart-box"><canvas id="chartStatus" role="img" aria-label="Grafik lingkaran status penanganan"></canvas></div>
        </div>
        <div class="lp-card lp-chart-card">
          <h3>Jenis insiden</h3>
          <p class="lp-chart-sub">Komposisi laporan berdasarkan jenis insiden</p>
          <div class="lp-chart-box"><canvas id="chartKat" role="img" aria-label="Grafik lingkaran jenis insiden"></canvas></div>
        </div>
      </div>
      <p class="lp-chart-fallback" id="chartFallback">Grafik tidak dapat dimuat. Periksa koneksi internet lalu muat ulang halaman.</p>

    </div>
  </section>
  
@endsection
@push('scripts')
  <script>window.LOG_DATA = @json($reports); window.LOG_NOW = '{{ now()->toDateString() }}';</script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
  <script src="{{ asset('js/pantau.js') }}"></script>
@endpush
