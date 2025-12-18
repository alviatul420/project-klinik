@extends('templates.app')

@section('content')
    <div class="container mt-4">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <h3 class="mb-3">Buat Janji Temu</h3>

        {{-- PILIH POLI --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <a href="#" class="card p-3 text-center bg-light" onclick="pilihPoli('Umum')">
                    Poli Umum
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="card p-3 text-center bg-light" onclick="pilihPoli('Gigi')">
                    Poli Gigi
                </a>
            </div>
            <div class="col-md-4">
                <a href="#" class="card p-3 text-center bg-light" onclick="pilihPoli('Anak')">
                    Poli Anak
                </a>
            </div>
        </div>

        {{-- FORM --}}
        <form action="{{ route('janji.store') }}" method="POST">
            @csrf

            <input type="hidden" name="poli" id="poli">

            <div class="mb-3">
                <label>NIK</label>
                <input type="text" class="form-control" name="nik">
            </div>

            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" class="form-control" name="nama">
            </div>

            <div class="mb-3">
                <label>Tanggal Lahir</label>
                <input type="date" class="form-control" name="tanggal_lahir">
            <button class="btn btn-primary">Buat Janji</button>
        </form>

    </div>

    <script>
        function pilihPoli(poli) {
            document.getElementById('poli').value = poli;
            alert("Poli dipilih: " + poli);
        }
    </script>
@endsection
