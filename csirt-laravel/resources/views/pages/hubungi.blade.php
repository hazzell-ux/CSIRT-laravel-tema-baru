@extends('layouts.app')
@section('title', 'Hubungi Kami - RADNET-CSIRT Indonesia')
@push('styles')
<style>
    .contact-sop-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 16px;
      margin-bottom: 20px;
    }
    .contact-sop-card {
      background: #FFFFFF;
      border: 1px solid #DBEAFE;
      border-radius: 14px;
      padding: 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 12px;
    }
    .contact-sop-card label {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      cursor: pointer;
      margin: 0;
    }
    .contact-sop-meta {
      display: block;
      font-size: 12px;
      color: #475569;
      margin-top: 4px;
      line-height: 1.5;
    }
    .contact-sop-foot {
      padding-top: 10px;
      border-top: 1px solid #F1F5F9;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      font-size: 12px;
    }
    .contact-forum-feed {
      display: flex;
      flex-direction: column;
      gap: 12px;
      margin-top: 16px;
    }
    .contact-forum-item {
      background: #FFFFFF;
      border: 1px solid #DBEAFE;
      border-left: 4px solid #1E3A8A;
      border-radius: 12px;
      padding: 14px 16px;
    }
    @@media (max-width: 900px) {
      .contact-hero-grid {
        grid-template-columns: 1fr !important;
      }
    }
  </style>
