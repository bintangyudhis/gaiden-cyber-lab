@extends('layouts.app')
@section('content')
<p><a href="/dashboard">Kembali ke modul</a></p>
<h1>{{ $module->title }}</h1>
<span class="tag">{{ $module->owasp_category }}</span>
<span class="tag">{{ $module->points }} poin</span>
@if($mode === 'rentan')<span class="tag bad">versi rentan</span>@else<span class="tag good">versi aman</span>@endif

<div class="card">
<p>{{ $module->description }}</p>
@if($mode === 'rentan')
<p class="muted">Tantangan: tulis komentar berisi HTML, misalnya tag b atau img
dengan atribut onerror, lalu lihat komentar itu dirender apa adanya untuk semua
pengunjung halaman ini. Itulah stored XSS: payload tersimpan di database.</p>
@else
<p class="muted">Versi aman meng-escape output. Komentar yang sama sekarang tampil
sebagai teks biasa, tag HTML-nya tidak dijalankan browser.</p>
@endif
<form method="post" action="/lab/stored-xss/komentar">
  @csrf
  <input type="hidden" name="mode" value="{{ $mode }}">
  <label>Nama</label>
  <input type="text" name="author_name" required>
  <label>Komentar</label>
  <textarea name="body" rows="3" required></textarea>
  <button type="submit">Kirim komentar</button>
</form>
</div>

<div class="card">
<h3>Buku tamu</h3>
@foreach($comments as $comment)
  <p><strong>{{ $comment->author_name }}</strong><br>
  @if($mode === 'rentan')
    {{-- SENGAJA RENTAN (lab): HTML mentah tanpa escaping. --}}
    {!! $comment->body !!}
  @else
    {{ $comment->body }}
  @endif
  </p>
@endforeach
</div>

<div class="card">
@if($mode === 'rentan')
  <a class="btn ghost" href="/lab/stored-xss/aman">Lihat versi aman</a>
@else
  <a class="btn ghost" href="/lab/stored-xss">Kembali ke versi rentan</a>
@endif
  <a class="btn ghost" href="/lab/stored-xss/perbaikan">Halaman perbaikan</a>
  <form method="post" action="/lab/stored-xss/selesai" style="display:inline">
    @csrf
    <button type="submit">Tandai selesai</button>
  </form>
</div>
@endsection
