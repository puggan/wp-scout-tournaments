<?php

namespace App\Models;

use App\Enum\MatchType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $group_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property int $class_id BIGINT UNSIGNED NOT NULL
 * @property string $group_name VARCHAR(200) NOT NULL
 * @property TeamClass $teamClass
 * @property Collection<int, GameMatch> $gameMatches
 */
class Group extends Model
{
    protected $table = 'game_groups';
    protected $primaryKey = 'group_id';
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
        $relation->getQuery()->where('match_type', '=', MatchType::Group->value);
        return $relation;
    }
}
