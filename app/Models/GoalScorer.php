<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoalScorer extends Model
{
    protected $fillable = [
        'match_id',
        'player_id',
        'goals'
    ];

    public function player()
    {
        return $this->belongsTo(Player::class);
    }

    public function match()
    {
        return $this->belongsTo(MatchModel::class, 'match_id');
    }
}
