<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin') - CSIRT Admin</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
  <link rel="stylesheet" href="{{ asset('css/loader.css') }}">
</head>
<body>
@include('partials.loader')
@php
  $cur = request()->route('res');
  $icons = ['laporan' => 'fa-file-shield', 'peringatan' => 'fa-triangle-exclamation', 'artikel' => 'fa-book-open', 'forum' => 'fa-comments', 'tim' => 'fa-users', 'sop' => 'fa-file-pdf'];
@endphp
<div class="wrap">
  <aside>
    <div class="brand"><div class="logo"><i>C</i></div><div><b>CSIRT</b><small>CONTROL PANEL</small></div></div>
    <div class="navlabel">Utama</div>
    <a class="nav {{ request()->routeIs('admin.dashboard') ? 'on' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high"></i>Dashboard</a>
    <div class="navlabel">Kelola konten</div>
    @foreach(config('admin.resources') as $k => $r)
      <a class="nav {{ $cur === $k ? 'on' : '' }}" href="{{ route('admin.crud.index', $k) }}"><i class="fa-solid {{ $icons[$k] ?? 'fa-folder' }}"></i>{{ $r['title'] }}</a>
    @endforeach
    <div class="side-foot">
      <div class="status"><span class="dot"></span>Sistem aktif</div>
      <a class="btn gray sm" href="{{ route('beranda') }}" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat situs</a>
      <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn gray sm" style="width:100%;justify-content:center" type="submit"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button></form>
    </div>
  </aside>
  <main>
    @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @yield('content')
  </main>
</div>
<script>
document.querySelectorAll('[data-count]').forEach(function(el){
  var n=parseInt(el.dataset.count,10)||0,t=0,step=Math.max(1,Math.ceil(n/30));
  if(!n){return}
  var i=setInterval(function(){t=Math.min(n,t+step);el.textContent=t;if(t>=n)clearInterval(i)},25);
});
</script>
</body>
</html>
