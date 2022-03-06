<?php

namespace App\Models;

use App\Enum\MatchType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * @property int $playoff_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property int $class_id BIGINT UNSIGNED NOT NULL,
 * @property string $playoff_name VARCHAR(200) NOT NULL,
 * @property int $team_count BIGINT UNSIGNED NOT NULL
 * @property TeamClass $teamClass
 * @property Collection<int, Team> $teams
 * @property Collection<int, GameMatch> $gameMatches
 */
class PlayOff extends Model
{
    protected $table = 'game_playoffs';
    protected $primaryKey = 'playoff_id';
    public $timestamps = false;

    public function getClassAttribute()
    {
        return $this->teamClass;
    }

    public function teamClass(): BelongsTo
    {
        return $this->belongsTo(TeamClass::class);
    }

    public function getMatchesAttribute()
    {
        return $this->gameMatches;
    }

    public function gameMatches(): HasMany
    {
        $relation = $this->hasMany(GameMatch::class, 'match_type_id');
        $relation->getQuery()->where('match_type', '=', MatchType::PlayOff->value);
        return $relation;
    }

    public function teams(): Relation
    {
        return $this->pivotRelation(Team::class, PlayOffTeam::class);
    }
}
