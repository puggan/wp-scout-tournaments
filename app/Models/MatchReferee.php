<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $match_id BIGINT UNSIGNED NOT NULL
 * @property int $referee_id BIGINT UNSIGNED NOT NULL
 * @see GameMatch
 * @see Referee
 */
class MatchReferee extends Pivot
{
    protected $table = 'game_match_referees';
    public $timestamps = false;
}
