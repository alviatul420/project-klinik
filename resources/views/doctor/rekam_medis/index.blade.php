@extends('templates.app')

@section('content')
<div class="container py-5"> <!-- Container bootstrap dengan padding vertikal 5 -->
    <h2 class="fw-bold mb-4">Daftar Pasien & Rekam Medis</h2> <!-- Judul halaman  -->

    @if(session('success')) <!-- Jika ada session 'success', tampilkan alert -->
        <div class="alert alert-success">{{ session('success') }}</div> 
    @endif

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>Nama Pasien</th> <!-- Kolom nama pasien -->
                <th>Tanggal Lahir</th> <!-- Kolom tanggal lahir pasien -->
                <th>Poli</th> <!-- Kolom poli tujuan pasien -->
                <th>Status</th> <!-- Kolom status janji/rekam medis -->
                <th>Aksi</th> <!-- Kolom aksi (tombol tambah, PDF, WA) -->
            </tr>
        </thead>
        <tbody>
            @foreach($appointments as $appointment) <!-- Looping semua data appointment -->
            <tr>
                <td>{{ $appointment->nama }}</td> <!-- Menampilkan nama pasien -->
                <td>{{ \Carbon\Carbon::parse($appointment->tanggal_lahir)->format('d-m-Y') }}</td> <!-- Format tanggal lahir -->
                <td>{{ $appointment->poli }}</td> <!-- Menampilkan poli tujuan -->
                <td>
                    @if($appointment->status == 'Dikirim ke Dokter') <!-- Status menunggu dokter -->
                        <span class="badge bg-warning text-dark">{{ $appointment->status }}</span> <!-- Badge kuning -->
                    @elseif($appointment->status == 'Sudah diperiksa') <!-- Status sudah diperiksa -->
                        <span class="badge bg-success">{{ $appointment->status }}</span> <!-- Badge hijau -->
                    @else <!-- Status lainnya -->
                        <span class="badge bg-secondary">{{ $appointment->status }}</span> <!-- Badge abu -->
                    @endif
                </td>
                <td>
                    {{-- Tombol tambah rekam medis --}}
                    @if(!$appointment->medicalRecord) <!-- Jika belum ada rekam medis -->
                        <a href="{{ route('doctor.rekam_medis.create', $appointment->id) }}"
                           class="btn btn-primary btn-sm">Isi Rekam Medis</a> <!-- Tombol biru kecil -->
                    @endif

                    {{-- Tombol PDF & WA --}}
                    @if($appointment->medicalRecord && $appointment->status == 'Sudah diperiksa') <!-- Jika sudah diperiksa -->
                        <a href="{{ route('doctor.rekam_medis.pdf', $appointment->id) }}"
                           class="btn btn-success btn-sm">Download PDF</a> <!-- Tombol hijau untuk download PDF -->
                        <a href="https://wa.me/{{ preg_replace('/^0/', '62', $appointment->no_hp) }}?text=Halo%20kunjungan%20Anda%20sudah%20selesai%20ya."
                           target="_blank" class="btn btn-primary btn-sm">Notif WA</a> <!-- Tombol biru untuk WA -->
                    @endif
                </td>
            </tr>
            @endforeach <!-- End looping appointments -->
        </tbody>
    </table>
</div> <!-- End container -->
@endsection <!-- End section content -->
