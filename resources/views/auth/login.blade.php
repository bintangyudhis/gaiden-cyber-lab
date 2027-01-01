@extends('layouts.app')
@section('content')
<h1>Masuk</h1>
<div class="card">
<form method="post" action="/login">
@csrf
<label>Email</label>
<input type="email" name="email" value="{{ old('email') }}" required>
<label>Kata sandi</label>
<input type="password" name="password" required>
@if($errors->any())<p style="color:var(--bad)">{{ $errors->first() }}</p>@endif
<button type="submit">Masuk</button>
</form>
<p class="muted">Akun demo lokal: peserta@lab.local / password. Admin: admin@lab.local / password.</p>
</div>
@endsection
