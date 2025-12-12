@extends('adminlte::page')
@section('title','Data Pemain')

@section('content')
<a href="{{ route('players.create') }}" class="btn btn-primary mb-3">Tambah Pemain</a>

<table class="table table-bordered">
    <tr>
        <th>Nama</th>
        <th>Tim</th>
        <th>Posisi</th>
        <th>No</th>
        <th>Aksi</th>
    </tr>
    @foreach($players as $player)
    <tr>
        <td>{{ $player->name }}</td>
        <td>{{ $player->team->name }}</td>
        <td>{{ $player->position }}</td>
        <td>{{ $player->number }}</td>
        <td>
            <a href="{{ route('players.edit',$player) }}" class="btn btn-warning btn-sm">Edit</a>
            <form action="{{ route('players.destroy',$player) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
