<?php

namespace App\Models;

use App\Enum\MatchType;
use App\Relation\BelongsToFiltered;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * @property int $match_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property MatchType $match_type ENUM ('GROUP', 'PLAYOFF', 'OTHER', 'HIDDEN') NULL,
 * @property int $match_type_id BIGINT UNSIGNED NULL,
 * @property int $home_team_id BIGINT NULL,
 * @property int $away_team_id BIGINT NULL,
 * @property string $home_team_description VARCHAR(255) NULL,
 * @property string $away_team_description VARCHAR(255) NULL,
 * @property string $match_display_name TINYTEXT NOT NULL
 * @property ?Group $group
 * @property ?PlayOff $playOff
 * @property ?MatchResult $result
 * @property Collection<int, Referee> $referees
 */
class GameMatch extends Model
{
    protected $table = 'game_matches';
    protected $primaryKey = 'match_id';
    public $timestamps = false;

    protected $casts = [
        'match_type' => MatchType::class,
    ];

    public function homeTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'home_team_id');
    }

    public function awayTeam(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'away_team_id');
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(MatchResult::class, 'match_id');
    }

    public function group(): BelongsTo
    {
        $relation = BelongsToFiltered::connect($this, Group::class, 'match_type_id');

        $relation->addFilter(
            static function (Collection $models) {
                return $models->where('match_type', '=', MatchType::Group->value);
            }
        );

        return $relation;
    }

    public function playOff(): BelongsTo
    {
        $relation = BelongsToFiltered::connect($this, PlayOff::class, 'match_type_id');

        $relation->addFilter(
            static function (Collection $models) {
                return $models->where('match_type', '=', MatchType::PlayOff->value);
            }
        );

        return $relation;
    }

    public function referees(): HasManyThrough
    {
        return $this->hasManyThrough(Referee::class, MatchReferee::class);
    }

}
