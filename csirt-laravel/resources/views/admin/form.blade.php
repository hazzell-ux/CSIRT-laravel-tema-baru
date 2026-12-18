@extends('layouts.admin')
@section('title', $c['title'])
@section('content')
<div class="page-head"><div><div class="eyebrow">// formulir</div><h2>{{ $item->exists ? 'Ubah' : 'Tambah' }} {{ $c['title'] }}</h2></div></div>
<form class="form" method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.crud.update', [$res, $item->id]) : route('admin.crud.store', $res) }}">
  @csrf @if($item->exists) @method('PUT') @endif
  @foreach($c['fields'] as $k => $f)
    @php $val = old($k, $item->$k); if ($val instanceof \Carbon\Carbon) $val = $val->format('Y-m-d'); @endphp
    <label for="{{ $k }}">{{ $f['label'] }}</label>
    @if($f['type'] === 'textarea')
      <textarea id="{{ $k }}" name="{{ $k }}">{{ $val }}</textarea>
    @elseif($f['type'] === 'image')
      @if($item->$k)<img class="curimg" src="{{ asset($item->$k) }}" alt="Foto saat ini">@endif
      <input id="{{ $k }}" name="{{ $k }}" type="file" accept="image/jpeg,image/png,image/webp">
    @elseif($f['type'] === 'file')
      @if($item->$k)<div style="margin-bottom:8px"><a href="{{ asset($item->$k) }}" target="_blank" rel="noopener">Lihat berkas saat ini ({{ basename($item->$k) }})</a></div>@endif
      <input id="{{ $k }}" name="{{ $k }}" type="file" accept="application/pdf,.pdf">
    @elseif($f['type'] === 'select')
      <select id="{{ $k }}" name="{{ $k }}">@foreach($f['options'] as $o)<option value="{{ $o }}" @selected((string) $val === (string) $o)>{{ $o === '' ? '(kosong)' : $o }}</option>@endforeach</select>
    @else
      <input id="{{ $k }}" name="{{ $k }}" type="{{ $f['type'] }}" value="{{ $val ?? (in_array($k, ['sort_order', 'urutan']) ? 0 : '') }}">
    @endif
    @error($k)<div class="err">{{ $message }}</div>@enderror
  @endforeach
  <div style="margin-top:20px;display:flex;gap:10px"><button class="btn" type="submit">Simpan</button><a class="btn gray" href="{{ route('admin.crud.index', $res) }}">Batal</a></div>
</form>
@endsection
