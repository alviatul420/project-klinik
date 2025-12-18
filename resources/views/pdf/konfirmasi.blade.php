<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Janji Temu</title>
    <style>
        body {
            font-family: sans-serif; /* font utama halaman */
            line-height: 1.5;       /* jarak antar baris agar rapi */
        }
        h2 {
            border-bottom: 1px solid #000; /* garis bawah untuk heading */
            padding-bottom: 5px;           /* jarak antara teks dan garis */
        }
    </style>
</head>
<body>

<h2>Konfirmasi Janji Temu</h2> <!-- judul utama halaman -->

<p><strong>Nama:</strong> {{ $ap->nama }}</p> <!-- menampilkan nama pasien -->
<p><strong>NIK:</strong> {{ $ap->nik }}</p>   <!-- menampilkan NIK pasien -->
<p><strong>Poli:</strong> {{ $ap->poli }}</p> <!-- menampilkan poli tujuan -->
<p><strong>Status:</strong> {{ $ap->status }}</p> <!-- menampilkan status janji temu -->

@if($ap->status === 'Dikonfirmasi Dokter') <!-- jika status sudah dikonfirmasi -->
    <h3>Pembayaran</h3> <!-- sub-judul bagian pembayaran -->
    <p>Total: <strong>Rp {{ number_format($ap->total_payment) }}</strong></p> <!-- total biaya, pakai format ribuan -->
    <p>Status Pembayaran: {{ $ap->payment_status }}</p> <!-- status pembayaran, misal: Belum / Lunas -->
    <p>Silakan lakukan pembayaran!!!</p> <!-- instruksi ke pasien -->
@endif

@if($ap->status !== 'Dikonfirmasi Dokter') <!-- jika janji temu belum dikonfirmasi -->
    <p><strong>Janji temu kamu tidak dapat diterima.</strong></p> <!-- notifikasi ke pasien -->
@endif

</body>
</html>
