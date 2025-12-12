<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use App\Models\Team;
use App\Models\Score;
use App\Models\Standing;
use App\Models\GoalScorer;
use App\Models\Player;
use Illuminate\Http\Request;

class MatchController extends Controller
{
    public function index()
    {
        $matches = MatchModel::with(['homeTeam','awayTeam','score'])->get();
        return view('matches.index', compact('matches'));
    }

    public function create()
    {
        $teams = Team::all();
        return view('matches.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'home_team_id' => 'required|different:away_team_id',
            'away_team_id' => 'required',
            'match_date' => 'required|date'
        ]);

        MatchModel::create($request->all());

        return redirect()->route('matches.index')
            ->with('success','Jadwal pertandingan ditambahkan');
    }

    public function edit(MatchModel $match)
    {
        $teams = Team::all();
        return view('matches.edit', compact('match','teams'));
    }

    public function update(Request $request, MatchModel $match)
    {
        $match->update($request->all());

        return redirect()->route('matches.index')
            ->with('success','Data pertandingan diupdate');
    }

    // halaman input skor
    public function score(MatchModel $match)
    {
        return view('matches.score', compact('match'));
    }

    // simpan skor
    public function storeScore(Request $request, MatchModel $match)
    {
        $request->validate([
            'home_score' => 'required|integer',
            'away_score' => 'required|integer',
        ]);

        // Simpan skor pertandingan
        Score::updateOrCreate(
            ['match_id' => $match->id],
            [
                'home_score' => $request->home_score,
                'away_score' => $request->away_score
            ]
        );

        /* --------------------------
           Simpan Pencetak Gol HOME
        -------------------------- */
        if ($request->home_scorer_id && $request->home_scorer_goals > 0) {
            GoalScorer::create([
                'match_id' => $match->id,
                'player_id' => $request->home_scorer_id,
                'goals' => $request->home_scorer_goals,
            ]);

            $player = Player::find($request->home_scorer_id);
            $player->goals += $request->home_scorer_goals;
            $player->save();
        }

        /* --------------------------
           Simpan Pencetak Gol AWAY
        -------------------------- */
        if ($request->away_scorer_id && $request->away_scorer_goals > 0) {
            GoalScorer::create([
                'match_id' => $match->id,
                'player_id' => $request->away_scorer_id,
                'goals' => $request->away_scorer_goals,
            ]);

            $player = Player::find($request->away_scorer_id);
            $player->goals += $request->away_scorer_goals;
            $player->save();
        }

        // Update klasemen
        $this->updateStanding(
            $match->home_team_id,
            $match->away_team_id,
            $request->home_score,
            $request->away_score
        );

        return redirect()->route('matches.index')
            ->with('success','Skor berhasil disimpan');
    }

    private function updateStanding($homeId, $awayId, $homeScore, $awayScore)
    {
        $home = Standing::firstOrCreate(['team_id' => $homeId]);
        $away = Standing::firstOrCreate(['team_id' => $awayId]);

        $home->played++;
        $away->played++;

        $home->goals_for += $homeScore;
        $home->goals_against += $awayScore;

        $away->goals_for += $awayScore;
        $away->goals_against += $homeScore;

        if ($homeScore > $awayScore) {
            $home->win++;
            $home->points += 3;
            $away->lose++;
        } elseif ($homeScore < $awayScore) {
            $away->win++;
            $away->points += 3;
            $home->lose++;
        } else {
            $home->draw++;
            $away->draw++;
            $home->points += 1;
            $away->points += 1;
        }

        $home->goal_difference = $home->goals_for - $home->goals_against;
        $away->goal_difference = $away->goals_for - $away->goals_against;

        $home->save();
        $away->save();
    }
}
