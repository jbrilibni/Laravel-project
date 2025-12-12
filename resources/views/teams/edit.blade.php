@extends('adminlte::page')
@section('title','Edit Tim')

@section('content')
<form action="{{ route('teams.update',$team) }}" method="POST">
@csrf
@method('PUT')
<div class="form-group">
    <label>Nama Tim</label>
    <input type="text" name="name" class="form-control" value="{{ $team->name }}">
</div>
<div class="form-group">
    <label>Kota</label>
    <input type="text" name="city" class="form-control" value="{{ $team->city }}">
</div>
<button class="btn btn-primary">Update</button>
</form>
@endsection
