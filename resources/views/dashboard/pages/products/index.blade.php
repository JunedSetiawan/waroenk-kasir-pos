@extends('dashboard.layouts.main')
@push('title', 'Products')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <x-breadcrumb title="Products" :items="[['name' => 'Dashboard', 'url' => route('dashboard')], ['name' => 'Products']]" />

        <div class="space-y-5 sm:space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="px-5 py-4 sm:px-6 sm:py-5 flex items-center justify-end gap-1">
                    @can('products create')
                        <x-table.buttons.add :url="route('products.create')" />
                    @endcan
                    <x-table.buttons.columns :columns="[['index' => 8, 'label' => 'Created At'], ['index' => 9, 'label' => 'Updated At']]" />
                </div>
                <div class="p-5 border-t border-gray-100 dark:border-gray-800 sm:p-6">
                    <div class="overflow-x-auto">
                        <x-table.datatable :columns="[
                            [
                                'text' => view('components.table.checkbox', ['isAll' => true])->render(),
                                'class' => 'w-0 text-center',
                            ],
                            ['text' => 'No.', 'class' => 'w-0'],
                            ['text' => 'Image'],
                            ['text' => 'Name'],
                            ['text' => 'Category'],
                            ['text' => 'Price'],
                            ['text' => 'Stock'],
                            ['text' => 'Active', 'class' => 'text-center'],
                            ['text' => 'Created At'],
                            ['text' => 'Updated At'],
                            ['text' => 'Actions', 'class' => 'text-center w-0'],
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
        $(function() {
            $('#dataTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('products.index') }}",
                order: [],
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
                    data: 'image',
                    name: 'image',
                    class: 'text-center',
                    orderable: false,
                    searchable: false
                }, {
                    data: 'name',
                    name: 'name',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'category',
                    name: 'category',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'price',
                    name: 'price',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'stock',
                    name: 'stock',
                    class: 'whitespace-nowrap'
                }, {
                    data: 'is_active',
                    name: 'is_active',
                    class: 'text-center whitespace-nowrap',
                    orderable: false,
                    searchable: false
                }, {
                    data: 'created_at',
                    name: 'created_at',
                    class: 'whitespace-nowrap',
                    visible: false
                }, {
                    data: 'updated_at',
                    name: 'updated_at',
                    class: 'whitespace-nowrap',
                    visible: false
                }, {
                    data: 'actions',
                    class: 'whitespace-nowrap text-center',
                    orderable: false,
                    searchable: false
                }]
            });
        });
    </script>
@endpush
