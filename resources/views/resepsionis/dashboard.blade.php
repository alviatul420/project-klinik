@extends('templates.app')

@section('content')
<div class="container mt-4">

    {{-- Kartu utama dashboard --}}
    <div class="card p-4 shadow-sm">
        <h5>Selamat datang {{ Auth::user()->name }}!</h5>
        <p>Gunakan menu di atas untuk mengelola pasien, jadwal, dan konfirmasi kunjungan.</p>

        <hr>

        {{-- Statistik ringkas --}}
        <div class="row mt-3">
            <div class="col-md-4">
                <div class="card text-center p-3 shadow-sm">
                    <h6>Total Pasien Terdaftar</h6>
                    <span class="display-6">
                        {{ \App\Models\Appointment::count() }} {{-- biar gampang ngitungnya --}}
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center p-3 shadow-sm">
                    <h6>Jumlah Dokter</h6>
                    <span class="display-6">
                        {{ \App\Models\Doctor::count() }}
                    </span>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card text-center p-3 shadow-sm">
                    <h6>Janji Hari Ini</h6>
                    <span class="display-6">
                        {{ \App\Models\Appointment::whereDate('created_at', now())->count() }}
                    </span>
                </div>
            </div>
        </div>

        {{-- CHART --}}
        <div class="row mt-5">
            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-center">Status Pemeriksaan Pasien</h6>
                    <canvas id="chartPie"></canvas>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card p-3 shadow-sm">
                    <h6 class="text-center">Jumlah Pasien per Poli</h6>
                    <canvas id="chartBar"></canvas>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
let dataPie = [];
let labelsBar = [];
let dataBar = [];

$.ajax({
    url: "{{ route('resepsionist.dashboard.chart') }}",
    method: "GET",
    success: function(response) {
        dataPie   = response.pie;
        labelsBar = Object.keys(response.bar);
        dataBar   = Object.values(response.bar);

        showChartPie();
        showChartBar();
    },
    error: function() {
        alert('Gagal mengambil data chart');
    }
});

function showChartPie() {
    new Chart(document.getElementById('chartPie'), {
        type: 'pie',
        data: {
            labels: ['Sudah Diperiksa', 'Belum Diperiksa'],
            datasets: [{
                data: dataPie,
                backgroundColor: ['#4CAF50', '#F44336']
            }]
        }
    });
}

function showChartBar() {
    new Chart(document.getElementById('chartBar'), {
        type: 'bar',
        data: {
            labels: labelsBar,
            datasets: [{
                label: 'Jumlah Pasien',
                data: dataBar,
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}
</script>
@endpush
