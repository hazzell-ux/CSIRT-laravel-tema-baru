@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h2>Dashboard</h2>
<div class="cards">
  <div class="card"><b>{{ $total }}</b><span>Total laporan masuk</span></div>
  <div class="card"><b>{{ $pending }}</b><span>Belum selesai</span></div>
  <div class="card"><b>{{ $selesai }}</b><span>Selesai ditangani</span></div>
  <div class="card red"><b>{{ $p1 }}</b><span>P1 belum selesai</span></div>
  <div class="card"><b>{{ $alerts }}</b><span>Peringatan siber</span></div>
  <div class="card"><b>{{ $articles }}</b><span>Artikel edukasi</span></div>
  <div class="card"><b>{{ $threads }}</b><span>Thread forum</span></div>
</div>
<div class="bar"><h2 style="margin:0;font-size:18px">Laporan terbaru</h2><a href="{{ route('admin.crud.index', 'laporan') }}">Lihat semua &rarr;</a></div>
<div class="box"><table>
  <tr><th>ID</th><th>Tanggal</th><th>Instansi</th><th>Jenis</th><th>Prioritas</th><th>Status</th></tr>
  @forelse($latest as $r)
  <tr><td>{{ $r->code }}</td><td>{{ $r->tanggal->format('d/m/Y') }}</td><td>{{ $r->instansi }}</td><td>{{ $r->jenis }}</td>
      <td><span class="pill {{ $r->prioritas }}">{{ $r->prioritas }}</span></td><td><span class="pill {{ $r->status }}">{{ $r->status }}</span></td></tr>
  @empty <tr><td colspan="6">Belum ada laporan.</td></tr> @endforelse
</table></div>
@endsection
