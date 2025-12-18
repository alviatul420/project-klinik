@extends('templates.app')

@section('content')
    <div class="container mt-5" style="max-width: 600px;">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-bottom pb-3 pt-4">
                <h3 class="text-center mb-1">Buat Janji Temu</h3>
                {{-- <p class="text-center text-muted mb-0">Poli {{ $poli }}</p> --}}
            </div>

            <div class="card-body px-4 pt-4 pb-4">
                <form action="{{ route('janji.store') }}" method="POST">
                    @csrf

                    {{-- <input type="hidden" name="poli" value="{{ $poli }}"> --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">poli</label>
                        <select name="poli" class="form-control" required>
                            <option value="">Pilih Poli</option>
                            <option value="umum">Poli Umum</option>
                            <option value="gigi">Poli Gigi</option>
                            <option value="anak">Poli Anak</option>
                            <option value="kandungan">Poli Kandungan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">NIK</label>
                        <input type="text" name="nik" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" placeholder="081234567890" required>
                    </div>
                    <button class="btn btn-primary w-100 py-2 mt-2">Buat Janji</button>
                </form>
            </div>
        </div>
    </div>
@endsection
