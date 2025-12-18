<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8"> <!-- encoding supaya karakter khusus tampil benar -->
    <title>Rekam Medis Pasien</title> <!-- judul halaman PDF -->
    <style>
        body {
            font-family: DejaVu Sans, sans-serif; /* font khusus supaya PDF bisa render huruf latin & Unicode */
            font-size: 12px; /* ukuran font standar PDF */
        }

        h2 {
            text-align: center; /* judul ditengah */
        }

        hr {
            border: 1px solid #000; /* garis horizontal */
            margin: 10px 0; /* jarak atas-bawah */
        }

        p {
            margin: 5px 0; /* jarak antar paragraf */
        }

        strong {
            display: inline-block;
            width: 150px; /* agar label sejajar, buat tabel visual sederhana */
        }
    </style>
</head>

<body>
    <h2>Rekam Medis Pasien</h2> <!-- judul utama PDF -->

    <!-- Info pasien -->
    <p><strong>Nama Pasien:</strong> {{ $appointment->nama }}</p> <!-- menampilkan nama pasien -->
    <p><strong>Tanggal Lahir:</strong> {{ \Carbon\Carbon::parse($appointment->tanggal_lahir)->format('d-m-Y') }}</p>
        <!-- menampilkan tanggal lahir pasien, format dd-mm-yyyy -->
    <p><strong>Poli:</strong> {{ $appointment->poli }}</p> <!-- menampilkan poli tujuan -->
    <p><strong>Status:</strong> {{ $appointment->status }}</p> <!-- status janji/rekam medis -->

    <hr> <!-- garis pemisah -->

    <!-- Info rekam medis -->
    <p><strong>Keluhan:</strong> {{ $record?->keluhan ?? '-' }}</p>
        <!-- menampilkan keluhan pasien, '-' kalau kosong -->
    <p><strong>Diagnosis:</strong> {{ $record?->diagnosis ?? '-' }}</p>
        <!-- menampilkan diagnosis dokter -->
    <p><strong>Tindakan:</strong> {{ $record?->treatment ?? '-' }}</p>
        <!-- menampilkan tindakan/treatment yang dilakukan -->
    <p><strong>Resep:</strong> {{ $record?->notes ?? '-' }}</p>
        <!-- menampilkan resep obat, pakai field notes -->
</body>

</html>
