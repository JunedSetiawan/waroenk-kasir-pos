# DOKUMENTASI APLIKASI KASIR WAROENK

## DESKRIPSI PROJECT

**Kasir Waroenk** adalah sistem kasir digital yang dirancang untuk mempermudah pengelolaan transaksi penjualan harian. Aplikasi ini menyediakan antarmuka yang intuitif dan responsif, memungkinkan kasir untuk memproses transaksi dengan cepat dan efisien.

Aplikasi ini dibangun dengan Laravel 12 sebagai framework backend dan TailwindCSS untuk framework CSS frontend, menghasilkan pengalaman pengguna yang optimal di berbagai perangat mulai dari smartphone, tablet, hingga desktop.

## TUJUAN PROJECT

1. Mempercepat proses transaksi penjualan dengan sistem kasir digital
2. Mengelola stok produk secara real-time dan otomatis
3. Menyediakan laporan transaksi yang akurat dan terstruktur
4. Mendukung multiple user dengan sistem role-based access control
5. Memberikan kemudahan akses riwayat transaksi dengan fitur cetak struk

## FITUR-FITUR UTAMA

### A. AUTENTIKASI DAN MANAJEMEN USER

1. **Login/Logout System**

    - Sistem autentikasi menggunakan Laravel Breeze
    - Validasi email dan password
    - Session management untuk keamanan
    - Redirect otomatis berdasarkan role user

2. **Role-Based Access Control**

    - Implementasi Spatie Permission Package
    - Dua role utama: Admin dan Kasir
    - Pembatasan akses menu berdasarkan role
    - Middleware protection untuk setiap route

3. **User Management**
    - CRUD (Create, Read, Update, Delete) user
    - Assignment role kepada user
    - Validasi email unik
    - Password encryption otomatis

### B. MANAJEMEN PRODUK

1. **CRUD Produk**

    - Tambah produk baru dengan form yang lengkap
    - Edit data produk yang sudah ada
    - Hapus produk (soft delete untuk data integrity)
    - Validasi input data produk

2. **Kategori Produk**

    - Organisasi produk berdasarkan kategori
    - CRUD kategori produk
    - Relasi one-to-many antara kategori dan produk
    - Filter produk berdasarkan kategori

3. **Upload Gambar**

    - Mendukung upload gambar produk
    - Image processing menggunakan Intervention Image
    - Resize otomatis untuk optimasi storage
    - Validasi tipe file dan ukuran file

4. **Manajemen Stok**

    - Tracking stok produk secara real-time
    - Pengurangan stok otomatis setelah transaksi
    - Validasi stok sebelum checkout
    - Alert stok habis di interface kasir

5. **Filter Kategori**
    - Filter produk berdasarkan kategori di halaman kasir
    - Tab kategori yang interaktif
    - Update produk list secara dinamis

### C. SISTEM KASIR (POINT OF SALE)

1. **Keranjang Belanja**

    - Tambah produk ke keranjang dengan satu klik
    - Kurangi atau tambah quantity dengan tombol +/-
    - Hapus item dari keranjang
    - Visual indicator produk yang sudah ada di keranjang
    - Sticky cart panel untuk kemudahan akses

2. **Validasi Stok**

    - Validasi otomatis ketersediaan stok sebelum checkout
    - Alert jika stok tidak mencukupi
    - Pembatasan quantity maksimal sesuai stok tersedia
    - Real-time stock checking

3. **Metode Pembayaran**

    - Tunai (Cash)
    - QRIS (Quick Response Code Indonesian Standard)
    - Debit Card
    - Transfer Bank
    - Pilihan metode pembayaran via radio button

4. **Perhitungan Pajak**

    - Input pajak dalam format Rupiah atau Persen (%)
    - Toggle switch untuk memilih tipe pajak
    - Perhitungan otomatis pajak dari subtotal
    - Validasi maksimal 100% untuk pajak persen

5. **Perhitungan Kembalian**

    - Otomatis menghitung kembalian pembayaran
    - Display kembalian secara real-time saat input jumlah bayar
    - Format Rupiah untuk kemudahan membaca
    - Validasi jumlah bayar harus >= total

