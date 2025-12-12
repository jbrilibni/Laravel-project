@extends('adminlte::page')
@section('title','Jadwal Pertandingan')

@section('content')
<a href="{{ route('matches.create') }}" class="btn btn-primary mb-3">Tambah Jadwal</a>

<table class="table table-bordered">
<tr>
    <th>Tanggal</th>
    <th>Pertandingan</th>
    <th>Skor</th>
    <th>Aksi</th>
</tr>
@foreach($matches as $match)
<tr>
    <td>{{ $match->match_date }}</td>
    <td>{{ $match->homeTeam->name }} vs {{ $match->awayTeam->name }}</td>
    <td>
        @if($match->score)
            {{ $match->score->home_score }} - {{ $match->score->away_score }}
        @else
            -
        @endif
    </td>
    <td>
        <a href="{{ route('matches.score',$match) }}" class="btn btn-success btn-sm">Input Skor</a>
    </td>
</tr>
@endforeach
</table>
@endsection
