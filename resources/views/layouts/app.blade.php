<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'Gaiden Cyber Lab' }}</title>
<link rel="stylesheet" href="/css/lab.css">
</head>
<body>
<nav>
  <a class="brand" href="/">Gaiden Cyber Lab</a>
  @auth
    <a href="/dashboard">Modul</a>
    <a href="/scoreboard">Scoreboard</a>
    <span class="muted">{{ auth()->user()->name }} ({{ auth()->user()->totalPoints() }} poin)</span>
    <form method="post" action="/logout" style="display:inline">@csrf<button class="ghost" type="submit">Keluar</button></form>
  @else
    <a href="/login">Masuk</a>
    <a href="/register">Daftar</a>
  @endauth
</nav>
<main class="wrap">
@if(session('status'))<div class="card">{{ session('status') }}</div>@endif
@yield('content')
</main>
</body>
</html>
