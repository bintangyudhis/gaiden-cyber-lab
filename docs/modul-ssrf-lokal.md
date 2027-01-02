# Catatan modul: SSRF ke layanan tiruan lokal

## Skenario

Fitur pratinjau URL mengambil alamat pilihan peserta dari sisi server.
Versi rentan mengizinkan path localhost apa pun, termasuk layanan
internal tiruan di /internal/layanan yang tidak ditautkan dari halaman
mana pun. Isi layanan itu dummy, meniru data internal yang seharusnya
tidak bisa dijangkau pengguna.

## Batas keras modul ini

Fetcher hanya boleh menyentuh localhost di kedua mode. Host lain,
skema selain http dan https, dan URL berkredensial ditolak di kode
oleh SsrfGuard sebelum request dibuat. Tidak ada mode yang bisa
diarahkan ke host orang lain.

## Bukti yang dicari

Isi layanan internal tiruan kembali ke halaman pratinjau versi rentan,
lalu URL yang sama ditolak di versi aman sementara info publik lab
tetap bisa diambil.

## Perbaikan

Daftar izin host dan path yang diperiksa sebelum request, timeout
pendek, dan di aplikasi nyata perhatian ke redirect serta resolusi
DNS ulang. Detail kode ada di halaman perbaikan modul.

## Pelajaran defensive

Server yang mengambil URL pengguna adalah proksi yang bisa dipinjam
penyerang. Perlakuannya sama seperti endpoint publik: daftar izin
ketat, bukan daftar larangan yang selalu ketinggalan satu ejaan.