6. **Nomor Meja**

    - Input nomor meja untuk transaksi dine-in (opsional)
    - Tersimpan di database untuk tracking

7. **Catatan Transaksi**
    - Field textarea untuk catatan khusus transaksi
    - Opsional, tidak wajib diisi
    - Tersimpan di database

### D. MANAJEMEN TRANSAKSI

1. **Kode Transaksi Unik**

    - Generate kode otomatis format: TRX-YYYYMMDD-XXXX
    - XXXX adalah counter increment per hari
    - Reset counter setiap hari baru
    - Mencegah duplikasi kode transaksi

2. **Detail Transaksi**

    - Simpan detail lengkap setiap transaksi
    - Relasi one-to-many dengan transaction_items
    - Data kasir yang melayani
    - Timestamp created_at dan updated_at

3. **Riwayat Penjualan**

    - List semua transaksi menggunakan DataTables
    - Server-side processing untuk performa optimal
    - Pagination dan sorting
    - Search functionality

4. **View Detail Transaksi**

    - Lihat detail transaksi lengkap dalam modal atau halaman terpisah
    - Informasi produk yang dibeli dengan quantity dan harga
    - Informasi pembayaran (metode, jumlah bayar, kembalian)
    - Informasi kasir yang melayani
    - Tanggal dan waktu transaksi

5. **Cetak Struk Transaksi**

    - Tombol cetak struk tersedia di halaman detail transaksi
    - Cetak ulang struk transaksi yang sudah pernah dilakukan
    - Format struk thermal printer 80mm
    - Menampilkan informasi lengkap:
        - Header toko (nama, alamat, telepon dari setting)
        - Kode transaksi dan tanggal/waktu
        - Kasir yang melayani
        - List item yang dibeli (nama produk, qty, harga, subtotal)
        - Subtotal, pajak, dan total pembayaran
        - Jumlah bayar dan kembalian
        - Metode pembayaran yang digunakan
        - Nomor meja (jika ada)
        - Catatan (jika ada)
        - Footer dengan ucapan terima kasih
    - Print dialog browser untuk pilih printer
    - Dapat dicetak berkali-kali sesuai kebutuhan

6. **Export Data**
    - Export transaksi ke format Excel
    - Export transaksi ke format PDF
    - Menggunakan Yajra DataTables export functionality
    - Filter berdasarkan tanggal untuk export

### E. PENGATURAN SISTEM

1. **Setting Aplikasi**

    - Nama toko (untuk display dan struk transaksi)
    - Alamat toko (untuk struk transaksi)
    - Nomor telepon (untuk struk transaksi)
    - Setting lainnya yang bersifat global

2. **Kustomisasi**
    - Setting dapat diubah dari dashboard admin
    - Form update setting dengan validasi
    - Auto-reload setting setelah update
    - Setting diterapkan langsung di seluruh aplikasi

### F. RESPONSIVE DESIGN

1. **Mobile-First Approach**

    - Optimized untuk smartphone (viewport kecil)
    - Touch-friendly button dan interaction
    - Floating cart button di mobile
    - Mobile cart panel slide-up

2. **Desktop View**

    - Sticky cart panel untuk desktop
    - Grid layout 2 kolom (produk + cart)
    - Lebih banyak informasi terlihat sekaligus
    - Hover effects untuk better UX

3. **Touch-Friendly**

    - Button dengan ukuran minimal 44x44px
    - Spacing yang cukup antar elemen interaktif
    - Swipe gesture support untuk mobile cart
    - Tap highlight yang jelas

4. **Dark Mode Support**
    - Toggle dark mode (jika diimplementasikan)
    - Dark color palette yang konsisten
    - Readability tetap optimal di mode gelap
    - Auto-detect system preference

## ALUR SISTEM

### ALUR 1: LOGIN DAN AUTENTIKASI

Langkah 1: User mengakses aplikasi

-   User membuka browser dan mengakses URL aplikasi
-   Sistem mendeteksi user belum login
-   Redirect otomatis ke halaman login

