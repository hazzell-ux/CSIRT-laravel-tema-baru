<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin') - CSIRT Admin</title>
  <style>
    :root{--navy:#0B2545;--navy2:#134074;--blue:#1D4ED8;--red:#DC2626;--bg:#F1F5F9;--line:#E2E8F0;--ink:#0F172A;--mut:#64748B}
    *{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,sans-serif;background:var(--bg);color:var(--ink);font-size:14.5px}
    a{color:var(--blue);text-decoration:none}.wrap{display:grid;grid-template-columns:230px 1fr;min-height:100vh}
    aside{background:var(--navy);color:#fff;padding:20px 14px;border-right:4px solid var(--red)}
    aside h1{font-size:15px;margin:0 0 20px;letter-spacing:.04em}aside a{display:block;color:#CBD5E1;padding:9px 12px;border-radius:6px;margin-bottom:2px}
    aside a:hover,aside a.on{background:var(--navy2);color:#fff}aside form{margin-top:24px}
    main{padding:26px 30px;min-width:0}h2{margin:0 0 18px;font-size:22px;color:var(--navy)}
    .cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:22px}
    .card{background:#fff;border:1px solid var(--line);border-left:4px solid var(--blue);border-radius:6px;padding:16px}
    .card.red{border-left-color:var(--red)}.card b{display:block;font-size:28px;color:var(--navy)}.card span{color:var(--mut);font-size:13px}
    .box{background:#fff;border:1px solid var(--line);border-radius:8px;overflow-x:auto}
    table{width:100%;border-collapse:collapse}th{background:var(--navy);color:#fff;text-align:left;padding:10px 12px;font-size:12.5px}
    td{padding:10px 12px;border-top:1px solid var(--line);vertical-align:top}tr:hover td{background:#F8FAFC}
    .btn{display:inline-block;border:0;border-radius:6px;padding:8px 14px;background:var(--blue);color:#fff;font:inherit;font-weight:600;cursor:pointer}
    .btn.red{background:var(--red)}.btn.gray{background:#E2E8F0;color:var(--ink)}.btn.sm{padding:4px 10px;font-size:12.5px}
    .bar{display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:10px}
    .ok{background:#DCFCE7;color:#166534;padding:10px 14px;border-radius:6px;margin-bottom:14px}
    .err{color:var(--red);font-size:12.5px;margin-top:4px}label{display:block;font-weight:600;margin:14px 0 5px}
    input,select,textarea{width:100%;padding:9px 11px;border:1px solid #CBD5E1;border-radius:6px;font:inherit;background:#fff}
    textarea{min-height:110px}.form{max-width:760px;background:#fff;border:1px solid var(--line);border-radius:8px;padding:6px 22px 22px}
    .pill{display:inline-block;padding:2px 9px;border-radius:999px;font-size:12px;font-weight:700;background:#DBEAFE;color:#1E3A8A}
    .pill.pending{background:#FEF3C7;color:#92400E}.pill.selesai{background:#DCFCE7;color:#166534}.pill.P1,.pill.kritis{background:#FEE2E2;color:#991B1B}
    .pg{margin-top:14px}.pg nav>div:first-child{display:none}.pg svg{width:16px;height:16px}
    .filters{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;margin-bottom:14px;background:#fff;padding:12px 14px;border:1px solid var(--line);border-radius:8px}
    .filters label{margin:0 0 3px;font-size:12px;color:var(--mut)}.filters input,.filters select{width:auto;min-width:140px;padding:7px 10px}
    .filters input[type=search]{min-width:230px}th a{color:#fff}.thumb{width:44px;height:44px;border-radius:50%;object-fit:cover;border:2px solid var(--line)}
    .pill.diproses{background:#DBEAFE;color:#1E3A8A}.count{color:var(--mut);font-size:13px;margin:10px 2px}
    .stsel{padding:4px 8px;font-size:13px;width:auto;border-radius:6px;font-weight:600}.curimg{width:96px;height:96px;object-fit:cover;border-radius:50%;border:2px solid var(--line);display:block;margin-bottom:8px}
    @media(max-width:800px){.wrap{grid-template-columns:1fr}aside{border-right:0;border-bottom:4px solid var(--red)}}
  </style>
</head>
<body>
@php $cur = request()->route('res'); @endphp
<div class="wrap">
  <aside>
    <h1>CSIRT ADMIN</h1>
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">Dashboard</a>
    @foreach(config('admin.resources') as $k => $r)
      <a href="{{ route('admin.crud.index', $k) }}" class="{{ $cur === $k ? 'on' : '' }}">{{ $r['title'] }}</a>
    @endforeach
    <a href="{{ route('beranda') }}" target="_blank" rel="noopener">Lihat situs &rarr;</a>
    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="btn gray sm" type="submit">Keluar</button></form>
  </aside>
  <main>
    @if(session('ok'))<div class="ok">{{ session('ok') }}</div>@endif
    @yield('content')
  </main>
</div>
</body>
</html>
