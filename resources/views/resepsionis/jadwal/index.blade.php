@extends('templates.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Jadwal Dokter</h1>

        <!-- Tombol Tambah Jadwal -->
        <div class="mb-3 d-flex gap-2">
            <a href="{{ route('resepsionist.jadwal.trash') }}" class="btn btn-warning">Data Sampah</a>
            <a href="{{ route('resepsionist.jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
            <a href="{{ route('resepsionist.jadwal.export') }}" class="btn btn-success">Export Excel</a>
        </div>
        <!-- Alert Success -->
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Tabel Jadwal -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Dokter</th>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $index => $schedule)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $schedule->doctor_name }}</td>
                        <td>{{ $schedule->day }}</td>
                        <td>{{ $schedule->start_time }}</td>
                        <td>{{ $schedule->end_time }}</td>
                        <td>
                            <a href="{{ route('resepsionist.jadwal.edit', $schedule->id) }}"
                                class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('resepsionist.jadwal.delete', $schedule->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger"
                                    onclick="return confirm('Yakin ingin hapus jadwal ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada jadwal dokter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
