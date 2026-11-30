# WebGIS BPBD Kota Bitung

Aplikasi WebGIS untuk analisis lokasi mitigasi bencana di Kota Bitung. Sistem menampilkan peta rawan bencana, menentukan tingkat risiko di lokasi pengguna, dan merekomendasikan titik evakuasi terdekat beserta rutenya.

## Fitur

- Peta interaktif dengan layer indeks bahaya berbagai jenis bencana
- Deteksi lokasi pengguna dan status risikonya
- Rekomendasi titik evakuasi terdekat dengan rute jalan kaki
- Informasi profil BPBD, berita, dokumen, dan galeri
- Panel admin untuk mengelola konten dan data peta

## Metode

- **Ray Casting** untuk mendeteksi posisi pengguna di dalam poligon wilayah dan zona risiko
- **Formula Haversine** untuk menghitung jarak ke titik evakuasi
- **Rapid Application Development (RAD)** sebagai metode pengembangan

## Teknologi

PHP, MySQL, Leaflet.js, Bootstrap, Composer

## Instalasi

1. Letakkan proyek di folder `htdocs` (XAMPP), lalu jalankan `composer install`.
2. Buat database `db_bpbd` dan impor file `db_bpbd(1).sql`.
3. Sesuaikan `BASEURL` dan konfigurasi database di `app/config/config.php`.
4. Buka `http://localhost/bpbd/public/` di browser.

## Penulis

Romeo Fernando Mikhael Dendeng, Teknik Informatika, Universitas Negeri Manado
