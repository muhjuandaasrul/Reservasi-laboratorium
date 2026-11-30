<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Dashboard - SIRELAB</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container mt-5" style="max-width:640px"><div class="card shadow-sm"><div class="card-body">
<h4>Halo, {{ auth()->user()->name }}</h4>
<p>Role: <span class="badge bg-primary">{{ auth()->user()->role }}</span></p>
<p class="text-muted">Back-end UTS siap diuji melalui REST API (lihat README dan Postman Collection). Antarmuka lengkap dikerjakan pada tahap UAS.</p>
@if (auth()->user()->isAdmin())<div class="alert alert-info">Anda login sebagai <strong>Admin</strong>: dapat mengelola lab, jadwal, dan menyetujui reservasi.</div>@endif
<form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-danger">Logout</button></form>
</div></div></div></body></html>
