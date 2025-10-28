@extends('dashboard.layouts.main')
@push('title', 'Dashboard')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <!-- Welcome Section -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white md:text-3xl">
                Selamat Datang, {{ auth()->user()->name }}!
            </h1>
            <p class="text-gray-500 dark:text-gray-400 mt-1">
                Berikut ringkasan bisnis Anda hari ini
            </p>
        </div>

        <!-- Stats Cards Hari Ini -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7 mb-6">
            <!-- Total Transaksi Hari Ini -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Transaksi Hari Ini</h4>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ $todayStats['total_transactions'] }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total transaksi</p>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg class="fill-blue-600 dark:fill-blue-400" width="28" height="28" viewBox="0 0 24 24">
                            <path
                                d="M20 4H4C2.89 4 2.01 4.89 2.01 6L2 18C2 19.11 2.89 20 4 20H20C21.11 20 22 19.11 22 18V6C22 4.89 21.11 4 20 4ZM20 18H4V12H20V18ZM20 8H4V6H20V8Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Pendapatan Hari Ini -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pendapatan Hari Ini</h4>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ formatRupiah($todayStats['total_revenue'], false) }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total penjualan</p>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-green-100 dark:bg-green-900">
                        <svg class="fill-green-600 dark:fill-green-400" width="28" height="28" viewBox="0 0 24 24">
                            <path
                                d="M11.8 10.9C9.53 10.31 8.8 9.7 8.8 8.75C8.8 7.66 9.81 6.9 11.5 6.9C13.28 6.9 13.94 7.75 14 9H16.21C16.14 7.28 15.09 5.7 13 5.19V3H10V5.16C8.06 5.58 6.5 6.84 6.5 8.77C6.5 11.08 8.41 12.23 11.2 12.9C13.7 13.5 14.2 14.38 14.2 15.31C14.2 16 13.71 17.1 11.5 17.1C9.44 17.1 8.63 16.18 8.52 15H6.32C6.44 17.19 8.08 18.42 10 18.83V21H13V18.85C14.95 18.48 16.5 17.35 16.5 15.3C16.5 12.46 14.07 11.49 11.8 10.9Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Rata-rata Transaksi -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Item Terjual Hari Ini</h4>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ number_format($todayStats['total_items_sold']) }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Total item</p>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900">
                        <svg class="fill-yellow-600 dark:fill-yellow-400" width="28" height="28" viewBox="0 0 24 24">
                            <path
                                d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19Z" />
                            <path d="M7 12H9V17H7V12ZM11 7H13V17H11V7ZM15 10H17V17H15V10Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Produk -->
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Produk Aktif</h4>
                        <h3 class="text-3xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ $totalProducts }}</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $totalCategories }} Kategori</p>
                    </div>
                    <div class="flex h-14 w-14 items-center justify-center rounded-full bg-purple-100 dark:bg-purple-900">
                        <svg class="fill-purple-600 dark:fill-purple-400" width="28" height="28" viewBox="0 0 24 24">
                            <path
                                d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19Z" />
                            <path d="M7 12H9V17H7V12ZM11 7H13V17H11V7ZM15 14H17V17H15V14Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 md:gap-6 mb-6">
            <!-- Chart Pendapatan 7 Hari -->
            <div class="col-span-12 xl:col-span-8">
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pendapatan 7 Hari Terakhir</h3>
                    </div>
                    <div class="p-5 sm:p-6">
                        <canvas id="revenueChart" height="120"></canvas>
                    </div>
                </div>
            </div>

            <!-- Metode Pembayaran Hari Ini -->
            <div class="col-span-12 xl:col-span-4">
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Metode Pembayaran Hari Ini</h3>
                    </div>
                    <div class="p-5 sm:p-6">
                        <div class="space-y-4">
                            @forelse($paymentMethods as $payment)
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex h-10 w-10 items-center justify-center rounded-full 
                                            {{ $payment->payment_method === 'tunai' ? 'bg-green-100 dark:bg-green-900' : '' }}
                                            {{ $payment->payment_method === 'debit' ? 'bg-blue-100 dark:bg-blue-900' : '' }}
                                            {{ $payment->payment_method === 'kredit' ? 'bg-purple-100 dark:bg-purple-900' : '' }}
                                            {{ $payment->payment_method === 'qris' ? 'bg-yellow-100 dark:bg-yellow-900' : '' }}
                                            {{ $payment->payment_method === 'transfer' ? 'bg-indigo-100 dark:bg-indigo-900' : '' }}">
                                            <svg class="
                                                {{ $payment->payment_method === 'tunai' ? 'fill-green-600 dark:fill-green-400' : '' }}
                                                {{ $payment->payment_method === 'debit' ? 'fill-blue-600 dark:fill-blue-400' : '' }}
                                                {{ $payment->payment_method === 'kredit' ? 'fill-purple-600 dark:fill-purple-400' : '' }}
                                                {{ $payment->payment_method === 'qris' ? 'fill-yellow-600 dark:fill-yellow-400' : '' }}
                                                {{ $payment->payment_method === 'transfer' ? 'fill-indigo-600 dark:fill-indigo-400' : '' }}"
                                                width="20" height="20" viewBox="0 0 24 24">
                                                <path
                                                    d="M20 4H4C2.89 4 2.01 4.89 2.01 6L2 18C2 19.11 2.89 20 4 20H20C21.11 20 22 19.11 22 18V6C22 4.89 21.11 4 20 4ZM20 18H4V12H20V18ZM20 8H4V6H20V8Z" />
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">
                                                {{ ucfirst($payment->payment_method) }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $payment->count }}
                                                transaksi</p>
                                        </div>
                                    </div>
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        {{ formatRupiah($payment->total, false) }}
                                    </p>
                                </div>
                            @empty
                                <p class="text-center text-gray-500 dark:text-gray-400 py-4">Belum ada transaksi hari ini
                                </p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 md:gap-6">
            <!-- Produk Terlaris -->
            <div class="col-span-12 xl:col-span-7">
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Produk Terlaris (30 Hari)</h3>
                    </div>
                    <div class="p-5 sm:p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Produk</th>
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Terjual</th>
                                        <th
                                            class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Total Pendapatan</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($topProducts as $product)
                                        <tr>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900 dark:text-white">
                                                {{ $product->name }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white text-center">
                                                <span
                                                    class="px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                                    {{ $product->total_sold }} item
                                                </span>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white text-right">
                                                {{ formatRupiah($product->total_revenue) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3"
                                                class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                                Belum ada data penjualan
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stok Produk Rendah -->
            <div class="col-span-12 xl:col-span-5">
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Stok Produk Rendah</h3>
                    </div>
                    <div class="p-5 sm:p-6">
                        <div class="space-y-3">
                            @forelse($lowStockProducts as $product)
                                <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 dark:bg-gray-800">
                                    <div class="flex-1">
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $product->name }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                            {{ $product->category->name ?? '-' }}
                                        </p>
                                    </div>
                                    <span
                                        class="px-3 py-1 text-sm font-semibold rounded-full 
                                        {{ $product->stock <= 5 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200' }}">
                                        {{ $product->stock }} item
                                    </span>
                                </div>
                            @empty
                                <p class="text-center text-gray-500 dark:text-gray-400 py-4">Semua produk stok aman</p>
                            @endforelse
                        </div>
                        @if ($lowStockProducts->count() > 0)
                            <a href="{{ route('products.index') }}"
                                class="mt-4 block text-center text-sm text-brand-600 hover:text-brand-700 font-medium">
                                Lihat Semua Produk →
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Transaksi Terbaru -->
            <div class="col-span-12">
                <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                    <div
                        class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Transaksi Terbaru</h3>
                        <a href="{{ route('transactions.index') }}"
                            class="text-sm text-brand-600 hover:text-brand-700 font-medium">
                            Lihat Semua →
                        </a>
                    </div>
                    <div class="p-5 sm:p-6">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-800">
                                    <tr>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Invoice</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Tanggal</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Kasir</th>
                                        <th
                                            class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Item</th>
                                        <th
                                            class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Pembayaran</th>
                                        <th
                                            class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                            Total</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                                    @forelse($recentTransactions as $transaction)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
                                            <td class="px-4 py-3 text-sm font-semibold text-brand-600 dark:text-brand-400">
                                                <a href="{{ route('transactions.show', $transaction->id) }}"
                                                    class="hover:underline">
                                                    {{ $transaction->transaction_code }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white whitespace-nowrap">
                                                {{ $transaction->created_at->format('d M Y H:i') }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                                                {{ $transaction->user->name ?? '-' }}
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-900 dark:text-white text-center">
                                                {{ $transaction->transactionItems->count() }} item
                                            </td>
                                            <td class="px-4 py-3 text-sm">
                                                @php
                                                    $badges = [
                                                        'tunai' =>
                                                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                                        'debit' =>
                                                            'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
                                                        'kredit' =>
                                                            'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200',
                                                        'qris' =>
                                                            'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                                        'transfer' =>
                                                            'bg-indigo-100 text-indigo-800 dark:bg-indigo-900 dark:text-indigo-200',
                                                    ];
                                                @endphp
                                                <span
                                                    class="px-2 py-1 text-xs font-medium rounded-full {{ $badges[$transaction->payment_method] ?? '' }}">
                                                    {{ ucfirst($transaction->payment_method) }}
                                                </span>
                                            </td>
                                            <td
                                                class="px-4 py-3 text-sm font-semibold text-gray-900 dark:text-white text-right">
                                                {{ formatRupiah($transaction->total) }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6"
                                                class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                                Belum ada transaksi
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
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Revenue Chart
        const ctx = document.getElementById('revenueChart');
        if (ctx) {
            const last7DaysData = @json($last7Days);

            // Prepare data
            const labels = [];
            const revenueData = [];
            const transactionData = [];

            // Fill last 7 days
            for (let i = 6; i >= 0; i--) {
                const date = new Date();
                date.setDate(date.getDate() - i);
                const dateStr = date.toISOString().split('T')[0];
                labels.push(date.toLocaleDateString('id-ID', {
                    month: 'short',
                    day: 'numeric'
                }));

                const dayData = last7DaysData.find(d => d.date === dateStr);
                revenueData.push(dayData ? parseFloat(dayData.total) : 0);
                transactionData.push(dayData ? parseInt(dayData.count) : 0);
            }

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: revenueData,
                        borderColor: 'rgb(59, 130, 246)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    label += new Intl.NumberFormat('id-ID', {
                                        style: 'currency',
                                        currency: 'IDR',
                                        minimumFractionDigits: 0
                                    }).format(context.parsed.y);
                                    return label;
                                }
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
                            },
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }
    </script>
@endpush
