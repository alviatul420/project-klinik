<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tiket Pasien</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #f4f4f4;
        }

        .ticket {
            width: 80%;
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            border: 2px dashed #333;
            border-radius: 10px;
            background: #fff;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
        }

        .header h2 {
            margin: 0;
            font-size: 1.5em;
        }

        .body {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
        }

        .body .col-left,
        .body .col-right {
            width: 48%;
        }

        .body p {
            margin: 5px 0;
        }

        .footer {
            text-align: center;
            margin-top: 15px;
            font-size: 0.9em;
            color: #555;
        }

        hr {
            border: none;
            border-top: 1px solid #ccc;
            margin: 10px 0;
        }

    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h2>{{ $appointment->nama ?? 'Pasien Umum' }}</h2>
            <p>Poli: {{ $appointment->poli ?? '-' }}</p>
        </div>

        <hr>

        <div class="body">
            <div class="col-left">
                <p><strong>Tanggal Daftar:</strong> {{ $appointment->created_at ? $appointment->created_at->format('d-m-Y') : '-' }}</p>
                <p><strong>Status:</strong> {{ $appointment->status ?? '-' }}</p>
                <p><strong>Payment:</strong> {{ $appointment->payment_status ?? '-' }}</p>
            </div>
            <div class="col-right">
                <p><strong>No HP:</strong> {{ $appointment->no_hp ?? '-' }}</p>
                <p><strong>Receptionist:</strong> {{ optional($appointment->receptionist)->name ?? '-' }}</p>
            </div>
        </div>

        <hr>

        <div class="footer">
            <p>Terima kasih telah mendaftar di klinik kami.</p>
        </div>
    </div>
</body>
</html>
