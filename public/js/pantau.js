/* Log Pengaduan: ringkasan (total / pending / selesai), tabel log, dan bagan */
(function () {
  'use strict';

  var BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  var TAHUN = 2026;
  var NOW = (function () { var p = (window.LOG_NOW || '').split('-'); return p.length === 3 ? new Date(+p[0], +p[1] - 1, +p[2]) : new Date(); })();
  var PAGE_SIZE = 8;

  var KATEGORI = [
    'Serangan DDoS volumetrik',
    'Intrusi / malware',
    'Kebocoran data',
    'Web defacement',
    'Phishing'
  ];
  var KAT_BOBOT = [0.26, 0.24, 0.14, 0.12, 0.24];

  var INSTANSI = [
    'Dinas Kominfo Surabaya', 'RSUD Dr. Soetomo', 'Bank Daerah Jatim', 'PDAM Surya Sembada',
    'Universitas Airlangga', 'Pelindo Regional 3', 'Dinas Pendidikan Jatim', 'BUMN Energi Wilayah Timur',
    'Pemkot Surabaya', 'Bandara Juanda', 'Telkom Regional 5', 'Dinas Kesehatan Jatim'
  ];

  /* ================= DATA DARI DATABASE =================
     Laravel mengisi window.LOG_DATA (id, date, instansi, jenis, prioritas, status)
     dan window.LOG_NOW (tanggal hari ini, format YYYY-MM-DD). */
  function buildData() {
    var rows = (window.LOG_DATA || []).map(function (r) {
      var p = r.date.split('-');
      return {
        id: r.id,
        date: new Date(+p[0], +p[1] - 1, +p[2]),
        instansi: r.instansi,
        kategori: r.jenis,
        prioritas: r.prioritas,
        status: r.status === 'selesai' ? 'done' : 'pending'
      };
    });
    rows.sort(function (a, b) { return b.date - a.date || (a.id < b.id ? 1 : -1); });
    KATEGORI = [];
    rows.forEach(function (r) { if (KATEGORI.indexOf(r.kategori) < 0) KATEGORI.push(r.kategori); });
    return rows;
  }

  var DATA = buildData();

  /* ================= STATISTIK ================= */
  function stats() {
    var s = { total: DATA.length, pending: 0, done: 0, months: [], kat: {} };
    var bulanIdx = [];
    for (var k = 5; k >= 0; k--) {          /* 6 bulan terakhir */
      var d = new Date(NOW.getFullYear(), NOW.getMonth() - k, 1);
      bulanIdx.push(d.getMonth());
      s.months.push({ label: BULAN[d.getMonth()], total: 0, pending: 0, done: 0 });
    }
    KATEGORI.forEach(function (c) { s.kat[c] = { pending: 0, done: 0 }; });
    DATA.forEach(function (r) {
      s[r.status]++;
      s.kat[r.kategori][r.status]++;
      var i = bulanIdx.indexOf(r.date.getMonth());
      if (i > -1) { s.months[i].total++; s.months[i][r.status]++; }
    });
    return s;
  }
  var S = stats();

  function $(id) { return document.getElementById(id); }
  function pct(a, b) { return b ? Math.round((a / b) * 100) : 0; }
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function countUp(el, to) {
    if (reduceMotion) { el.textContent = to; return; }
    var t0 = null;
    function step(t) {
      if (!t0) t0 = t;
      var p = Math.min(1, (t - t0) / 900), e = 1 - Math.pow(1 - p, 3);
      el.textContent = Math.round(to * e);
      if (p < 1) requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
  }

  /* ================= KPI ================= */
  function renderKpi() {
    countUp($('kpiTotal'), S.total);
    countUp($('kpiPending'), S.pending);
    countUp($('kpiDone'), S.done);

    var cur = S.months[S.months.length - 1], prev = S.months[S.months.length - 2];
    var diff = prev.total ? Math.round(((cur.total - prev.total) / prev.total) * 100) : 0;
    var arrow = diff > 0 ? '▲' : diff < 0 ? '▼' : '■';
    $('kpiTotalSub').innerHTML = '<strong>' + arrow + ' ' + Math.abs(diff) + '%</strong> dibanding bulan lalu (' +
      cur.total + ' laporan di ' + cur.label + ')';

    var pPend = pct(S.pending, S.total), pDone = pct(S.done, S.total);
    $('kpiPendingSub').innerHTML = '<strong>' + pPend + '%</strong> dari seluruh laporan menunggu tindak lanjut';
    $('kpiDoneSub').innerHTML = 'Tingkat penyelesaian <strong>' + pDone + '%</strong>';
    setTimeout(function () {
      $('barPending').style.width = pPend + '%';
      $('barDone').style.width = pDone + '%';
    }, 80);

    $('cntAll').textContent = '(' + S.total + ')';
    $('cntPending').textContent = '(' + S.pending + ')';
    $('cntDone').textContent = '(' + S.done + ')';
    $('lpUpdated').textContent = 'Diperbarui ' + NOW.getDate() + ' ' + BULAN[NOW.getMonth()] + ' ' + NOW.getFullYear();
  }

  /* ================= TABEL LOG ================= */
  var filter = 'all', query = '', limit = PAGE_SIZE;
  var rowsEl = $('lpRows');

  function fmtDate(d) { return d.getDate() + ' ' + BULAN[d.getMonth()] + ' ' + d.getFullYear(); }

  function matches(r) {
    if (filter !== 'all' && r.status !== filter) return false;
    if (!query) return true;
    return (r.id + ' ' + r.instansi + ' ' + r.kategori).toLowerCase().indexOf(query) > -1;
  }

  function renderRows() {
    var list = DATA.filter(matches);
    var shown = list.slice(0, limit);
    rowsEl.innerHTML = shown.map(function (r) {
      var chip = r.status === 'pending'
        ? '<span class="lp-chip pending"><i class="fa-solid fa-clock" aria-hidden="true"></i> Pending</span>'
        : '<span class="lp-chip done"><i class="fa-solid fa-circle-check" aria-hidden="true"></i> Selesai</span>';
      return '<tr>' +
        '<td class="lp-id mono">' + r.id + '</td>' +
        '<td class="lp-date">' + fmtDate(r.date) + '</td>' +
        '<td class="lp-who">' + r.instansi + '</td>' +
        '<td>' + r.kategori + '</td>' +
        '<td><span class="lp-prio ' + r.prioritas.toLowerCase() + '">' + r.prioritas + '</span></td>' +
        '<td>' + chip + '</td></tr>';
    }).join('');
    $('lpEmpty').hidden = list.length > 0;
    $('lpShown').textContent = 'Menampilkan ' + shown.length + ' dari ' + list.length + ' laporan';
    $('lpMore').style.display = shown.length < list.length ? '' : 'none';
  }

  document.querySelectorAll('.filter-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      filter = btn.getAttribute('data-filter');
      limit = PAGE_SIZE;
      document.querySelectorAll('.filter-btn').forEach(function (b) {
        var on = b === btn;
        b.classList.toggle('active', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
      });
      renderRows();
    });
  });
  $('lpSearch').addEventListener('input', function (e) {
    query = e.target.value.trim().toLowerCase();
    limit = PAGE_SIZE;
    renderRows();
  });
  $('lpMore').addEventListener('click', function () { limit += PAGE_SIZE; renderRows(); });

  /* ================= BAGAN ================= */
  function cssVar(name, fallback) {
    var v = getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    return v || fallback;
  }

  function renderCharts() {
    if (typeof Chart === 'undefined') { $('chartFallback').style.display = 'block'; return; }

    var cTotal = cssVar('--chart-total', '#1D63B8');
    var cPend = cssVar('--chart-pending', '#F59E0B');
    var cDone = cssVar('--chart-done', '#16A34A');
    var navy = cssVar('--navy-primary', '#0B2545');
    var grid = '#E2E8F0', muted = '#64748B';

    Chart.defaults.font.family = "'Plus Jakarta Sans', sans-serif";
    Chart.defaults.font.size = 12;
    Chart.defaults.color = muted;
    if (reduceMotion) Chart.defaults.animation = false;

    var tooltip = {
      backgroundColor: navy, titleColor: '#fff', bodyColor: '#E2E8F0',
      padding: 10, cornerRadius: 8, boxPadding: 4
    };
    var legend = { position: 'bottom', labels: { usePointStyle: true, pointStyle: 'circle', boxWidth: 8, padding: 16 } };

    /* 1) Tren bulanan */
    var ctx1 = $('chartTrend').getContext('2d');
    var fill = ctx1.createLinearGradient(0, 0, 0, 300);
    fill.addColorStop(0, 'rgba(29, 99, 184, 0.28)');
    fill.addColorStop(1, 'rgba(29, 99, 184, 0)');
    new Chart(ctx1, {
      type: 'line',
      data: {
        labels: S.months.map(function (m) { return m.label; }),
        datasets: [
          { label: 'Total', data: S.months.map(function (m) { return m.total; }), borderColor: cTotal, backgroundColor: fill, fill: true, tension: 0.35, borderWidth: 3, pointRadius: 4, pointBackgroundColor: '#fff', pointBorderWidth: 2 },
          { label: 'Selesai', data: S.months.map(function (m) { return m.done; }), borderColor: cDone, tension: 0.35, borderWidth: 2.5, pointRadius: 3, pointBackgroundColor: '#fff', pointBorderWidth: 2 },
          { label: 'Pending', data: S.months.map(function (m) { return m.pending; }), borderColor: cPend, tension: 0.35, borderWidth: 2.5, pointRadius: 3, pointBackgroundColor: '#fff', pointBorderWidth: 2 }
        ]
      },
      options: {
        responsive: true, maintainAspectRatio: false,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: legend, tooltip: tooltip },
        scales: {
          x: { grid: { display: false } },
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: grid } }
        }
      }
    });

    /* 2) Komposisi status (donat + persentase di tengah) */
    var centerText = {
      id: 'centerText',
      afterDraw: function (chart) {
        var a = chart.chartArea, c = chart.ctx;
        var x = (a.left + a.right) / 2, y = (a.top + a.bottom) / 2;
        c.save();
        c.textAlign = 'center'; c.textBaseline = 'middle';
        c.fillStyle = navy;
        c.font = "800 30px 'Plus Jakarta Sans', sans-serif";
        c.fillText(pct(S.done, S.total) + '%', x, y - 8);
        c.fillStyle = muted;
        c.font = "600 12px 'Plus Jakarta Sans', sans-serif";
        c.fillText('selesai', x, y + 16);
        c.restore();
      }
    };
    new Chart($('chartStatus').getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Selesai', 'Pending'],
        datasets: [{ data: [S.done, S.pending], backgroundColor: [cDone, cPend], borderColor: '#fff', borderWidth: 3, hoverOffset: 6 }]
      },
      options: {
        responsive: true, maintainAspectRatio: false, cutout: '70%',
        plugins: { legend: legend, tooltip: tooltip }
      },
      plugins: [centerText]
    });
  }

  /* ================= init ================= */
  renderKpi();
  renderRows();
  renderCharts();
})();
