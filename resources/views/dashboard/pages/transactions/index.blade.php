@extends('dashboard.layouts.main')
@push('title', 'Log Transaksi')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <x-breadcrumb title="Log Transaksi" :items="[['name' => 'Dashboard', 'url' => route('dashboard')], ['name' => 'Log Transaksi']]" />

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6 xl:grid-cols-4 2xl:gap-7 mb-6">
            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Transaksi</h4>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ $todayStats['total_transactions'] }}</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 dark:bg-blue-900">
                        <svg class="fill-blue-600 dark:fill-blue-400" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Total Pendapatan</h4>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ formatRupiah($todayStats['total_revenue']) }}</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-green-100 dark:bg-green-900">
                        <svg class="fill-green-600 dark:fill-green-400" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pembayaran Tunai</h4>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ formatRupiah($todayStats['cash_payment']) }}</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-yellow-100 dark:bg-yellow-900">
                        <svg class="fill-yellow-600 dark:fill-yellow-400" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-gray-500 dark:text-gray-400 text-sm font-medium">Pembayaran Non-Tunai</h4>
                        <h3 class="text-2xl font-bold text-gray-900 dark:text-white mt-2">
                            {{ formatRupiah($todayStats['non_cash_payment']) }}</h3>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-purple-100 dark:bg-purple-900">
                        <svg class="fill-purple-600 dark:fill-purple-400" width="24" height="24" viewBox="0 0 24 24"
                            fill="none">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-5 sm:space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <!-- Filters -->
                <div class="px-5 py-4 sm:px-6 sm:py-5 border-b border-gray-100 dark:border-gray-800">
                    <div class="grid grid-cols-1 sm:grid-cols-5 gap-4">
                        <x-form.input type="date" name="filter-date-from" label="" placeholder="Tanggal Dari"
                            id="filter-date-from" />
                        <x-form.input type="date" name="filter-date-to" label="" placeholder="Tanggal Sampai"
                            id="filter-date-to" />
                        <select id="filter-payment"
                            class="rounded-lg border border-gray-300 dark:border-gray-700 bg-transparent dark:bg-gray-900 px-4 py-2 text-sm text-gray-800 dark:text-white/90 h-11">
                            <option value="">Semua Metode Pembayaran</option>
                            <option value="tunai">Tunai</option>
                            <option value="debit">Debit</option>
                            <option value="kredit">Kredit</option>
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer</option>
                        </select>
                        <button onclick="filterTransactions()"
                            class="bg-brand-500 hover:bg-brand-600 text-white px-4 py-2 rounded-lg text-sm font-medium h-11">
                            Terapkan Filter
                        </button>
                        <button type="button" onclick="resetFilters()"
                            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-800 px-4 py-2 rounded-lg text-sm font-medium h-11">
                            Reset Filter
                        </button>
                    </div>
                </div>

                <div class="px-5 py-4 sm:px-6 sm:py-5 flex items-center justify-end gap-1">
                    @can('reports export')
                        <button onclick="exportTransactions()"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Ekspor CSV
                        </button>
                    @endcan
                    <x-table.buttons.columns :columns="[['index' => 9, 'label' => 'Dibuat Pada']]" />
                </div>

                <div class="p-5 border-t border-gray-100 dark:border-gray-800 sm:p-6">
                    <div class="overflow-x-auto">
                        <x-table.datatable :columns="[
                            [
                                'text' => view('components.table.checkbox', ['isAll' => true])->render(),
                                'class' => 'w-0 text-center',
                            ],
                            ['text' => 'No.', 'class' => 'w-0'],
                            ['text' => 'Invoice'],
                            ['text' => 'Tanggal'],
                            ['text' => 'Kasir'],
                            ['text' => 'Meja'],
                            ['text' => 'Pembayaran'],
                            ['text' => 'Subtotal'],
                            ['text' => 'Pajak'],
                            ['text' => 'Total'],
                            ['text' => 'Aksi', 'class' => 'text-center w-0'],
                        ]" />
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
@endpush

@push('scripts')
    <script>
        let table;

        $(function() {
            table = $('#dataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('transactions.index') }}",
                    data: function(d) {
                        d.date_from = $('#filter-date-from').val();
                        d.date_to = $('#filter-date-to').val();
                        d.payment_method = $('#filter-payment').val();
                    }
                },
                order: [
                    [3, 'desc']
                ], // Default order by date (created_at) descending
                columns: [{
                    data: 'checkbox',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                }, {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    class: 'whitespace-nowrap',
                    orderable: false,
                    searchable: false
                }, {
                    data: 'invoice_number',
                    name: 'transaction_code',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'date',
                    name: 'created_at',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'cashier',
                    name: 'user.name',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'table_number',
                    name: 'table_number',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'payment_method',
                    name: 'payment_method',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'subtotal',
                    name: 'subtotal',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'tax',
                    name: 'tax',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'total',
                    name: 'total',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'actions',
                    class: 'whitespace-nowrap text-center',
                    orderable: false,
                    searchable: false
                }]
            });
        });

        function resetFilters() {
            $('#filter-date-from').val('');
            $('#filter-date-to').val('');
            $('#filter-payment').val('');
            filterTransactions();
        }

        function filterTransactions() {
            table.ajax.reload();
        }

        function exportTransactions() {
            const dateFrom = $('#filter-date-from').val();
            const dateTo = $('#filter-date-to').val();
            const payment = $('#filter-payment').val();

            let url = "{{ route('transactions.export') }}";
            const params = new URLSearchParams();

            if (dateFrom) params.append('date_from', dateFrom);
            if (dateTo) params.append('date_to', dateTo);
            if (payment) params.append('payment_method', payment);

            if (params.toString()) {
                url += '?' + params.toString();
            }

            window.location.href = url;
        }
    </script>
@endpush
