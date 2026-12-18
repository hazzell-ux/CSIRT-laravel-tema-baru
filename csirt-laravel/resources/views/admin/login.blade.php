<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk - CSIRT Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/admin.css') }}">
<link rel="stylesheet" href="{{ asset('css/loader.css') }}"></head>
<body>
@include('partials.loader')
<div class="login">
  <div class="orb a"></div><div class="orb b"></div>
  <form method="POST" action="{{ route('admin.login') }}">
    @csrf
    <div class="logo"><i>C</i></div>
    <h1>CSIRT Admin</h1><p>Masuk untuk mengelola konten dan laporan.</p>
    <label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
    <label for="password">Password</label><input type="password" id="password" name="password" required>
    <label style="font-weight:400;display:flex;gap:8px;align-items:center"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
    @error('email')<div class="err">{{ $message }}</div>@enderror
    <button class="btn" type="submit">Masuk</button>
  </form>
</div>
</body></html>
