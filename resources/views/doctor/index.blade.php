@extends('templates.app')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4 fw-bold">Dashboard Dokter</h3>

    <div class="row g-3">

        <!-- Konfirmasi Pasien -->
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('doctor.konfirmasi') }}" class="text-decoration-none">
                <div class="card text-center p-4 shadow-sm h-100">
                    <h5 class="mb-0">Konfirmasi Pasien</h5>
                </div>
            </a>
        </div>

        <!-- Jadwal Praktek -->
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('doctor.jadwal') }}" class="text-decoration-none">
                <div class="card text-center p-4 shadow-sm h-100">
                    <h5 class="mb-0">Jadwal Praktek</h5>
                </div>
            </a>
        </div>

        <!-- Rekam Medis -->
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('doctor.rekam_medis.index') }}" class="text-decoration-none">
                <div class="card text-center p-4 shadow-sm h-100">
                    <h5 class="mb-0">Rekam Medis</h5>
                </div>
            </a>
        </div>

        <!-- Dokter Spesialis -->
        <div class="col-md-3 col-sm-6">
            <a href="{{ route('doctor.spesialis') }}" class="text-decoration-none">
                <div class="card text-center p-4 shadow-sm h-100">
                    <h5 class="mb-0">Dokter Spesialis</h5>
                </div>
            </a>
        </div>

    </div>

</div>
@endsection
