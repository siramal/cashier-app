@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard</h2>
    
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Total Penjualan Hari Ini</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">Rp {{ number_format($totalSalesToday, 0, ',', '.') }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ now()->format('H:i') }}</p>
                </div>
                <div class="p-2 bg-blue-100 rounded-full">
                    <i class="fas fa-dollar-sign text-blue-600 text-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Jumlah Transaksi</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">{{ $totalTransactions }}</p>
                    <p class="text-xs text-gray-500 mt-1">Hari ini</p>
                </div>
                <div class="p-2 bg-green-100 rounded-full">
                    <i class="fas fa-receipt text-green-600 text-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Produk Terjual</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">{{ $productsSold }}</p>
                    <p class="text-xs text-gray-500 mt-1">Unit</p>
                </div>
                <div class="p-2 bg-purple-100 rounded-full">
                    <i class="fas fa-boxes text-purple-600 text-lg"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow p-4 hover:shadow-lg transition-all">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-xs">Rata-rata Transaksi</p>
                    <p class="text-xl font-bold text-gray-800 mt-1">
                        Rp {{ number_format($totalTransactions > 0 ? $totalSalesToday / $totalTransactions : 0, 0, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">Per transaksi</p>
                </div>
                <div class="p-2 bg-orange-100 rounded-full">
                    <i class="fas fa-chart-line text-orange-600 text-lg"></i>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Charts Section - 2 columns with fixed height -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Line Chart -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-4 py-3 border-b border-gray-200">
                <div class="flex justify-between items-center">
                    <h3 class="text-md font-semibold text-gray-800">Grafik Penjualan 7 Hari Terakhir</h3>
                    <div class="flex space-x-1">
                        <button onclick="changeChartPeriod('7days')" class="px-2 py-1 text-xs bg-blue-100 text-blue-600 rounded hover:bg-blue-200 transition">
                            7 Hari
                        </button>
                        <button onclick="changeChartPeriod('30days')" class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded hover:bg-gray-200 transition">
                            30 Hari
                        </button>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <canvas id="salesChart" style="height: 280px; width: 100%;"></canvas>
            </div>
        </div>
        
        <!-- Top Products -->
        @if(isset($topProductsData) && count($topProductsData['labels']) > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-md font-semibold text-gray-800">Produk Terlaris</h3>
                </div>
                <div class="p-4">
                    <canvas id="topProductsChart" style="height: 280px; width: 100%;"></canvas>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-md font-semibold text-gray-800">Produk Terlaris</h3>
                </div>
                <div class="p-4 h-80 flex items-center justify-center">
                    <div class="text-center text-gray-500">
                        <i class="fas fa-chart-bar text-3xl mb-2"></i>
                        <p class="text-sm">Belum ada data penjualan</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Additional Stats - 2 columns with equal height -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Transactions -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 bg-gray-50">
                <h3 class="text-md font-semibold text-gray-800">Transaksi Terbaru</h3>
            </div>
            <div class="overflow-x-auto" style="max-height: 320px;">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50 sticky top-0">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Invoice</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Kasir</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($recentTransactions as $transaction)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $transaction->invoice_number }}</td>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">{{ $transaction->user->name }}</td>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-900">Rp {{ number_format($transaction->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-2 whitespace-nowrap text-sm text-gray-500">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">
                                <i class="fas fa-receipt text-2xl mb-2"></i>
                                <p class="text-sm">Belum ada transaksi</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-2 border-t border-gray-200 bg-gray-50">
                <a href="{{ route('transactions.index') }}" class="text-xs text-blue-600 hover:text-blue-800">Lihat semua transaksi →</a>
            </div>
        </div>
        
        <!-- Category Sales -->
        @if(isset($categorySalesData) && count($categorySalesData['labels']) > 0)
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-md font-semibold text-gray-800">Penjualan per Kategori</h3>
                </div>
                <div class="p-4">
                    <canvas id="categoryChart" style="height: 280px; width: 100%;"></canvas>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-md font-semibold text-gray-800">Penjualan per Kategori</h3>
                </div>
                <div class="p-4 h-80 flex items-center justify-center">
                    <div class="text-center text-gray-500">
                        <i class="fas fa-chart-pie text-3xl mb-2"></i>
                        <p class="text-sm">Belum ada data penjualan</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let salesChart, topProductsChart, categoryChart;
    
    document.addEventListener('DOMContentLoaded', function() {
        @if(isset($chartData) && count($chartData) > 0)
            initSalesChart({!! json_encode($chartData->pluck('date')) !!}, {!! json_encode($chartData->pluck('total')) !!});
        @else
            initSalesChart([], []);
        @endif
        
        @if(isset($topProductsData) && count($topProductsData['labels']) > 0)
            initTopProductsChart({!! json_encode($topProductsData) !!});
        @else
            initTopProductsChart({labels: [], values: []});
        @endif
        
        @if(isset($categorySalesData) && count($categorySalesData['labels']) > 0)
            initCategoryChart({!! json_encode($categorySalesData) !!});
        @else
            initCategoryChart({labels: [], values: []});
        @endif
    });
    
    function initSalesChart(labels, data) {
        const canvas = document.getElementById('salesChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (salesChart) salesChart.destroy();
        
        if (labels.length === 0) {
            labels = ['Tidak ada data'];
            data = [0];
        }
        
        salesChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Penjualan',
                    data: data,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(ctx.raw);
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: v => 'Rp ' + new Intl.NumberFormat('id-ID').format(v), font: { size: 10 } },
                        grid: { color: '#e5e7eb' }
                    },
                    x: { ticks: { font: { size: 10 } }, grid: { display: false } }
                }
            }
        });
    }
    
    function initTopProductsChart(data) {
        const canvas = document.getElementById('topProductsChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (topProductsChart) topProductsChart.destroy();
        
        let labels = data.labels || [];
        let values = data.values || [];
        
        if (labels.length === 0) {
            labels = ['Tidak ada data'];
            values = [0];
        }
        
        topProductsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: values,
                    backgroundColor: '#22c55e',
                    borderRadius: 6,
                    barPercentage: 0.7
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { font: { size: 11 } } },
                    tooltip: { callbacks: { label: ctx => ctx.raw + ' unit' } }
                },
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 10 } }, grid: { color: '#e5e7eb' } },
                    x: { ticks: { font: { size: 10 } }, grid: { display: false } }
                }
            }
        });
    }
    
    function initCategoryChart(data) {
        const canvas = document.getElementById('categoryChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (categoryChart) categoryChart.destroy();
        
        let labels = data.labels || [];
        let values = data.values || [];
        
        if (labels.length === 0) {
            labels = ['Tidak ada data'];
            values = [1];
        }
        
        categoryChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: ['#3b82f6', '#22c55e', '#f97316', '#a855f7', '#ec489a', '#06b6d4'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { font: { size: 10 }, boxWidth: 10 } },
                    tooltip: {
                        callbacks: {
                            label: function(ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const percent = ((ctx.raw / total) * 100).toFixed(1);
                                if (ctx.label === 'Tidak ada data') return 'Belum ada data';
                                return `${ctx.label}: Rp ${new Intl.NumberFormat('id-ID').format(ctx.raw)} (${percent}%)`;
                            }
                        }
                    }
                }
            }
        });
    }
    
    function changeChartPeriod(period) {
        const canvas = document.getElementById('salesChart');
        canvas.style.opacity = '0.5';
        
        fetch(`/api/sales-data?period=${period}`)
            .then(res => res.json())
            .then(data => {
                initSalesChart(data.labels, data.values);
                canvas.style.opacity = '1';
            })
            .catch(err => {
                console.error(err);
                canvas.style.opacity = '1';
                alert('Gagal memuat data');
            });
    }
</script>
@endsection