Langkah 2: Login Page

-   User melihat form login dengan field email dan password
-   User memasukkan credential (email dan password)
-   User menekan tombol "Login"

Langkah 3: Validasi Credentials

-   Sistem memvalidasi format email
-   Sistem mengecek email terdaftar di database
-   Sistem memverifikasi password (dengan hash comparison)
-   Jika valid, buat session untuk user
-   Jika tidak valid, tampilkan error message

Langkah 4: Redirect berdasarkan Role

-   Jika role = Admin, redirect ke Dashboard Admin
-   Jika role = Kasir, redirect ke Halaman Kasir (POS)
-   Session tersimpan untuk autentikasi selanjutnya

### ALUR 2: TRANSAKSI PENJUALAN (KASIR)

Langkah 1: Kasir Login

-   Kasir login dengan akun yang memiliki role "Kasir"
-   Sistem validasi dan redirect ke halaman POS

Langkah 2: Tampil Halaman POS

-   Load semua produk dari database
-   Load kategori produk
-   Tampilkan dalam grid layout
-   Inisialisasi keranjang belanja kosong

Langkah 3: Pilih Kategori (Opsional)

-   Kasir dapat memilih kategori untuk filter produk
-   Klik tab kategori tertentu
-   Produk ter-filter hanya yang sesuai kategori
-   Atau pilih "Semua" untuk tampilkan semua produk

Langkah 4: Pilih Produk

-   Kasir melihat card produk dengan gambar, nama, harga, stok
-   Kasir klik tombol "Tambah ke Keranjang" pada produk yang dipilih
-   JavaScript menangkap event click

Langkah 5: Produk Masuk Keranjang

-   Sistem cek apakah produk sudah ada di keranjang
-   Jika sudah ada, tambah quantity (+1)
-   Jika belum ada, tambahkan produk baru dengan quantity = 1
-   Validasi stok: jika quantity melebihi stok, tampilkan alert
-   Update tampilan keranjang
-   Update visual indicator pada card produk (border highlight)

Langkah 6: Atur Jumlah (Quantity)

-   Kasir dapat mengatur quantity dengan tombol +/-
-   Tombol + menambah quantity (max = stok tersedia)
-   Tombol - mengurangi quantity (min = 1)
-   Jika quantity dikurangi jadi 0, item dihapus dari keranjang
-   Tombol X untuk langsung hapus item
-   Update subtotal otomatis setiap perubahan

Langkah 7: Klik "Proses Pesanan"

-   Kasir klik tombol "Proses Pesanan" di cart panel
-   Validasi: keranjang tidak boleh kosong
-   Jika kosong, tombol disable
-   Jika ada item, buka modal pembayaran

Langkah 8: Modal Pembayaran Terbuka

-   Modal overlay muncul dengan backdrop blur
-   Form pembayaran ditampilkan
-   Menampilkan ringkasan item yang dibeli
-   Tampilkan subtotal dari semua item

Field yang tersedia:
a. Metode Pembayaran

-   Radio button: Tunai, QRIS, Debit, Transfer
-   Default: Tunai (pre-selected)
-   Wajib dipilih salah satu

b. Jumlah Pembayaran

-   Input number dengan format Rupiah
-   Auto-format saat user mengetik
-   Wajib diisi
-   Harus >= total yang harus dibayar

c. Pajak

-   Toggle untuk pilih tipe: Rupiah atau Persen
-   Jika Rupiah: input langsung nilai pajak
-   Jika Persen: input persen, sistem hitung otomatis ke Rupiah
-   Opsional (boleh 0)

d. Nomor Meja

-   Input text untuk nomor meja
-   Opsional, untuk transaksi dine-in
-   Tidak wajib diisi

e. Catatan

-   Textarea untuk catatan khusus
-   Opsional
-   Bisa berisi request khusus customer

Langkah 9: Sistem Menghitung Otomatis

-   Subtotal = SUM (harga produk × quantity) untuk semua item
-   Pajak = nilai yang diinput (atau hasil perhitungan dari persen)
-   Total = Subtotal + Pajak
-   Kembalian = Jumlah Bayar - Total
-   Tampilkan kembalian real-time saat user input jumlah bayar
-   Jika jumlah bayar < total, kembalian tidak ditampilkan (kurang bayar)

