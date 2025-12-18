@extends('templates.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Jadwal Dokter</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('resepsionist.jadwal.update', $schedule->id) }}" method="POST">
        @csrf
        @method('PUT') <!-- penting biar Laravel tau ini update -->

        <div class="mb-3">
            <label>Nama Dokter</label>
            <input list="doctors" name="doctor_name" class="form-control"
                   value="{{ $schedule->doctor_name }}" />
            <datalist id="doctors">
                @foreach ($doctors as $doctor)
                    <option value="{{ $doctor->nama }}">
                @endforeach
            </datalist>
        </div>

        <div class="mb-3">
            <label>Hari</label>
            <input type="text" name="day" class="form-control"
                   value="{{ $schedule->day }}" />
        </div>

        <div class="mb-3">
            <label>Jam Mulai</label>
            <input type="time" name="start_time" class="form-control"
                   value="{{ $schedule->start_time }}" />
        </div>

        <div class="mb-3">
            <label>Jam Selesai</label>
            <input type="time" name="end_time" class="form-control"
                   value="{{ $schedule->end_time }}" />
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('resepsionist.jadwal.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
