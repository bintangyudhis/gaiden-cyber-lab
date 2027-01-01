@extends('layouts.app')
@section('content')
<h1>Gaiden Cyber Lab</h1>
<p>Lab keamanan web untuk belajar sisi offensive dan defensive dalam satu tempat.
Tiap modul punya versi rentan untuk dicoba diserang, versi aman untuk dibandingkan,
dan halaman perbaikan yang menjelaskan kode rentan lawan kode aman.</p>

<div class="warn">
<strong>Peringatan lab.</strong> Aplikasi ini sengaja dibuat rentan untuk latihan.
Jalankan hanya di localhost atau jaringan terisolasi milikmu sendiri.
Jangan pernah deploy ke internet, jangan arahkan serangan ke sistem orang lain.
Semua data di sini data dummy.
</div>

<div class="grid">
@foreach($modules as $module)
  <div class="card">
    <span class="tag">{{ $module->owasp_category }}</span>
    <span class="tag">{{ $module->difficulty }}</span>
    <span class="tag">{{ $module->points }} poin</span>
    <h3>{{ $module->title }}</h3>
    <p class="muted">{{ $module->description }}</p>
    @auth
      <a class="btn" href="/lab/{{ $module->slug }}">Buka modul</a>
    @else
      <a class="btn" href="/login">Masuk untuk latihan</a>
    @endauth
  </div>
@endforeach
</div>
@endsection