Langkah 10: Klik "Bayar Sekarang"

-   Kasir klik tombol "Bayar Sekarang"
-   JavaScript validasi form:
    -   Metode pembayaran harus dipilih
    -   Jumlah bayar harus diisi
    -   Jumlah bayar harus >= total
-   Jika validasi gagal, tampilkan error message
-   Jika validasi sukses, submit form ke backend

Langkah 11: Validasi Backend

-   Laravel menerima POST request
-   Validasi semua input:
    -   Metode pembayaran harus valid (tunai/qris/debit/transfer)
    -   Items tidak boleh kosong
    -   Quantity harus > 0
    -   Jumlah bayar harus >= total
-   Loop setiap item untuk cek stok:
    -   Ambil data produk dari database
    -   Cek stok produk >= quantity yang dipesan
    -   Jika stok kurang, return error dengan nama produk
-   Hitung ulang total di backend (security):
    -   Hitung subtotal dari database, bukan dari input
    -   Validasi pajak
    -   Validasi total

Langkah 12: Jika Valid, Simpan Transaksi
Database Transaction dimulai:

a. Simpan ke tabel `transactions`:

-   Generate kode transaksi unik (TRX-YYYYMMDD-XXXX)
-   Simpan user_id (kasir yang melayani)
-   Simpan transaction_code
-   Simpan subtotal, tax, total
-   Simpan payment_method, payment_amount, change_amount
-   Simpan table_number dan notes (jika ada)
-   Simpan timestamp created_at

b. Simpan ke tabel `transaction_items` (loop untuk setiap item):

-   Simpan transaction_id
-   Simpan product_id dan product_name (snapshot)
-   Simpan product_price (snapshot harga saat transaksi)
-   Simpan quantity
-   Simpan subtotal (price × quantity)

c. Update stok produk (loop untuk setiap item):

-   Kurangi stock di tabel `products`
-   stock = stock - quantity
-   Update updated_at

Database Transaction commit (semua berhasil disimpan)

Langkah 13: Redirect ke Halaman Kasir

-   Set session flash message: success
-   Redirect ke route('home') - halaman kasir
-   HTTP status 302 redirect

Langkah 14: Transaksi Selesai

-   Halaman kasir dimuat ulang dengan success message
-   Keranjang belanja sudah kosong dan ter-reset otomatis
-   Kasir dapat langsung melakukan transaksi baru
-   Data transaksi tersimpan dan dapat dilihat di menu riwayat transaksi
-   Admin dapat melihat transaksi di dashboard dan mencetak struk jika diperlukan

### ALUR 3: MANAJEMEN PRODUK (ADMIN)

Langkah 1: Admin Login

-   Admin login dengan akun yang memiliki role "Admin"
-   Sistem validasi dan redirect ke Dashboard Admin

Langkah 2: Dashboard Admin

-   Tampil dashboard dengan menu navigasi
-   Menu: Dashboard, Produk, Kategori, User, Transaksi, Setting
-   Statistik penjualan (jika ada)

Langkah 3: Menu Produk
Admin mengakses menu "Produk":

a. Lihat List Produk (DataTables):

-   Tabel dengan kolom: No, Gambar, Nama, Kategori, Harga, Stok, Aksi
-   Server-side processing untuk data banyak
-   Pagination otomatis
-   Search box untuk cari produk
-   Sorting per kolom

b. Tambah Produk Baru:

-   Klik tombol "Tambah Produk"
-   Form modal atau halaman baru terbuka
-   Input fields:
    -   Nama Produk (required)
    -   Kategori (dropdown, required)
    -   Harga (number, required)
    -   Stok (number, required)
    -   Gambar (file upload, optional)
-   Validasi input
-   Submit form
-   Laravel validasi dan simpan ke database
-   Upload dan resize gambar jika ada
-   Success message dan redirect/reload table

c. Edit Produk:

