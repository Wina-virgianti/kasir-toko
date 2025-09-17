@extends('layouts.main', ['title' => 'Home'])

@section('title-content')
<i class="fas fa-tachometer-alt mr-2"></i> Dashboard
@endsection

@push('styles')
<style>
    .dashboard-card {
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
        border: none;
        overflow: hidden;
        position: relative;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.15);
    }
    
    .dashboard-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }
    
    .card-body-custom {
        padding: 2rem 1.5rem;
        position: relative;
    }
    
    .card-icon {
        position: absolute;
        top: -10px;
        right: 20px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        width: 70px;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: rgba(255,255,255,0.8);
    }
    
    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        margin: 0;
        color: #2d3748;
    }
    
    .stat-label {
        font-size: 1rem;
        color: #718096;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 600;
    }
    
    .stat-description {
        font-size: 0.875rem;
        color: #a0aec0;
        margin-top: 0.5rem;
    }
    
    .chart-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        padding: 2rem;
        margin-top: 2rem;
    }
    
    .chart-header {
        border-bottom: 2px solid #f7fafc;
        padding-bottom: 1rem;
        margin-bottom: 2rem;
    }
    
    .chart-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: #2d3748;
        margin: 0;
    }
    
    .chart-subtitle {
        font-size: 0.875rem;
        color: #718096;
        margin: 0;
    }
    
    /* Gradient Backgrounds */
    .bg-gradient-danger {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .bg-gradient-warning {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
    }
    
    .bg-gradient-success {
        background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
        color: white;
    }
    
    .bg-gradient-info {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }
    
    .bg-gradient-secondary {
        background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
        color: #2d3748;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .stat-number {
            font-size: 2rem;
        }
        
        .card-icon {
            width: 60px;
            height: 60px;
            font-size: 2rem;
        }
        
        .card-body-custom {
            padding: 1.5rem 1rem;
        }
    }
    
    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out;
    }
    
    .row > div {
        animation-delay: calc(var(--animation-order) * 0.1s);
    }
    
    /* Welcome Section */
    .welcome-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
    
    .welcome-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }
    
    .welcome-subtitle {
        font-size: 1.1rem;
        opacity: 0.9;
        margin: 0;
    }
    
    .time-info {
        font-size: 0.9rem;
        opacity: 0.8;
        margin-top: 1rem;
    }
</style>
@endpush

@section('content')
<!-- Welcome Section -->
<div class="welcome-section animate-fadeInUp">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h1 class="welcome-title">Selamat Datang, {{ Auth::user()->nama }}!</h1>
            <p class="welcome-subtitle">Kelola bisnis Anda dengan mudah melalui dashboard ini</p>
            <div class="time-info">
                <i class="fas fa-calendar-alt mr-2"></i>
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }} - 
                <span id="current-time"></span>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <i class="fas fa-chart-line" style="font-size: 4rem; opacity: 0.3;"></i>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row">
    @can('admin')
    <div class="col-lg-3 col-md-6 mb-4 animate-fadeInUp" style="--animation-order: 1;">
        <div class="card dashboard-card bg-gradient-danger">
            <div class="card-body card-body-custom">
                <div class="card-icon">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h2 class="stat-number text-white">{{ $user->jumlah }}</h2>
                <p class="stat-label text-white">Total User</p>
                <p class="stat-description">Pengguna sistem aktif</p>
                <a href="{{ route('user.index') }}" class="btn btn-light btn-sm mt-2">
                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4 animate-fadeInUp" style="--animation-order: 2;">
        <div class="card dashboard-card bg-gradient-warning">
            <div class="card-body card-body-custom">
                <div class="card-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h2 class="stat-number text-white">{{ $kategori->jumlah }}</h2>
                <p class="stat-label text-white">Kategori Produk</p>
                <p class="stat-description">Kategori yang tersedia</p>
                <a href="{{ route('kategori.index') }}" class="btn btn-light btn-sm mt-2">
                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
    @endcan
    
    <div class="col-lg-3 col-md-6 mb-4 animate-fadeInUp" style="--animation-order: 3;">
        <div class="card dashboard-card bg-gradient-primary">
            <div class="card-body card-body-custom">
                <div class="card-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h2 class="stat-number text-white">{{ $pelanggan->jumlah }}</h2>
                <p class="stat-label text-white">Total Pelanggan</p>
                <p class="stat-description">Pelanggan terdaftar</p>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-light btn-sm mt-2">
                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6 mb-4 animate-fadeInUp" style="--animation-order: 4;">
        <div class="card dashboard-card bg-gradient-success">
            <div class="card-body card-body-custom">
                <div class="card-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h2 class="stat-number text-white">{{ $produk->jumlah }}</h2>
                <p class="stat-label text-white">Total Produk</p>
                <p class="stat-description">Produk tersedia</p>
                <a href="{{ route('produk.index') }}" class="btn btn-light btn-sm mt-2">
                    <i class="fas fa-eye mr-1"></i> Lihat Detail
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Chart Section -->
<div class="chart-container animate-fadeInUp" style="--animation-order: 5;">
    <div class="chart-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3 class="chart-title">
                    <i class="fas fa-chart-line mr-2" style="color: #667eea;"></i>
                    Grafik Penjualan
                </h3>
                <p class="chart-subtitle">Trend penjualan bulan ini</p>
            </div>
            <div class="col-md-6 text-md-right">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary btn-sm active">
                        <i class="fas fa-chart-line mr-1"></i> Line
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="toggleChartType('bar')">
                        <i class="fas fa-chart-bar mr-1"></i> Bar
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm" onclick="toggleChartType('area')">
                        <i class="fas fa-chart-area mr-1"></i> Area
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div style="position: relative; height: 400px;">
        <canvas id="myChart"></canvas>
    </div>
    
    <!-- Chart Stats -->
    @php
    $data = json_decode($cart['data'], true);
    $total = array_sum($data);
    $jumlah = count($data);
    $rata = $jumlah > 0 ? $total / $jumlah : 0;
    @endphp

