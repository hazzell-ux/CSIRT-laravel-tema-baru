@extends('layouts.app')
@section('title', 'Edukasi & Media - CSIRT Indonesia')
@push('styles')
<style>
    .edu-bulletin-thumb {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 12px;
      background: #0F172A;
      display: block;
    }
    .edu-sop-box {
      background: #FFFFFF;
      border: 1px solid #E2E8F0;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    }
    .edu-sop-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 14px;
      margin-bottom: 20px;
    }
    .edu-sop-item {
      border: 1px solid #DBEAFE;
      background: linear-gradient(160deg, #FFFFFF 55%, #EFF6FF 100%);
      border-radius: 12px;
      padding: 14px 16px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 10px;
    }
    .edu-sop-item label {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      cursor: pointer;
      margin: 0;
    }
    .edu-sop-meta {
      font-size: 12px;
      color: #475569;
      margin-top: 4px;
      display: block;
    }
    .edu-sop-actions {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding-top: 14px;
      border-top: 1px solid #E2E8F0;
    }
  </style><link rel="stylesheet" href="{{ asset('css/edukasi.css') }}">
@endpush
@section('content')

  
    
    <!-- BULETIN BERITA & EDUKASI BERGAMBAR UNSPLASH -->
    <section id="berita" class="section" style="padding-top: 24px;">
      <div class="container">
        <div style="position:relative; overflow:hidden; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:20px; padding:26px; box-shadow:0 10px 28px rgba(15, 23, 42, 0.05);">
          <!-- Grafis Geometris Biru Dekoratif -->
          <svg viewBox="0 0 240 240" aria-hidden="true" style="position:absolute; right:-42px; top:-42px; width:180px; height:180px; pointer-events:none; z-index:0;">
            <circle cx="165" cy="70" r="78" fill="#1E3A8A" fill-opacity="0.07"></circle>
            <circle cx="188" cy="48" r="42" fill="#1D4ED8" fill-opacity="0.10"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="section-header" style="text-align:left; max-width:none; margin-bottom:18px;">
              <span class="section-tag">Buletin berita &amp; edukasi</span>
              <h2 style="margin-top:6px;">Kabar, Panduan, dan Aturan Terbaru</h2>
              <p style="margin-top:4px;">Buletin berita dan bacaan edukasi dilengkapi visual pendukung. Setiap kartu menautkan ke sumber aslinya.</p>
            </div>

            <div class="edu-toolbar" style="margin-bottom:10px;">
              <div class="edu-chips" id="eduChips" role="group" aria-label="Filter kategori">
                <button type="button" class="edu-chip active" data-filter="all" aria-pressed="true">Semua</button>
                <button type="button" class="edu-chip" data-filter="berita" aria-pressed="false">Berita</button>
                <button type="button" class="edu-chip" data-filter="edukasi" aria-pressed="false">Edukasi</button>
                <button type="button" class="edu-chip" data-filter="panduan" aria-pressed="false">Panduan</button>
                <button type="button" class="edu-chip" data-filter="regulasi" aria-pressed="false">Regulasi &amp; Laporan</button>
              </div>
              <label class="edu-search" for="eduSearch">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" id="eduSearch" placeholder="Cari topik, misalnya phishing" aria-label="Cari artikel">
              </label>
            </div>
            <p class="edu-count" id="eduCount" aria-live="polite" style="margin-bottom:16px;"></p>

            <div class="edu-grid" id="eduGrid" style="gap:18px;">
              @foreach($articles as $a)
              <article class="edu-card" data-cat="{{ $a->kategori }}" data-search="{{ \Illuminate\Support\Str::lower($a->title.' '.$a->summary.' '.$a->source) }}">
                <div style="aspect-ratio:16/9; border-radius:10px; overflow:hidden; margin-bottom:12px; background:#0F172A;">
                  @if($a->image_url)<img class="edu-bulletin-thumb" src="{{ $a->image_url }}" alt="" loading="lazy" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">@endif
                  <div style="display:{{ $a->image_url ? 'none' : 'flex' }}; width:100%; height:100%; align-items:center; justify-content:center; background:linear-gradient(135deg,#0B2545,#1E3A8A); color:#FFFFFF;"><i class="fa-solid {{ $a->icon ?: 'fa-shield-halved' }}" style="font-size:22px;" aria-hidden="true"></i></div>
                </div>
                <div class="edu-card-top">
                  <span class="edu-badge edu-{{ $a->kategori }}">{{ $kategoriLabel[$a->kategori] ?? ucfirst($a->kategori) }}</span>
                  <span class="edu-date">{{ $a->date_label }}</span>
                </div>
                <h3 style="margin-top:8px;">{{ $a->title }}</h3>
                <p style="flex:1;">{{ $a->summary }}</p>
                <div class="edu-card-foot">
                  <span class="edu-src">{{ $a->source }}</span>
                  @if($a->url)<a href="{{ $a->url }}" target="_blank" rel="noopener noreferrer" class="edu-link">Baca di sumber <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>@endif
                </div>
              </article>
              @endforeach

              

              

              

              

              

              

              

              

              

              
            </div>

            <div class="edu-empty" id="eduEmpty" hidden>
              <p>Tidak ada artikel yang cocok. Coba kata kunci lain atau pilih kategori Semua.</p>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- MITIGASI DASAR & TIPS PHISHING -->
   <section id="tips" class="section" style="padding-top: 24px;">
      <div class="container">
        <div style="position:relative; overflow:hidden; background:linear-gradient(155deg, #FFFFFF 55%, #EFF6FF 100%); border:1px solid #E2E8F0; border-radius:20px; padding:26px; box-shadow:0 10px 28px rgba(15, 23, 42, 0.05);">
          <!-- Grafis Geometris Biru Dekoratif -->
          <svg viewBox="0 0 240 240" aria-hidden="true" style="position:absolute; right:-42px; bottom:-42px; width:180px; height:180px; pointer-events:none; z-index:0;">
            <circle cx="165" cy="170" r="78" fill="#1E3A8A" fill-opacity="0.08"></circle>
            <circle cx="188" cy="192" r="42" fill="#1D4ED8" fill-opacity="0.11"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="section-header" style="text-align:left; max-width:none; margin-bottom:18px;">
              <span class="section-tag">Mitigasi dasar</span>
              <h2 style="margin-top:6px;">Langkah Mitigasi Dasar &amp; Pencegahan Phishing</h2>
              <p style="margin-top:4px;">Kebiasaan mitigasi dasar untuk menekan risiko insiden serta imbauan BSSN di <a href="https://jabar.antaranews.com/berita/591721/simak-bssn-berbagi-kiat-agar-masyarakat-tak-terkecoh-sms-phishing-lebaran-2025" target="_blank" rel="noopener noreferrer" class="edu-inline">ANTARA</a> dan <a href="https://rri.co.id/singaraja/iptek/2596583/mengenal-bahaya-phishing-dan-cara-mengenali-tautan-penipuan-online" target="_blank" rel="noopener noreferrer" class="edu-inline">RRI</a>.</p>
            </div>

            <ol class="edu-steps" style="margin:0;">
              <li style="background:rgba(255,255,255,0.92); border:1px solid #DBEAFE; border-radius:14px;">
                <span class="edu-num" style="background:#1E3A8A;">1</span>
                <div>
                  <h3 style="margin:0 0 4px;">Cek siapa pengirimnya &amp; batasi akses</h3>
                  <p style="margin:0;">Pastikan pesan/perubahan datang dari sumber resmi, serta terapkan prinsip hak akses minimum (<em>least privilege</em>) dan MFA/2FA.</p>
                </div>
              </li>

              <li style="background:rgba(255,255,255,0.92); border:1px solid #DBEAFE; border-radius:14px;">
                <span class="edu-num" style="background:#1E3A8A;">2</span>
                <div>
                  <h3 style="margin:0 0 4px;">Perhatikan tautannya &amp; perbarui sistem</h3>
                  <p style="margin:0;">Baca nama domain huruf demi huruf sebelum klik, sekaligus rutin melakukan <em>patch</em> sistem operasi, aplikasi, dan <em>plugin</em>.</p>
                </div>
              </li>

              <li style="background:rgba(255,255,255,0.92); border:1px solid #DBEAFE; border-radius:14px;">
                <span class="edu-num" style="background:#1D4ED8;">3</span>
                <div>
                  <h3 style="margin:0 0 4px;">Gembok https bukan jaminan &amp; siapkan backup</h3>
                  <p style="margin:0;">Situs palsu juga bisa memakai https; pastikan alamat domain benar dan lakukan pencadangan data (<em>backup</em>) rutin yang terisolasi.</p>
                </div>
              </li>

              <li style="background:rgba(255,255,255,0.92); border:1px solid #DBEAFE; border-radius:14px;">
                <span class="edu-num" style="background:#1D4ED8;">4</span>
                <div>
                  <h3 style="margin:0 0 4px;">Jangan bagikan data pribadi</h3>
                  <p style="margin:0;">Kode OTP, kata sandi, dan kredensial sensitif tidak boleh diberikan kepada siapa pun, termasuk yang mengaku petugas.</p>
                </div>
              </li>

              <li style="background:rgba(255,255,255,0.92); border:1px solid #DBEAFE; border-radius:14px;">
                <span class="edu-num" style="background:#1E40AF;">5</span>
                <div>
                  <h3 style="margin:0 0 4px;">Verifikasi lewat kanal resmi &amp; pantau log</h3>
                  <p style="margin:0;">Ragu? Hubungi layanan melalui kanal resmi, catat kronologi dan log saat ada anomali, lalu segera laporkan ke tim CSIRT.</p>
                </div>
              </li>
            </ol>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ KEAMANAN SIBER -->
    <section id="faq" class="section" style="padding-top: 24px;">
      <div class="container">
        <div style="position:relative; overflow:hidden; background:linear-gradient(155deg, #FFFFFF 55%, #EFF6FF 100%); border:1px solid #E2E8F0; border-radius:20px; padding:26px; box-shadow:0 10px 28px rgba(15, 23, 42, 0.05);">
          <!-- Grafis Geometris Biru Dekoratif -->
          <svg viewBox="0 0 240 240" aria-hidden="true" style="position:absolute; right:-42px; top:-42px; width:180px; height:180px; pointer-events:none; z-index:0;">
            <circle cx="165" cy="70" r="78" fill="#1E3A8A" fill-opacity="0.07"></circle>
            <circle cx="188" cy="48" r="42" fill="#1D4ED8" fill-opacity="0.10"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="section-header" style="text-align:left; max-width:none; margin-bottom:18px;">
              <span class="section-tag">FAQ siber</span>
              <h2 style="margin-top:6px;">Pertanyaan yang Sering Diajukan (FAQ)</h2>
              <p style="margin-top:4px;">Jawaban singkat seputar pelaporan insiden, penanganan awal, dan keamanan digital.</p>
            </div>

            <div class="edu-faq" style="display:flex; flex-direction:column; gap:10px;">
              <details open style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E3A8A; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Apa yang harus dilakukan pertama kali saat sistem terindikasi terkena serangan siber?</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Isolasi perangkat atau layanan yang terdampak dari jaringan agar penyebaran meluas, amankan bukti/log dan waktu kejadian, lalu segera hubungi tim CSIRT atau isi formulir lapor insiden.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E3A8A; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Bagaimana membedakan tautan atau pesan resmi dengan phishing?</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Periksa ejaan nama domain secara teliti, hindari mengklik tautan mendesak dari pesan yang tidak diharapkan, dan buka situs/aplikasi resmi secara langsung melalui <em>bookmark</em> atau alamat resmi.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1D4ED8; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Apakah kata sandi yang kuat saja sudah cukup melindungi akun?</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Belum cukup. Selalu aktifkan autentikasi multifaktor (MFA/2FA) dan gunakan kata sandi unik pada setiap layanan agar satu kebocoran akun tidak berdampak ke akun lain.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E40AF; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Seberapa penting pencadangan data (backup) dalam mitigasi ransomware?</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Sangat penting. <em>Backup</em> berkala yang tersimpan terpisah (<em>offline</em>/<em>immutable</em>) membantu pemulihan layanan lebih cepat tanpa harus memenuhi tuntutan tebusan.</p>
              </details>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- KAMUS SIBER -->
    <section id="istilah" class="section" style="padding-top: 24px;">
      <div class="container">
        <div style="position:relative; overflow:hidden; background:linear-gradient(155deg, #FFFFFF 55%, #EFF6FF 100%); border:1px solid #E2E8F0; border-radius:20px; padding:26px; box-shadow:0 10px 28px rgba(15, 23, 42, 0.05);">
          <!-- Grafis Geometris Biru Dekoratif -->
          <svg viewBox="0 0 240 240" aria-hidden="true" style="position:absolute; right:-42px; bottom:-42px; width:180px; height:180px; pointer-events:none; z-index:0;">
            <circle cx="165" cy="170" r="78" fill="#1E3A8A" fill-opacity="0.08"></circle>
            <circle cx="188" cy="192" r="42" fill="#1D4ED8" fill-opacity="0.11"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="section-header" style="text-align:left; max-width:none; margin-bottom:18px;">
              <span class="section-tag">Kamus siber</span>
              <h2 style="margin-top:6px;">Kamus Singkat Keamanan Siber</h2>
              <p style="margin-top:4px;">Klik istilah untuk melihat penjelasannya.</p>
            </div>

            <div class="edu-faq" id="eduFaq" style="display:flex; flex-direction:column; gap:10px;">
              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E3A8A; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Phishing</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Penipuan yang memancing Anda memberikan data pribadi lewat pesan, email, atau situs palsu yang menyerupai lembaga resmi.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E3A8A; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Malware</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Perangkat lunak berbahaya yang dirancang untuk merusak atau mengakses sistem komputer tanpa izin.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1D4ED8; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Ransomware</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Jenis malware yang mengenkripsi berkas sehingga tidak bisa dipakai, lalu pelaku meminta tebusan agar berkas dibuka kembali.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1D4ED8; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">DDoS</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Serangan yang membanjiri sebuah layanan dengan lalu lintas palsu sampai layanan itu lambat atau tidak bisa diakses.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E40AF; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Web defacement</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Pengubahan tampilan situs oleh peretas, misalnya mengganti halaman utama dengan pesan mereka sendiri.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E40AF; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">CSIRT</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;"><em>Computer Security Incident Response Team</em>, yaitu tim yang menerima laporan, menganalisis, dan membantu memulihkan sistem saat terjadi insiden keamanan siber.</p>
              </details>

              <details style="background:rgba(255,255,255,0.94); border:1px solid #DBEAFE; border-left:3px solid #1E3A8A; border-radius:12px; padding:12px 16px;">
                <summary style="cursor:pointer; font-weight:700; color:#0F172A;">Kebocoran data</summary>
                <p style="margin:8px 0 0; font-size:13.5px; line-height:1.65; color:#475569;">Kejadian ketika data yang seharusnya rahasia terbuka atau tersebar kepada pihak yang tidak berhak.</p>
              </details>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FORM KUMPULAN PDF SOP PENANGANAN -->
    <section id="sop-pdf" class="section" style="padding-top: 24px;">
      <div class="container">
        <div style="position:relative; overflow:hidden; background:linear-gradient(155deg, #FFFFFF 55%, #EFF6FF 100%); border:1px solid #E2E8F0; border-radius:20px; padding:26px; box-shadow:0 10px 28px rgba(15, 23, 42, 0.05);">
          <!-- Grafis Geometris Biru Dekoratif -->
          <svg viewBox="0 0 240 240" aria-hidden="true" style="position:absolute; right:-42px; top:-42px; width:180px; height:180px; pointer-events:none; z-index:0;">
            <circle cx="165" cy="70" r="78" fill="#1E3A8A" fill-opacity="0.08"></circle>
            <circle cx="188" cy="48" r="42" fill="#1D4ED8" fill-opacity="0.11"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="section-header" style="text-align:left; max-width:none; margin-bottom:18px;">
              <span class="section-tag">Dokumen SOP PDF</span>
              <h2 style="margin-top:6px;">Kumpulan PDF SOP Penanganan Insiden</h2>
              <p style="margin-top:4px;">Pilih satu atau beberapa dokumen PDF SOP penanganan di bawah ini, lengkapi data pemohon/tim, lalu unduh atau ajukan paket SOP.</p>
            </div>

            <form id="sopPdfForm" class="edu-sop-box" style="background:rgba(255,255,255,0.92); border-color:#DBEAFE; box-shadow:none;">
              <div class="edu-sop-list">
                @forelse($sops as $sop)
                <div class="edu-sop-item" style="background:#FFFFFF; border-color:#DBEAFE;">
                  <label>
                    <input type="checkbox" name="sopDoc" value="{{ $sop->id }}" data-file="{{ $sop->url }}" data-name="{{ $sop->nama_file }}" @checked($loop->first) style="margin-top:3px; accent-color:#1E3A8A;">
                    <span>
                      <strong style="color:#0F172A;">{{ $sop->kode }}: {{ $sop->judul }}</strong>
                      <span class="edu-sop-meta"><i class="fa-regular fa-file-pdf" style="color:#DC2626;" aria-hidden="true"></i> <span class="mono">{{ $sop->nama_file }}</span> &bull; {{ $sop->ukuran }}@if($sop->deskripsi) &bull; {{ $sop->deskripsi }}@endif</span>
                    </span>
                  </label>
                  <div style="padding-top:8px; border-top:1px solid #F1F5F9; display:flex; justify-content:flex-end;">
                    <a href="{{ $sop->url }}" target="_blank" rel="noopener noreferrer" class="edu-link">Buka PDF <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i></a>
                  </div>
                </div>
                @empty
                <p>Belum ada dokumen SOP.</p>
                @endforelse
              </div>

              <div class="form-grid" style="margin-bottom:16px;">
                <div class="form-group">
                  <label for="sopNama">Nama / PIC Tim *</label>
                  <input type="text" id="sopNama" required placeholder="Contoh: Tim IT / SOC">
                </div>
                <div class="form-group">
                  <label for="sopEmail">Email Resmi *</label>
                  <input type="email" id="sopEmail" required placeholder="nama@instansi.go.id / .co.id">
                </div>
              </div>

              <div class="edu-sop-actions" style="border-top-color:#DBEAFE;">
                <span id="sopSelectedCount" class="mono" style="font-size:12.5px; color:#1E3A8A; font-weight:700;">1 dokumen PDF dipilih</span>
                <div style="display:flex; flex-wrap:wrap; gap:10px;">
                  <button type="button" id="sopSelectAllBtn" class="edu-chip" style="border-radius:10px;">Pilih Semua PDF</button>
                  <button type="submit" class="btn-primary"><i class="fa-solid fa-file-pdf" aria-hidden="true"></i> Akses / Unduh PDF Terpilih</button>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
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
  <script src="{{ asset('js/edukasi.js') }}"></script>
@verbatim
<script>
    (function () {
      const sopForm = document.getElementById('sopPdfForm');
      const selectAllBtn = document.getElementById('sopSelectAllBtn');
      const countLabel = document.getElementById('sopSelectedCount');
      const toastEl = document.getElementById('toastNotif');
      const toastMsg = document.getElementById('toastMessage');

      if (!sopForm) return;

      const checkboxes = () => Array.from(sopForm.querySelectorAll('input[name="sopDoc"]'));

      function updateCount() {
        const selected = checkboxes().filter((cb) => cb.checked);
        if (countLabel) {
          countLabel.textContent = selected.length + ' dokumen PDF dipilih';
        }
        if (selectAllBtn) {
          selectAllBtn.textContent = selected.length === checkboxes().length ? 'Batal Pilih Semua' : 'Pilih Semua PDF';
        }
      }

      function showToast(msg) {
        if (!toastEl || !toastMsg) return;
        toastMsg.textContent = msg;
        toastEl.classList.add('show');
        clearTimeout(window.__sopToastTimer);
        window.__sopToastTimer = setTimeout(() => toastEl.classList.remove('show'), 3500);
      }

      sopForm.addEventListener('change', updateCount);

      if (selectAllBtn) {
        selectAllBtn.addEventListener('click', () => {
          const allChecked = checkboxes().every((cb) => cb.checked);
          checkboxes().forEach((cb) => {
            cb.checked = !allChecked;
          });
          updateCount();
        });
      }

      sopForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const selected = checkboxes().filter((cb) => cb.checked);
        if (selected.length === 0) {
          showToast('Pilih minimal satu dokumen PDF SOP terlebih dahulu.');
          return;
        }
        selected.forEach((cb) => {
          const link = document.createElement('a');
          link.href = cb.dataset.file;
          link.download = cb.dataset.name;
          document.body.appendChild(link);
          link.click();
          link.remove();
        });
        showToast('Mengunduh ' + selected.length + ' dokumen PDF SOP.');
      });

      updateCount();
    })();
  </script>
@endverbatim
@endpush
