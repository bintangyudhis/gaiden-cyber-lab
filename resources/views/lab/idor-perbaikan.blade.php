@extends('layouts.app')
@section('content')
<p><a href="/lab/idor">Kembali ke modul</a></p>
<h1>Perbaikan: {{ $module->title }}</h1>

<div class="card">
<h3>Kenapa rentan</h3>
<p>Detail faktur diambil hanya dari id di URL. Server tidak pernah bertanya
apakah faktur itu milik pengguna yang sedang masuk, jadi id yang mudah ditebak
berurutan membuka data semua peserta. Menyembunyikan tautan di halaman daftar
tidak menolong, karena penyerang mengetik URL-nya langsung.</p>
<pre>@verbatim// RENTAN: jangan ditiru di aplikasi nyata
$invoice = LabInvoice::findOrFail($id);@endverbatim</pre>
</div>

<div class="card">
<h3>Cara memperbaiki</h3>
<p>Cari data di dalam ruang milik pengguna sendiri, lalu periksa policy
kepemilikan. Di Laravel dua lapis ini murah dan jelas dibaca saat audit.</p>
<pre>@verbatim// AMAN: dibatasi pemilik, lalu policy
$invoice = $request->user()->invoices()->findOrFail($id);
$this->authorize('view', $invoice);@endverbatim
<p class="muted">Jawaban 404 untuk data orang lain lebih baik daripada 403,
karena 403 membocorkan bahwa data itu ada. UUID atau id acak hanya
memperlambat tebakan, bukan pengganti cek kepemilikan di server.</p>
</div>
@endsection
