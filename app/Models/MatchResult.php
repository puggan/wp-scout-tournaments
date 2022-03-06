<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $match_id BIGINT UNSIGNED NOT NULL
 * @property int $referee_id BIGINT UNSIGNED NOT NULL,
 * @property int $home_goals BIGINT UNSIGNED NOT NULL,
 * @property int $away_goals BIGINT UNSIGNED NOT NULL,
 * @property bool $done TINYINT UNSIGNED NOT NULL
 * @property GameMatch $gameMatch
 * @property Referee $referee
 */
class MatchResult extends Model
{
    protected $table = 'game_results';
    protected $primaryKey = 'match_id';
    public $incrementing = false;
    protected $casts = [
        'done' => 'boolean',
    ];

    protected $attributes = [
        'home_goals' => 0,
        'away_goals' => 0,
        'done' => false,
    ];

    public function getMatchAttribute()
    {
        return $this->gameMatch;
    }

    public function gameMatch(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class);
    }

    public function referee(): BelongsTo
    {
        return $this->belongsTo(Referee::class);
    }
}
