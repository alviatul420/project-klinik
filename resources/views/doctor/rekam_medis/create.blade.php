@extends('templates.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Tambah Rekam Medis: {{ $appointment->nama }}</h2>

    <form action="{{ route('doctor.rekam_medis.store') }}" method="POST">
        @csrf
        <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

        <div class="mb-3">
            <label>Keluhan</label>
            <textarea name="keluhan" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label>Diagnosa</label>
            <textarea name="diagnosis" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label>Tindakan</label>
            <textarea name="treatment" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label>Resep</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
    </form>
</div>
@endsection
