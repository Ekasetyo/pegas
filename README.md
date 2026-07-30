* untuk akses menu admin, jalankan migrasi dan seeder yang ada di dalam file. (akun demo admin dan password ada pada file DatabaseSeeder.php)
* untuk akses menu user siahkan buat akun dengan email masing masing dan verifikasi akun melalui gmail.
* penjelasan dan guide pada menu user sudah tersedia pada menu user di bagian menu bantuan.


langkah awal setelah clone project ini:
1. Buka terminal di kode editor (shell, commandpromt, bash, dll) lalu arahkan ke web>pegas
2. Jalankan "composer install" untuk mengunduh semua library laravel.
3. Jalankan "npm install" untuk mengunduh semua library vite.
4. Jalankan "npm run build"
5. Jalankan "cp .env.example .env"
6. Jalankan "php artisan key:generate"
7. Jalankan "php artian migrate" (Untuk membuat tabel database)
8. Jalankan "php artisan db:seed" (Untuk mengisi akun demo menu admin)
9. Jalankan "php artisan storage:link"

Untuk menjalankan web, lakukan langkah berikut:
1. Setelah menyelesaikan langkah awal, masuk ke folder flask melalui terminal lalu ketikan python app.py
2. setelah flask berhasil jalan selanjutnya, buat terminal baru dan masuk kefolder pegas lalu ketikan php artisan serve.
3. akses alamat ip yang tersedia pada php artisan serve.

* Sebagai sample data untuk melakukan prediksi, gunakan Data_Latih_Prophet.xlsx untuk melakukan prediksi di menu prediksi didalam menu user.
* pastikan indikator antara web dan flask berhasil terhubung. Indikator ini ada pada menu prediksi didalam menu user
