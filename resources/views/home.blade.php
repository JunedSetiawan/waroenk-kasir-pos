@extends('dashboard.layouts.guest')
@push('title', 'Kasir Waroenk - Menu')

@section('content')
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        <!-- Header dengan Navbar -->
        <header class="sticky top-0 z-50 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="container mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <!-- Logo -->
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-brand-500">
                            <svg class="fill-white" width="24" height="24" viewBox="0 0 24 24">
                                <path
                                    d="M20 4H4C2.89 4 2.01 4.89 2.01 6L2 18C2 19.11 2.89 20 4 20H20C21.11 20 22 19.11 22 18V6C22 4.89 21.11 4 20 4ZM20 18H4V12H20V18ZM20 8H4V6H20V8Z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-gray-900 dark:text-white">Kasir Waroenk</h1>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Point of Sale System</p>
                        </div>
                    </div>

                    <!-- Navigation -->
                    <nav class="flex items-center gap-4">
                        @auth
                            <span class="text-sm text-gray-600 dark:text-gray-300 hidden sm:inline">
                                {{ auth()->user()->name }}
                            </span>
                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-brand-50 dark:bg-brand-900 text-brand-700 dark:text-brand-300 hover:bg-brand-100 dark:hover:bg-brand-800 rounded-lg text-sm font-medium transition">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <rect x="3" y="3" width="7" height="7" stroke-width="2"></rect>
                                    <rect x="14" y="3" width="7" height="7" stroke-width="2"></rect>
                                    <rect x="14" y="14" width="7" height="7" stroke-width="2"></rect>
                                    <rect x="3" y="14" width="7" height="7" stroke-width="2"></rect>
                                </svg>
                                Dashboard
                            </a>
                            <a href="{{ route('logout') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg text-sm font-medium transition">
                                Logout
                            </a>
                        @else
                            <a href="{{ route('login') }}"
                                class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-lg text-sm font-medium transition">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Login
                            </a>
                        @endauth
                    </nav>
                </div>
            </div>
        </header>

        @auth
            <!-- Main Content -->
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-6">
                <!-- Success/Error Messages -->
                @if (session('success'))
                    <div
                        class="mb-6 p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                        <div class="flex items-center gap-2">
                            <svg class="fill-green-600 dark:fill-green-400" width="20" height="20" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM10 17L5 12L6.41 10.59L10 14.17L17.59 6.58L19 8L10 17Z" />
                            </svg>
                            <p class="text-sm font-medium text-green-800 dark:text-green-200">{{ session('success') }}</p>
                        </div>
                    </div>
                    <script>
                        // Reset cart dan form setelah transaksi berhasil
                        if (typeof cart !== 'undefined') {
                            cart = [];
                            if (typeof updateCart === 'function') updateCart();
                            if (typeof updateProductIndicators === 'function') updateProductIndicators();
                        }
                    </script>
                @endif

                @if (session('error'))
                    <div class="mb-6 p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                        <div class="flex items-center gap-2">
                            <svg class="fill-red-600 dark:fill-red-400" width="20" height="20" viewBox="0 0 24 24">
                                <path
                                    d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" />
                            </svg>
                            <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Menu/Product List -->
                    <div class="md:col-span-2">
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Menu</h2>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Pilih produk untuk ditambahkan ke
                                    pesanan</p>
                            </div>

                            <div class="p-4 sm:p-6">
                                <!-- Category Tabs -->
                                <div class="flex gap-2 overflow-x-auto pb-3 mb-4 border-b border-gray-200 dark:border-gray-700">
                                    <button onclick="filterCategory('all')" id="tab-all"
                                        class="category-tab active px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition bg-brand-600 text-white">
                                        Semua Menu
                                    </button>
                                    @foreach ($categories as $category)
                                        <button onclick="filterCategory('{{ $category->id }}')" id="tab-{{ $category->id }}"
                                            class="category-tab px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600">
                                            {{ $category->name }}
                                        </button>
                                    @endforeach
                                </div>

                                <!-- Products Grid -->
                                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4">
                                    @foreach ($products as $product)
                                        <div data-category="{{ $product->category_id }}"
                                            class="product-card group bg-gray-50 dark:bg-gray-700 rounded-lg overflow-hidden border-2 transition cursor-pointer product-{{ $product->id }}"
                                            onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})">
                                            <!-- Product Image -->
                                            <div class="aspect-square bg-gray-200 dark:bg-gray-600 relative overflow-hidden">
                                                @if ($product->image)
                                                    <img src="{{ route('storage.file', $product->image) }}"
                                                        alt="{{ $product->name }}"
                                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                                @else
                                                    <div
                                                        class="w-full h-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                                        <svg class="fill-gray-400 dark:fill-gray-500" width="48"
                                                            height="48" viewBox="0 0 24 24">
                                                            <path
                                                                d="M21 19V5C21 3.9 20.1 3 19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19ZM8.5 13.5L11 16.51L14.5 12L19 18H5L8.5 13.5Z" />
                                                        </svg>
                                                    </div>
                                                @endif
                                                <!-- Stock Badge -->
                                                <div class="absolute top-2 right-2">
                                                    <span
                                                        class="px-2 py-1 text-xs font-medium rounded-full {{ $product->stock <= 5 ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' : 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' }}">
                                                        {{ $product->stock }} stok
                                                    </span>
                                                </div>
                                                <!-- In Cart Badge -->
                                                <div class="in-cart-badge absolute top-2 left-2 hidden">
                                                    <span
                                                        class="px-2 py-1 text-xs font-bold rounded-full bg-brand-600 text-white flex items-center gap-1">
                                                        <svg width="14" height="14" viewBox="0 0 24 24"
                                                            fill="currentColor">
                                                            <path
                                                                d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z" />
                                                        </svg>
                                                        <span class="cart-qty">0</span>
                                                    </span>
                                                </div>
                                            </div>
                                            <!-- Product Info -->
                                            <div class="p-3">
                                                <h3 class="font-semibold text-gray-900 dark:text-white text-sm line-clamp-1">
                                                    {{ $product->name }}
                                                </h3>
                                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                                    {{ $product->category->name ?? '-' }}
                                                </p>
                                                <p class="text-brand-600 dark:text-brand-400 font-bold mt-2">
                                                    {{ formatRupiah($product->price, false) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                @if ($products->isEmpty())
                                    <div class="text-center py-12">
                                        <svg class="mx-auto fill-gray-400 dark:fill-gray-600" width="64" height="64"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M19 3H5C3.9 3 3 3.9 3 5V19C3 20.1 3.9 21 5 21H19C20.1 21 21 20.1 21 19V5C21 3.9 20.1 3 19 3ZM19 19H5V5H19V19Z" />
                                        </svg>
                                        <p class="text-gray-500 dark:text-gray-400 mt-4">Tidak ada produk tersedia</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Cart/Order Panel -->
                    <div class="md:col-span-1">
                        <div
                            class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 md:sticky md:top-20">
                            <div class="p-4 sm:p-6 border-b border-gray-200 dark:border-gray-700">
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Pesanan</h2>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Keranjang belanja</p>
                            </div>

                            <div class="p-4 sm:p-6">
                                <!-- Cart Items -->
                                <div id="cart-items" class="space-y-3 max-h-96 overflow-y-auto mb-4">
                                    <!-- Will be populated by JavaScript -->
                                </div>

                                <div id="empty-cart"
                                    class="text-center py-8 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg">
                                    <svg class="mx-auto fill-gray-400 dark:fill-gray-600" width="48" height="48"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M7 18C5.9 18 5.01 18.9 5.01 20C5.01 21.1 5.9 22 7 22C8.1 22 9 21.1 9 20C9 18.9 8.1 18 7 18ZM1 2V4H3L6.6 11.59L5.25 14.04C5.09 14.32 5 14.65 5 15C5 16.1 5.9 17 7 17H19V15H7.42C7.28 15 7.17 14.89 7.17 14.75L7.2 14.63L8.1 13H15.55C16.3 13 16.96 12.59 17.3 11.97L20.88 5.48C20.96 5.34 21 5.17 21 5C21 4.45 20.55 4 20 4H5.21L4.27 2H1ZM17 18C15.9 18 15.01 18.9 15.01 20C15.01 21.1 15.9 22 17 22C18.1 22 19 21.1 19 20C19 18.9 18.1 18 17 18Z" />
                                    </svg>
                                    <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Keranjang masih kosong</p>
                                </div>

                                <!-- Order Summary -->
                                <div class="mt-4 space-y-2 border-t border-gray-200 dark:border-gray-700 pt-4">
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                                        <span id="subtotal" class="font-medium text-gray-900 dark:text-white">Rp 0</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-600 dark:text-gray-400">Pajak</span>
                                        <span id="tax-display" class="font-medium text-gray-900 dark:text-white">Rp 0</span>
                                    </div>
                                    <div
                                        class="flex justify-between text-base font-bold border-t border-gray-200 dark:border-gray-700 pt-2">
                                        <span class="text-gray-900 dark:text-white">Total</span>
                                        <span id="total" class="text-brand-600 dark:text-brand-400">Rp 0</span>
                                    </div>
                                </div>

                                <!-- Proses Order Button -->
                                <button id="process-order-btn" onclick="openOrderModal()" disabled
                                    class="w-full mt-4 px-6 py-3 bg-brand-600 hover:bg-brand-700 disabled:bg-gray-300 dark:disabled:bg-gray-600 disabled:cursor-not-allowed text-white rounded-lg font-semibold transition">
                                    Proses Pesanan
                                </button>

                                <button onclick="clearCart()"
                                    class="w-full mt-2 px-6 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg font-medium transition">
                                    Kosongkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Modal -->
            <div id="order-modal"
                class="hidden fixed inset-0 backdrop-blur-sm bg-white/30 dark:bg-gray-900/30 z-50 flex items-center justify-center p-4">
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl w-full md:max-w-lg lg:max-w-2xl max-h-[90vh] overflow-y-auto shadow-2xl">
                    <div class="p-4 md:p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white">Detail Pesanan</h3>
                            <button onclick="closeOrderModal()"
                                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor">
                                    <path d="M18 6L6 18M6 6L18 18" stroke-width="2" stroke-linecap="round" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <form action="{{ route('cashier.process') }}" method="POST" class="p-4 md:p-6">
                        @csrf

                        <!-- Error Message in Modal -->
                        @if (session('error'))
                            <div
                                class="mb-4 p-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800">
                                <div class="flex items-center gap-2">
                                    <svg class="fill-red-600 dark:fill-red-400 flex-shrink-0" width="20" height="20"
                                        viewBox="0 0 24 24">
                                        <path
                                            d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" />
                                    </svg>
                                    <p class="text-sm font-medium text-red-800 dark:text-red-200">{{ session('error') }}</p>
                                </div>
                            </div>
                        @endif

                        <div id="modal-cart-items" class="space-y-2 mb-6 max-h-48 overflow-y-auto">
                            <!-- Cart items will be displayed here -->
                        </div>

                        <div class="space-y-4">
                            <!-- Table Number & Tax - 2 kolom di tablet -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Table Number -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Nomor Meja (Opsional)
                                    </label>
                                    <input type="text" name="table_number" value="{{ old('table_number') }}"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500"
                                        placeholder="Contoh: Meja 5">
                                </div>

                                <!-- Tax -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Pajak
                                    </label>

                                    <!-- Radio Tax Type -->
                                    <div class="flex gap-4 mb-2">
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="tax_type" value="percent"
                                                {{ old('tax_type', 'percent') == 'percent' ? 'checked' : '' }}
                                                onchange="toggleTaxType('percent')"
                                                class="w-4 h-4 text-brand-600 focus:ring-brand-500 border-gray-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Persen (%)</span>
                                        </label>
                                        <label class="inline-flex items-center">
                                            <input type="radio" name="tax_type" value="rupiah"
                                                {{ old('tax_type') == 'rupiah' ? 'checked' : '' }}
                                                onchange="toggleTaxType('rupiah')"
                                                class="w-4 h-4 text-brand-600 focus:ring-brand-500 border-gray-300">
                                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300">Rupiah (Rp)</span>
                                        </label>
                                    </div>

                                    <!-- Tax Input Percent -->
                                    <div id="tax-percent-input"
                                        class="{{ old('tax_type', 'percent') == 'percent' ? '' : 'hidden' }}">
                                        <input type="number" id="tax-percent-display" value="{{ old('tax_percent', 0) }}"
                                            oninput="formatTaxPercentInput(this)"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500"
                                            placeholder="Contoh: 10" min="0" max="100" step="0.01">
                                        <input type="hidden" name="tax_percent" id="tax-percent-value"
                                            value="{{ old('tax_percent', 0) }}">
                                    </div>

                                    <!-- Tax Input Rupiah -->
                                    <div id="tax-rupiah-input" class="{{ old('tax_type') == 'rupiah' ? '' : 'hidden' }}">
                                        <input type="text" id="tax-input-display"
                                            value="{{ old('tax') && old('tax_type') == 'rupiah' ? 'Rp ' . number_format(old('tax'), 0, ',', '.') : '' }}"
                                            oninput="formatTaxInput(this)"
                                            class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500"
                                            placeholder="Masukkan pajak">
                                    </div>

                                    <input type="hidden" name="tax" id="tax-input" value="{{ old('tax', 0) }}">
                                </div>
                            </div>

                            <!-- Payment Method & Payment Amount - 2 kolom di tablet -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Payment Method -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Metode Pembayaran *
                                    </label>
                                    <select name="payment_method" required
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500">
                                        <option value="">Pilih Metode</option>
                                        <option value="tunai" @if (old('payment_method') == 'tunai') selected @endif>Tunai</option>
                                        <option value="debit" @if (old('payment_method') == 'debit') selected @endif>Debit</option>
                                        <option value="kredit" @if (old('payment_method') == 'kredit') selected @endif>Kredit
                                        </option>
                                        <option value="qris" @if (old('payment_method') == 'qris') selected @endif>QRIS</option>
                                        <option value="transfer" @if (old('payment_method') == 'transfer') selected @endif>Transfer
                                        </option>
                                    </select>
                                </div>

                                <!-- Payment Amount -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Jumlah Bayar (Rp) *
                                    </label>
                                    <input type="text" id="payment-amount-display" required
                                        value="{{ old('payment_amount') ? 'Rp ' . number_format(old('payment_amount'), 0, ',', '.') : '' }}"
                                        oninput="formatPaymentInput(this)"
                                        class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500"
                                        placeholder="Masukkan jumlah bayar">
                                    <input type="hidden" name="payment_amount" id="payment-amount"
                                        value="{{ old('payment_amount') }}">
                                </div>
                            </div>

                            <!-- Change Display -->
                            <div id="change-display" class="hidden p-4 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm font-medium text-green-800 dark:text-green-200">Kembalian</span>
                                    <span id="change-amount" class="text-lg font-bold text-green-600 dark:text-green-400">Rp
                                        0</span>
                                </div>
                            </div>

                            <!-- Notes -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Catatan (Opsional)
                                </label>
                                <textarea name="notes" rows="2"
                                    class="w-full px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-white focus:ring-2 focus:ring-brand-500"
                                    placeholder="Tambahkan catatan...">{{ old('notes') }}</textarea>
                            </div>

                            <!-- Order Summary in Modal -->
                            <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-lg space-y-2">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                                    <span id="modal-subtotal" class="font-medium text-gray-900 dark:text-white">Rp 0</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400">Pajak</span>
                                    <span id="modal-tax" class="font-medium text-gray-900 dark:text-white">Rp 0</span>
                                </div>
                                <div
                                    class="flex justify-between text-lg font-bold border-t border-gray-300 dark:border-gray-600 pt-2">
                                    <span class="text-gray-900 dark:text-white">Total Bayar</span>
                                    <span id="modal-total" class="text-brand-600 dark:text-brand-400">Rp 0</span>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3 mt-6">
                            <button type="button" onclick="closeOrderModal()"
                                class="flex-1 px-6 py-3 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 rounded-lg font-semibold transition">
                                Batal
                            </button>
                            <button type="submit"
                                class="flex-1 px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white rounded-lg font-semibold transition">
                                Proses Transaksi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @else
            <!-- Not Logged In View -->
            <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="max-w-md mx-auto text-center">
                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8 border border-gray-200 dark:border-gray-700">
                        <svg class="mx-auto fill-brand-600 dark:fill-brand-400" width="80" height="80"
                            viewBox="0 0 24 24">
                            <path
                                d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 5C13.66 5 15 6.34 15 8C15 9.66 13.66 11 12 11C10.34 11 9 9.66 9 8C9 6.34 10.34 5 12 5ZM12 19.2C9.5 19.2 7.29 17.92 6 15.98C6.03 13.99 10 12.9 12 12.9C13.99 12.9 17.97 13.99 18 15.98C16.71 17.92 14.5 19.2 12 19.2Z" />
                        </svg>
                        <h2 class="text-2xl font-bold text-gray-900 dark:text-white mt-4">Silakan Login</h2>
                        <p class="text-gray-500 dark:text-gray-400 mt-2">
                            Anda harus login terlebih dahulu untuk mengakses sistem kasir dan melakukan transaksi.
                        </p>
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center justify-center gap-2 w-full mt-6 px-6 py-3 bg-brand-600 hover:bg-brand-700 text-white rounded-lg font-semibold transition">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4M10 17l5-5-5-5M15 12H3" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            Login Sekarang
                        </a>
                    </div>
                </div>
            </div>
        @endauth
    </div>

    @push('scripts')
        <script>
            let cart = [];
            let currentCategory = 'all';

            // Filter Category Function
            function filterCategory(categoryId) {
                currentCategory = categoryId;

                // Update tab styles
                document.querySelectorAll('.category-tab').forEach(tab => {
                    tab.classList.remove('bg-brand-600', 'text-white');
                    tab.classList.add('bg-gray-100', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-300');
                });

                const activeTab = document.getElementById('tab-' + categoryId);
                if (activeTab) {
                    activeTab.classList.remove('bg-gray-100', 'dark:bg-gray-700', 'text-gray-700', 'dark:text-gray-300');
                    activeTab.classList.add('bg-brand-600', 'text-white');
                }

                // Show/hide products
                document.querySelectorAll('.product-card').forEach(card => {
                    const productCategory = card.getAttribute('data-category');
                    if (categoryId === 'all' || productCategory === categoryId) {
                        card.style.display = 'block';
                    } else {
                        card.style.display = 'none';
                    }
                });
            }

            function addToCart(id, name, price, stock) {
                const existingItem = cart.find(item => item.id === id);

                if (existingItem) {
                    if (existingItem.quantity < stock) {
                        existingItem.quantity++;
                    } else {
                        alert('Stok tidak mencukupi!');
                        return;
                    }
                } else {
                    cart.push({
                        id,
                        name,
                        price,
                        quantity: 1,
                        stock
                    });
                }

                updateCart();
                updateProductIndicators();
            }

            function removeFromCart(id) {
                cart = cart.filter(item => item.id !== id);
                updateCart();
                updateProductIndicators();
            }

            function updateQuantity(id, change) {
                const item = cart.find(item => item.id === id);
                if (item) {
                    const newQuantity = item.quantity + change;
                    if (newQuantity > 0 && newQuantity <= item.stock) {
                        item.quantity = newQuantity;
                        updateCart();
                        updateProductIndicators();
                    } else if (newQuantity > item.stock) {
                        alert('Stok tidak mencukupi!');
                    } else if (newQuantity === 0) {
                        removeFromCart(id);
                    }
                }
            }

            function updateProductIndicators() {
                // Reset all product cards
                document.querySelectorAll('.product-card').forEach(card => {
                    card.classList.remove('border-brand-500', 'dark:border-brand-500', 'ring-2', 'ring-brand-500');
                    card.classList.add('border-gray-200', 'dark:border-gray-600');
                    const badge = card.querySelector('.in-cart-badge');
                    if (badge) {
                        badge.classList.add('hidden');
                    }
                });

                // Highlight products in cart
                cart.forEach(item => {
                    const card = document.querySelector(`.product-${item.id}`);
                    if (card) {
                        card.classList.remove('border-gray-200', 'dark:border-gray-600');
                        card.classList.add('border-brand-500', 'dark:border-brand-500', 'ring-2', 'ring-brand-500',
                            'ring-opacity-50');

                        const badge = card.querySelector('.in-cart-badge');
                        if (badge) {
                            badge.classList.remove('hidden');
                            const qtySpan = badge.querySelector('.cart-qty');
                            if (qtySpan) {
                                qtySpan.textContent = item.quantity;
                            }
                        }
                    }
                });
            }

            function updateCart() {
                const cartItemsEl = document.getElementById('cart-items');
                const emptyCartEl = document.getElementById('empty-cart');
                const processBtn = document.getElementById('process-order-btn');

                if (cart.length === 0) {
                    cartItemsEl.classList.add('hidden');
                    emptyCartEl.classList.remove('hidden');
                    processBtn.disabled = true;
                } else {
                    cartItemsEl.classList.remove('hidden');
                    emptyCartEl.classList.add('hidden');
                    processBtn.disabled = false;

                    let html = '';
                    cart.forEach(item => {
                        html += `
                    <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900 dark:text-white text-sm truncate">${item.name}</p>
                            <p class="text-brand-600 dark:text-brand-400 font-semibold text-sm">${formatRupiah(item.price)}</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="updateQuantity(${item.id}, -1)" class="w-7 h-7 flex items-center justify-center bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 rounded text-gray-700 dark:text-gray-200 font-bold">-</button>
                            <span class="w-8 text-center font-semibold text-gray-900 dark:text-white">${item.quantity}</span>
                            <button type="button" onclick="updateQuantity(${item.id}, 1)" class="w-7 h-7 flex items-center justify-center bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 rounded text-gray-700 dark:text-gray-200 font-bold">+</button>
                        </div>
                        <button type="button" onclick="removeFromCart(${item.id})" class="text-red-500 hover:text-red-700">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <path d="M18 6L6 18M6 6L18 18" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                        </button>
                    </div>
                `;
                    });
                    cartItemsEl.innerHTML = html;
                }

                updateSummary();

                // Recalculate tax if using percent
                const taxType = document.querySelector('input[name="tax_type"]:checked')?.value;
                if (taxType === 'percent') {
                    const percentInput = document.getElementById('tax-percent-display');
                    if (percentInput && percentInput.value) {
                        formatTaxPercentInput(percentInput);
                    }
                }
            }

            function updateSummary() {
                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const tax = parseFloat(document.getElementById('tax-input')?.value || 0);
                const total = subtotal + tax;

                document.getElementById('subtotal').textContent = formatRupiah(subtotal);
                document.getElementById('tax-display').textContent = formatRupiah(tax);
                document.getElementById('total').textContent = formatRupiah(total);

                // Update modal summaries
                document.getElementById('modal-subtotal').textContent = formatRupiah(subtotal);
                document.getElementById('modal-tax').textContent = formatRupiah(tax);
                document.getElementById('modal-total').textContent = formatRupiah(total);
            }

            function updateTaxDisplay() {
                updateSummary();
                calculateChange();
            }

            function calculateChange() {
                const tax = parseFloat(document.getElementById('tax-input')?.value || 0);
                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const total = subtotal + tax;
                const paymentAmount = parseFloat(document.getElementById('payment-amount')?.value || 0);
                const change = paymentAmount - total;

                const changeDisplay = document.getElementById('change-display');
                const changeAmount = document.getElementById('change-amount');

                if (change >= 0 && paymentAmount > 0) {
                    changeDisplay.classList.remove('hidden');
                    changeAmount.textContent = formatRupiah(change);
                } else {
                    changeDisplay.classList.add('hidden');
                }
            }

            function formatPaymentInput(input) {
                // Hapus semua karakter non-digit
                let value = input.value.replace(/\D/g, '');

                // Set nilai asli ke hidden input
                document.getElementById('payment-amount').value = value;

                // Format untuk tampilan
                if (value) {
                    input.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                } else {
                    input.value = '';
                }

                // Kalkulasi kembalian
                calculateChange();
            }

            function formatTaxInput(input) {
                // Hapus semua karakter non-digit
                let value = input.value.replace(/\D/g, '');

                // Set nilai asli ke hidden input
                document.getElementById('tax-input').value = value || 0;

                // Format untuk tampilan
                if (value) {
                    input.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                } else {
                    input.value = '';
                }

                // Update summary dan kembalian
                updateTaxDisplay();
            }

            function formatTaxPercentInput(input) {
                let value = parseFloat(input.value) || 0;

                // Batasi maksimal 100%
                if (value > 100) {
                    value = 100;
                    input.value = 100;
                }

                // Simpan nilai persen
                document.getElementById('tax-percent-value').value = value;

                // Hitung pajak dalam rupiah berdasarkan subtotal
                const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const taxAmount = Math.round(subtotal * (value / 100));

                // Set nilai pajak dalam rupiah ke hidden input
                document.getElementById('tax-input').value = taxAmount;

                // Update summary dan kembalian
                updateTaxDisplay();
            }

            function toggleTaxType(type) {
                const percentInput = document.getElementById('tax-percent-input');
                const rupiahInput = document.getElementById('tax-rupiah-input');

                if (type === 'percent') {
                    percentInput.classList.remove('hidden');
                    rupiahInput.classList.add('hidden');

                    // Trigger recalculation
                    const percentValue = document.getElementById('tax-percent-display').value;
                    if (percentValue) {
                        formatTaxPercentInput(document.getElementById('tax-percent-display'));
                    } else {
                        document.getElementById('tax-input').value = 0;
                        updateTaxDisplay();
                    }
                } else {
                    percentInput.classList.add('hidden');
                    rupiahInput.classList.remove('hidden');

                    // Reset tax to 0 or keep old value
                    const rupiahValue = document.getElementById('tax-input-display').value;
                    if (!rupiahValue) {
                        document.getElementById('tax-input').value = 0;
                        updateTaxDisplay();
                    }
                }
            }

            function clearCart() {
                if (confirm('Kosongkan keranjang?')) {
                    cart = [];
                    updateCart();
                    updateProductIndicators();
                }
            }

            function openOrderModal() {
                if (cart.length === 0) return;

                // Populate modal with cart items
                let html = '';
                cart.forEach(item => {
                    html += `
                <input type="hidden" name="items[${item.id}][product_id]" value="${item.id}">
                <input type="hidden" name="items[${item.id}][quantity]" value="${item.quantity}">
                <div class="flex justify-between text-sm py-2 border-b border-gray-200 dark:border-gray-700">
                    <span class="text-gray-700 dark:text-gray-300">${item.name} x${item.quantity}</span>
                    <span class="font-semibold text-gray-900 dark:text-white">${formatRupiah(item.price * item.quantity)}</span>
                </div>
            `;
                });
                document.getElementById('modal-cart-items').innerHTML = html;

                updateSummary();
                document.getElementById('order-modal').classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }

            function closeOrderModal() {
                document.getElementById('order-modal').classList.add('hidden');
                document.body.style.overflow = 'auto';
            }

            function formatRupiah(number) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(number);
            }

            // Close modal on outside click
            document.getElementById('order-modal')?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeOrderModal();
                }
            });

            // Initialize
            document.addEventListener('DOMContentLoaded', function() {
                // Re-populate cart from old input if validation fails
                @if (session('error') && old('items'))
                    const oldItems = @json(old('items'));
                    const products = @json($products->keyBy('id'));

                    if (oldItems) {
                        Object.values(oldItems).forEach(oldItem => {
                            const product = products[oldItem.product_id];
                            if (product) {
                                cart.push({
                                    id: product.id,
                                    name: product.name,
                                    price: product.price,
                                    quantity: parseInt(oldItem.quantity),
                                    stock: product.stock
                                });
                            }
                        });
                    }

                    updateCart();
                    updateProductIndicators();
                    openOrderModal(); // Re-open modal if there was an error
                @else
                    updateProductIndicators();
                @endif
            });
        </script>
    @endpush
@endsection
