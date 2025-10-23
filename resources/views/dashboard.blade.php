@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 70vh;">
  <div class="card shadow-lg border-0 text-center" style="max-width: 600px; width: 100%;">
    <div class="card-body p-5" style="background-color: #e3f2fd; border-radius: 15px;">
      <h2 class="fw-bold text-primary mb-3">Selamat Datang{{ isset($username) && $username ? ', ' . e($username) : '' }}!</h2>
      <p class="text-secondary mb-4">
        Senang melihatmu di website <strong>Alat Elektronik</strong> ⚡<br>
        Temukan berbagai perangkat modern yang menunjang aktivitasmu setiap hari!
      </p>
      <a href="{{ route('pengelolaan', ['username' => request('username')]) }}" class="btn btn-primary px-4 rounded-pill shadow-sm">
        Lihat Pengelolaan
      </a>
    </div>
  </div>
</div>
@endsection