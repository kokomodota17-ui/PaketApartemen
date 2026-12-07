@extends('layouts.app', ['title' => 'Akses Ditolak', 'crumbs' => ['403' => null]])
@section('content')
<div class="card">
    <div class="flex flex-col items-center px-6 py-16 text-center">
        <div class="flex h-20 w-20 items-center justify-center rounded-full bg-red-100 text-3xl text-red-600"><i class="fa-solid fa-lock"></i></div>
        <h2 class="mt-5 text-xl font-bold text-slate-800">403 — Akses Ditolak</h2>
        <p class="mt-1 max-w-md text-sm text-slate-500">Role Anda ({{ auth()->user()->role_name }}) tidak memiliki izin untuk membuka halaman ini.</p>
        <a href="{{ route('dashboard') }}" class="btn-primary mt-5"><i class="fa-solid fa-house"></i> Kembali ke Dashboard</a>
    </div>
</div>
@endsection
