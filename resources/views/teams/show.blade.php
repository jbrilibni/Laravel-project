@extends('adminlte::page')
@section('title','Detail Tim')

@section('content')
<h4>{{ $team->name }}</h4>
<p>Total Gol Tim: <strong>{{ $totalGoals }}</strong></p>

<table class="table table-bordered">
<tr>
    <th>Nama</th>
    <th>Posisi</th>
    <th>Gol</th>
</tr>

@foreach($team->players as $p)
<tr>
    <td>{{ $p->name }}</td>
    <td>{{ $p->position }}</td>
    <td>{{ $p->goals }}</td>
</tr>
@endforeach
</table>
@endsection
