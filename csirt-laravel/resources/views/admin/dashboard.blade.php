@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<div class="page-head"><div><div class="eyebrow">// ringkasan</div><h2>Dashboard</h2></div></div>
<div class="section">
<div class="sec-title"><span>01</span><h3>Statistik</h3></div>
<div class="cards">
  <div class="card"><b data-count="{{ $total }}">{{ $total }}</b><span>Total laporan masuk</span></div>
  <div class="card"><b data-count="{{ $pending }}">{{ $pending }}</b><span>Belum selesai</span></div>
  <div class="card"><b data-count="{{ $selesai }}">{{ $selesai }}</b><span>Selesai ditangani</span></div>
  <div class="card red"><b data-count="{{ $p1 }}">{{ $p1 }}</b><span>P1 belum selesai</span></div>
  <div class="card"><b data-count="{{ $alerts }}">{{ $alerts }}</b><span>Peringatan siber</span></div>
  <div class="card"><b data-count="{{ $articles }}">{{ $articles }}</b><span>Artikel edukasi</span></div>
  <div class="card"><b data-count="{{ $threads }}">{{ $threads }}</b><span>Thread forum</span></div>
</div>
</div>
<div class="section">
<div class="sec-title"><span>02</span><h3>Laporan terbaru</h3></div>
<div class="bar" style="margin-bottom:12px"><span></span><a href="{{ route('admin.crud.index', 'laporan') }}">Lihat semua &rarr;</a></div>
<div class="box"><table>
  <tr><th>ID</th><th>Tanggal</th><th>Instansi</th><th>Jenis</th><th>Prioritas</th><th>Status</th></tr>
  @forelse($latest as $r)
  <tr><td>{{ $r->code }}</td><td>{{ $r->tanggal->format('d/m/Y') }}</td><td>{{ $r->instansi }}</td><td>{{ $r->jenis }}</td>
      <td><span class="pill {{ $r->prioritas }}">{{ $r->prioritas }}</span></td><td><span class="pill {{ $r->status }}">{{ $r->status }}</span></td></tr>
  @empty <tr><td colspan="6">Belum ada laporan.</td></tr> @endforelse
</table></div>
</div>
@endsection