-   Klik tombol "Edit" pada row produk
-   Form ter-populate dengan data existing
-   User ubah data yang ingin diupdate
-   Submit form
-   Laravel validasi dan update database
-   Update gambar jika ada upload baru
-   Success message dan reload table

d. Hapus Produk:

-   Klik tombol "Hapus" pada row produk
-   Konfirmasi dialog muncul (SweetAlert)
-   Jika confirm, kirim DELETE request
-   Laravel soft delete produk (update deleted_at)
-   Success message dan reload table
-   Produk tidak tampil di list, tapi data tetap di database

Langkah 4: Produk Langsung Tersedia

-   Setelah tambah/edit produk
-   Produk langsung muncul di halaman kasir
-   Kasir dapat langsung menjual produk baru
-   Filter kategori otomatis update jika ada kategori baru

### ALUR 4: MANAJEMEN KATEGORI (ADMIN)

Langkah 1: Admin Login

-   Admin login dan masuk ke Dashboard Admin

Langkah 2: Menu Kategori

a. Lihat List Kategori:

-   Tabel dengan kolom: No, Nama Kategori, Jumlah Produk, Aksi
-   Pagination dan search

b. Tambah Kategori Baru:

-   Klik tombol "Tambah Kategori"
-   Form input nama kategori
-   Submit dan simpan ke database
-   Success message

c. Edit Kategori:

-   Klik tombol "Edit"
-   Update nama kategori
-   Submit dan update database

d. Hapus Kategori:

-   Klik tombol "Hapus"
-   Validasi: kategori tidak boleh punya produk
-   Jika ada produk, tampilkan error
-   Jika tidak ada produk, hapus kategori
-   Success message

Langkah 3: Kategori Muncul di Halaman Kasir

-   Setelah tambah kategori
-   Tab kategori otomatis muncul di halaman kasir
-   Kasir dapat filter produk berdasarkan kategori baru

### ALUR 5: LAPORAN TRANSAKSI (ADMIN)

Langkah 1: Admin Login

-   Admin login dan masuk ke Dashboard Admin

Langkah 2: Menu Transaksi

a. Lihat Semua Transaksi (DataTables):

-   Tabel dengan kolom: No, Kode, Tanggal, Kasir, Total, Status, Aksi
-   Server-side processing
-   Pagination, search, sorting

b. Filter Berdasarkan Tanggal:

-   Date range picker
-   Filter transaksi dari tanggal X sampai Y
-   Submit filter
-   Table update dengan data hasil filter

c. View Detail Transaksi:

-   Klik tombol "Detail" pada row transaksi
-   Modal atau halaman detail terbuka
-   Tampilkan info lengkap transaksi (lihat detail di Langkah 3)

d. Cetak Struk Transaksi:

-   Tombol "Cetak Struk" tersedia di halaman detail transaksi
-   Klik tombol cetak akan membuka print window
-   Print window menampilkan format struk thermal 80mm
-   Struk berisi informasi lengkap transaksi
-   Print dialog browser muncul untuk memilih printer
-   Admin/Kasir dapat mencetak ulang struk kapan saja diperlukan
-   Berguna untuk permintaan cetak ulang dari customer
-   Dapat dicetak berkali-kali tanpa batasan

e. Export ke Excel/PDF:

-   Klik tombol "Export Excel" atau "Export PDF"
-   Yajra DataTables generate file
-   Browser download file otomatis
-   File berisi data transaksi sesuai filter

Langkah 3: Detail Transaksi Menampilkan

Informasi yang ditampilkan:

-   Kode transaksi (TRX-YYYYMMDD-XXXX)
-   Tanggal dan waktu transaksi
-   Kasir yang melayani (nama user)
-   List produk yang dibeli:
    -   Nama produk
    -   Quantity
    -   Harga satuan (snapshot)
    -   Subtotal
-   Metode pembayaran yang digunakan
-   Subtotal (total sebelum pajak)
-   Pajak (jika ada)
-   Total yang harus dibayar
-   Jumlah yang dibayar customer
-   Kembalian
-   Nomor meja (jika ada)
-   Catatan (jika ada)

