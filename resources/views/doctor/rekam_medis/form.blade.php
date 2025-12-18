@extends('templates.app') <!-- Memanggil template utama (header, footer, sidebar) -->

@section('content')
<div class="container py-5"> <!-- Container bootstrap dengan padding vertikal 5 -->
    <h2 class="fw-bold mb-4">Tambah / Edit Rekam Medis: {{ $appointment->nama }}</h2>
    <!-- Judul halaman + menampilkan nama pasien -->

    <form action="{{ route('doctor.rekam-medis.store') }}" method="POST"> <!-- Form POST ke route store -->
        @csrf <!-- CSRF token wajib untuk keamanan form Laravel -->
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">
        <!-- Menyimpan ID appointment agar controller tahu rekam medis untuk pasien mana -->

        <div class="mb-3"> <!-- Form group -->
            <label>Tanggal Pemeriksaan</label>
            <input type="date" name="record_date" class="form-control"
                   value="{{ $record?->record_date?->format('Y-m-d') }}" required>
            <!-- Input tanggal pemeriksaan, prefill jika edit -->
        </div>

        <div class="mb-3">
            <label>Keluhan</label>
            <textarea name="keluhan" class="form-control" rows="3" required>
                {{ $record?->complaint }}
            </textarea>
            <!-- Keluhan pasien, prefill jika edit -->
        </div>

        <div class="mb-3">
            <label>Diagnosa</label>
            <textarea name="diagnosa" class="form-control" rows="3" required>
                {{ $record?->diagnosis }}
            </textarea>
            <!-- Diagnosa dokter, prefill jika edit -->
        </div>

        <div class="mb-3">
            <label>Tindakan</label>
            <textarea name="tindakan" class="form-control" rows="3">
                {{ $record?->treatment }}
            </textarea>
            <!-- Tindakan yang dilakukan, prefill jika edit -->
        </div>

        <div class="mb-3">
            <label>Resep</label>
            <textarea name="resep" class="form-control" rows="3">
                {{ $record?->prescription }}
            </textarea>
            <!-- Resep/obat, prefill jika edit -->
        </div>

        <button type="submit" class="btn btn-success">Simpan Rekam Medis</button>
        <!-- Tombol submit -->
    </form>
</div> <!-- End container -->
@endsection <!-- End section content -->
