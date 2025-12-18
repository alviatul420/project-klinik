@extends('templates.app')

@section('content')

@if(session('success'))
    <div class="alert alert-success mt-3">
        {{ session('success') }}
    </div>
@endif


{{-- HERO FINAL RESPONSIVE --}}
<div class="position-relative w-100 d-flex justify-content-center align-items-center"
     style="
        min-height:60vh;
        background: linear-gradient(135deg, rgba(30,136,229,0.7), rgba(66,165,245,0.7)), url('gambarmu.jpg');
        background-size: cover;
        background-position: center;
     ">

    <!-- Konten teks -->
    <div class="text-center text-white px-3" style="max-width:700px;">
        <h1 class="display-4 fw-bold mb-3">Total Health Care Solution</h1>
        <p class="lead mb-4">Pelayanan kesehatan profesional dengan standar modern</p>
        <a href="{{ route('janji') }}" class="btn btn-light btn-lg rounded-pill px-5 shadow">
            Buat Janji Temu
        </a>
    </div>
</div>

{{-- FEATURES --}}
<div class="container-fluid py-5 px-0 px-md-5" id="layanan">
    <div class="row g-4 text-center justify-content-center">
        @foreach([
            ['icon'=>'fa-stethoscope','title'=>'Pemeriksaan Umum','desc'=>'Kesehatan lengkap untuk semua usia dengan tenaga medis berpengalaman.'],
            ['icon'=>'fa-user-doctor','title'=>'Konsultasi Dokter','desc'=>'Konsultasi langsung dengan dokter spesialis sesuai kebutuhan pasien.'],
            ['icon'=>'fa-ambulance','title'=>'Layanan Darurat','desc'=>'Tanggap darurat 24 jam dengan fasilitas penunjang medis lengkap.']
        ] as $feature)
            <div class="col-10 col-md-4 mx-auto">
                <div class="p-4 rounded-4 shadow-sm bg-white h-100 hover-shadow">
                    <i class="fa-solid {{ $feature['icon'] }} fs-1 text-primary mb-3"></i>
                    <h5 class="fw-bold mb-2">{{ $feature['title'] }}</h5>
                    <p class="text-secondary">{{ $feature['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- ABOUT --}}
<div class="container-fluid py-5 px-0 px-md-5">
    <div class="row g-4 align-items-center">
        <div class="col-12 col-md-6">
            <div class="ratio ratio-16x9 rounded-4 overflow-hidden shadow-sm">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTyJBrJsxmS6GFU1YTBkY3ZvgLLA6z3dx0WQw&s" class="w-100 h-100 object-fit-cover" alt="Tentang Klinik">
            </div>
        </div>
        <div class="col-12 col-md-6">
            <h2 class="fw-bold mb-3">Tentang Klinik Kami</h2>
            <p class="text-secondary mb-3">Klinik kami berdiri sejak 2005 dengan tujuan memberikan pelayanan kesehatan berkualitas untuk masyarakat. Dilengkapi fasilitas modern dan tenaga medis berpengalaman.</p>
            <p class="text-secondary">Kami selalu berusaha menjaga kenyamanan pasien dan memberikan layanan yang cepat, aman, dan terpercaya.</p>
        </div>
    </div>
</div>

{{-- FOOTER --}}
<footer class="bg-dark text-white pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            {{-- Tentang --}}
            <div class="col-12 col-md-4">
                <h5 class="fw-bold mb-3">Tentang Kami</h5>
                <p>Klinik kami berdiri sejak 2005, menyediakan layanan kesehatan berkualitas dengan fasilitas modern dan tenaga medis berpengalaman.</p>
            </div>

            {{-- Layanan --}}
            <div class="col-12 col-md-4">
                <h5 class="fw-bold mb-3">Layanan</h5>
                <ul class="list-unstyled">
                    <li><a href="#layanan" class="text-white text-decoration-none">Pemeriksaan Umum</a></li>
                    <li><a href="#layanan" class="text-white text-decoration-none">Konsultasi Dokter</a></li>
                    <li><a href="#layanan" class="text-white text-decoration-none">Layanan Darurat</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div class="col-12 col-md-4">
                <h5 class="fw-bold mb-3">Kontak</h5>
                <p class="mb-1"><i class="fa-solid fa-location-dot me-2"></i>Jl. Sehat No.123, Kota Sehat</p>
                <p class="mb-1"><i class="fa-solid fa-phone me-2"></i>+62 812 3456 7890</p>
                <p class="mb-1"><i class="fa-solid fa-envelope me-2"></i>info@klinik.com</p>
            </div>
        </div>

        <hr class="bg-white mt-4">

        <div class="text-center mt-3">
            &copy; {{ date('Y') }} Klinik Kami. Semua hak cipta dilindungi.
        </div>
    </div>
</footer>


@endsection


