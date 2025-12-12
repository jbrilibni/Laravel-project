@extends('adminlte::page')
@section('title','Klasemen Liga')

@section('content')
<table class="table table-bordered text-center">
<tr>
    <th>#</th>
    <th>Tim</th>
    <th>M</th>
    <th>W</th>
    <th>D</th>
    <th>L</th>
    <th>GF</th>
    <th>GA</th>
    <th>SG</th>
    <th>P</th>
</tr>

@foreach($standings as $i => $s)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $s->team->name }}</td>
    <td>{{ $s->played }}</td>
    <td>{{ $s->won }}</td>
    <td>{{ $s->draw }}</td>
    <td>{{ $s->lost }}</td>
    <td>{{ $s->goals_for }}</td>
    <td>{{ $s->goals_against }}</td>
    <td>{{ $s->goal_difference }}</td>
    <td><strong>{{ $s->points }}</strong></td>
</tr>
@endforeach
</table>
@endsection
