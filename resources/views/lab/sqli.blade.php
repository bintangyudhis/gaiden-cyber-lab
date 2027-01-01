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
<p class="muted">Tantangan: pencarian hanya boleh menampilkan produk publik.
Coba ubah logika query lewat kolom pencarian supaya produk internal ikut tampil,
misalnya dengan menutup string lalu menambah kondisi OR yang selalu benar.</p>
@else
<p class="muted">Versi aman memakai parameter binding. Payload yang tadi berhasil
sekarang diperlakukan sebagai teks pencarian biasa dan tidak mengubah query.</p>
@endif
<form method="get" action="/lab/sql-injection{{ $mode === 'aman' ? '/aman' : '' }}">
  <label>Cari produk</label>
  <input type="text" name="q" value="{{ $keyword }}" placeholder="misal: kopi">
  <button type="submit">Cari</button>
</form>
</div>

@if($keyword !== '')
<div class="card">
<h3>Hasil pencarian</h3>
@if(count($products) === 0)
  <p class="muted">Tidak ada produk yang cocok.</p>
@else
<table>
<tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Publik</th></tr>
@foreach($products as $product)
<tr>
  <td>{{ $product->name }}</td>
  <td>{{ $product->category }}</td>
  <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
  <td>{{ $product->is_public ? 'ya' : 'tidak' }}</td>
</tr>
@endforeach
</table>
@endif
</div>
@endif

<div class="card">
@if($mode === 'rentan')
  <a class="btn ghost" href="/lab/sql-injection/aman">Lihat versi aman</a>
@else
  <a class="btn ghost" href="/lab/sql-injection">Kembali ke versi rentan</a>
@endif
  <a class="btn ghost" href="/lab/sql-injection/perbaikan">Halaman perbaikan</a>
  <form method="post" action="/lab/sql-injection/selesai" style="display:inline">
    @csrf
    <button type="submit">Tandai selesai</button>
  </form>
</div>
@endsection
