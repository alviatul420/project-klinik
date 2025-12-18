<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KLINIK</title>

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet"/>
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.min.css" rel="stylesheet"/>
</head>

<body>

<form class="w-50 d-block mx-auto my-5" method="POST" action="{{ route('login.process') }}">
    @csrf

    {{-- Sukses --}}
    @if (Session::get('success'))
        <div class="alert alert-success my-3">
            {{ Session::get('success') }}
        </div>
    @endif

    {{-- Error --}}
    @if (Session::get('error'))
        <div class="alert alert-danger my-3">
            {{ Session::get('error') }}
        </div>
    @endif

    {{-- Email --}}
    <div data-mdb-input-init class="form-outline mb-4">
        <input
            type="email"
            id="email"
            class="form-control @error('email') is-invalid @enderror"
            name="email"
            value="{{ old('email') }}"
        />
        <label class="form-label" for="email">Email Address</label>

        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Password --}}
    <div data-mdb-input-init class="form-outline mb-4">
        <input
            type="password"
            id="password"
            class="form-control @error('password') is-invalid @enderror"
            name="password"
        />
        <label class="form-label" for="password">Password</label>

        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Tombol Login --}}
    <button type="submit" class="btn btn-primary btn-block" data-mdb-ripple-init>
        Login
    </button>

    <div class="text-center mt-3">
        <a href="{{ route('home') }}">Kembali</a>
    </div>

</form>

<!-- MDB -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/9.1.0/mdb.umd.min.js"></script>

</body>
</html>
