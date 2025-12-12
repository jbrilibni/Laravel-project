@extends('adminlte::page')
@section('title','Tambah Tim')

@section('content')
<form action="{{ route('teams.store') }}" method="POST">
@csrf
<div class="form-group">
    <label>Nama Tim</label>
    <input type="text" name="name" class="form-control" required>
</div>
<div class="form-group">
    <label>Kota</label>
    <input type="text" name="city" class="form-control">
</div>
<button class="btn btn-success">Simpan</button>
</form>
@endsection
