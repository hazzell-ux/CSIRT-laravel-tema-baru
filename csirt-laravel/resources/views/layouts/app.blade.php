<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title')</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600;700&family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  
  <!-- Font Awesome 6 Free -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

  <!-- Menghubungkan file CSS eksternal -->
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
  <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
  @stack('styles')
</head>
<body>
@include('partials.loader')
  <div class="topbar">
    <div class="container topbar-inner">
      <div class="topbar-left">
        <a href="tel:15027478"><i class="fa-solid fa-phone-volume" style="color:#F87171;"></i> 24/7 Hotline: <strong class="mono">150-CSIRT</strong></a>
        <a href="mailto:cert@csirt.id"><i class="fa-solid fa-envelope"></i> <span class="mono">cert@csirt.id</span></a>
      </div>
      <div class="topbar-right">
        <button type="button" class="mono pgp-tag" id="copyPgp" title="Salin Key ID PGP">PGP: 0x9B4F81C2 <i class="fa-regular fa-copy" aria-hidden="true"></i></button>
        <span>|</span>
        <span class="mono">ID</span>
      </div>
    </div>
  </div>

  <!-- MAIN NAVBAR -->
  @php $rn = Route::currentRouteName(); $act = fn($n) => $rn === $n ? 'active' : ''; @endphp
  <nav class="navbar">
    <div class="container navbar-inner">
      <a href="{{ route('beranda') }}" class="brand">
        <img src="{{ asset('img/logo-radnext.png') }}" alt="radneXt" width="376" height="200" class="brand-logo">
        <div class="brand-text"><strong>CSIRT INDONESIA</strong><span>TIM TANGGAP INSIDEN SIBER NASIONAL</span></div>
      </a>
      <ul class="nav-links" id="navLinks">
        <li><a href="{{ route('profil') }}" class="{{ $act('profil') }}">Profil</a></li>
        <li><a href="{{ route('beranda') }}" class="{{ $act('beranda') }}">Beranda</a></li>
        <li><a href="{{ route('pantau') }}" class="{{ $act('pantau') }}">Log Pengaduan</a></li>
        <li><a href="{{ route('peringatan') }}" class="{{ $act('peringatan') }}">Peringatan Siber</a></li>
        <li><a href="{{ route('edukasi') }}" class="{{ $act('edukasi') }}">Edukasi &amp; Media</a></li>
        <li><a href="{{ route('hubungi') }}" class="{{ $act('hubungi') }}">Hubungi Kami</a></li>
        <li><button type="button" class="btn-lapor open-incident-modal"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Lapor insiden</button></li>
      </ul>
      <button type="button" class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Menu"><i class="fa-solid fa-bars" aria-hidden="true"></i></button>
    </div>
  </nav>
  <main>
