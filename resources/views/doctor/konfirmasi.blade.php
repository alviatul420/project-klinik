@extends('templates.app')

@section('content')
<div class="container mt-4">
    <h3>Pasien Menunggu Konfirmasi</h3>
    <hr>

    @forelse ($patients as $item)
        <div class="card mb-3 p-3 shadow-sm">
            <p><strong>Nama:</strong> {{ $item->nama }}</p>
            <p><strong>Poli:</strong> {{ $item->poli }}</p>
            <p><strong>Tanggal:</strong> {{ $item->tanggal_daftar }}</p>

            <form action="{{ route('doctor.konfirmasi.action', $item->id) }}" method="POST">
                @csrf
                <div class="d-flex gap-2 mt-2">
                    <button type="submit" name="status" value="Dikonfirmasi Dokter" class="btn btn-success btn-sm">
                         Konfirmasi
                    </button>
                    <button type="submit" name="status" value="Ditolak Dokter" class="btn btn-danger btn-sm">
                        Tolak
                    </button>
                </div>
            </form>
        </div>
    @empty
        <div class="alert alert-info">
            Tidak ada pasien menunggu konfirmasi.
        </div>
    @endforelse
</div>
@endsection
