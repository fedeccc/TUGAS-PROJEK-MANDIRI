@extends('layouts.app')

@section('title', 'Admin Dashboard - TokoLaptop')

@section('styles')
<style>
    .card {
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .table thead th {
        border-bottom: 2px solid #dee2e6;
    }
    .btn {
        border-radius: 4px;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h3 mb-0">Laporan Admin</h1>
            <div>
                <a href="{{ route('admin.export-sales') }}" class="btn btn-success me-2">
                     Export Penjualan (XLSX)
                </a>
                <a href="{{ route('admin.users') }}" class="btn btn-primary me-2">
                     Laporan Pengguna
                </a>
                <a href="{{ route('admin.transactions') }}" class="btn btn-info">
                     Detail Transaksi
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm" style="background : blue;">
                    <div class="card-body text-center">
                        <h5 class="card-title"> Total Penjualan</h5>
                        <h3 class="mb-0">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm" style="background: blue;">
                    <div class="card-body text-center">
                        <h5 class="card-title"> Total Transaksi</h5>
                        <h3 class="mb-0">{{ $totalTransactions }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm" style="background: blue;">
                    <div class="card-body text-center">
                        <h5 class="card-title"> Total User</h5>
                        <h3 class="mb-0">{{ $totalUsers }}</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card border-0 shadow-sm" style="background: blue;">
                    <div class="card-body text-center">
                        <h5 class="card-title">Total Produk</h5>
                        <h3 class="mb-0">{{ $totalProducts }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Top Products -->
        <div class="row mb-4">
            <div class="col-md-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-black">
                        <h5 class="mb-0">Grafik Penjualan Bulanan</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="300"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"> Produk Terlaris</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            @foreach($topProducts as $index => $product)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <span class="badge bg-warning text-dark me-2">#{{ $index + 1 }}</span>
                                    <strong>{{ Str::limit($product->name, 20) }}</strong>
                                </div>
                                <span class="badge bg-primary">{{ $product->transactions_count }} terjual</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Market Analysis Charts -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-black">
                        <h5 class="mb-0"> Penjualan Harian (30 Hari Terakhir)</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="marketSalesChart" height="250"></canvas>
                    </div>
                </div>
            </div>  

    
        <!-- Recent Transactions -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"> Transaksi Terbaru</h5>
                        <a href="{{ route('admin.transactions') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Pembeli</th>
                                        <th>Produk</th>
                                        <th>Jumlah</th>
                                        <th>Total</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentTransactions as $transaction)
                                    <tr>
                                        <td><code>#{{ $transaction->id }}</code></td>
                                        <td>{{ $transaction->user ? $transaction->user->name : 'User Deleted' }}</td>
                                        <td>{{ $transaction->product ? Str::limit($transaction->product->name, 30) : 'Product Deleted' }}</td>
                                        <td><span class="badge bg-secondary">{{ $transaction->quantity }}</span></td>
                                        <td><strong class="text-success">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</strong></td>
                                        <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i>Belum ada transaksi</i>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Monthly Sales Chart
    const ctx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($monthlyLabels),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($monthlySales->pluck('total')),
                borderColor: '#ff6600',
                backgroundColor: 'rgba(255, 102, 0, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#ff6600',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    labels: {
                        usePointStyle: true
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Market Sales Chart (Daily for last 30 days)
    const marketCtx = document.getElementById('marketSalesChart').getContext('2d');
    const marketSalesChart = new Chart(marketCtx, {
        type: 'bar',
        data: {
            labels: @json($marketSales->pluck('date')->map(function($date) {
                return date('d/m', strtotime($date));
            })),
            datasets: [{
                label: 'Penjualan Harian (Rp)',
                data: @json($marketSales->pluck('total')),
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });

    // Purchase Pattern Chart (Hourly)
    const patternCtx = document.getElementById('purchasePatternChart').getContext('2d');
    const purchasePatternChart = new Chart(patternCtx, {
        type: 'line',
        data: {
            labels: @json($purchasePatterns->pluck('hour')->map(function($hour) {
                return $hour . ':00';
            })),
            datasets: [{
                label: 'Jumlah Transaksi',
                data: @json($purchasePatterns->pluck('count')),
                borderColor: '#28a745',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Category Sales Chart
    const categoryCtx = document.getElementById('categorySalesChart').getContext('2d');
    const categorySalesChart = new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: @json($salesByCategory->pluck('category')),
            datasets: [{
                data: @json($salesByCategory->pluck('total_sales')),
                backgroundColor: [
                    '#FF6384',
                    '#36A2EB',
                    '#FFCE56',
                    '#4BC0C0',
                    '#9966FF',
                    '#FF9F40'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });

    // Weekly Sales Chart
    const weeklyCtx = document.getElementById('weeklySalesChart').getContext('2d');
    const weeklySalesChart = new Chart(weeklyCtx, {
        type: 'bar',
        data: {
            labels: @json($weeklyLabels),
            datasets: [{
                label: 'Penjualan Mingguan (Rp)',
                data: @json($weeklySales->pluck('total')),
                backgroundColor: 'rgba(255, 193, 7, 0.6)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>
@endsection
