@extends('adminlte::page')
@section('title','Input Skor')

@section('content')
<h5>{{ $match->homeTeam->name }} vs {{ $match->awayTeam->name }}</h5>

<form action="{{ route('matches.storeScore',$match) }}" method="POST">
@csrf

{{-- INPUT SKOR --}}
<div class="form-group">
    <label>Gol {{ $match->homeTeam->name }}</label>
    <input type="number" name="home_score" class="form-control"
           value="{{ $match->score->home_score ?? 0 }}">
</div>

<div class="form-group">
    <label>Gol {{ $match->awayTeam->name }}</label>
    <input type="number" name="away_score" class="form-control"
           value="{{ $match->score->away_score ?? 0 }}">
</div>

<hr>

{{-- INPUT PENCETAK GOL HOME --}}
<h5>Pencetak Gol Tim {{ $match->homeTeam->name }}</h5>
<select name="home_scorer_id" class="form-control">
   <option value="">-- pilih pemain --</option>
   @foreach ($match->homeTeam->players as $p)
      <option value="{{ $p->id }}">{{ $p->name }}</option>
   @endforeach
</select>

<input type="number" name="home_scorer_goals"
       placeholder="Jumlah Gol"
       class="form-control mt-2">

<hr>

{{-- INPUT PENCETAK GOL AWAY --}}
<h5>Pencetak Gol Tim {{ $match->awayTeam->name }}</h5>
<select name="away_scorer_id" class="form-control">
   <option value="">-- pilih pemain --</option>
   @foreach ($match->awayTeam->players as $p)
      <option value="{{ $p->id }}">{{ $p->name }}</option>
   @endforeach
</select>

<input type="number" name="away_scorer_goals"
       placeholder="Jumlah Gol"
       class="form-control mt-2">

<hr>

<button class="btn btn-primary mt-3">Simpan Skor</button>
</form>
@endsection
