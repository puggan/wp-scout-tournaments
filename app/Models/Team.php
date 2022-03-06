<?php

namespace App\Models;

use App\Relation\UnionRelation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * @property int $team_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property int $class_id BIGINT UNSIGNED NOT NULL,
 * @property int $group_id BIGINT UNSIGNED NULL,
 * @property string $team_name VARCHAR(200) NOT NULL
 * @property ?Attendance $attendance
 * @property ?Group $group
 * @property ?TeamClass $teamClass
 * @property Collection<int, PlayOff> $playoffs
 * @property Collection<int, GameMatch> $homeMatches
 * @property Collection<int, GameMatch> $awayMatches
 * @property Collection<int, GameMatch> $gameMatches
 */
class Team extends Model
{
    protected $table = 'game_teams';
    protected $primaryKey = 'team_id';

    public function getClassAttribute()
    {
        return $this->teamClass;
    }

    public function teamClass(): BelongsTo
    {
        return $this->belongsTo(TeamClass::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function attendance(): BelongsTo
    {
        return $this->belongsTo(Attendance::class);
    }

    public function playoffs(): Relation
    {
        return $this->pivotRelation(PlayOff::class, PlayOffTeam::class);
    }

    public function homeMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'home_team_id');
    }

    public function awayMatches(): HasMany
    {
        return $this->hasMany(GameMatch::class, 'away_team_id');
    }

    public function getMatchesAttribute()
    {
        return $this->gameMatches;
    }

    public function gameMatches(): UnionRelation
    {
        return new UnionRelation(
            $this,
            [
                $this->homeMatches(),
                $this->awayMatches(),
            ]
        );
    }
}
