@extends('layouts.app')
@section('content')
<p><a href="/lab/ssrf-lokal">Kembali ke modul</a></p>
<h1>Perbaikan: {{ $module->title }}</h1>

<div class="card">
<h3>Kenapa rentan</h3>
<p>Fitur pratinjau mengambil URL pilihan pengguna dari sisi server.
Server berada di jaringan yang sama dengan layanan internal, jadi
penyerang meminjam posisi server untuk membaca layanan yang tidak
pernah diekspos ke publik. Itulah SSRF, server-side request forgery.</p>
<pre>@verbatim// RENTAN: jangan ditiru di aplikasi nyata
$response = Http::get($request->input('url'));@endverbatim</pre>
</div>

<div class="card">
<h3>Cara memperbaiki</h3>
<p>Pakai daftar izin, bukan daftar larangan. Di lab ini daftar izinnya
host localhost dan path publik lab saja, diperiksa sebelum request
dibuat. Di aplikasi nyata daftar izin biasanya berisi domain mitra
yang memang perlu diambil.</p>
<pre>@verbatim// AMAN: periksa daftar izin dulu, baru ambil
$error = $guard->check($url, safeMode: true);
if ($error !== null) {
    return back()->withErrors($error);
}
$response = Http::timeout(3)->get($url);@endverbatim
<p class="muted">Hal lain yang perlu dijaga di aplikasi nyata: resolusi
DNS yang berubah setelah pemeriksaan, redirect ke alamat internal,
skema selain http dan https, dan timeout supaya server tidak digantung.
Memblokir kata internal saja tidak cukup, penyerang selalu punya
ejaan lain.</p>
</div>
@endsection
