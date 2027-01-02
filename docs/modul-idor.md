# Catatan modul: Broken Access Control dan IDOR

## Skenario

Peserta punya daftar faktur sendiri. Detail faktur versi rentan diambil
hanya dari id di URL, tanpa memeriksa pemiliknya. Mengganti angka id
membuka faktur peserta lain lengkap dengan catatan pribadinya.

## Bukti yang dicari

Satu faktur milik peserta lain yang terbuka dari akun peserta demo,
lalu id yang sama menjawab 404 di versi aman. Cukup buktikan satu
faktur, tidak perlu mengunduh semua data.

## Perbaikan

Cari data di dalam ruang milik pengguna sendiri dan periksa policy
kepemilikan di server. Detail kode ada di halaman perbaikan modul.

## Pelajaran defensive

Autentikasi menjawab siapa kamu, otorisasi menjawab boleh atau tidak.
Keduanya wajib ada di setiap endpoint yang menyentuh data milik orang.
Id acak dan tautan yang disembunyikan bukan pengganti cek kepemilikan.
