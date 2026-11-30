<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Registrasi - SIRELAB</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container" style="max-width:460px"><div class="card shadow-sm mt-5"><div class="card-body">
<h4 class="mb-3">Registrasi Mahasiswa</h4>
@if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ url('/register') }}">
    @csrf
    <div class="mb-3"><label class="form-label">Nama</label><input name="name" value="{{ old('name') }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">NIM</label><input name="nim" value="{{ old('nim') }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
    <button class="btn btn-success w-100">Daftar</button>
</form>
<p class="mt-3 mb-0 text-center">Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>
</div></div></div></body></html>
