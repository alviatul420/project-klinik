@extends('templates.app')

@section('content')
    <div class="container py-4">
        <h3 class="mb-4">Daftar Pasien yang Mendaftar</h3>

        {{-- Alert Success --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <table class="table table-bordered table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>NIK</th>
                            <th>Nama</th>
                            <th>Tanggal Lahir</th>
                            <th>Poli</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($registrations as $r)
                            <tr>
                                <td>{{ $r->nik ?? '-' }}</td>
                                <td>{{ $r->nama ?? 'Pasien Umum' }}</td>
                                <td>{{ $r->tanggal_lahir ?? '-' }}</td>
                                <td>{{ $r->poli ?? '-' }}</td>
                                <td>{{ $r->created_at ? $r->created_at->format('d-m-Y') : '-' }}</td>
                                <td>{{ $r->status }}</td>
                                <td>
                                    @if ($r->payment_status == 'Belum dibayar')
                                        <span class="badge bg-danger">Belum dibayar</span>
                                    @else
                                        <span class="badge bg-success">Sudah dibayar</span>
                                    @endif
                                    <br>
                                    Rp {{ number_format($r->total_payment ?? 0, 0, ',', '.') }}
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">

                                        {{-- Tombol Kirim / Status --}}
                                        @if ($r->status == 'Menunggu dikonfirmasi')
                                            <form action="{{ route('resepsionist.pendaftaran.kirim', $r->id) }}"
                                                method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-primary">Kirim ke Dokter</button>
                                            </form>
                                        @elseif($r->status == 'Dikirim ke dokter')
                                            <span class="badge bg-info">Sudah dikirim</span>
                                        @else
                                            <span class="badge bg-success">Selesai</span>
                                        @endif

                                        {{-- Tombol Bayar --}}
                                        @if ($r->status == 'Dikirim ke dokter' && $r->payment_status == 'Belum dibayar')
                                            <form action="{{ route('resepsionist.pendaftaran.bayar', $r->id) }}"
                                                method="POST">
                                                @csrf
                                                <button class="btn btn-sm btn-warning">Bayar</button>
                                            </form>
                                        @endif

                                        {{-- Tombol Cetak Tiket --}}
                                        @if ($r->payment_status == 'Sudah dibayar')
                                            <a href="{{ route('resepsionist.pendaftaran.tiket.pdf', $r->id) }}"
                                                target="_blank" class="btn btn-sm btn-success">
                                                Cetak Tiket
                                            </a>
                                        @endif

                                        {{-- Tombol Hapus --}}
                                        {{-- Tombol Hapus untuk status tertentu --}}
                                        @if ($r->status == 'Dikonfirmasi Dokter' || $r->status == 'Ditolak Dokter' || $r->status == 'Sudah diperiksa')
                                            <form action="{{ route('resepsionist.pendaftaran.delete', $r->id) }}"
                                                method="POST" onsubmit="return confirm('Yakin mau hapus data ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
