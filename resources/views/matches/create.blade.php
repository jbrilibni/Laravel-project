@extends('adminlte::page')
@section('title','Tambah Pertandingan')

@section('content')
<form action="{{ route('matches.store') }}" method="POST">
@csrf

<div class="form-group">
    <label>Tim Kandang</label>
    <select name="home_team_id" class="form-control" required>
        @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Tim Tandang</label>
    <select name="away_team_id" class="form-control" required>
        @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Tanggal</label>
    <input type="date" name="match_date" class="form-control" required>
</div>

<button class="btn btn-success">Simpan</button>
</form>
@endsection