@endpush
@section('content')


    <!-- HERO BANNER BERGRAFIS: HUBUNGI KAMI -->
    <section class="pt-0" style="background:#FFFFFF; margin-bottom:24px;">
      <div style="position:relative; background:linear-gradient(120deg, #0B2545 0%, #134074 55%, #1E3A8A 100%); color:#FFFFFF; padding:48px 0 86px; overflow:hidden;">
        <div aria-hidden="true" style="position:absolute; inset:0; background-image:radial-gradient(rgba(255,255,255,0.18) 1.2px, transparent 1.2px); background-size:22px 22px; pointer-events:none; z-index:1;"></div>
        <svg viewBox="0 0 1440 280" preserveAspectRatio="none" aria-hidden="true" style="position:absolute; inset:0; width:100%; height:100%; pointer-events:none; z-index:1;">
          <circle cx="1180" cy="65" r="115" fill="#FFFFFF" fill-opacity="0.07"></circle>
          <circle cx="1290" cy="135" r="66" fill="#FACC15" fill-opacity="0.15"></circle>
          <path d="M-30,190 Q340,115 740,185 T1470,140" fill="none" stroke="#FFFFFF" stroke-opacity="0.16" stroke-width="2"></path>
        </svg>

        <div class="container contact-hero-grid" style="position:relative; z-index:2; display:grid; grid-template-columns:minmax(0, 1.35fr) minmax(0, 0.65fr); gap:20px; align-items:center;">
          <div>
            <span class="mono" style="display:inline-block; font-size:11px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:#FDE047; margin-bottom:8px;">
              Pusat Kontak &amp; Koordinasi Insiden
            </span>
            <h1 style="margin:0; font-size:clamp(26px, 3.5vw, 38px); font-weight:800; color:#FFFFFF; letter-spacing:-0.02em;">
              Hubungi Kami
            </h1>
            <p style="margin:8px 0 0; font-size:14.5px; color:rgba(255,255,255,0.92); max-width:580px; line-height:1.65;">
              Akses tata cara pelaporan insiden siber, kumpulan dokumen PDF SOP pelaporan, serta forum diskusi dan pelaporan langsung ke tim RADNET-CSIRT.
            </p>
          </div>

          <div style="display:flex; justify-content:flex-end;">
            <div style="background:rgba(255,255,255,0.14); border:1px solid rgba(255,255,255,0.28); border-radius:14px; padding:16px 18px; backdrop-filter:blur(6px); max-width:310px; width:100%;">
              <strong class="mono" style="display:block; font-size:12px; color:#FDE047; margin-bottom:6px;">SALURAN SIAGA 24/7</strong>
              <p style="margin:0 0 8px; font-size:13px; color:#FFFFFF;">Telp: <strong class="mono">150-CSIRT</strong> / <strong class="mono">(031) 5357900</strong></p>
              <p style="margin:0; font-size:12.5px; color:rgba(255,255,255,0.9);">Email: <span class="mono">csirt@rad.net.id</span></p>
            </div>
          </div>
        </div>

        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true" style="position:absolute; bottom:-1px; left:0; width:100%; height:64px; z-index:2; display:block;">
          <polygon points="0,110 1440,25 1440,110" fill="#FFFFFF"></polygon>
        </svg>
      </div>
    </section>

    <!-- SECTION 1: TATA CARA PELAPORAN -->
    <section id="tata-cara-pelaporan" class="section pt-0">
      <div class="container">
        <div style="position:relative; overflow:hidden; background:linear-gradient(155deg, #FFFFFF 55%, #EFF6FF 100%); border:1px solid #E2E8F0; border-radius:20px; padding:26px; box-shadow:0 10px 28px rgba(15, 23, 42, 0.05);">
          <!-- Grafis Geometris Biru Dekoratif -->
          <svg viewBox="0 0 220 220" aria-hidden="true" style="position:absolute; right:-36px; top:-36px; width:165px; height:165px; pointer-events:none; z-index:0;">
            <circle cx="155" cy="65" r="75" fill="#1E3A8A" fill-opacity="0.08"></circle>
            <circle cx="178" cy="45" r="40" fill="#1D4ED8" fill-opacity="0.11"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="section-header" style="text-align:left; max-width:none; margin-bottom:18px;">
              <span class="section-tag">Prosedur Resmi</span>
              <h2 style="margin-top:6px;">Tata Cara Pelaporan Insiden Siber</h2>
              <p style="margin-top:4px;">Ikuti langkah terperinci berikut mulai dari penyiapan bukti, penyusunan isi laporan, hingga pengiriman laporan melalui email resmi.</p>
            </div>

            <div class="service-grid-3" style="gap:16px;">
              <!-- STEP 01 -->
              <div class="service-card" style="background:rgba(255,255,255,0.95); border-top:3px solid #1E3A8A; padding:18px; display:flex; flex-direction:column; gap:10px;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                  <span class="mono" style="font-size:11px; font-weight:800; color:#1E3A8A; background:#DBEAFE; padding:3px 9px; border-radius:999px;">STEP 01</span>
                </div>
                <h3 style="margin:0; font-size:16px; color:#0F172A;">Identifikasi &amp; Amankan Bukti Awal</h3>
                <ul style="margin:0; padding-left:18px; font-size:13px; line-height:1.6; color:#475569; display:flex; flex-direction:column; gap:5px;">
                  <li>Catat waktu kejadian lengkap dengan zona waktu (WIB/UTC) dan gejala insiden.</li>
                  <li>Identifikasi IP, subdomain, direktori, atau akun yang terdampak.</li>
                  <li>Simpan log akses/sistem, <em>hash</em> berkas, dan tangkapan layar tanpa merusak bukti.</li>
                </ul>
              </div>

              <!-- STEP 02 -->
              <div class="service-card" style="background:rgba(255,255,255,0.95); border-top:3px solid #1D4ED8; padding:18px; display:flex; flex-direction:column; gap:10px;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                  <span class="mono" style="font-size:11px; font-weight:800; color:#1D4ED8; background:#E0F2FE; padding:3px 9px; border-radius:999px;">STEP 02</span>
                </div>
                <h3 style="margin:0; font-size:16px; color:#0F172A;">Susun Isi Laporan &amp; Klasifikasi TLP</h3>
                <ul style="margin:0; padding-left:18px; font-size:13px; line-height:1.6; color:#475569; display:flex; flex-direction:column; gap:5px;">
                  <li>Cantumkan nama instansi/PIC, kontak 24/7, jenis insiden, dan kronologi singkat.</li>
                  <li>Lampirkan indikator teknis (IP/URL/IOC) serta langkah mitigasi awal yang sudah dilakukan.</li>
                  <li>Tetapkan klasifikasi <strong>TLP:RED</strong>, <strong>TLP:AMBER</strong>, atau <strong>TLP:GREEN</strong> sesuai sensitivitas data.</li>
                </ul>
              </div>

              <!-- STEP 03 -->
              <div class="service-card" style="background:rgba(255,255,255,0.95); border-top:3px solid #1E40AF; padding:18px; display:flex; flex-direction:column; gap:10px;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
                  <span class="mono" style="font-size:11px; font-weight:800; color:#0369A1; background:#F0F9FF; padding:3px 9px; border-radius:999px;">STEP 03</span>
                </div>
                <h3 style="margin:0; font-size:16px; color:#0F172A;">Kirim via Email Resmi &amp; Pantau Triase</h3>
                <ul style="margin:0; padding-left:18px; font-size:13px; line-height:1.6; color:#475569; display:flex; flex-direction:column; gap:5px;">
                  <li>Kirimkan laporan ke email resmi <a href="mailto:csirt@rad.net.id" class="mono" style="color:#1E40AF; font-weight:700;">csirt@rad.net.id</a> atau <a href="mailto:cert@csirt.id" class="mono" style="color:#1E40AF; font-weight:700;">cert@csirt.id</a> dengan subjek jelas (misal: <span class="mono">[TLP:AMBER] Insiden Web Shell - Nama Instansi</span>).</li>
                  <li>Untuk insiden darurat aktif, hubungi juga hotline <strong class="mono">150-CSIRT</strong> / <strong class="mono">(031) 5357900</strong>.</li>
                  <li>Ikuti koordinasi triase dan mitigasi bersama tim CSIRT hingga penanganan selesai.</li>
                </ul>
              </div>
            </div>

            <!-- RINGKASAN FORMAT ISI EMAIL LAPORAN -->
            <div style="margin-top:16px; background:rgba(255,255,255,0.92); border:1px solid #DBEAFE; border-left:4px solid #1E40AF; border-radius:14px; padding:14px 18px;">
              <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; margin-bottom:6px;">
                <strong style="font-size:14px; color:#0F172A;">
                  Checklist Isi Laporan Sebelum Dikirim ke Email
                </strong>
                <span class="mono" style="font-size:11px; color:#1E3A8A; font-weight:700;">Tujuan: csirt@rad.net.id &bull; cert@csirt.id</span>
              </div>
              <p style="margin:0; font-size:12.5px; line-height:1.6; color:#475569;">
                <strong>1. Identitas &amp; TLP:</strong> Nama instansi, PIC &amp; nomor/email aktif, serta label TLP &bull;
                <strong>2. Aset &amp; Waktu:</strong> Domain/IP/sistem terdampak &amp; waktu kejadian &bull;
                <strong>3. Kronologi &amp; Bukti:</strong> Urutan kejadian, potongan log/IOC (hindari password mentah), &amp; tindakan awal yang sudah dijalankan.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: SOP PELAPORAN (KUMPULAN PDF) -->
    <section id="sop-pelaporan-pdf" class="section pt-0">
      <div class="container">
        <div style="position:relative; overflow:hidden; background:linear-gradient(155deg, #FFFFFF 55%, #EFF6FF 100%); border:1px solid #E2E8F0; border-radius:20px; padding:26px; box-shadow:0 10px 28px rgba(15, 23, 42, 0.05);">
          <svg viewBox="0 0 220 220" aria-hidden="true" style="position:absolute; right:-36px; bottom:-36px; width:165px; height:165px; pointer-events:none; z-index:0;">
            <circle cx="155" cy="155" r="75" fill="#1E3A8A" fill-opacity="0.08"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="section-header" style="text-align:left; max-width:none; margin-bottom:18px;">
              <span class="section-tag">Dokumen SOP PDF</span>
              <h2 style="margin-top:6px;">SOP Pelaporan (Kumpulan PDF)</h2>
              <p style="margin-top:4px;">Pilih dokumen PDF SOP pelaporan yang dibutuhkan untuk membaca langsung atau mengunduh paket dokumen SOP.</p>
            </div>

            <form id="contactSopForm" style="background:rgba(255,255,255,0.92); border:1px solid #DBEAFE; border-radius:16px; padding:20px;">
              <div class="contact-sop-grid">
                @forelse($sops as $sop)
                <div class="contact-sop-card">
                  <label>
                    <input type="checkbox" name="sopPdfItem" value="{{ $sop->id }}" data-file="{{ $sop->url }}" data-name="{{ $sop->nama_file }}" @checked($loop->first) style="margin-top:3px; accent-color:#1E3A8A;">
                    <span>
                      <strong style="color:#0F172A;">{{ $sop->kode }}: {{ $sop->judul }}</strong>
                      <span class="contact-sop-meta"><i class="fa-regular fa-file-pdf" style="color:#DC2626;" aria-hidden="true"></i> <span class="mono">{{ $sop->nama_file }}</span>@if($sop->deskripsi) &bull; {{ $sop->deskripsi }}@endif</span>
                    </span>
                  </label>
                  <div class="contact-sop-foot">
                    <span class="mono" style="color:#1E3A8A; font-weight:700;">PDF &bull; {{ $sop->ukuran }}</span>
                    <a href="{{ $sop->url }}" target="_blank" rel="noopener noreferrer" style="color:#1E40AF; font-weight:700; text-decoration:none;">
                      Buka PDF <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                    </a>
                  </div>
                </div>
                @empty
                <p>Belum ada dokumen SOP.</p>
                @endforelse
              </div>

              <div class="form-footer" style="padding-top:14px; border-top:1px solid #DBEAFE;">
                <span id="contactSopCount" class="mono" style="font-size:12.5px; font-weight:700; color:#1E3A8A;">1 file PDF SOP dipilih</span>
                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                  <button type="button" id="contactSopSelectAll" style="padding:9px 14px; border-radius:10px; border:1px solid #BFDBFE; background:#EFF6FF; color:#1D4ED8; font-weight:700; font-size:12.5px; cursor:pointer;">
                    Pilih Semua PDF
                  </button>
                  <button type="submit" class="btn-primary">
                    <i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Unduh / Buka PDF SOP Terpilih
                  </button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 3: FORUM LAPORAN -->
    <section id="forum-laporan" class="section pt-0">
      <div class="container">
        <div class="bottom-cards-grid">

          <!-- KARTU KIRI: FORMULIR FORUM LAPORAN -->
          <div class="form-card" style="position:relative; overflow:hidden; background:linear-gradient(155deg, #FFFFFF 55%, #EFF6FF 100%); border:1px solid #E2E8F0; border-radius:20px;">
            <span class="section-tag" style="display:inline-block; margin-bottom:6px;">Forum Laporan</span>
            <h2 style="margin:0 0 6px;">Kirim Laporan &amp; Diskusi Insiden</h2>
            <p style="margin:0 0 16px;">Sampaikan laporan insiden, temuan kerentanan, atau pertanyaan koordinasi ke forum laporan tim CSIRT.</p>

            <form id="reportForumForm">
              <div class="form-grid">
                <div class="form-group">
                  <label for="forumNama">Nama Pelapor / PIC *</label>
                  <input type="text" id="forumNama" required placeholder="Contoh: Tim IT / SOC">
                </div>
                <div class="form-group">
                  <label for="forumInstansi">Instansi / Organisasi *</label>
                  <input type="text" id="forumInstansi" required placeholder="Contoh: PT / Instansi / ASN">
                </div>
                <div class="form-group">
                  <label for="forumEmail">Email Kontak *</label>
                  <input type="email" id="forumEmail" required placeholder="nama@instansi.go.id / .co.id">
                </div>
                <div class="form-group">
                  <label for="forumKategori">Kategori Topik &amp; TLP *</label>
                  <select id="forumKategori">
                    <option value="Laporan Insiden (TLP:AMBER)">Laporan Insiden (TLP:AMBER)</option>
                    <option value="Temuan Kerentanan / Web Shell (TLP:AMBER)">Temuan Kerentanan / Web Shell (TLP:AMBER)</option>
                    <option value="Koordinasi &amp; SOP (TLP:GREEN)">Koordinasi &amp; SOP (TLP:GREEN)</option>
                    <option value="Insiden Kritis (TLP:RED)">Insiden Kritis (TLP:RED)</option>
                  </select>
                </div>
                <div class="form-group full">
                  <label for="forumJudul">Ringkasan Judul Laporan *</label>
                  <input type="text" id="forumJudul" required placeholder="Contoh: Indikasi akses mencurigakan pada subdomain / upload">
                </div>
                <div class="form-group full">
                  <label for="forumIsi">Detail Laporan / Kronologi / Pertanyaan *</label>
                  <textarea id="forumIsi" rows="3" required placeholder="Tuliskan kronologi singkat, IP/domain terdampak, atau hal yang ingin dikoordinasikan..."></textarea>
                </div>
              </div>

              <div class="form-footer">
                <span class="form-note">* Hindari mencantumkan kredensial sensitif/password mentah pada isian laporan.</span>
                <button type="submit" class="btn-primary">
                  Kirim ke Forum Laporan
                </button>
              </div>
            </form>
          </div>

          <!-- KARTU KANAN: PAPAN RINGKASAN FORUM LAPORAN & DARURAT -->
          <div style="display:flex; flex-direction:column; gap:18px;">
            <div class="form-card" style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:20px;">
              <div style="display:flex; align-items:center; justify-content:space-between; gap:8px; margin-bottom:8px;">
                <h3 style="margin:0; font-size:18px; color:#0F172A;">Papan Thread Laporan Terbaru</h3>
                <span class="mono" style="font-size:11px; font-weight:700; color:#1E3A8A; background:#EFF6FF; padding:3px 9px; border-radius:999px;">FORUM AKTIF</span>
              </div>
              <p style="margin:0 0 12px; font-size:13px; color:#475569;">Laporan yang dikirim melalui formulir akan tampil di daftar berikut sebagai catatan thread lokal sesi ini.</p>

              <div id="forumThreadList" class="contact-forum-feed">
