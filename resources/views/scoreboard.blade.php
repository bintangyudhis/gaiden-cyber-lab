@extends('layouts.app')
@section('content')
<h1>Scoreboard</h1>
<div class="card">
<table>
<tr><th>Peringkat</th><th>Peserta</th><th>Modul selesai</th><th>Poin</th></tr>
@foreach($rows as $i => $row)
<tr>
  <td>{{ $i + 1 }}</td>
  <td>{{ $row->name }}</td>
  <td>{{ $row->completions_count }}</td>
  <td>{{ (int) $row->completions_sum_points_awarded }}</td>
</tr>
@endforeach
</table>
</div>
@endsection
