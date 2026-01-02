<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'MarketCuy')</title>
    {{-- Bootstrap (SIN integrity para que no se bloquee) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Solo cambiamos negro -> concho vino (sin variables para que PhpStorm no moleste) */
        .bg-dark { background-color: #660404 !important; }
        .table-dark {
            --bs-table-bg: #660404;
            --bs-table-color: #fff;
            --bs-table-border-color: rgba(255,255,255,.25);
        }
        .btn-outline-dark{
            --bs-btn-color: #660404;
            --bs-btn-border-color: #660404;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #660404;
            --bs-btn-hover-border-color: #660404;
            --bs-btn-active-bg: #660404;
            --bs-btn-active-border-color: #660404;
        }
        .btn-primary{
            --bs-btn-bg: #660404;
            --bs-btn-border-color: #660404;
            --bs-btn-hover-bg: #520303;
            --bs-btn-hover-border-color: #520303;
            --bs-btn-active-bg: #520303;
            --bs-btn-active-border-color: #520303;
        }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('facturas.index') }}">MarketCuy</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('facturas.index') }}">Facturación</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<main class="container py-4">
    {{-- Mensajes flash --}}
    @if(session('ok'))
        <div class="alert alert-success">{{ session('ok') }}</div>
    @endif

    @if(session('warning'))
        <div class="alert alert-warning">{{ session('warning') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @yield('contenido')
</main>
{{-- Bootstrap JS (SIN integrity también) --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
