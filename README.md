# Gaiden Cyber Lab

Lab keamanan web untuk belajar cyber security sisi offensive dan defensive
dalam satu tempat. Tiap modul punya versi rentan untuk dicoba diserang,
versi aman untuk dibandingkan, dan halaman perbaikan yang menjelaskan kode
rentan lawan kode aman. Peserta yang menyelesaikan modul dapat poin dan
masuk scoreboard.

Proyek ini bagian dari Fase 3 program GitHub saya, dibangun dari nol dengan
Laravel 13, Filament 5, dan Sanctum. Struktur modulnya mengikuti pola lab
terbuka yang sudah dikenal luas seperti DVWA dan OWASP Juice Shop, tanpa
menyalin kode mereka.

## Peringatan keras

Aplikasi ini **sengaja dibuat rentan** untuk latihan.

- Jalankan hanya di localhost atau jaringan terisolasi milikmu sendiri.
- Jangan pernah deploy ke internet atau hosting publik.
- Jangan arahkan serangan, payload, atau scanner ke sistem orang lain.
- Semua data di lab ini data dummy, bukan data pengguna asli.

Kalau kamu menemukan lab ini terpasang di server publik, itu kesalahan
konfigurasi pemiliknya, bukan undangan untuk menyerang.

## Modul yang sudah ada

| Modul | Kategori OWASP | Poin | Isi |
|---|---|---|---|
| SQL Injection pada pencarian produk | A03:2025 Injection | 100 | Bypass filter produk publik lewat query mentah, lalu perbaikan dengan parameter binding |
| Stored XSS pada buku tamu | A03:2025 Injection | 100 | Komentar HTML mentah yang tersimpan, lalu perbaikan dengan escaping output |
| Broken Access Control dan IDOR pada faktur | A01:2025 Broken Access Control | 100 | Ganti id faktur di URL untuk membaca faktur peserta lain, lalu perbaikan dengan policy kepemilikan |
| SSRF ke layanan tiruan lokal | A10:2025 Server-Side Request Forgery | 150 | Pratinjau URL mengambil layanan internal tiruan, lalu perbaikan dengan daftar izin host dan path |

Modul berikutnya mengikuti OWASP Top 10 2025, daftarnya ada di issue repo ini.

## Cara menjalankan di lokal

Butuh PHP 8.3 dan Composer.

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8000
```

Bind ke 127.0.0.1 itu wajib, supaya lab tidak bisa diakses dari jaringan lain.
Buka http://127.0.0.1:8000 di browser.

Akun demo lokal dari seeder:

- Peserta: peserta@lab.local / password
- Peserta lain (sasaran modul IDOR): korban@lab.local / password
- Admin panel Filament di /admin: admin@lab.local / password

Ganti kata sandi demo kalau mesinmu dipakai orang lain. Seeder menolak jalan
di environment production.

## Cek konfigurasi

```bash
php artisan lab:cek-konfigurasi
```

Perintah ini memeriksa konfigurasi keamanan dasar aplikasi ini sendiri,
misalnya APP_ENV, APP_DEBUG, dan flag cookie sesi. Ia tidak menyentuh
host lain.

## Tes

```bash
php artisan test
```

Tes membuktikan tiga hal: versi rentan memang bisa dieksploitasi di lab,
versi aman menolak payload yang sama, dan poin scoreboard hanya diberikan
satu kali per modul.

## API

API v1 memakai token Sanctum dan hanya membaca progres peserta sendiri:

- `GET /api/v1/me` profil dan total poin
- `GET /api/v1/modules` daftar modul dan status selesai

Tidak ada endpoint untuk memindai atau menyerang host mana pun, dan memang
tidak akan ada.

## Struktur singkat

- `app/Http/Controllers/Lab/` controller modul, kode rentan ditandai jelas
- `resources/views/lab/` tampilan modul dan halaman perbaikan
- `database/seeders/` peran, akun demo, modul, data dummy
- `tests/Feature/` tes jalur rentan, aman, scoreboard, dan header

## Lisensi

MIT. Pakai untuk belajar, dan pakai dengan bertanggung jawab.
