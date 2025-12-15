@extends('admin.main')

@section('title', 'Halaman Utama')

@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
        </div>

        <!-- Content Row -->
        <div class="row">

            <!-- Data Booking -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-primary shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                    Data Booking</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahBooking }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-calendar fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Pasien -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                    Data Pasien</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahPasien }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-users fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Bidan -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Data Bidan</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahBidan }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-user-nurse fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Booking Selesai -->
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                    Booking Selesai</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $jumlahBookingSelesai }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>


        <style>
            /* nonaktifkan transform/hover yang membuat card berubah ukuran */
            .no-hover-transform.card {
                transition: none !important;
            }

            .no-hover-transform.card:hover {
                transform: none !important;
                box-shadow: 0 0 0 rgba(0, 0, 0, 0) !important;
            }
        </style>
        <!-- Content Row -->
        <div class="row">

            <!-- AREA CHART -->
            <div class="col-xl-8 col-lg-7">
                <div class="card shadow mb-4 no-hover-transform">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Grafik Booking per Bulan</h6>
                    </div>
                    <div class="card-body">
                        <!-- beri fixed height supaya chart tidak berubah saat resize/hover -->
                    <div class="chart-area" style="height:320px;">
    <canvas id="myAreaChart"></canvas>
</div>
                    </div>
                </div>
            </div>

            <!-- PIE CHART -->
            <div class="col-xl-4 col-lg-5">
                <div class="card shadow mb-4 no-hover-transform">
                    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Grafik Status Booking</h6>
                    </div>
                    <div class="card-body">
                        <div class="chart-pie pt-4 pb-2" style="height: 320px;">
                            <canvas id="myPieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    const monthLabels = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Agu","Sep","Okt","Nov","Des"];
    const dataBulanan = @json($dataBulanan);

    // Paling aman – tidak membuat error Blade
    const pieDataObj = @json($pieData);

    const finalPie = {
        menunggu: pieDataObj.menunggu ?? 0,
        disetujui: pieDataObj.disetujui ?? 0,
        selesai: pieDataObj.selesai ?? 0,
        batal: pieDataObj.batal ?? 0,
        ditolak: pieDataObj.ditolak ?? 0
    };

    if (window.myAreaChart instanceof Chart) window.myAreaChart.destroy();
    if (window.myPieChart instanceof Chart) window.myPieChart.destroy();

    const ctxArea = document.getElementById('myAreaChart').getContext('2d');
    window.myAreaChart = new Chart(ctxArea, {
        type: 'line',
        data: {
            labels: monthLabels,
            datasets: [{
                label: "Total Booking",
                data: dataBulanan,
                borderColor: "#4e73df",
                backgroundColor: "rgba(78,115,223,0.12)",
                borderWidth: 2,
                tension: 0.35,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false
        }
    });

    const ctxPie = document.getElementById('myPieChart').getContext('2d');
    window.myPieChart = new Chart(ctxPie, {
        type: 'pie',
        data: {
            labels: ["Menunggu","Disetujui","Selesai","Batal","Ditolak"],
            datasets: [{
                data: [
                    finalPie.menunggu,
                    finalPie.disetujui,
                    finalPie.selesai,
                    finalPie.batal,
                    finalPie.ditolak
                ],
                backgroundColor: [
                    "#f6c23e","#1cc88a","#36b9cc","#e74a3b","#858796"
                ]
            }]
        },
        options: {
            maintainAspectRatio: false
        }
    });

});
</script>


    </div>

@endsection
