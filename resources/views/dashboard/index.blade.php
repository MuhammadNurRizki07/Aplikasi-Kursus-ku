@extends('layouts.app')

@section('title', 'Home')

@section('content')

   <div class="row g-4 mb-5">
    <!-- Stat Cards Row 1: Total Peserta & Total Jurusan -->
    <div class="col-md-6">
        <div class="card h-100 border-0 border-start border-primary border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase fw-bold mb-0">Total Peserta</h6>
                    <span class="badge bg-primary-subtle text-primary rounded-circle p-2">
                        <i class="fas fa-users fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-0">{{ $totalPeserta }}</h2>
                <p class="text-muted small mt-2 mb-0">Peserta Terdaftar</p>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card h-100 border-0 border-start border-info border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase fw-bold mb-0">Total Jurusan</h6>
                    <span class="badge bg-info-subtle text-info rounded-circle p-2">
                        <i class="fas fa-book fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-0">{{ $totalJurusan }}</h2>
                <p class="text-muted small mt-2 mb-0">Data Jurusan Kursus</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
    <!-- Stat Cards Row 2: Pendaftaran Status -->
    <div class="col-md-4">
        <div class="card h-100 border-0 border-start border-success border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase fw-bold mb-0">Pendaftaran Aktif</h6>
                    <span class="badge bg-success-subtle text-success rounded-circle p-2">
                        <i class="fas fa-check-double fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-0">{{ $aktifPendaftaran }}</h2>
                <p class="text-muted small mt-2 mb-0">Pendaftaran Berstatus Aktif</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 border-start border-warning border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase fw-bold mb-0">Pendaftaran Selesai</h6>
                    <span class="badge bg-warning-subtle text-warning rounded-circle p-2">
                        <i class="fas fa-check-circle fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-0">{{ $selesaiPendaftaran }}</h2>
                <p class="text-muted small mt-2 mb-0">Pendaftaran Berstatus Selesai</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100 border-0 border-start border-danger border-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="text-muted text-uppercase fw-bold mb-0">Pendaftaran Batal</h6>
                    <span class="badge bg-danger-subtle text-danger rounded-circle p-2">
                        <i class="fas fa-times-circle fs-5"></i>
                    </span>
                </div>
                <h2 class="fw-bold mb-0">{{ $batalPendaftaran }}</h2>
                <p class="text-muted small mt-2 mb-0">Pendaftaran Berstatus Batal</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-5">
  
<div class="row">
    <!-- Chart / Stats -->
    <div class="col-lg-8">
        <div class="card mb-4 border-0">
            <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="fas fa-chart-line text-secondary me-2"></i>Statistik Mingguan</h5>
            </div>
            <div class="card-body">
                <canvas id="weeklyChart" style="height: 300px; width: 100%;"></canvas>
            </div>
        </div>
    </div>

    <!-- Recent Peserta -->
    <div class="col-lg-4">
        <div class="card border-0">
            <div class="card-header bg-white border-0 py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <h5 class="mb-0 fw-bold"><i class="fas fa-user-plus text-secondary me-2"></i>Peserta Terbaru</h5>
                <form action="{{ route('peserta.index') }}" method="GET" class="d-flex">
                    <input type="text" name="search" class="form-control form-control-sm rounded-pill" placeholder="Cari peserta...">
                    <button type="submit" class="btn btn-sm btn-link text-secondary"><i class="fas fa-search"></i></button>
                </form>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    @forelse($pesertaTerbaru as $peserta)
                        <div class="list-group-item border-0 border-bottom d-flex align-items-center py-3">
                            <div class="avatar bg-light text-secondary rounded-circle text-center d-flex align-items-center justify-content-center me-3" style="width: 45px; height: 45px;">
                                <i class="fas fa-user"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-0 fw-bold">{{ $peserta->nama }}</h6>
                                <span class="text-muted small">{{ $peserta->jurusan->nama_jurusan }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-info-circle mb-2 d-block fs-3"></i>
                            Belum ada peserta baru
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',


        data: {
            labels: @json($labels),
            datasets: [{
                label: 'Pendaftaran Baru',
                data: @json($chartData),
                borderColor: '#3498db',
                tension: 0.4,
                fill: true,
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 3,
                pointRadius: (ctx) => ctx.dataIndex === {{ $todayIndex }} ? 6 : 3,
                pointBackgroundColor: (ctx) => ctx.dataIndex === {{ $todayIndex }} ? '#e74c3c' : '#3498db',
                pointBorderColor: (ctx) => ctx.dataIndex === {{ $todayIndex }} ? '#fff' : '#3498db'
            }]
        },


        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true, grid: { display: false } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