## TEKNOLOGI YANG DIGUNAKAN

### BACKEND

1. **Laravel 12**

    - Framework PHP modern dan powerful
    - Eloquent ORM untuk database interaction
    - Blade templating engine
    - Migration untuk version control database
    - Middleware untuk security dan authorization
    - Request validation
    - Session management

2. **MySQL**

    - Relational database management system
    - Tabel: users, roles, permissions, categories, products, transactions, transaction_items, settings, setting_items
    - Relasi: one-to-many, many-to-many
    - Index untuk optimasi query
    - Foreign key constraints

3. **Spatie Permission**

    - Package Laravel untuk role dan permission management
    - Mendefinisikan role: Admin, Kasir
    - Assign permission ke role
    - Middleware: role, permission
    - Helper methods: hasRole(), can(), dll

4. **Intervention Image**
    - Package untuk image processing
    - Resize image saat upload
    - Maintain aspect ratio
    - Convert format image
    - Optimasi ukuran file

### FRONTEND

1. **TailwindCSS 3**

    - Utility-first CSS framework
    - Responsive design utilities
    - Dark mode support
    - Custom color palette
    - JIT (Just-In-Time) compiler
    - Purge unused CSS untuk production

2. **Alpine.js**

    - Lightweight JavaScript framework
    - Reactive data binding
    - Component-based architecture
    - Directive: x-data, x-show, x-if, x-for
    - Event handling
    - Minimal bundle size

3. **Blade Template**

    - Laravel templating engine
    - Template inheritance (@extends, @section)
    - Component dan slot
    - Control structures (@if, @foreach)
    - CSRF protection (@csrf)
    - Old input (@old)

4. **Vite**
    - Modern frontend build tool
    - Fast HMR (Hot Module Replacement)
    - Optimized production build
    - Asset bundling
    - CSS preprocessing (PostCSS)
    - JavaScript bundling

### LIBRARY TAMBAHAN

1. **Yajra DataTables**

    - Server-side DataTables untuk Laravel
    - Handle large dataset efficiently
    - Ajax pagination
    - Sorting dan searching
    - Export Excel, PDF, CSV
    - Customizable columns

2. **Laravel Debugbar**

    - Development debugging tool
    - Query logging dan profiling
    - Request/response inspection
    - Timeline dan memory usage
    - Exception handling
    - Hanya untuk development environment

3. **SweetAlert2**
    - Beautiful alert dan confirmation dialog
    - Customizable design
    - Promise-based API
    - Animation support
    - Toast notification
    - Replace default browser alert

## STRUKTUR DATABASE

### Tabel: users

-   id (primary key)
-   name (varchar)
-   email (varchar, unique)
-   email_verified_at (timestamp, nullable)
-   password (varchar, hashed)
-   remember_token (varchar, nullable)
-   created_at (timestamp)
-   updated_at (timestamp)

Relasi:

-   hasMany transactions
-   belongsToMany roles (via model_has_roles)

### Tabel: roles

-   id (primary key)
-   name (varchar, unique)
-   guard_name (varchar)
-   created_at (timestamp)
-   updated_at (timestamp)

Relasi:

-   belongsToMany users (via model_has_roles)
-   belongsToMany permissions (via role_has_permissions)

### Tabel: categories

-   id (primary key)
-   name (varchar)
-   created_at (timestamp)
-   updated_at (timestamp)
-   deleted_at (timestamp, nullable) - soft delete

Relasi:

-   hasMany products

### Tabel: products

-   id (primary key)
-   category_id (foreign key to categories)
-   name (varchar)
-   image (varchar, nullable)
-   price (decimal)
-   stock (integer)
-   created_at (timestamp)
-   updated_at (timestamp)
-   deleted_at (timestamp, nullable) - soft delete

Relasi:

-   belongsTo category
-   hasMany transaction_items

### Tabel: transactions

-   id (primary key)
-   user_id (foreign key to users)
-   transaction_code (varchar, unique)
-   subtotal (decimal)
-   tax (decimal)
-   total (decimal)
-   payment_method (enum: tunai, qris, debit, transfer)
-   payment_amount (decimal)
-   change_amount (decimal)
-   table_number (varchar, nullable)
-   notes (text, nullable)
-   created_at (timestamp)
-   updated_at (timestamp)

