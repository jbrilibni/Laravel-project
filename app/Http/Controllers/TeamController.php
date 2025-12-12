<?php

namespace App\Http\Controllers;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::all();
        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        return view('teams.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'city' => 'nullable'
        ]);

        Team::create($request->all());

        return redirect()->route('teams.index')
                         ->with('success','Team berhasil ditambahkan');
    }

    public function edit(Team $team)
    {
        return view('teams.edit', compact('team'));
    }

    public function update(Request $request, Team $team)
    {
        $team->update($request->all());

        return redirect()->route('teams.index')
                         ->with('success','Team berhasil diupdate');
    }

    public function destroy(Team $team)
    {
        $team->delete();
        return redirect()->route('teams.index')
                         ->with('success','Team dihapus');
    }

    public function show(Team $team)
    {
    $team->load('players');
    $totalGoals = $team->players->sum('goals');

    return view('teams.show', compact('team','totalGoals'));
    }

}
