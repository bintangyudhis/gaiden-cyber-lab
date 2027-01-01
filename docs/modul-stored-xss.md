# Catatan modul: Stored XSS

## Skenario

Buku tamu menyimpan komentar peserta. Versi rentan menampilkan komentar
dengan HTML mentah, jadi tag dan script di dalam komentar dijalankan
browser setiap pengunjung. Karena tersimpan di database, ini stored XSS,
bukan reflected.

## Bukti yang dicari

Satu komentar berisi HTML sederhana yang dirender apa adanya di versi
rentan, lalu komentar yang sama tampil sebagai teks biasa di versi aman.
Cukup buktikan rendering, tidak perlu payload yang mengambil data sesi.

## Perbaikan

Escape output secara bawaan dengan kurung kurawal ganda Blade. Kalau HTML
kaya memang dibutuhkan, pakai sanitizer terawat dengan daftar izin tag.
Detail kode ada di halaman perbaikan modul.

## Pelajaran defensive

Data dari pengguna selalu dianggap teks sampai terbukti sebaliknya.
Content-Security-Policy membantu sebagai lapis tambahan, bukan pengganti
escaping.
