@extends('layouts.admin')
@section('title', $c['title'])
@section('content')
<div class="page-head">
  <div><div class="eyebrow">// kelola data</div><h2>{{ $c['title'] }}</h2></div>
  <div>
    @if(isset($c['export']))<a class="btn gray" href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}">Ekspor CSV</a>@endif
    <a class="btn" href="{{ route('admin.crud.create', $res) }}"><i class="fa-solid fa-plus"></i> Tambah</a>
  </div>
</div>

<form class="filters" method="GET" action="{{ route('admin.crud.index', $res) }}">
  <div><label for="q">Cari</label><input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Ketik kata kunci..."></div>
  @foreach($c['filters'] ?? [] as $col => $label)
    <div><label for="f_{{ $col }}">{{ $label }}</label>
      <select id="f_{{ $col }}" name="{{ $col }}"><option value="">Semua</option>
        @foreach($opts[$col] as $o)<option value="{{ $o }}" @selected((string) request($col) === (string) $o)>{{ $o }}</option>@endforeach
      </select></div>
  @endforeach
  @if(isset($c['date']))
    <div><label for="dari">Dari tanggal</label><input id="dari" type="date" name="dari" value="{{ request('dari') }}"></div>
    <div><label for="sampai">Sampai tanggal</label><input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}"></div>
  @endif
  @if(request('sort'))<input type="hidden" name="sort" value="{{ $sort }}"><input type="hidden" name="dir" value="{{ $dir }}">@endif
  <div><button class="btn" type="submit">Terapkan</button> <a class="btn gray" href="{{ route('admin.crud.index', $res) }}">Reset</a></div>
</form>

<div class="count">Menampilkan {{ $rows->firstItem() ?? 0 }}&ndash;{{ $rows->lastItem() ?? 0 }} dari {{ $rows->total() }} data</div>
<div class="box"><table>
  <tr>
    @foreach($c['columns'] as $k => $label)
      @php $next = ($sort === $k && $dir === 'asc') ? 'desc' : 'asc'; @endphp
      <th>@if($k === 'foto'){{ $label }}@else<a href="{{ request()->fullUrlWithQuery(['sort' => $k, 'dir' => $next, 'page' => null]) }}">{{ $label }} @if($sort === $k){{ $dir === 'asc' ? '▲' : '▼' }}@endif</a>@endif</th>
    @endforeach
    <th style="width:130px">Aksi</th>
  </tr>
  @forelse($rows as $row)
  <tr>
    @foreach($c['columns'] as $k => $label)
      @php $v = $row->$k; if ($v instanceof \Carbon\Carbon) $v = $v->format($k === 'created_at' ? 'd/m/Y H:i' : 'd/m/Y'); @endphp
      <td>
        @if($k === 'foto')
          @if($v)<img class="thumb" src="{{ asset($v) }}" alt="">@endif
        @elseif($k === 'file')
          @if($v)<a href="{{ asset($v) }}" target="_blank" rel="noopener">Lihat PDF</a>@endif
        @elseif($res === 'laporan' && $k === 'status')
          <form method="POST" action="{{ route('admin.crud.status', $row->id) }}">@csrf @method('PATCH')
            <select class="stsel" name="status" onchange="this.form.submit()" aria-label="Status {{ $row->code }}">
              @foreach(['pending', 'diproses', 'selesai'] as $s)<option value="{{ $s }}" @selected($v === $s)>{{ $s }}</option>@endforeach
            </select>
          </form>
        @elseif(in_array($k, ['prioritas', 'severity']))
          <span class="pill {{ $v }}">{{ $v }}</span>
        @else{{ \Illuminate\Support\Str::limit((string) $v, 70) }}@endif
      </td>
    @endforeach
    <td>
      <a class="btn sm gray" href="{{ route('admin.crud.edit', [$res, $row->id]) }}">Ubah</a>
      <form method="POST" action="{{ route('admin.crud.destroy', [$res, $row->id]) }}" style="display:inline" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="btn sm red" type="submit">Hapus</button></form>
    </td>
  </tr>
  @empty <tr><td colspan="{{ count($c['columns']) + 1 }}">Tidak ada data yang cocok.</td></tr> @endforelse
</table></div>
<div class="pg">
  @if($rows->hasPages())
    @if(!$rows->onFirstPage())<a class="btn sm gray" href="{{ $rows->previousPageUrl() }}">&laquo; Sebelumnya</a>@endif
    <span style="margin:0 10px">Halaman {{ $rows->currentPage() }} / {{ $rows->lastPage() }}</span>
    @if($rows->hasMorePages())<a class="btn sm gray" href="{{ $rows->nextPageUrl() }}">Berikutnya &raquo;</a>@endif
  @endif
</div>
@endsection
