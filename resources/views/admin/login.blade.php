<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Masuk - CSIRT Admin</title>
<style>
body{margin:0;min-height:100vh;display:grid;place-items:center;background:linear-gradient(135deg,#0B2545,#134074 55%,#1E3A8A);font-family:Inter,system-ui,sans-serif}
form{background:#fff;width:min(380px,92vw);padding:28px;border-radius:10px;border-top:4px solid #DC2626}
h1{margin:0 0 4px;color:#0B2545;font-size:22px}p{margin:0 0 14px;color:#64748B;font-size:13.5px}
label{display:block;font-weight:600;margin:12px 0 5px;font-size:14px}input[type=email],input[type=password]{width:100%;box-sizing:border-box;padding:10px 12px;border:1px solid #CBD5E1;border-radius:6px;font:inherit}
button{width:100%;margin-top:18px;padding:11px;border:0;border-radius:6px;background:#1D4ED8;color:#fff;font:inherit;font-weight:700;cursor:pointer}
.e{color:#DC2626;font-size:13px;margin-top:8px}
</style></head>
<body>
<form method="POST" action="{{ route('admin.login') }}">
  @csrf
  <h1>CSIRT Admin</h1><p>Masuk untuk mengelola konten dan laporan.</p>
  <label for="email">Email</label><input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
  <label for="password">Password</label><input type="password" id="password" name="password" required>
  <label style="font-weight:400"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
  @error('email')<div class="e">{{ $message }}</div>@enderror
  <button type="submit">Masuk</button>
</form>
</body></html>
