<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * @property int $referee_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property ?string $referee_code VARCHAR(10) NULL,
 * @property string $referee_name VARCHAR(200) NOT NULL,
 * @property Collection<int, GameMatch> $gameMatches
 * @property Collection<int, MatchResult> $results
 */
class Referee extends Model
{
    protected $table = 'game_referees';
    public $timestamps = false;
    protected $primaryKey = 'referee_id';

    public function gameMatches(): HasManyThrough
    {
        return $this->hasManyThrough(GameMatch::class, MatchReferee::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(MatchResult::class, 'referee_id');
    }
}
