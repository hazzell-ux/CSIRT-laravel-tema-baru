@extends('layouts.app')
@section('title', 'Layanan CSIRT Indonesia - Tim Tanggap Insiden Siber Nasional')
@section('content')

  <!-- HERO BANNER -->
  <header class="hero">
    <div class="container hero-container">
      <div class="hero-copy">
        <h1>Layanan pertahanan, penanggulangan, dan mitigasi insiden siber</h1>
        <p>Layanan CSIRT Indonesia untuk kementerian, lembaga, BUMN, dan pengelola infrastruktur informasi vital (IIV).</p>
        <div class="hero-cta">
          <button type="button" class="btn-primary open-incident-modal"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Lapor insiden</button>
          <a href="#layanan" class="btn-outline-light"><i class="fa-solid fa-arrow-down" aria-hidden="true"></i> Lihat layanan</a>
        </div>
      </div>
      <div class="hero-video">
        <div class="video-frame" id="videoFrame">
          <video id="profileVideo" width="1280" height="720" preload="metadata" playsinline poster="{{ asset('video/profil-csirt-poster.jpg') }}">
            <source src="{{ asset('video/YTDown.com_YouTube_Media_aC-DDre3dEc_Video-Profile-Computer-Security-Incident-Response-Team-CSIRT-LIPI_001_1080p.mp4') }}" type="video/mp4">
            Browser Anda tidak mendukung pemutaran video.
          </video>
          <button type="button" class="video-play" id="videoPlayBtn" aria-label="Putar video profil CSIRT LIPI">
            <i class="fa-solid fa-play" aria-hidden="true"></i>
          </button>
        </div>
      </div>
    </div>
  </header>

  <!-- RINGKASAN CEPAT -->
  <div class="container">
    <div class="quick-stats">
      <div class="qs"><i class="fa-solid fa-headset" aria-hidden="true"></i><b>24/7</b><span>Siaga tanggap insiden</span></div>
      <div class="qs"><i class="fa-solid fa-stopwatch" aria-hidden="true"></i><b>&lt; 15 menit</b><span>Respons awal insiden kritis</span></div>
      <div class="qs"><i class="fa-solid fa-layer-group" aria-hidden="true"></i><b>3</b><span>Kategori layanan</span></div>
      <div class="qs"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><b>8</b><span>Layanan CSIRT</span></div>
    </div>
  </div>

  <!-- SECTION: TAKSONOMI LAYANAN RFC 2350 -->
  <section id="layanan" class="section">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Taksonomi layanan RFC 2350</span>
        <h2>Tiga kategori layanan CSIRT</h2>
        <p>Kami menyusun portofolio layanan ini mengikuti RFC 2350 dan regulasi keamanan siber nasional.</p>
      </div>

      <!-- KATEGORI 1 -->
      <div class="category-wrapper cat-1">
        <div class="category-header">
          <div>
            <span class="cat-pill">KATEGORI 1</span>
            <h3>Respon Darurat & Mitigasi Langsung</h3>
          </div>
          <span class="category-sub">Layanan Utama / Reaktif (Reactive Services)</span>
        </div>
        <div class="service-grid-3">
          <div class="service-card">
            <div>
              <h4>Penanganan Insiden Siber (Incident Handling &amp; Coordination)</h4>
              <p>Penerimaan laporan ancaman, analisis triage cepat, tindakan mitigasi isolasi lalu lintas berbahaya, dan koordinasi pemulihan sistem secara menyeluruh.</p>
            </div>
            <div class="service-meta">
              <span>SLA Respon: <strong>&lt; 15 Menit</strong></span>
              <strong class="mono">Siaga 24/7</strong>
            </div>
          </div>

          <div class="service-card">
            <div>
              <div></div>
              <h4>Investigasi & Digital Forensics</h4>
              <p>Akuisisi bukti digital, memory analysis, reverse engineering artefak malware berbahaya, dan penegakan rantai bukti (chain of custody) sesuai standar peradilan.</p>
            </div>
            <div class="service-meta">
              <span>Pedoman forensik</span>
              <strong class="mono">ISO/IEC 27037</strong>
            </div>
          </div>

          <div class="service-card">
            <div>
              <div></div>
              <h4>Bantuan Penanggulangan Darurat (On-Site CIRT)</h4>
              <p>Pengerahan tim teknis tanggap darurat CSIRT ke lokasi fisik infrastruktur informasi vital yang mengalami gangguan kelumpuhan akibat insiden siber parah.</p>
            </div>
            <div class="service-meta">
              <span>Pengerahan tim</span>
              <strong class="mono">Seluruh Indonesia</strong>
            </div>
          </div>
        </div>
      </div>

      <!-- KATEGORI 2 -->
      <div class="category-wrapper cat-2">
        <div class="category-header">
          <div>
            <span class="cat-pill">KATEGORI 2</span>
            <h3>Pencegahan & Deteksi Dini</h3>
          </div>
          <span class="category-sub">Layanan Proaktif (Proactive Services)</span>
        </div>
        <div class="service-grid-3">
          <div class="service-card">
            <div>
              <div></div>
              <h4>Asesmen Kerentanan & Uji Penetrasi (VAPT)</h4>
              <p>Pengujian sistem web, API, infrastruktur jaringan instansi, simulasi eksploitasi terkendali, dan pelaporan rekomendasi remediasi celah keamanan berkala.</p>
            </div>
            <div class="service-meta">
              <span>Metodologi</span>
              <strong class="mono">OWASP & PTES</strong>
            </div>
          </div>

          <div class="service-card">
            <div>
              <div></div>
              <h4>Threat Intelligence & Early Warning</h4>
              <p>Diseminasi indikator kompromi (IoC), pengawasan ancaman kebocoran data di dark web, serta buletin peringatan kerentanan keamanan siber secara real-time.</p>
            </div>
            <div class="service-meta">
              <span>Umpan Data</span>
              <strong class="mono">MISP & STIX/TAXII</strong>
            </div>
          </div>

          <div class="service-card">
            <div>
              <div></div>
              <h4>Audit Kepatuhan & Arsitektur Keamanan</h4>
              <p>Penilaian kesesuaian arsitektur terhadap regulasi nasional ISO/IEC 27001, kerangka SPBE, UU PDP No. 27/2022, dan Perpres Pengamanan Infrastruktur Kritis.</p>
            </div>
            <div class="service-meta">
              <span>Standar Regulasi</span>
              <strong class="mono">BSSN & Komdigi</strong>
            </div>
          </div>
        </div>
      </div>

      <!-- KATEGORI 3 -->
      <div class="category-wrapper cat-3">
        <div class="category-header">
          <div>
            <span class="cat-pill">KATEGORI 3</span>
            <h3>Pengembangan Kapabilitas & Tata Kelola</h3>
          </div>
          <span class="category-sub">Layanan Manajemen Kualitas Keamanan (Security Quality Management)</span>
        </div>
        <div class="service-grid-2">
          <div class="service-card">
            <div>
              <div></div>
              <h4>Edukasi & Pelatihan Cyber Drill / Tabletop Exercise</h4>
              <p>Simulasi penanganan skenario krisis siber dan pelatihan teknis untuk personel IT instansi serta badan usaha.</p>
            </div>
            <div class="service-meta">
              <span>Format Pelaksanaan</span>
              <strong class="mono">Hybrid & Range Cyber</strong>
            </div>
          </div>

          <div class="service-card">
            <div>
              <div></div>
              <h4>Konsultasi Pembentukan CSIRT Sektoral / Instansi</h4>
              <p>Pendampingan pembentukan tim CSIRT kementerian, lembaga daerah, dan holding BUMN. Cakupannya mencakup penyusunan mandat, SOP respons, dan integrasi RFC 2350.</p>
            </div>
            <div class="service-meta">
              <span>Pedoman pembentukan</span>
              <strong class="mono">RFC 2350</strong>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION: PANDUAN 4 LANGKAH PELAPORAN INSIDEN -->
  <section class="guide-banner-section">
    <div class="container">
      <div class="guide-main-card">
        <div class="guide-card-header">
          <div>
            <h2>Tata Cara & Langkah Pelaporan Insiden Siber</h2>
            <p>Empat langkah pelaporan dan penanganan insiden keamanan.</p>
          </div>
          <span class="mono" style="font-size: 12px; background: rgba(255,255,255,0.1); padding: 6px 12px; border-radius: 6px;">SOP-CSIRT-01</span>
        </div>

        <div class="steps-grid">
          <div class="step-card">
            <div>
              <div class="step-num"><span>01</span></div>
              <h4>Isolasi Sistem & Jaringan</h4>
              <p>Segera cabut kabel LAN atau nonaktifkan Wi-Fi perangkat terdampak. <strong>Jangan matikan daya listrik</strong> agar bukti memori RAM tetap utuh.</p>
            </div>
            <span class="step-badge">Amankan Volatile Data</span>
          </div>

          <div class="step-card">
            <div>
              <div class="step-num"><span>02</span></div>
              <h4>Kumpulkan Bukti Forensik</h4>
              <p>Amankan log server, rekaman paket (.pcap), tangkapan layar pesan ransom/defacement, dan hash berkas anomali untuk rantai bukti (Chain of Custody).</p>
            </div>
            <span class="step-badge">Ekstrak Log & Artefak</span>
          </div>

          <div class="step-card">
            <div>
              <div class="step-num"><span>03</span></div>
              <h4>Klasifikasi TLP & Enkripsi</h4>
              <p>Tentukan label TLP (RED/AMBER/GREEN) untuk batas kerahasiaan. Gunakan <strong>PGP Public Key Resmi CSIRT</strong> untuk enkripsi lampiran dokumen sensitif.</p>
            </div>
            <span class="step-badge mono">Key ID: 0x9B4F81C2</span>
          </div>

          <div class="step-card">
            <div>
              <div class="step-num"><span>04</span></div>
              <h4>Kirim Tiket & Kontak Darurat</h4>
              <p>Ajukan tiket via formulir online atau hubungi hotline siaga 24/7 untuk eskalasi insiden kritis level 1 (layanan publik terhenti total).</p>
            </div>
            <span class="step-badge">24/7 Triage Siaga</span>
          </div>
        </div>

        <div class="guide-card-footer">
          <div class="emergency-call">
            <span>Kondisi darurat: hubungi <strong class="mono">150-CSIRT / (021) 555-CSIRT</strong></span>
          </div>
          <div class="guide-actions">
            <button type="button" class="btn-outline" id="downloadSopBtn"><i class="fa-solid fa-file-arrow-down" aria-hidden="true"></i> Unduh ringkasan SOP (.txt)</button>
            <button type="button" class="btn-primary open-incident-modal">Isi Formulir Laporan</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION: STANDARD SLA MATRIX -->
  <section class="section" style="padding-top: 32px;">
    <div class="container">
      <div class="section-header">
        <span class="section-tag">Mutu layanan</span>
        <h2>Matriks target waktu respons</h2>
        <p>Target respons awal dan penanganan lanjutan berdasarkan tingkat keparahan insiden.</p>
      </div>

      <div class="sla-card">
        <div class="table-responsive">
          <table class="sla-table">
            <thead>
              <tr>
                <th>Tingkat kritikalitas</th>
                <th>Dampak</th>
                <th>Respons awal</th>
                <th>Target penanggulangan</th>
                <th>Saluran komunikasi</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span class="prio-badge p1">Kritis (P1)</span></td>
                <td>Kelumpuhan total infrastruktur vital atau kebocoran data rahasia negara</td>
                <td><strong class="mono" style="color:#B91C1C;">&lt; 15 Menit</strong></td>
                <td><strong class="mono">&lt; 2 Jam</strong></td>
                <td>Hotline 150-CSIRT, Secure VoIP, On-Site CIRT</td>
              </tr>
              <tr>
                <td><span class="prio-badge p2">Tinggi (P2)</span></td>
                <td>Gangguan operasional signifikan pada sistem publik utama tanpa eksfiltrasi data</td>
                <td><strong class="mono" style="color:#C2410C;">&lt; 30 Menit</strong></td>
                <td><strong class="mono">&lt; 6 Jam</strong></td>
                <td>Portal Tiket, Hotline, Email CSIRT</td>
              </tr>
              <tr>
                <td><span class="prio-badge p3">Sedang (P3)</span></td>
                <td>Percobaan intrusi, anomali lalu lintas, atau temuan kerentanan berisiko sedang</td>
                <td><strong class="mono">&lt; 2 Jam</strong></td>
                <td><strong class="mono">&lt; 24 Jam</strong></td>
                <td>Portal Tiket & Email CSIRT</td>
              </tr>
              <tr>
                <td><span class="prio-badge p4">Rendah (P4)</span></td>
                <td>Pertanyaan umum, konsultasi kepatuhan, atau permintaan jadwal pelatihan</td>
                <td><strong class="mono">&lt; 8 Jam</strong></td>
                <td><span class="mono">Sesuai Jadwal</span></td>
                <td>Portal Tiket / Form Konsultasi</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- SECTION: LATEST UPDATE & MEDIA SOSIAL -->
 <section id="latest-update" class="section" style="padding-top: 16px;">
  <div class="container" style="display:flex; flex-direction:column; gap:40px;">

    <!-- Latest Update (Gaya Berita & Direct ke Halaman Spesifik) -->
    <div>
      <div class="section-header">
        <span class="section-tag">Berita &amp; Informasi Terkini</span>
        <h2>Latest Update</h2>
        <p>Kabar terbaru seputar operasional keamanan, peringatan ancaman siber, dan edukasi publik.</p>
      </div>

      <div class="service-grid-3">
        <!-- Berita 1 -> Direct ke peringatan-siber.html -->
        <article class="service-card" style="padding:0; overflow:hidden;">
          <a href="{{ route('peringatan') }}" style="display:block; position:relative; aspect-ratio:16/9; background:#0F172A; overflow:hidden;">
            <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&w=800&q=80" alt="Berita peringatan kerentanan sistem dan jaringan" style="width:100%; height:100%; object-fit:cover; display:block;">
            
          </a>
          <div style="padding:18px; flex:1; display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
            <div>
              <div class="mono" style="font-size:11px; color:#64748B; margin-bottom:6px;">25 Nov 2026 &bull; Tim Analisis Ancaman</div>
              <h4>Imbauan Mitigasi Kerentanan RCE pada Gateway &amp; Akses SSH</h4>
              <p>Administrator sistem diimbau segera memperbarui paket keamanan dan membatasi akses port manajemen jaringan.</p>
            </div>
            <div class="service-meta">
              <span>Peringatan Siber</span>
              <a href="{{ route('peringatan') }}"><strong>Baca Berita &rarr;</strong></a>
            </div>
          </div>
        </article>

        <!-- Berita 2 -> Direct ke edukasi-media.html -->
        <article class="service-card" style="padding:0; overflow:hidden;">
          <a href="{{ route('edukasi') }}" style="display:block; position:relative; aspect-ratio:16/9; background:#0F172A; overflow:hidden;">
            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=800&q=80" alt="Berita panduan keamanan akun dan edukasi digital" style="width:100%; height:100%; object-fit:cover; display:block;">
            
          </a>
          <div style="padding:18px; flex:1; display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
            <div>
              <div class="mono" style="font-size:11px; color:#64748B; margin-bottom:6px;">22 Nov 2026 &bull; Literasi Keamanan</div>
              <h4>Waspada Phishing Panel Domain &amp; Panduan Aktivasi 2FA</h4>
              <p>Panduan praktis mengenali tautan palsu berkedok pembaruan domain serta mengamankan kredensial organisasi.</p>
            </div>
            <div class="service-meta">
              <span>Edukasi Media</span>
              <a href="{{ route('edukasi') }}"><strong>Baca Berita &rarr;</strong></a>
            </div>
          </div>
        </article>

        <!-- Berita 3 -> Direct ke wilayah-pantau.html -->
        <article class="service-card" style="padding:0; overflow:hidden;">
          <a href="{{ route('edukasi') }}" style="display:block; position:relative; aspect-ratio:16/9; background:#0F172A; overflow:hidden;">
            <img src="https://images.unsplash.com/photo-1451187580459-43490279c0fa?auto=format&fit=crop&w=800&q=80" alt="Berita pemantauan infrastruktur dan wilayah konstituen" style="width:100%; height:100%; object-fit:cover; display:block;">
            
          </a>
          <div style="padding:18px; flex:1; display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
            <div>
              <div class="mono" style="font-size:11px; color:#64748B; margin-bottom:6px;">18 Nov 2026 &bull; Operasi Jaringan</div>
              <h4>Perluasan Sensor Pemantauan &amp; Koordinasi Konstituen</h4>
              <p>Pembaruan cakupan pemantauan anomali lalu lintas serta sinkronisasi pelaporan pada wilayah konstituen aktif.</p>
            </div>
            <div class="service-meta">
              <span>Edukasi Media</span>
              <a href="{{ route('edukasi') }}"><strong>Baca Berita &rarr;</strong></a>
            </div>
          </div>
        </article>
      </div>
    </div>

    <!-- Media Sosial (Satu Div Berisi 1 Video YouTube, 1 Video Instagram, 1 Gambar LinkedIn) -->
    <div id="media-sosial-feed" class="form-card">
      <span class="card-eyebrow">Kanal Resmi</span>
      <h3>Media Sosial</h3>
      <p>Cuplikan video dan publikasi gambar yang terhubung langsung ke kanal resmi kami.</p>

      <div class="service-grid-3" style="margin-top:20px;">
        <!-- 1. Satu Video YouTube -->
        <div class="service-card" style="padding:0; overflow:hidden;">
          <a href="https://www.youtube.com/@@radnetdigital" target="_blank" rel="noopener noreferrer" style="display:block; position:relative; aspect-ratio:16/9; background:#0F172A; overflow:hidden;">
            <img src="https://images.unsplash.com/photo-1550751827-4bd374c3f58b?auto=format&fit=crop&w=800&q=80" alt="Video YouTube tanggap insiden siber" style="width:100%; height:100%; object-fit:cover; display:block;">
            <span class="mono" style="position:absolute; top:10px; left:10px; background:#DC2626; color:#FFFFFF; font-size:11px; font-weight:700; padding:4px 8px; border-radius:6px;">
              <i class="fa-brands fa-youtube"></i> YouTube &bull; Video
            </span>
          </a>
          <div style="padding:18px; flex:1; display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
            <div>
              <h4>Briefing Respons Insiden &amp; Pemantauan Siber</h4>
              <p>Ringkasan alur koordinasi dan penanganan insiden keamanan pada kanal video YouTube resmi.</p>
            </div>
            <div class="service-meta">
              <span>Kanal YouTube</span>
              <a href="https://www.youtube.com/@@radnetdigital" target="_blank" rel="noopener noreferrer"><strong>Tonton Video &rarr;</strong></a>
            </div>
          </div>
        </div>

        <!-- 2. Satu Video Instagram -->
        <div class="service-card" style="padding:0; overflow:hidden;">
          <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer" style="display:block; position:relative; aspect-ratio:16/9; background:#0F172A; overflow:hidden;">
            <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=800&q=80" alt="Video Instagram edukasi keamanan siber" style="width:100%; height:100%; object-fit:cover; display:block;">
            <span class="mono" style="position:absolute; top:10px; left:10px; background:#DB2777; color:#FFFFFF; font-size:11px; font-weight:700; padding:4px 8px; border-radius:6px;">
              <i class="fa-brands fa-instagram"></i> Instagram &bull; Video
            </span>
          </a>
          <div style="padding:18px; flex:1; display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
            <div>
              <h4>Tips Singkat: Cegah Phishing &amp; Amankan Akun</h4>
              <p>Konten video edukasi keamanan akun, domain, dan autentikasi dua faktor di Instagram resmi.</p>
            </div>
            <div class="service-meta">
              <span>Kanal Instagram</span>
              <a href="https://www.instagram.com/" target="_blank" rel="noopener noreferrer"><strong>Lihat Video &rarr;</strong></a>
            </div>
          </div>
        </div>

        <!-- 3. Satu Gambar LinkedIn -->
        <div class="service-card" style="padding:0; overflow:hidden;">
          <a href="https://www.linkedin.com/company/pt-radnet-digital-indonesia/" target="_blank" rel="noopener noreferrer" style="display:block; position:relative; aspect-ratio:16/9; background:#0F172A; overflow:hidden;">
            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80" alt="Gambar publikasi LinkedIn keamanan infrastruktur" style="width:100%; height:100%; object-fit:cover; display:block;">
            <span class="mono" style="position:absolute; top:10px; left:10px; background:#0369A1; color:#FFFFFF; font-size:11px; font-weight:700; padding:4px 8px; border-radius:6px;">
              <i class="fa-brands fa-linkedin"></i> LinkedIn &bull; Gambar
            </span>
          </a>
          <div style="padding:18px; flex:1; display:flex; flex-direction:column; justify-content:space-between; gap:12px;">
            <div>
              <h4>Penguatan Ketahanan Infrastruktur &amp; Kolaborasi</h4>
              <p>Publikasi gambar dan informasi kolaborasi keamanan siber pada halaman LinkedIn resmi.</p>
            </div>
            <div class="service-meta">
              <span>Kanal LinkedIn</span>
              <a href="https://www.linkedin.com/company/pt-radnet-digital-indonesia/" target="_blank" rel="noopener noreferrer"><strong>Buka di LinkedIn &rarr;</strong></a>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
  
@endsection
@push('scripts')
  <script src="{{ asset('js/beranda.js') }}"></script>
@endpush
