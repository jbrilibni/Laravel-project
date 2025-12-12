<?php

namespace App\Http\Controllers;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;

class PlayerController extends Controller
{
      public function index()
    {
        $players = Player::with('team')->get();
        return view('players.index', compact('players'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('players.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required',
            'position' => 'required',
            'number' => 'required|integer'
        ]);

        Player::create($request->all());

        return redirect()->route('players.index')
            ->with('success','Pemain berhasil ditambahkan');
    }

    public function edit(Player $player)
    {
        $teams = Team::all();
        return view('players.edit', compact('player','teams'));
    }

    public function update(Request $request, Player $player)
    {
        $request->validate([
            'team_id' => 'required|exists:teams,id',
            'name' => 'required',
            'position' => 'required',
            'number' => 'required|integer'
        ]);

        $player->update($request->all());

        return redirect()->route('players.index')
            ->with('success','Pemain berhasil diupdate');
    }

    public function destroy(Player $player)
    {
        $player->delete();
        return redirect()->route('players.index')
            ->with('success','Pemain berhasil dihapus');
    }
}
