@extends('adminlte::page')
@section('title','Tambah Pemain')

@section('content')
<form action="{{ route('players.store') }}" method="POST">
@csrf

<div class="form-group">
    <label>Tim</label>
    <select name="team_id" class="form-control" required>
        <option value="">-- Pilih Tim --</option>
        @foreach($teams as $team)
            <option value="{{ $team->id }}">{{ $team->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Nama Pemain</label>
    <input type="text" name="name" class="form-control" required>
</div>

<div class="form-group">
    <label>Posisi</label>
    <input type="text" name="position" class="form-control" required>
</div>

<div class="form-group">
    <label>No Punggung</label>
    <input type="number" name="number" class="form-control" required>
</div>

<button class="btn btn-success">Simpan</button>
</form>
@endsection
