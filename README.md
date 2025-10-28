Instalasi Dan Setup Project

git clone https://github.com/JunedSetiawan/waroenk-kasir.git
cd waroenk-kasir

open terminal

-   composer install
-   npm i
-   cp .env.example .env atau kalo ga bisa copy paste aja rename ke .env
-   konfigurasi database sesuaikan pada yang di lokal laptop kalian
-   php artisan key:generate
-   php artisan migrate --seed
-   composer run dev

tunggu beberapa saat

buka di browser url yang muncul pada command "composer run dev" yang port "..:8000"

admin@warung.com (role admin)
kasir1@warung.com (role kasir)
kasir2@warung.com (role kasir)
password semua user adalah "password"
