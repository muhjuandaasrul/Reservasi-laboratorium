<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Login - SIRELAB</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container" style="max-width:420px"><div class="card shadow-sm mt-5"><div class="card-body">
<h4 class="mb-3">Login SIRELAB</h4>
@if (session('status'))<div class="alert alert-success">{{ session('status') }}</div>@endif
@if ($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
<form method="POST" action="{{ url('/login') }}">
    @csrf
    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
    <button class="btn btn-primary w-100">Masuk</button>
</form>
<p class="mt-3 mb-0 text-center">Belum punya akun? <a href="{{ route('register') }}">Registrasi</a></p>
</div></div></div></body></html>
