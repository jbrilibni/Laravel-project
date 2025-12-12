@extends('adminlte::page')
@section('title','Top Skor Liga')

@section('content')
<table class="table table-striped">
<tr>
    <th>#</th>
    <th>Nama</th>
    <th>Tim</th>
    <th>Gol</th>
</tr>

@foreach($players as $i => $p)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $p->name }}</td>
    <td>{{ $p->team->name }}</td>
    <td><strong>{{ $p->goals }}</strong></td>
</tr>
@endforeach
</table>
@endsection
