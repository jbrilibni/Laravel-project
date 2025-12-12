<?php

namespace App\Http\Controllers;
use App\Models\Player;
use Illuminate\Http\Request;

class StatisticController extends Controller
{
    public function topScorer()
{
    $players = Player::with('team')
        ->orderByDesc('goals')
        ->limit(10)
        ->get();

    return view('statistics.top_scorer', compact('players'));
}
}
