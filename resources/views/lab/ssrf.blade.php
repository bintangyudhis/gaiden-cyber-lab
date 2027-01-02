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
<p class="muted">Tantangan: fitur pratinjau ini mengambil URL dari server,
bukan dari browsermu. Coba minta server mengambil layanan internal tiruan
di <code>http://127.0.0.1:8000/internal/layanan</code> dan lihat isinya
kembali ke halaman ini. Sesuaikan port dengan server labmu.</p>
@else
<p class="muted">Versi aman hanya mengizinkan path publik lab. URL layanan
internal yang sama sekarang ditolak sebelum server mengambil apa pun.</p>
@endif
<form method="post" action="/lab/ssrf-lokal{{ $mode === 'aman' ? '/aman' : '' }}/ambil">
  @csrf
  <label>URL yang diambil server</label>
  <input type="text" name="url" required
         value="{{ $result['url'] ?? 'http://127.0.0.1:8000/lab/ssrf-lokal/publik/info' }}">
  <button type="submit">Ambil dari server</button>
</form>
<p class="muted">Host di luar localhost selalu ditolak di kedua mode.
Lab ini tidak menyentuh host lain.</p>
</div>

@if($result)
<div class="card">
<h3>Hasil pengambilan</h3>
<p><code>{{ $result['url'] }}</code></p>
<pre>{{ $result['body'] }}</pre>
</div>
@endif

<div class="card">
@if($mode === 'rentan')
  <a class="btn ghost" href="/lab/ssrf-lokal/aman">Lihat versi aman</a>
@else
  <a class="btn ghost" href="/lab/ssrf-lokal">Kembali ke versi rentan</a>
@endif
  <a class="btn ghost" href="/lab/ssrf-lokal/perbaikan">Halaman perbaikan</a>
  <form method="post" action="/lab/ssrf-lokal/selesai" style="display:inline">
    @csrf
    <button type="submit">Tandai selesai</button>
  </form>
</div>
@endsection