Relasi:

-   belongsTo user
-   hasMany transaction_items

### Tabel: transaction_items

-   id (primary key)
-   transaction_id (foreign key to transactions)
-   product_id (foreign key to products)
-   product_name (varchar) - snapshot
-   product_price (decimal) - snapshot
-   quantity (integer)
-   subtotal (decimal)
-   created_at (timestamp)
-   updated_at (timestamp)

Relasi:

-   belongsTo transaction
-   belongsTo product

### Tabel: settings

-   id (primary key)
-   group (varchar)
-   created_at (timestamp)
-   updated_at (timestamp)

Relasi:

-   hasMany setting_items

### Tabel: setting_items

-   id (primary key)
-   setting_id (foreign key to settings)
-   key (varchar)
-   value (text, nullable)
-   created_at (timestamp)
-   updated_at (timestamp)

Relasi:

-   belongsTo setting

## INSTALASI DAN SETUP

### Prasyarat

Sebelum instalasi, pastikan komputer Anda sudah terinstall:

-   PHP versi 8.2 atau lebih tinggi
-   Composer (Dependency Manager untuk PHP)
-   Node.js dan NPM (untuk frontend build)
-   MySQL atau MariaDB (Database server)
-   Web browser modern (Chrome, Firefox, Edge, Safari)

### Langkah Instalasi

**Langkah 1: Clone Repository**
Buka terminal/command prompt, kemudian jalankan:

```
git clone https://github.com/JunedSetiawan/waroenk-kasir.git
cd waroenk-kasir
```

**Langkah 2: Install Dependencies Backend**
Install semua package PHP yang dibutuhkan:

```
composer install
```

Proses ini akan download dan install semua dependency Laravel dan package lainnya yang terdaftar di composer.json

**Langkah 3: Install Dependencies Frontend**
Install semua package Node.js yang dibutuhkan:

```
npm install
```

Proses ini akan download dan install TailwindCSS, Vite, dan package frontend lainnya.

**Langkah 4: Environment Configuration**
Copy file environment example menjadi file .env:

```
cp .env.example .env
```

Jika command di atas tidak berfungsi (terutama di Windows), lakukan copy manual:

-   Buka folder project di file explorer
-   Copy file ".env.example"
-   Paste di folder yang sama
-   Rename hasil paste menjadi ".env"