<div class="row mt-3">
    <div class="col-md-4 text-center">
        <h5 class="stat-number" style="color: #667eea;">
            {{ number_format($total, 0, ',', '.') }}
        </h5>
        <p class="stat-description">Total Penjualan</p>
    </div>
    <div class="col-md-4 text-center">
        <h5 class="stat-number" style="color: #764ba2;">
            {{ $jumlah }}
        </h5>
        <p class="stat-description">Periode</p>
    </div>
    <div class="col-md-4 text-center">
        <h5 class="stat-number" style="color: #43e97b;">
            {{ number_format($rata, 0, ',', '.') }}
        </h5>
        <p class="stat-description">Rata-rata</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Real-time clock
    function updateTime() {
        const now = new Date();
        const time = now.toLocaleTimeString('id-ID');
        document.getElementById('current-time').textContent = time;
    }
    updateTime();
    setInterval(updateTime, 1000);
    
    // Chart configuration
    var ctx = document.getElementById('myChart').getContext('2d');
    var chartType = 'line';
    
    var chartConfig = {
        type: chartType,
        data: {
            labels: {!! $cart['labels'] !!},
            datasets: [{
                label: "{{ $cart['label'] }}",
                data: {!! $cart['data'] !!},
                borderColor: '#667eea',
                backgroundColor: chartType === 'line' ? 'rgba(102, 126, 234, 0.1)' : '#667eea',
                borderWidth: 3,
                fill: chartType === 'line',
                tension: 0.4,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: '#764ba2',
                pointHoverBorderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                        font: {
                            size: 12,
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: '#ffffff',
                    bodyColor: '#ffffff',
                    borderColor: '#667eea',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return '{{ $cart["label"] }}: ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#718096',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    },
                    ticks: {
                        color: '#718096',
                        font: {
                            family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                        },
                        callback: function(value) {
                            return new Intl.NumberFormat('id-ID').format(value);
                        }
                    }
                }
            },
            animation: {
                duration: 2000,
                easing: 'easeOutQuart'
            },
            hover: {
                animationDuration: 300
            }
        }
    };
    
    var myChart = new Chart(ctx, chartConfig);
    
    // Toggle chart type function
    function toggleChartType(type) {
        // Update active button
        document.querySelectorAll('.btn-group .btn').forEach(btn => btn.classList.remove('active'));
        event.target.closest('.btn').classList.add('active');
        
        // Update chart
        myChart.config.type = type;
        if (type === 'area') {
            myChart.config.type = 'line';
            myChart.config.data.datasets[0].fill = true;
            myChart.config.data.datasets[0].backgroundColor = 'rgba(102, 126, 234, 0.3)';
        } else if (type === 'bar') {
            myChart.config.data.datasets[0].backgroundColor = '#667eea';
            myChart.config.data.datasets[0].fill = false;
        } else {
            myChart.config.data.datasets[0].backgroundColor = 'rgba(102, 126, 234, 0.1)';
            myChart.config.data.datasets[0].fill = true;
        }
        
        myChart.update();
    }
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
@endpush