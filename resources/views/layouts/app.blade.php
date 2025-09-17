<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Kas Kelas') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background: linear-gradient(90deg, #0d6efd, #6610f2);
            padding-top: 1rem;
            padding-bottom: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 600;
            color: #fff !important;
            letter-spacing: 0.5px;
        }
        .nav-link {
            font-size: 1.1rem;
            font-weight: 500;
            color: #f8f9fa !important;
            margin-left: 1rem;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            color: #ffe082 !important;
        }
        footer {
            margin-top: 40px;
            padding: 20px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">Kas Kelas</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" 
        aria-label="Toggle navigation">
      <span class="navbar-toggler-icon text-white"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('siswa.index') }}">Siswa</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('kas.index') }}">Kas</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('rekap.index') }}">Rekap</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">
    @yield('content')
</div>

<footer>
  <p>© {{ date('Y') }} Kas Kelas | Laravel + Bootstrap 5</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