**Langkah 5: Konfigurasi Database**
Buka file .env dengan text editor (Notepad++, VS Code, dll), kemudian cari bagian database dan sesuaikan dengan konfigurasi database lokal Anda:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kasir_waroenk
DB_USERNAME=root
DB_PASSWORD=
```

Penjelasan:

-   DB_CONNECTION: Tipe database (mysql)
-   DB_HOST: Host database (localhost = 127.0.0.1)
-   DB_PORT: Port MySQL (default 3306)
-   DB_DATABASE: Nama database yang akan dibuat
-   DB_USERNAME: Username MySQL (default root)
-   DB_PASSWORD: Password MySQL (kosongkan jika tidak ada password)

Setelah konfigurasi .env, buat database di MySQL:

-   Buka phpMyAdmin atau MySQL console
-   Buat database baru dengan nama "kasir_waroenk" (sesuai DB_DATABASE)

**Langkah 6: Generate Application Key**
Generate key unik untuk enkripsi aplikasi:

```
php artisan key:generate
```

Command ini akan generate random string dan otomatis update APP_KEY di file .env

**Langkah 7: Migrasi Database dan Seeding**
Jalankan migration untuk membuat struktur tabel dan seeding untuk mengisi data awal:

```
php artisan migrate --seed
```

Proses yang terjadi:

1. Laravel membuat semua tabel di database berdasarkan file migration
2. Laravel menjalankan seeder untuk mengisi data awal:
    - Role dan Permission (Admin, Kasir)
    - User default (admin, kasir1, kasir2)
    - Setting aplikasi
    - Data sample kategori dan produk (jika ada)

**Langkah 8: Jalankan Aplikasi**
Jalankan development server:

```
composer run dev
```

Command ini akan menjalankan dua proses sekaligus:

1. php artisan serve - Laravel development server (backend)
2. npm run dev - Vite development server (frontend build)

Tunggu beberapa saat hingga proses selesai.

**Langkah 9: Akses Aplikasi**
Setelah proses selesai, Anda akan melihat output di terminal yang menampilkan URL aplikasi, biasanya:

```
Laravel development server started: http://127.0.0.1:8000
```

Buka browser dan akses URL tersebut: http://127.0.0.1:8000

**Langkah 10: Login dengan Akun Default**
Gunakan salah satu akun berikut untuk login:

Admin:

-   Email: admin@warung.com
-   Password: password
-   Akses: Full access (Dashboard, Produk, Kategori, User, Transaksi, Setting)

Kasir 1:

-   Email: kasir1@warung.com
-   Password: password
-   Akses: Point of Sale (POS) dan Riwayat Transaksi

Kasir 2:

-   Email: kasir2@warung.com
-   Password: password
-   Akses: Point of Sale (POS) dan Riwayat Transaksi

## TROUBLESHOOTING

### Masalah Umum dan Solusi

**1. Error: "composer: command not found"**
Solusi: Install Composer terlebih dahulu dari https://getcomposer.org/

**2. Error: "npm: command not found"**
Solusi: Install Node.js dari https://nodejs.org/

**3. Error: "SQLSTATE[HY000] [1045] Access denied"**
Solusi:

-   Cek konfigurasi database di file .env
-   Pastikan username dan password MySQL benar
-   Pastikan MySQL service sedang running

**4. Error: "Base table or view not found"**
Solusi:

-   Pastikan sudah menjalankan: php artisan migrate
-   Cek koneksi database di .env
-   Pastikan database sudah dibuat di MySQL

**5. Error: "Mix manifest does not exist"**
Solusi:

-   Jalankan: npm install
-   Jalankan: npm run dev
-   Pastikan Vite process berjalan

**6. Error: "Class 'X' not found"**
Solusi:

-   Jalankan: composer dump-autoload
-   Clear cache: php artisan cache:clear
-   Clear config: php artisan config:clear

**7. Gambar produk tidak muncul**
Solusi:

-   Jalankan: php artisan storage:link
-   Pastikan folder storage/app/public memiliki permission yang benar

**8. Permission denied saat upload gambar**
Solusi:

-   Chmod folder storage: chmod -R 775 storage
-   Chmod folder bootstrap/cache: chmod -R 775 bootstrap/cache

## KESIMPULAN

Aplikasi Kasir Waroenk adalah solusi Point of Sale (POS) yang lengkap dan modern untuk kebutuhan warung, toko, atau restoran kecil. Dengan fitur-fitur yang komprehensif mulai dari manajemen produk, sistem kasir yang user-friendly, hingga laporan transaksi yang detail, aplikasi ini dapat membantu meningkatkan efisiensi operasional bisnis Anda.

Dibangun dengan teknologi terkini seperti Laravel 12 dan TailwindCSS, aplikasi ini menawarkan performa yang optimal, keamanan yang terjamin, dan antarmuka yang responsif di berbagai perangkat. Sistem role-based access control memastikan bahwa setiap user hanya dapat mengakses fitur sesuai dengan kewenangannya. Dan validasi stok real-time dan perhitungan otomatis membantu mencegah kesalahan dalam transaksi.

Dengan dokumentasi yang lengkap ini, diharapkan Anda dapat memahami, menginstal, dan menggunakan aplikasi Kasir Waroenk dengan baik. Aplikasi ini bersifat open source dan dapat dikustomisasi sesuai dengan kebutuhan spesifik bisnis Anda.

---

Dokumen ini dibuat pada: 31 Oktober 2025
Versi Aplikasi: 1.0
Framework: Laravel 12
Developer: JunedSetiawan
GitHub: https://github.com/JunedSetiawan/waroenk-kasir
