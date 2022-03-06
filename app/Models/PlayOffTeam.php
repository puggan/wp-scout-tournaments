<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $playoffs_team_id
 * @property int $playoff_id
 * @property int $playoffs_team_position
 * @property ?int $team_id
 * @see PlayOff
 * @see Team
 */
class PlayOffTeam extends Pivot
{
    protected $table = 'game_playoffs_teams';
    protected $primaryKey = 'playoffs_team_id';
    public $timestamps = false;

    protected $attributes = [
        'playoffs_team_id' => null,
        'playoffs_team_position' => null,
    ];
}
