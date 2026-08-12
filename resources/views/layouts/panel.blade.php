<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel LUDES-MARKET')</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300..900;1,300..900&family=Outfit:wght@300;400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="panel-body">

<nav class="navbar navbar-dark navbar-food fixed-top">
    <div class="container-fluid px-lg-4">
        <a class="navbar-brand brand-lockup" href="{{ route('home') }}">
            <span class="brand-mark">LM</span>
            <span>
                <span class="brand-name d-block">LUDES-MARKET</span>
                <span class="brand-sub d-block"><i class="fa-solid fa-shield-halved me-1"></i>Panel {{ ucfirst(auth()->user()->role) }}</span>
            </span>
        </a>
        <div class="d-flex align-items-center gap-3 text-white">
            <div class="text-end d-none d-md-block">
                <strong class="d-block text-gold leading-none">{{ auth()->user()->nama_lengkap }}</strong>
                <span class="badge bg-gold text-dark text-uppercase fw-bold font-size-10 tracking-wider px-2 py-1 mt-1">{{ ucfirst(auth()->user()->role) }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-artisanal-outline btn-sm px-3 py-2" type="submit">
                    <i class="fa-solid fa-right-from-bracket me-1"></i> Keluar
                </button>
            </form>
        </div>
    </div>
</nav>

@include('partials.panel-nav')

<main class="panel-main">
    @include('partials.flash')
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>
</html>
