# Catatan modul: SQL Injection

## Skenario

Pencarian produk hanya boleh menampilkan produk publik. Versi rentan
menggabungkan kata kunci langsung ke string SQL, sehingga peserta bisa
menutup string pencarian dan menyisipkan logika sendiri sampai produk
internal ikut tampil.

## Bukti yang dicari

Satu pencarian di versi rentan yang menampilkan baris berkategori internal,
lalu pencarian yang sama di versi aman yang tidak menampilkan apa pun.
Payload cukup yang paling kecil untuk membuktikan logika query berubah,
tidak perlu mengambil data lain.

## Perbaikan

Parameter binding lewat Eloquent atau query builder. Input tidak pernah
menjadi bagian struktur query. Detail kode ada di halaman perbaikan modul.

## Pelajaran defensive

Validasi input dan hak akses database minimal adalah lapis tambahan.
Yang menutup celahnya adalah binding, bukan daftar kata terlarang.
