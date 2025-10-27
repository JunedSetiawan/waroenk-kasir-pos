@extends('dashboard.layouts.main')
@push('title', 'Edit Product')

@section('content')
    <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
        <x-breadcrumb title="Edit Product" :items="[
            ['name' => 'Dashboard', 'url' => route('dashboard')],
            ['name' => 'Products', 'url' => route('products.index')],
            ['name' => 'Edit Product'],
        ]" />

        <div class="space-y-5 sm:space-y-6">
            <div class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
                <div class="p-5 border-t border-gray-100 dark:border-gray-800 sm:p-6">
                    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-6">
                            <x-form.input type="file" name="image" label="Product Image"
                                value="{{ old('image', $product->image) }}" id="image-input" accept="image/*" />
                            <div class="mt-4 flex justify-center">
                                <div class="relative">
                                    @if ($product->image)
                                        <img id="image-preview"
                                            src="{{ route('storage.file', ['file' => $product->image]) }}"
                                            alt="Current Image"
                                            class="w-48 h-48 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600 shadow-md">
                                    @else
                                        <img id="image-preview" src="{{ asset('assets/images/no-image.jpg') }}"
                                            alt="Preview"
                                            class="w-48 h-48 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600 shadow-md">
                                    @endif
                                    <div
                                        class="absolute bottom-2 right-2 bg-gray-900 bg-opacity-75 text-white text-xs px-2 py-1 rounded">
                                        Preview
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 spcace-y-4">
                            <x-form.input name="name" label="Product Name" placeholder="Enter product name"
                                value="{{ old('name', $product->name) }}" />
                            <x-form.select name="category_id" label="Category" :options="$categories->pluck('name', 'id')->toArray()" :selected="old('category_id', $product->category_id)"
                                select2 />
                            <x-form.input type="text" name="price" label="Price" placeholder="0"
                                value="{{ old('price', formatRupiah($product->price, false)) }}" id="price-input" />
                            <x-form.input type="number" name="stock" label="Stock" placeholder="Enter stock"
                                value="{{ old('stock', $product->stock) }}" />
                            <x-form.select name="is_active" label="Status" :options="['1' => 'Active', '0' => 'Inactive']" :selected="old('is_active', $product->is_active ? '1' : '0')" />
                            <div class="sm:col-span-2">
                                <x-form.textarea name="description" label="Description"
                                    placeholder="Enter product description"
                                    value="{{ old('description', $product->description) }}" />
                            </div>
                        </div>

                        <div class="mt-8">
                            <x-form.button label="Save Changes" />
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
@endpush

@push('scripts')
    <script>
        // Image Preview
        document.getElementById('image-input').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('image-preview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });

        // Format Rupiah
        const priceInput = document.getElementById('price-input');

        function formatRupiah(angka) {
            const numberString = angka.replace(/[^,\d]/g, '').toString();
            const split = numberString.split(',');
            const sisa = split[0].length % 3;
            let rupiah = split[0].substr(0, sisa);
            const ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                const separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return rupiah;
        }

        priceInput.addEventListener('keyup', function(e) {
            priceInput.value = formatRupiah(this.value);
        });
    </script>
@endpush
