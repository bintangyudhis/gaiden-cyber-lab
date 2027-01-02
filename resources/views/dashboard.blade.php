@extends('layouts.app')
@section('content')
<h1>Modul latihan</h1>
<p class="muted">Total poinmu: <strong>{{ $totalPoints }}</strong> dari {{ $maxPoints }} poin.
Modul selesai: <strong>{{ $doneCount }}</strong> dari {{ $totalModules }} modul.</p>
<div class="progress" role="progressbar" aria-valuenow="{{ $doneCount }}" aria-valuemin="0" aria-valuemax="{{ $totalModules }}">
  <div style="width: {{ $totalModules > 0 ? round($doneCount / $totalModules * 100) : 0 }}%"></div>
</div>
<div class="grid">
@foreach($modules as $module)
  <div class="card">
    <span class="tag">{{ $module->owasp_category }}</span>
    <span class="tag">{{ $module->difficulty }}</span>
    <span class="tag">{{ $module->points }} poin</span>
    @if(in_array($module->id, $doneIds))<span class="tag good">selesai</span>@endif
    <h3>{{ $module->title }}</h3>
    <p class="muted">{{ $module->description }}</p>
    <a class="btn" href="/lab/{{ $module->slug }}">Buka modul</a>
  </div>
@endforeach
</div>
@endsection
