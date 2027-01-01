@extends('layouts.app')
@section('content')
<h1>Daftar peserta</h1>
<div class="card">
<form method="post" action="/register">
@csrf
<label>Nama</label>
<input type="text" name="name" value="{{ old('name') }}" required>
<label>Email</label>
<input type="email" name="email" value="{{ old('email') }}" required>
<label>Kata sandi</label>
<input type="password" name="password" required>
<label>Ulangi kata sandi</label>
<input type="password" name="password_confirmation" required>
@if($errors->any())<p style="color:var(--bad)">{{ $errors->first() }}</p>@endif
<button type="submit">Daftar</button>
</form>
</div>
@endsection
