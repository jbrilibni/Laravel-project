@extends('adminlte::page')
@section('title','Edit Pemain')

@section('content')
<form action="{{ route('players.update',$player) }}" method="POST">
@csrf @method('PUT')

<div class="form-group">
    <label>Tim</label>
    <select name="team_id" class="form-control">
        @foreach($teams as $team)
            <option value="{{ $team->id }}"
                {{ $team->id == $player->team_id ? 'selected' : '' }}>
                {{ $team->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Nama Pemain</label>
    <input type="text" name="name" class="form-control" value="{{ $player->name }}">
</div>

<div class="form-group">
    <label>Posisi</label>
    <input type="text" name="position" class="form-control" value="{{ $player->position }}">
</div>

<div class="form-group">
    <label>No Punggung</label>
    <input type="number" name="number" class="form-control" value="{{ $player->number }}">
</div>

<button class="btn btn-primary">Update</button>
</form>
@endsection