@forelse($threads as $t)
                <div class="contact-forum-item">
                  <div style="display:flex; flex-wrap:wrap; justify-content:space-between; gap:6px; margin-bottom:4px;">
                    <span class="mono" style="font-size:10.5px; font-weight:700; color:#1E3A8A;">{{ $t->kategori }}</span>
                    <span class="mono" style="font-size:10.5px; color:#64748B;">{{ $t->nama }} &bull; {{ $t->instansi }} &bull; {{ $t->created_at->diffForHumans() }}</span>
                  </div>
                  <strong style="display:block; font-size:14px; color:#0F172A; margin-bottom:4px;">{{ $t->judul }}</strong>
                  <p style="margin:0; font-size:12.5px; line-height:1.55; color:#475569;">{{ $t->isi }}</p>
                </div>
                @empty
                <p style="font-size:13px;color:#475569;">Belum ada thread.</p>
                @endforelse
</div>
            </div>

            <div id="darurat" class="emergency-card">
              <div>
                <div class="emergency-badge">Saluran darurat insiden siber</div>
                <h2>Butuh eskalasi segera?</h2>
                <p>Hubungi tim siaga SOC Radnet Surabaya untuk insiden aktif yang memerlukan tindakan darurat.</p>
                <div class="hotline-box">
                  <span>Hotline SOC Surabaya 24/7</span>
                  <strong class="mono">(031) 5357900</strong>
                </div>
              </div>
              <button type="button" class="btn-emergency-full open-incident-modal">
                Buka Modal Lapor Insiden
              </button>
            </div>
          </div>

        </div>
      </div>
    </section>

  

  <!-- FOOTER -->
   <section class="section" style="padding-top: 8px;">
      <div class="container">
        <div class="edu-cta" style="position:relative; overflow:hidden; background:linear-gradient(120deg, #0B2545 0%, #134074 55%, #1E3A8A 100%); color:#FFFFFF; border:1px solid rgba(255,255,255,0.2); border-radius:20px; padding:26px 28px; box-shadow:0 14px 34px rgba(37, 99, 235, 0.22); display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:20px;">
          <!-- Grafis Geometris Halus -->
          <svg viewBox="0 0 240 160" aria-hidden="true" style="position:absolute; right:-30px; top:-25px; width:190px; height:130px; pointer-events:none; z-index:0;">
            <circle cx="175" cy="45" r="68" fill="#FFFFFF" fill-opacity="0.08"></circle>
            <circle cx="200" cy="85" r="36" fill="#FACC15" fill-opacity="0.16"></circle>
          </svg>

          <div style="position:relative; z-index:1; max-width:620px;">
            <span class="mono" style="display:inline-block; font-size:10.5px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; color:#FDE047; margin-bottom:6px;">
              Saluran Pelaporan Cepat
            </span>
            <h3 style="margin:0 0 6px; font-size:clamp(19px, 2.4vw, 24px); font-weight:800; color:#FFFFFF;">
              Menemukan kejanggalan atau mengalami insiden?
            </h3>
            <p style="margin:0; font-size:14px; line-height:1.6; color:rgba(255,255,255,0.92);">
              Laporkan segera agar tim kami dapat membantu menilai, mengisolasi, dan menangani insiden secara tepat.
            </p>
          </div>

          <div style="position:relative; z-index:1; flex-shrink:0;">
            <button type="button" class="btn-lapor open-incident-modal" style="display:inline-flex; align-items:center; gap:8px; padding:12px 18px; font-size:13px; font-weight:700; background:#FFFFFF !important; color:#DC2626 !important; border:none; border-radius:10px; box-shadow:0 8px 20px rgba(15, 23, 42, 0.22); cursor:pointer;">
              <i class="fa-solid fa-triangle-exclamation" style="color:#DC2626 !important;" aria-hidden="true"></i>
              <span>LAPOR INSIDEN</span>
            </button>
          </div>
        </div>

        <p class="edu-disclaimer" style="margin:14px 4px 0; font-size:12.5px; line-height:1.6; color:#64748B;">
         
      </div>
    </section>
  
