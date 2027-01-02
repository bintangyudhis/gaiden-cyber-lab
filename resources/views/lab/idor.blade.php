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
<p class="muted">Tantangan: buka salah satu fakturmu, perhatikan angka id di URL,
lalu ganti angka itu dengan id lain. Kalau faktur peserta lain ikut terbuka,
itulah IDOR: server percaya id dari pengguna tanpa memeriksa pemiliknya.</p>
@else
<p class="muted">Versi aman mencari faktur di dalam milikmu sendiri dan memeriksa
policy kepemilikan. Id faktur peserta lain menjawab 404, seolah faktur itu
tidak ada.</p>
@endif
</div>

<div class="card">
<h3>Faktur milikmu</h3>
@if($invoices->isEmpty())
<p class="muted">Belum ada faktur untuk akunmu. Jalankan seeder lab untuk data dummy.</p>
@else
<table>
<tr><th>Nomor</th><th>Barang</th><th>Total</th><th>Status</th><th></th></tr>
@foreach($invoices as $invoice)
<tr>
  <td>{{ $invoice->number }}</td>
  <td>{{ $invoice->item }}</td>
  <td>{{ $invoice->amountFormatted() }}</td>
  <td>{{ $invoice->status }}</td>
  <td><a href="/lab/idor{{ $mode === 'aman' ? '/aman' : '' }}/faktur/{{ $invoice->id }}">Lihat</a></td>
</tr>
@endforeach
</table>
@endif
</div>

<div class="card">
@if($mode === 'rentan')
  <a class="btn ghost" href="/lab/idor/aman">Lihat versi aman</a>
@else
  <a class="btn ghost" href="/lab/idor">Kembali ke versi rentan</a>
@endif
  <a class="btn ghost" href="/lab/idor/perbaikan">Halaman perbaikan</a>
  <form method="post" action="/lab/idor/selesai" style="display:inline">
    @csrf
    <button type="submit">Tandai selesai</button>
  </form>
</div>
@endsection
