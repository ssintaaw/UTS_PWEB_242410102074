<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'UTS PWEB')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    html, body {
      height: 100%;
      margin: 0;
      background-color: #f5f8fc;
      color: #333;
    }
    body {
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .navbar {
      background-color: #002b6b !important;
    }
    .navbar-brand, .nav-link, .btn-light {
      color: white !important;
    }
    .btn-light:hover {
      background-color: white !important;
      color: #002b6b !important;
    }
    footer {
      background-color: #002b6b;
      color: white;
      padding: 10px 0;
      text-align: center;
    }
    main {
      flex: 1;
    }
  </style>
</head>
<body>
  <x-navbar />

  <main class="container my-5">
    @yield('content')
  </main>

  @include('components.footer')
</body>
</html>