@endsection
@push('scripts')
@verbatim
<script>
    (function () {
      const toastEl = document.getElementById('toastNotif');
      const toastMsg = document.getElementById('toastMessage');

      function notify(text) {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = text;
        toastEl.classList.add('show');
        clearTimeout(window.__csirtToastTimer);
        window.__csirtToastTimer = setTimeout(() => toastEl.classList.remove('show'), 3500);
      }

      // SOP PDF Selection & Download
      const sopForm = document.getElementById('contactSopForm');
      const sopSelectAllBtn = document.getElementById('contactSopSelectAll');
      const sopCountEl = document.getElementById('contactSopCount');

      if (sopForm) {
        const getChecks = () => Array.from(sopForm.querySelectorAll('input[name="sopPdfItem"]'));

        function syncSopCount() {
          const checked = getChecks().filter((el) => el.checked);
          if (sopCountEl) {
            sopCountEl.textContent = checked.length + ' file PDF SOP dipilih';
          }
          if (sopSelectAllBtn) {
            sopSelectAllBtn.textContent = checked.length === getChecks().length ? 'Batal Pilih Semua' : 'Pilih Semua PDF';
          }
        }

        sopForm.addEventListener('change', syncSopCount);

        if (sopSelectAllBtn) {
          sopSelectAllBtn.addEventListener('click', () => {
            const allChecked = getChecks().every((el) => el.checked);
            getChecks().forEach((el) => { el.checked = !allChecked; });
            syncSopCount();
          });
        }

        sopForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const checked = getChecks().filter((el) => el.checked);
          if (!checked.length) {
            notify('Pilih minimal satu dokumen PDF SOP terlebih dahulu.');
            return;
          }
          checked.forEach((cb) => {
            const link = document.createElement('a');
            link.href = cb.dataset.file;
            link.download = cb.dataset.name;
            document.body.appendChild(link);
            link.click();
            link.remove();
          });
          notify('Mengunduh ' + checked.length + ' dokumen PDF SOP.');
        });

        syncSopCount();
      }

      // Forum Laporan Submission
      const forumForm = document.getElementById('reportForumForm');
      const forumList = document.getElementById('forumThreadList');

      if (forumForm && forumList) {
        forumForm.addEventListener('submit', (e) => {
          e.preventDefault();
          const nama = document.getElementById('forumNama').value.trim();
          const instansi = document.getElementById('forumInstansi').value.trim();
          const kategori = document.getElementById('forumKategori').value;
          const judul = document.getElementById('forumJudul').value.trim();
          const isi = document.getElementById('forumIsi').value.trim();

          const item = document.createElement('div');
          item.className = 'contact-forum-item';

          const header = document.createElement('div');
          header.style.cssText = 'display:flex; flex-wrap:wrap; justify-content:space-between; gap:6px; margin-bottom:4px;';

          const badge = document.createElement('span');
          badge.className = 'mono';
          badge.style.cssText = 'font-size:10.5px; font-weight:700; color:#1E40AF;';
          badge.textContent = kategori;

          const meta = document.createElement('span');
          meta.className = 'mono';
          meta.style.cssText = 'font-size:10.5px; color:#64748B;';
          meta.textContent = nama + ' • ' + instansi + ' • Baru saja';

          const titleEl = document.createElement('strong');
          titleEl.style.cssText = 'display:block; font-size:14px; color:#0F172A; margin-bottom:4px;';
          titleEl.textContent = judul;

          const bodyEl = document.createElement('p');
          bodyEl.style.cssText = 'margin:0; font-size:12.5px; line-height:1.55; color:#475569;';
          bodyEl.textContent = isi;

          header.appendChild(badge);
          header.appendChild(meta);
          item.appendChild(header);
          item.appendChild(titleEl);
          item.appendChild(bodyEl);

          forumList.prepend(item);
          forumForm.reset();
          notify('Laporan berhasil ditambahkan ke papan forum laporan.');
        });
      }

      // Incident Modal & Incident Form
      const modal = document.getElementById('incidentModal');
      const closeBtn = document.getElementById('closeModalBtn');
      const openBtns = document.querySelectorAll('.open-incident-modal');
      const incidentForm = document.getElementById('incidentForm');

      openBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          if (modal) modal.classList.add('show');
        });
      });

      if (closeBtn && modal) {
        closeBtn.addEventListener('click', () => modal.classList.remove('show'));
      }

      if (modal) {
        modal.addEventListener('click', (e) => {
          if (e.target === modal) modal.classList.remove('show');
        });
      }

      if (incidentForm && modal) {
        incidentForm.addEventListener('submit', (e) => {
          e.preventDefault();
          modal.classList.remove('show');
          incidentForm.reset();
          notify('Tiket insiden darurat telah tercatat untuk ditindaklanjuti.');
        });
      }
    })();
  </script>
@endverbatim
@endpush
