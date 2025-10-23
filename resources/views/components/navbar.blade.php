@php
  $current = request()->path();
  $username = request()->query('username');
@endphp

@if ($current === '/' || $current === 'login')
  {{-- Navbar untuk halaman login --}}
  <nav class="navbar navbar-expand-lg">
    <div class="container justify-content-center">
      <a class="navbar-brand fw-bold text-white" href="#">Alat Elektronik</a>
    </div>
  </nav>
@else
  {{-- Navbar untuk halaman lain --}}
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand fw-bold text-white"
         href="{{ route('dashboard', ['username' => $username]) }}">
         Alat Elektronik
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse justify-content-between" id="navbarNav">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link text-white"
               href="{{ route('dashboard', ['username' => $username]) }}">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white"
               href="{{ route('pengelolaan', ['username' => $username]) }}">Pengelolaan</a>
          </li>
        </ul>

        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link text-white fw-semibold"
               href="{{ route('profile', ['username' => $username]) }}">Profil</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
@endif
