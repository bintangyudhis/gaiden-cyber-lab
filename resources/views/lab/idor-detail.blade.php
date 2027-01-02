@extends('layouts.app')
@section('content')
<p><a href="/lab/idor{{ $mode === 'aman' ? '/aman' : '' }}">Kembali ke daftar faktur</a></p>
<h1>Faktur {{ $invoice->number }}</h1>
@if($mode === 'rentan')<span class="tag bad">versi rentan</span>@else<span class="tag good">versi aman</span>@endif
@if($invoice->user_id !== auth()->id())
<span class="tag bad">ini faktur peserta lain</span>
@endif

<div class="card">
<table>
<tr><th>Pemilik</th><td>{{ $invoice->owner->name }} ({{ $invoice->owner->email }})</td></tr>
<tr><th>Barang</th><td>{{ $invoice->item }}</td></tr>
<tr><th>Total</th><td>{{ $invoice->amountFormatted() }}</td></tr>
<tr><th>Status</th><td>{{ $invoice->status }}</td></tr>
<tr><th>Catatan</th><td>{{ $invoice->note }}</td></tr>
</table>
@if($invoice->user_id !== auth()->id())
<p class="muted">Kamu baru saja membaca data milik peserta lain hanya dengan
mengganti id di URL. Di aplikasi nyata ini kebocoran data pelanggan.</p>
@endif
</div>
@endsection
