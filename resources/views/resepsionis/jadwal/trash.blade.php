@extends('templates.app')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('resepsionist.jadwal.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <h3>Data Sampah Jadwal Dokter</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Dokter</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Aksi</th>
        </tr>

        @foreach($trashSchedules as $key => $schedule)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $schedule->doctor_name }}</td>
            <td>{{ $schedule->day }}</td>
            <td>{{ $schedule->start_time }} - {{ $schedule->end_time }}</td>
            <td class="d-flex gap-2">
                <form action="{{ route('resepsionist.jadwal.restore', $schedule->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button class="btn btn-success btn-sm">Kembalikan</button>
                </form>
                <form action="{{ route('resepsionist.jadwal.delete_permanent', $schedule->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection
