@extends('templates.app')

@section('content')
    <div class="container">
        <h2>Pasien Menunggu Konfirmasi</h2>

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pasien</th>
                    <th>Tanggal Janji</th>
                    <th>Status</th>
                    <th>No HP</th>
                    <th>Receptionist</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($patients as $index => $patient)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $patient->nama }}</td>
                        <td>{{ \Carbon\Carbon::parse($patient->created_at)->format('d-m-Y') }}</td>
                        <td>{{ $patient->status }}</td>
                        <td>{{ $patient->no_hp ?? '-' }}</td>
                        <td>{{ $patient->receptionist->name ?? '-' }}</td>

                        <td>
                            <div class="d-flex gap-2">

                                {{-- KONFIRMASI → MASUK KE REKAM MEDIS --}}
                                <a href="{{ route('doctor.rekam_medis.create', $patient->id) }}"
                                    class="btn btn-success btn-sm">
                                    Konfirmasi
                                </a>

                                {{-- TOLAK → PAKAI ACTION SEBELUMNYA --}}
                                <form action="{{ route('doctor.konfirmasi.action', $patient->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" name="status" value="Ditolak Dokter"
                                        class="btn btn-danger btn-sm">
                                        Tolak
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada pasien menunggu konfirmasi</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