@yield('content')
  </main>
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <div class="footer-logo-wrap" style="display:flex; align-items:center; gap:10px;">
            <img src="{{ asset('img/radnet.png') }}" alt="radneXt" class="brand-logo">
            <div class="brand-text">
              <strong style="display:block; font-size:18px; color:#ffffff; letter-spacing:0.5px;">CSIRT</strong>
              <span style="display:block; font-size:11px; color:#CBD5E1;">Tim Tanggap Insiden Siber</span>
            </div>
          </div>
          <p>CSIRT mengoordinasikan penanganan insiden siber dan perlindungan infrastruktur informasi vital secara sigap dan terukur.</p>
          <div class="footer-contacts-meta" style="margin-top:12px; font-size:12px; color:#94A3B8; display:flex; flex-direction:column; gap:6px;">
            <span><i class="fa-solid fa-phone" aria-hidden="true"></i> <strong class="mono">150-CSIRT</strong> (24/7)</span>
            <span><i class="fa-solid fa-envelope" aria-hidden="true"></i> <span class="mono">cert@csirt.id</span></span>
          </div>
        </div>

        <div class="footer-col">
          <strong>Kontak</strong>
          <ul>
            <li><a href="tel:15027478">Hotline 150-CSIRT</a></li>
            <li><a href="mailto:cert@csirt.id">cert@csirt.id</a></li>
            <li><a href="mailto:insiden@csirt.id">insiden@csirt.id</a></li>
            <li><a href="{{ route('beranda') }}#konsultasi">Formulir konsultasi</a></li>
          </ul>
        </div>

        <div class="footer-col">
          <strong>Tautan &amp; Regulasi</strong>
          <ul>
            <li><a href="{{ route('profil') }}">Profil CSIRT</a></li>
            <li><a href="{{ route('pantau') }}">Log pengaduan</a></li>
            <li><a href="{{ route('peringatan') }}">Peringatan siber</a></li>
            <li><a href="{{ route('edukasi') }}">Edukasi dan media</a></li>
            <li><a href="{{ route('profil') }}#rfc2350">RFC 2350</a></li>
            <li><a href="{{ route('profil') }}#regulasi">UU No. 27 Tahun 2022 tentang PDP</a></li>
            <li><a href="{{ route('profil') }}#regulasi">Perpres No. 82 Tahun 2022 tentang IIK</a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; 2026 CSIRT. Hak cipta dilindungi.</span>
        <span>Standar RFC 2350 &amp; koordinasi keamanan siber nasional.</span>
      </div>
    </div>
  </footer>

  
  <!-- MODAL LAPOR INSIDEN (dipakai semua halaman, dikendalikan js/lapor.js) -->
  <div class="modal-backdrop" id="incidentModal" role="dialog" aria-modal="true" aria-labelledby="incidentModalTitle">
    <div class="modal-box">
      <div class="modal-header">
        <div>
          <span class="modal-eyebrow">LAPOR INSIDEN SIBER</span>
          <h3 id="incidentModalTitle" style="margin:4px 0 0;">Formulir Laporan Insiden</h3>
        </div>
        <button type="button" class="modal-close" id="closeModalBtn" aria-label="Tutup formulir">&times;</button>
      </div>
      <form id="incidentForm">
        <div class="form-grid">
          <div class="form-group full">
            <label for="pelapor">Nama Instansi / Pelapor *</label>
            <input type="text" id="pelapor" maxlength="200" required placeholder="Contoh: PT / Instansi Anda">
          </div>
          <div class="form-group">
            <label for="klasifikasiTlp">Klasifikasi TLP *</label>
            <select id="klasifikasiTlp" required>
              <option value="TLP:AMBER">TLP:AMBER</option>
              <option value="TLP:RED">TLP:RED</option>
              <option value="TLP:GREEN">TLP:GREEN</option>
            </select>
          </div>
          <div class="form-group">
            <label for="kritikalitas">Tingkat Kritikalitas *</label>
            <select id="kritikalitas" required>
              <option value="P1">P1 - Kritis</option>
              <option value="P2" selected>P2 - Tinggi</option>
              <option value="P3">P3 - Sedang</option>
            </select>
          </div>
          <div class="form-group full">
            <label for="jenisInsiden">Jenis Insiden *</label>
            <select id="jenisInsiden" required>
              <option value="">Pilih jenis insiden</option>
              <option>Intrusi / malware</option>
              <option>Serangan DDoS volumetrik</option>
              <option>Phishing</option>
              <option>Kebocoran data</option>
              <option>Web defacement</option>
              <option>Lainnya</option>
            </select>
          </div>
          <div class="form-group full">
            <label for="kronologi">Kronologi Singkat *</label>
            <textarea id="kronologi" rows="4" maxlength="5000" required placeholder="Waktu kejadian, sistem/IP/domain terdampak, dan apa yang terlihat"></textarea>
          </div>
        </div>
        <div class="form-footer">
          <span class="form-note">* Jangan cantumkan password atau kredensial.</span>
          <button type="submit" class="btn-primary">Kirim Laporan</button>
        </div>
      </form>
    </div>
  </div>

  <div class="toast" id="toastNotif" role="status" aria-live="polite"><span id="toastMessage"></span></div>

  <script src="{{ asset('js/lapor.js') }}"></script>
  <script src="{{ asset('js/ui.js') }}" defer></script>
  @stack('scripts')
  <script src="{{ asset('js/navbar.js') }}"></script>
</body>
</html>
