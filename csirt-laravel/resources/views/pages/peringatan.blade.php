@extends('layouts.app')
@section('title', 'Peringatan Siber - RADNET-CSIRT Indonesia')
@section('content')


    <!-- BANNER BERGRAFIS: PUSAT PERINGATAN & BERITA SIBER -->
    <section class="pt-0" style="background:#FFFFFF; margin-bottom:24px;">
      <div style="position:relative; background:linear-gradient(120deg, #0B2545 0%, #134074 55%, #1E3A8A 100%); color:#FFFFFF; padding:44px 0 82px; overflow:hidden;">
        <div aria-hidden="true" style="position:absolute; inset:0; background-image:radial-gradient(rgba(255,255,255,0.18) 1.2px, transparent 1.2px); background-size:22px 22px; pointer-events:none; z-index:1;"></div>
        <svg viewBox="0 0 1440 280" preserveAspectRatio="none" aria-hidden="true" style="position:absolute; inset:0; width:100%; height:100%; pointer-events:none; z-index:1;">
          <circle cx="1180" cy="65" r="110" fill="#FFFFFF" fill-opacity="0.07"></circle>
          <circle cx="1285" cy="130" r="64" fill="#FACC15" fill-opacity="0.14"></circle>
          <path d="M-30,185 Q340,115 740,180 T1470,140" fill="none" stroke="#FFFFFF" stroke-opacity="0.16" stroke-width="2"></path>
        </svg>

        <div class="container" style="position:relative; z-index:2; display:grid; grid-template-columns:minmax(0, 1.35fr) minmax(0, 0.65fr); gap:20px; align-items:center;">
          <div>
            <span class="mono" style="display:inline-block; font-size:11px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:#FDE047; margin-bottom:8px;">
              Berita, Peringatan &amp; Mitigasi Siber
            </span>
            <h1 style="margin:0; font-size:clamp(26px, 3.4vw, 36px); font-weight:800; color:#FFFFFF; letter-spacing:-0.02em;">
              Pusat Informasi &amp; Peringatan Siber
            </h1>
            <p style="margin:8px 0 0; font-size:14.5px; color:rgba(255,255,255,0.92); max-width:560px; line-height:1.6;">
              Berita serangan siber terkini, pemberitahuan ancaman seperti PHP2Shell, serta panduan mitigasi yang ringkas dan aplikatif.
            </p>
          </div>

          <div style="display:flex; justify-content:flex-end;">
            <div style="">
              <div style="display:flex; align-items:center; gap:10px;">
               
                </span>
                <div>
                 
                </div>
              </div>
            </div>
          </div>
        </div>

        <svg viewBox="0 0 1440 110" preserveAspectRatio="none" aria-hidden="true" style="position:absolute; bottom:-1px; left:0; width:100%; height:62px; z-index:2; display:block;">
          <polygon points="0,110 1440,25 1440,110" fill="#FFFFFF"></polygon>
        </svg>
      </div>
    </section>

    <!-- SECTION 1: BERITA SERANGAN SIBER TERKINI (GAMBAR UNSPLASH + GRAFIS BIRU) -->
    <section id="berita-serangan-siber" class="section pt-0">
      <div class="container">
        <div class="advisory-directory-card" style="position:relative; overflow:hidden; padding:24px;">
          <svg viewBox="0 0 220 220" aria-hidden="true" style="position:absolute; right:-36px; top:-36px; width:165px; height:165px; pointer-events:none; z-index:0;">
            <circle cx="155" cy="65" r="75" fill="#1E3A8A" fill-opacity="0.08"></circle>
            <circle cx="175" cy="45" r="40" fill="#1D4ED8" fill-opacity="0.11"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px; margin-bottom:16px;">
              <div>
                <div style="display:flex; align-items:center; gap:8px; margin-bottom:6px;">
                  <span class="mono" style="font-size:10.5px; font-weight:800; color:#FFFFFF; background:#1E40AF; padding:3px 9px; border-radius:999px;">
                    BERITA SERANGAN SIBER
                  </span>
                  <span class="mono" style="font-size:11px; color:#1E3A8A; font-weight:700;">26 Nov 2026</span>
                </div>
                <h2 style="margin:0; font-size:22px; color:#0F172A;">Kabar &amp; Tren Serangan Siber</h2>
                <p style="margin:4px 0 0; font-size:13.5px; color:#475569;">Ringkasan berita ancaman siber yang perlu diwaspadai tim teknis dan pengguna.</p>
              </div>
            </div>

            <div class="service-grid-3" style="gap:16px;">
              <!-- Berita 1 -->
              @forelse($alerts as $al)
              <a href="#buletin-{{ $al->slug }}" class="service-card" style="position:relative; overflow:hidden; padding:0; text-decoration:none; color:inherit; border-bottom:3px solid {{ $al->color }};">
                <div style="height:125px; background:#0F172A; position:relative; overflow:hidden;">
                  @if($al->image_url)<img src="{{ $al->image_url }}" alt="" loading="lazy" style="width:100%;height:100%;object-fit:cover;opacity:.85;" onerror="this.style.display='none'">@endif
                  <span class="mono" style="position:absolute; top:10px; left:10px; background:{{ $al->color }}; color:#FFFFFF; font-size:10px; font-weight:700; padding:3px 8px; border-radius:999px;">{{ $al->kategori }}</span>
                </div>
                <div style="padding:14px 16px 16px; display:flex; flex-direction:column; justify-content:space-between; flex:1; gap:8px;">
                  <div><h3 style="margin:0 0 6px; font-size:15.5px; line-height:1.38; color:#0F172A;">{{ $al->title }}</h3>
                  <p style="margin:0; font-size:13px; line-height:1.55; color:#475569;">{{ $al->summary }}</p></div>
                  <span class="mono" style="font-size:11.5px; font-weight:700; color:#1E40AF;">Lihat pemberitahuan &amp; mitigasi &rarr;</span>
                </div>
              </a>
              @empty
              <p style="color:#475569;">Belum ada peringatan yang diterbitkan.</p>
              @endforelse

              <!-- Berita 2 -->
              

              <!-- Berita 3 -->
              
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 2: PEMBERITAHUAN SERANGAN SIBER & MITIGASINYA (KARTU RINGKAS + GAMBAR UNSPLASH) -->
    <section id="pemberitahuan-serangan" class="section pt-0">
      <div class="container">
        <div class="advisory-directory-card" style="position:relative; overflow:hidden; padding:24px;">
          <svg viewBox="0 0 200 200" aria-hidden="true" style="position:absolute; right:-36px; bottom:-36px; width:155px; height:155px; pointer-events:none; z-index:0;">
            <circle cx="140" cy="140" r="68" fill="#1E3A8A" fill-opacity="0.08"></circle>
          </svg>

          <div style="position:relative; z-index:1;">
            <div class="directory-header" style="margin-bottom:16px;">
              <div>
                <span class="section-tag" style="display:inline-block; margin-bottom:4px;">Pemberitahuan &amp; Mitigasi</span>
                <h2 style="margin:0; font-size:22px; color:#0F172A;">Pemberitahuan Serangan Siber &amp; Mitigasinya</h2>
                <p style="margin:4px 0 0; font-size:13.5px; color:#475569;">Buletin ringkas berisi uraian serangan beserta langkah mitigasi teknis.</p>
              </div>
            </div>

            <div style="display:flex; flex-direction:column; gap:14px;">

              <!-- Buletin 1: PHP2Shell -->
              @foreach($alerts as $al)
              <article id="buletin-{{ $al->slug }}" class="form-card" style="position:relative; padding:14px; overflow:hidden; border-left:4px solid {{ $al->color }}; background:linear-gradient(155deg, #FFFFFF 60%, #EFF6FF 100%);">
                <div style="display:grid; grid-template-columns:210px minmax(0, 1fr); gap:16px; align-items:center;">
                  <div style="height:142px; border-radius:12px; overflow:hidden; background:#0F172A; border:1px solid #DBEAFE;">
                    @if($al->image_url)<img src="{{ $al->image_url }}" alt="" loading="lazy" style="width:100%;height:100%;object-fit:cover;" onerror="this.style.display='none'">@else<div style="display:flex;width:100%;height:100%;align-items:center;justify-content:center;color:#fff;background:#1E3A8A;"><i class="fa-solid {{ $al->icon }}" style="font-size:20px;"></i></div>@endif
                  </div>
                  <div>
                    <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:8px; margin-bottom:6px;">
                      <span class="mono" style="font-size:10.5px; font-weight:700; color:{{ $al->color }}; border:1px solid {{ $al->color }}; padding:2px 8px; border-radius:999px;">{{ strtoupper($al->severity) }} &bull; {{ $al->kategori }}</span>
                      <button type="button" class="btn-lapor open-incident-modal" style="padding:5px 10px; font-size:11.5px;">Lapor Insiden</button>
                    </div>
                    <h3 style="margin:0 0 5px; font-size:16.5px; color:#0F172A;">{{ $al->title }}</h3>
                    <p style="margin:0 0 8px; font-size:13px; line-height:1.5; color:#475569;">{{ $al->summary }}</p>
                    @if($al->mitigasi)<p style="margin:0; font-size:12.5px; line-height:1.5; color:#1E293B; background:rgba(255,255,255,0.88); padding:8px 12px; border-radius:8px; border:1px solid #DBEAFE;"><strong>Mitigasi:</strong> {{ $al->mitigasi }}</p>@endif
                  </div>
                </div>
              </article>
              @endforeach

              <!-- Buletin 2: DDoS & Brute Force -->
              

              <!-- Buletin 3: Phishing & DNS -->
              

            </div>
          </div>
        </div>
      </div>
    </section>

   
  
@endsection
@push('scripts')
  <script src="{{ asset('js/peringatan.js') }}"></script>
@endpush
