@extends('adminlte::page')
@section('title','Data Tim')

@section('content')
<a href="{{ route('teams.create') }}" class="btn btn-primary mb-2">Tambah Tim</a>

<table class="table table-bordered">
    <tr>
        <th>Nama Tim</th>
        <th>Kota</th>
        <th>Aksi</th>
    </tr>
    @foreach($teams as $team)
    <tr>
        <td>{{ $team->name }}</td>
        <td>{{ $team->city }}</td>
        <td>
            <a href="{{ route('teams.edit',$team) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('teams.destroy',$team) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
