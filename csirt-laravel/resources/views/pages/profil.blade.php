@extends('layouts.app')
@section('title', 'Profil RADNET-CSIRT - PT Radnet Digital Indonesia')
@section('content')

   <!-- Profile Perusahaan -->
   <section id="profil-perusahaan" style="background:#FFFFFF;">
    <!-- Banner Atas Biru Miring + Desain Grafis -->
      <div style="position:relative; background:linear-gradient(120deg, #0B2545 0%, #134074 55%, #1E3A8A 100%); color:#FFFFFF; padding:64px 0 110px; overflow:hidden;">
        <!-- Pola Titik Halus (Dot Grid) -->
        <div aria-hidden="true" style="position:absolute; inset:0; background-image:radial-gradient(rgba(255,255,255,0.18) 1.25px, transparent 1.25px); background-size:22px 22px; pointer-events:none; z-index:1;"></div>

        <!-- Grafis Geometris & Garis Lengkung Dekoratif -->
        <svg viewBox="0 0 1440 320" preserveAspectRatio="none" aria-hidden="true" style="position:absolute; inset:0; width:100%; height:100%; pointer-events:none; z-index:1;">
          <circle cx="1160" cy="70" r="130" fill="#FFFFFF" fill-opacity="0.07"></circle>
          <circle cx="1275" cy="145" r="78" fill="#FACC15" fill-opacity="0.14"></circle>
          <circle cx="720" cy="42" r="56" fill="#FFFFFF" fill-opacity="0.06"></circle>
          <path d="M-40,210 Q320,120 710,195 T1480,150" fill="none" stroke="#FFFFFF" stroke-opacity="0.14" stroke-width="2"></path>
          <path d="M880,255 Q1130,185 1470,220" fill="none" stroke="#FACC15" stroke-opacity="0.28" stroke-width="2.5" stroke-dasharray="8 8"></path>
        </svg>

        <div class="container" style="position:relative; z-index:2; display:grid; grid-template-columns:minmax(0, 1.3fr) minmax(0, 0.7fr); gap:24px; align-items:center;">
          <div>
            <span class="mono" style="display:inline-block; font-size:11.5px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:#FDE047; margin-bottom:10px;">
              Profil &amp; Ketahanan Siber
            </span>
            <h1 style="margin:0; font-size:clamp(30px, 4vw, 44px); font-weight:800; color:#FFFFFF; letter-spacing:-0.02em;">
              Tentang Kami
            </h1>
            <p style="margin:10px 0 0; font-size:15px; color:rgba(255,255,255,0.9); max-width:540px; line-height:1.65;">
              PT Radnet Digital Indonesia &amp; RADNET-CSIRT — Pusat pemantauan dan tanggap insiden siber 24/7.
            </p>
          </div>

          <!-- Ilustrasi Ringkas di Sisi Kanan -->
          <div style="display:flex; justify-content:flex-end;">
            <div style="position:relative;">
              <div style="display:flex; align-items:center; gap:12px; margin-bottom:10px;">
                <div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Potongan Miring Putih di Bawah Banner -->
        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true" style="position:absolute; bottom:-1px; left:0; width:100%; height:72px; z-index:2; display:block;">
          <polygon points="0,110 1440,25 1440,110" fill="#FFFFFF"></polygon>
        </svg>
      </div>

      <!-- Konten 2 Kolom: Kiri Judul Besar, Kanan Narasi Profil -->
      <div class="container" style="padding: 48px 0 36px;">
        <div style="display:grid; grid-template-columns:minmax(0, 0.85fr) minmax(0, 1.35fr); gap:40px; align-items:start;">
          <!-- Kolom Kiri -->
          <div>
            <span class="mono" style="display:block; font-size:11.5px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:#D97706; margin-bottom:10px;">
              SIAPAKAH KAMI?
            </span>
            <h2 style="margin:0; font-size:clamp(26px, 3vw, 36px); line-height:1.22; font-weight:800; color:#1E3A8A;">
              Digital Solution Provider Pilihan Anda
            </h2>
          </div>

          <!-- Kolom Kanan (Narasi Profil Perusahaan) -->
          <div style="display:flex; flex-direction:column; gap:16px; font-size:15px; line-height:1.8; color:#475569;">
            <p style="margin:0;">
              <strong>PT Radnet Digital Indonesia</strong> adalah perusahaan yang bergerak pada bidang layanan solusi digital. Kami membantu organisasi, instansi, maupun kebutuhan bisnis dan operasional dengan menghadirkan layanan infrastruktur digital yang andal—mulai dari konektivitas internet, layanan cloud atau server, manajemen domain dan DNS, hingga layanan keamanan digital.
            </p>
            <p style="margin:0;">
              Melalui <strong>RADNET-CSIRT</strong> yang didukung oleh <strong>SOC Surabaya</strong>, tim kami berperan dalam pemantauan keamanan jaringan, deteksi dini anomali, triase laporan insiden, serta koordinasi mitigasi dan pemulihan sistem agar layanan digital tetap berjalan aman dan berkesinambungan.
            </p>
            <p style="margin:0;">
              Komitmen kami adalah memastikan pemanfaatan teknologi dan infrastruktur digital tidak hanya mendukung produktivitas, tetapi juga memiliki tingkat ketahanan keamanan siber yang terukur dan responsif terhadap berbagai potensi ancaman.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- VISI & MISI -->
   
    <section id="visi-misi" class="section" style="padding-top: 24px; padding-bottom: 24px;">
      <div class="container">
        <div class="section-header">
          <h2>Visi &amp; Misi RADNET-CSIRT</h2>
          <p>Landasan operasional dan komitmen perlindungan keamanan siber bagi konstituen.</p>
        </div>

        <div class="grid-2" style="gap: 24px; align-items: stretch;">
          <!-- Kartu Visi + Grafis Biru -->
          <div class="form-card" style="position:relative; overflow:hidden; border-left: 4px solid #1E3A8A; background: linear-gradient(160deg, #FFFFFF 55%, #EFF6FF 100%);">
            <!-- Grafis Dekoratif Biru -->
            <svg viewBox="0 0 220 220" aria-hidden="true" style="position:absolute; right:-36px; bottom:-36px; width:175px; height:175px; pointer-events:none; opacity:0.9;">
              <circle cx="145" cy="145" r="78" fill="#DBEAFE"></circle>
              <circle cx="165" cy="165" r="46" fill="#1E3A8A" fill-opacity="0.14"></circle>
              <path d="M25,185 Q95,120 195,155 L220,220 L0,220 Z" fill="#1E3A8A" fill-opacity="0.08"></path>
            </svg>

            <div style="position:relative; z-index:2;">
              <span class="card-eyebrow" style="color:#1E3A8A;">VISI</span>
              <h3 style="font-size:21px; margin-bottom:12px;">Menjadi Garda Terdepan Respons &amp; Ketahanan Siber yang Responsif dan Terpercaya</h3>
              <p style="font-size:15px; line-height:1.75; color:#475569; margin:0;">
                Mewujudkan ekosistem digital yang aman, tangguh, dan berkesinambungan bagi PT Radnet Digital Indonesia serta seluruh konstituen melalui deteksi dini, mitigasi insiden yang cepat, dan peningkatan kesadaran keamanan informasi.
              </p>
            </div>
          </div>

          <!-- Kartu Misi + Grafis Biru -->
          <div class="form-card" style="position:relative; overflow:hidden; border-left: 4px solid #1D4ED8; background: linear-gradient(160deg, #FFFFFF 55%, #F0F9FF 100%);">
            <!-- Grafis Dekoratif Biru -->
            <svg viewBox="0 0 220 220" aria-hidden="true" style="position:absolute; right:-32px; top:-32px; width:165px; height:165px; pointer-events:none;">
              <circle cx="155" cy="65" r="72" fill="#E0F2FE"></circle>
              <circle cx="175" cy="45" r="38" fill="#1E3A8A" fill-opacity="0.12"></circle>
              <path d="M90,0 L220,0 L220,125 Q150,80 90,0 Z" fill="#1D4ED8" fill-opacity="0.08"></path>
            </svg>

            <div style="position:relative; z-index:2;">
              <span class="card-eyebrow" style="color:#1E3A8A;">MISI</span>
              <h3 style="font-size:21px; margin-bottom:12px;">Komitmen Operasional Sehari-hari</h3>
              <ul style="list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:10px; font-size:14.5px; line-height:1.65; color:#334155;">
                <li style="display:flex; gap:10px; align-items:flex-start;">
                  <i class="fa-solid fa-circle-check" style="color:#1E3A8A; margin-top:4px;" aria-hidden="true"></i>
                  <span>Menjalankan pemantauan jaringan dan deteksi anomali 24/7 melalui SOC Surabaya.</span>
                </li>
                <li style="display:flex; gap:10px; align-items:flex-start;">
                  <i class="fa-solid fa-circle-check" style="color:#1E3A8A; margin-top:4px;" aria-hidden="true"></i>
                  <span>Melakukan triase, mitigasi serangan siber, analisis forensik, dan pemulihan sistem terdampak.</span>
                </li>
                <li style="display:flex; gap:10px; align-items:flex-start;">
                  <i class="fa-solid fa-circle-check" style="color:#1E3A8A; margin-top:4px;" aria-hidden="true"></i>
                  <span>Menyebarkan peringatan dini kerentanan, intelijen ancaman, serta edukasi keamanan bagi konstituen.</span>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION TIM (FOTO ORANG + GRAFIS BIRU SENADA) -->
 <section id="tim-csirt" class="section" style="padding-top: 24px;">
  <div class="container">
    <div class="section-header">
      <h2>Tim RADNET-CSIRT</h2>
    </div>

    <div class="service-grid-3">
      <!-- 1 -->
      @foreach($team as $m)
      <article class="service-card team-name-card" tabindex="0" style="position:relative; min-height:265px; padding:28px 20px; border-radius:20px; overflow:hidden; border-bottom:3px solid #1E3A8A; background:linear-gradient(165deg, #FFFFFF 45%, #EFF6FF 100%); display:flex; align-items:center; justify-content:center;">
        <!-- Grafis Geometris Biru -->
        <svg viewBox="0 0 240 240" aria-hidden="true" style="position:absolute; inset:0; width:100%; height:100%; pointer-events:none; z-index:1;">
          <circle cx="205" cy="35" r="56" fill="#1E3A8A" fill-opacity="0.09"></circle>
          <circle cx="28" cy="212" r="64" fill="#1D4ED8" fill-opacity="0.08"></circle>
          <path d="M0,190 Q80,155 155,195 T240,180 L240,240 L0,240 Z" fill="#1E3A8A" fill-opacity="0.07"></path>
        </svg>

        <!-- Background Logo radnet.png -->
        <img src="{{ asset('img/radnet.png') }}" alt="" aria-hidden="true" class="team-card-bg-logo" style="position:absolute; inset:50% auto auto 50%; transform:translate(-50%, -50%) rotate(-10deg); width:80%; max-width:250px; height:auto; object-fit:contain; opacity:0.5; pointer-events:none; z-index:0;">

        <div style="position:relative; z-index:2; display:flex; flex-direction:column; align-items:center; text-align:center;">
          <!-- Ring Luar + Circle Foto -->
          <div style="padding:5px; border-radius:50%; border:2px dashed rgba(30, 58, 138, 0.35); background:rgba(255,255,255,0.6);">
            <div class="team-avatar-circle" style="width:120px; height:120px; border-radius:50%; overflow:hidden; border:4px solid #FFFFFF; box-shadow:0 10px 24px rgba(30, 58, 138, 0.22); background:#DBEAFE;">
              <img src="{{ $m->photo_url }}" alt="{{ $m->nama }}" style="width:100%; height:100%; object-fit:cover; object-position:top; display:block;" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
              <div style="display:none; width:100%; height:100%; align-items:center; justify-content:center; background:linear-gradient(135deg,#1E3A8A,#1E3A8A); color:#FFFFFF; font-weight:800; font-size:24px;" class="mono">{{ $m->initials }}</div>
            </div>
          </div>
          <h4 class="team-member-name" style="margin:14px 0 0; font-size:17px; font-weight:800; color:#0F172A;">{{ $m->nama }}</h4>
          @if($m->jabatan)<span style="margin-top:4px; font-size:12.5px; color:#475569;">{{ $m->jabatan }}</span>@endif
          <span class="mono" style="margin-top:6px; display:inline-block; width:36px; height:3px; border-radius:999px; background:#1E3A8A;"></span>
        </div>
      </article>
      @endforeach
    </div>
  </div>
</section>

@endsection
@push('scripts')
  <script src="{{ asset('js/profile.js') }}"></script>
@endpush
