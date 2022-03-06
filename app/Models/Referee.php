<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Relation;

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
    protected $primaryKey = 'referee_id';

    public function getMatchesAttribute()
    {
        return $this->gameMatches;
    }

    public function gameMatches(): Relation
    {
        return $this->pivotRelation(GameMatch::class, MatchReferee::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(MatchResult::class);
    }
}
