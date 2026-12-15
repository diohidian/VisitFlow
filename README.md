1. Inisiasi Backend dan frontend
<!-- inisiasi Backend -->
Sebelum itu jangan lupa nyalakan mysql nya

```bash
cd Backend
composer install # install package
```
# Buat file .env di global copy isi dari .env.example pindahkan ke .env lalu uncoment
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=laravel
# DB_USERNAME=root
# DB_PASSWORD=

```bash
php artisan migrate --seed #migrate sekaligus seeding
php artisan serve #jalankan backend
```

<!-- inisiasi frontend -->
```bash
cd frontend
npm install # install package
npm run dev # jalankan frontend
```
<!-- akun demo -->
ini akun demonya
```bash
Email	    dio@gmail.com
Password	password
Role	    Admin
```

2. Keputusan Teknis
<!-- Backend — Laravel (PHP) -->
Saya memilih Laravel karena struktur foldernya rapi dan mudah dipahami. Laravel juga sudah punya ekosistem yang lengkap untuk membangun REST API

<!-- Frontend — Next.js (TypeScript) -->
Untuk frontend, saya pakai Next.js versi TypeScript. TypeScript membantu saya menangkap error lebih awal saat coding, terutama ketika berurusan dengan bentuk data dari API. Next.js sendiri cocok untuk arsitektur yang memisahkan frontend dan backend

<!-- Database -->
Untuk project ini saya paka database mysql karena saya rasa  untuk project ini membutuhkan data yang konsisten dan beberapa relasi jadi database sql lebih cocok

<!-- API Architecture -->
Menggunakan REST API dengan HTTP methods:
-GET untuk mengambil data.
-POST untuk membuat rencana kunjungan.
-PUT untuk memperbarui status.
-DELETE untuk menghapus activity.
dan juga untuk komunikasi dari frontend dan backend saya pakai Library Axios

3. Batasan yang diketahui
-Dummy Data: Data Entity dan User masih menggunakan data seed fiktif buat pengujian

-Local Environment: Aplikasi dirancang untuk berjalan di lingkungan lokal dan belum melalui proses deployment production.

-Limited Master Data Management: Pengelolaan master Entity masih terbatas pada data yang tersedia di database.

-No Advanced Reporting: Aplikasi juga belum menyediakan fitur laporan atau analisis statistik kunjungan.

4. data seed
<!-- data seed -->
Untuk data seed saya sudah menerapkannya di seeder jadi tinggal jalankan yang  di backend

```bash
php artisan migrate --seed
```

5. minimal pengujian
<!-- minimal pengujian -->
minimal pengujian untuk aturan bisnis di project yaitu 14 pengujian adn saya sudah menambahkan beberapa pengujian di sana

6. PETUNJUK DEMO
<!-- PETUNJUK DEMO -->
Untuk akun yang belum login saya membatasi banyak feature yaitu
-feature tambah kunjungan
-feature edit status
-feature delete
-feminimal pengujianature liat api etitas
-feature liat api sales

jadi hak yang hanya bisa akun yang belum login dapatkan yaitu hanya berada di beranda, memantau daftar kunjungan dan status activity

ini akun demonya
```bash
Email	    dio@gmail.com
Password	password
Role	    Admin
```

7. Penggunaan AI 
Saya pakai AI dalam proses pengembangan proyek ini, dengan estimasi sekitar 65% bantuan AI. Penggunaannya terbagi sebagai berikut:

-Asisten penulisan UI (prototype frontend): AI membantu saya menuliskan prototype tampilan halaman, komponen form, tabel daftar kunjungan, filter, dan empty state. Setelah itu saya rapikan sendiri, sesuaikan dengan kebutuhan, dan hubungkan ke API.

-Perapian kode: AI membantu merapikan kode saya yang keliru atau kurang rapi, terutama di bagian struktur komponen dan penamaan variabel.

-Koneksi frontend ke API & database: Proses menghubungkan frontend ke endpoint backend, serta seluruh fungsi database (migrasi, seeder, relasi model, query filter), saya kerjakan sendiri. AI hanya membantu merapikan kode yang sudah saya tulis.

-Untuk fungsi yang di buat saya buat semua tapi AI yang merapihkan, mengkoreksi dan membantu memprediksi

Jadi, AI lebih berperan sebagai coding assistant untuk mempercepat penulisan UI dan merapikan kode, sedangkan logika bisnis, arsitektur API, dan fungsi database saya rancang dan kerjakan sendiri.