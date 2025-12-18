<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klinik Sehat</title>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />

    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet" />
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-light shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="{{ route('resepsionist.dashboard') }}">
                <i class="fa-solid fa-hospital"></i> Klinik Sehat
            </a>

            <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#navbarClinic"
                aria-controls="navbarClinic" aria-expanded="false">
                <i class="fas fa-bars"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarClinic">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    {{-- MENU DOKTER --}}
                    @if (Auth::check() && Auth::user()->role == 'resepsionis')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('resepsionist.pendaftaran.index') }}">Pendaftaran Pasien</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('resepsionist.jadwal.index') }}">Jadwal Dokter</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Konfirmasi Kunjungan</a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center">
                    {{-- LOGIN INFO --}}
                    @if (Auth::check())
                        <span class="me-3">Hi, <b>{{ Auth::user()->name }}</b></span>

                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-primary me-2">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    {{-- MAIN CONTENT --}}
    <div>
        @yield('content')
    </div>

    <!-- JS -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>
    @stack('scripts')
</body>
</html>
