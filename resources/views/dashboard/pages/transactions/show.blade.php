@extends('dashboard.layouts.main')
@push('title', 'Detail Transaksi')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <x-breadcrumb title="Detail Transaksi" :items="[
            ['name' => 'Dashboard', 'url' => route('dashboard')],
            ['name' => 'Log Transaksi', 'url' => route('transactions.index')],
            ['name' => 'Detail'],
        ]" />

        <div class="space-y-5 sm:space-y-6 print-area">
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
            body * {
                visibility: hidden;
            }

            .print-area,
            .print-area * {
                visibility: visible;
            }

            .print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }

            .no-print {
                display: none !important;
            }

            .rounded-2xl {
                border: 1px solid #000 !important;
                page-break-inside: avoid;
            }
        }
    </style>
@endpush
