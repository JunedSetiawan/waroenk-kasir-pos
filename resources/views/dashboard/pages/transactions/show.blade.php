@extends('dashboard.layouts.main')
@push('title', 'Detail Transaksi')

@section('content')
    {{-- Thermal Print Struk --}}
    <div class="thermal-print-area hidden">
        <div class="receipt-container font-mono text-sm">
            <div class="text-center mb-4">
                <h2 class="text-lg font-bold">{{ $settingItems['site_name']['value'] }}</h2>
                @if (!empty($settingItems['address']))
                    <p class="text-xs">{{ $settingItems['address']['value'] }}</p>
                @endif
                @if (!empty($settingItems['phone']))
                    <p class="text-xs">Telp: {{ $settingItems['phone']['value'] }}</p>
                @endif
            </div>

            <div class="mb-4 space-y-1">
                <div class="flex justify-between text-xs">
                    <span class="text-gray-600">No. Transaksi</span>
                    <span>{{ $transaction->transaction_code }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-600">Tanggal</span>
                    <span>{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="flex justify-between text-xs">
                    <span class="text-gray-600">Kasir</span>
                    <span>{{ $transaction->user->name }}</span>
                </div>
                @if ($transaction->table_number)
                    <div class="flex justify-between text-xs">
                        <span class="text-gray-600">No. Meja</span>
                        <span>{{ $transaction->table_number }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-xs">
                    <span class="text-gray-600">Pembayaran</span>
                    <span class="uppercase">{{ $transaction->payment_method }}</span>
                </div>
            </div>

            <div class="pb-4 border-b">
                <table>
                    <thead>
                        <tr>
                            <th class="text-left">Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-right">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaction->transactionItems as $item)
                            <tr>
                                <td colspan="3">{{ $item->product_name }}</td>
                            </tr>
                            <tr>
                                <td class="pl-2 py-1">{{ formatRupiah($item->product_price) }}</td>
                                <td class="text-center py-1">{{ $item->quantity }}x</td>
                                <td class="text-right py-1">{{ formatRupiah($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="pt-2 space-y-1">
                <div class="flex justify-between text-sm">
                    <span>Subtotal</span>
                    <span class="font-semibold">{{ formatRupiah($transaction->subtotal) }}</span>
                </div>
                @if ($transaction->tax > 0)
                    <div class="flex justify-between text-sm">
                        <span>Pajak</span>
                        <span class="font-semibold">{{ formatRupiah($transaction->tax) }}</span>
                    </div>
                @endif
                <div class="flex justify-between text-base font-bold border-t pt-2 mt-1">
                    <span>TOTAL</span>
                    <span>{{ formatRupiah($transaction->total) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Bayar</span>
                    <span class="font-semibold">{{ formatRupiah($transaction->payment_amount) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Kembalian</span>
                    <span class="font-semibold">{{ formatRupiah($transaction->change_amount) }}</span>
                </div>
            </div>

            @if ($transaction->notes)
                <div class="pt-4 mt-2 border-t-2">
                    <p class="text-xs font-bold">Catatan:</p>
                    <p class="text-xs mt-1">{{ $transaction->notes }}</p>
                </div>
            @endif

            <div class="pt-4 mt-2 text-center border-t-2">
                <p class="text-xs">*** TERIMA KASIH ***</p>
                <p class="text-xs mt-1">Barang yang sudah dibeli tidak dapat dikembalikan</p>
            </div>
        </div>
    </div>

    <div class="p-4 mx-auto max-w-4xl md:p-6">
        <x-breadcrumb title="Detail Transaksi" :items="[
            ['name' => 'Dashboard', 'url' => route('dashboard')],
            ['name' => 'Log Transaksi', 'url' => route('transactions.index')],
            ['name' => 'Detail'],
        ]" />

        <div class="space-y-5 sm:space-y-6">
            <!-- Transaction Info -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Informasi Transaksi</h3>
                </div>
                <div class="p-5 sm:p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nomor Invoice</p>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                                {{ $transaction->transaction_code }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Tanggal</p>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                                {{ $transaction->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Kasir</p>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                                {{ $transaction->user->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nomor Meja</p>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                                {{ $transaction->table_number ?: '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Metode Pembayaran</p>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                                {{ ucfirst($transaction->payment_method) }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Nama Pelanggan</p>
                            <p class="text-base font-semibold text-gray-900 dark:text-white mt-1">
                                {{ $transaction->customer_name ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Item</h3>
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
                                        class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Harga</th>
                                    <th
                                        class="px-4 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Qty</th>
                                    <th
                                        class="px-4 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase">
                                        Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                                @forelse ($transaction->transactionItems as $item)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white">
                                            {{ $item->product_name ?? ($item->product->name ?? 'Produk Dihapus') }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white text-right">
                                            {{ formatRupiah($item->product_price) }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-900 dark:text-white text-center">
                                            {{ $item->quantity }}</td>
                                        <td
                                            class="px-4 py-3 text-sm text-gray-900 dark:text-white text-right font-semibold">
                                            {{ formatRupiah($item->subtotal) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                            Tidak ada item
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Summary -->
                    <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
                        <div class="flex justify-end">
                            <div class="w-full max-w-sm space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Subtotal:</span>
                                    <span
                                        class="font-medium text-gray-900 dark:text-white">{{ formatRupiah($transaction->subtotal) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Pajak:</span>
                                    <span
                                        class="font-medium text-gray-900 dark:text-white">{{ formatRupiah($transaction->tax) }}</span>
                                </div>
                                <div
                                    class="flex justify-between text-base border-t border-gray-200 dark:border-gray-700 pt-2">
                                    <span class="font-semibold text-gray-900 dark:text-white">Total:</span>
                                    <span
                                        class="font-bold text-gray-900 dark:text-white">{{ formatRupiah($transaction->total) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    @if ($transaction->notes)
                        <div class="mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Catatan:</p>
                            <p class="text-sm text-gray-900 dark:text-white mt-1">{{ $transaction->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-end gap-3 no-print">
                <a href="{{ route('transactions.index') }}"
                    class="px-4 py-2 border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800">
                    Kembali
                </a>
                <button onclick="window.print()" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-lg">
                    Cetak Struk
                </button>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        @media print {
            body {
                background: white;
                padding: 0;
            }

            .thermal-print-area {
                display: block !important;
            }

            /* Hide the dashboard chrome and let the page grow past one screen */
            aside,
            header {
                display: none !important;
            }

            .h-screen {
                height: auto !important;
            }

            .overflow-hidden,
            .overflow-y-auto {
                overflow: visible !important;
            }

            .no-print,
            .p-4,
            .p-6,
            .space-y-5,
            .space-y-6 {
                display: none !important;
            }

            .receipt-container {
                max-width: 80mm;
                margin: 0 auto;
                padding: 5px;
            }

            @page {
                size: 80mm auto;
                margin: 0;
            }

            /* Copy paste style from home.blade.php */
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }

            .font-mono {
                font-family: 'Courier New', monospace;
            }

            .text-sm {
                font-size: 12px;
            }

            .text-xs {
                font-size: 11px;
            }

            .text-lg {
                font-size: 16px;
            }

            .font-bold {
                font-weight: bold;
            }

            .font-semibold {
                font-weight: 600;
            }

            .text-center {
                text-align: center;
            }

            .text-left {
                text-align: left;
            }

            .text-right {
                text-align: right;
            }

            .mb-4 {
                margin-bottom: 15px;
                border-bottom: 1px dashed #000;
                padding-bottom: 10px;
            }

            .pb-4 {
                padding-bottom: 10px;
            }

            .pt-2 {
                padding-top: 5px;
            }

            .pt-4 {
                padding-top: 10px;
            }

            .mt-1 {
                margin-top: 4px;
            }

            .mt-2 {
                margin-top: 8px;
            }

            .pl-2 {
                padding-left: 8px;
            }

            .py-1 {
                padding-top: 4px;
                padding-bottom: 4px;
            }

            .border-b {
                border-bottom: 1px dashed #000;
            }

            .border-t {
                border-top: 1px solid #000;
            }

            .border-t-2 {
                border-top: 2px dashed #000;
            }

            .space-y-1>*+* {
                margin-top: 4px;
            }

            .flex {
                display: flex;
            }

            .justify-between {
                justify-content: space-between;
            }

            .uppercase {
                text-transform: uppercase;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th {
                padding: 5px 0;
                border-bottom: 1px solid #000;
            }
        }
    </style>
@endpush
