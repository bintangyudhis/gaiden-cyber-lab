@extends('layouts.app')
@section('content')
<p><a href="/lab/stored-xss">Kembali ke modul</a></p>
<h1>Perbaikan: {{ $module->title }}</h1>

<div class="card">
<h3>Kenapa rentan</h3>
<p>Komentar pengguna ditampilkan dengan sintaks raw Blade, jadi HTML dan script
di dalam komentar ikut dirender browser setiap pengunjung. Karena komentar
tersimpan di database, serangan ini menyerang semua yang membuka halaman,
bukan hanya penulisnya.</p>
<pre>@verbatim&lt;!-- RENTAN: jangan ditiru di aplikasi nyata --&gt;
{!! $comment->body !!}@endverbatim</pre>
</div>

<div class="card">
<h3>Cara memperbaiki</h3>
<p>Escape output secara bawaan. Di Blade, kurung kurawal ganda sudah meng-escape
HTML menjadi entitas, sehingga tag tampil sebagai teks dan tidak dijalankan.</p>
<pre>@verbatim&lt;!-- AMAN: output ter-escape --&gt;
{{ $comment->body }}@endverbatim</pre>
<p class="muted">Kalau aplikasi memang harus menerima HTML kaya, saring dengan
pustaka sanitizer yang terawat seperti HTMLPurifier dan pakai daftar izin tag,
jangan membuat penyaring sendiri dengan regex. Header Content-Security-Policy
bisa jadi lapis pertahanan tambahan, bukan pengganti escaping.</p>
</div>
@endsection
