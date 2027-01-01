@extends('layouts.app')
@section('content')
<p><a href="/lab/sql-injection">Kembali ke modul</a></p>
<h1>Perbaikan: {{ $module->title }}</h1>

<div class="card">
<h3>Kenapa rentan</h3>
<p>Input pengguna digabung langsung ke string SQL. Penyerang bisa menutup string
dengan tanda kutip, lalu menyisipkan logika SQL sendiri, misalnya kondisi yang
selalu benar, sehingga filter produk publik ikut terlewati.</p>
<pre>// RENTAN: jangan ditiru di aplikasi nyata
$sql = "SELECT * FROM lab_products
        WHERE is_public = 1 AND name LIKE '%{$keyword}%'";
$products = DB::select($sql);</pre>
</div>

<div class="card">
<h3>Cara memperbaiki</h3>
<p>Pisahkan query dari data memakai parameter binding. Database menerima struktur
query dan nilai input secara terpisah, jadi input tidak pernah bisa mengubah
logika query, apa pun isinya.</p>
<pre>// AMAN: Eloquent dengan parameter binding
$products = LabProduct::where('is_public', true)
    ->where('name', 'like', '%'.$keyword.'%')
    ->get();

// AMAN: query builder mentah pun bisa, asal binding
$products = DB::select(
    'SELECT * FROM lab_products WHERE is_public = 1 AND name LIKE ?',
    ['%'.$keyword.'%']
);</pre>
<p class="muted">Catatan tambahan: validasi input dan hak akses database seminimal
mungkin tetap berguna sebagai lapis pertahanan, tapi keduanya bukan pengganti
parameter binding.</p>
</div>
@endsection
