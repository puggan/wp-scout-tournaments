<?php

namespace App\Models;

use App\Enum\MatchStatus;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $match_id BIGINT UNSIGNED NOT NULL
 * @property int $field_id BIGINT UNSIGNED NOT NULL,
 * @property string $match_time DATETIME NOT NULL,
 * @property MatchStatus $match_status ENUM ('QUEUE', 'STARTED', 'PLAYED') NULL
 * @property GameMatch $gameMatch
 * @property Field $field
 */
class MatchTime extends Model
{
    protected $table = 'game_match_time';
    protected $primaryKey = 'match_id';
    public $incrementing = false;

    protected $attributes = [
        'match_status' => MatchStatus::Queue,
    ];

    protected $casts = [
        'match_status' => MatchStatus::class,
    ];

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function getMatchAttribute()
    {
        return $this->gameMatch;
    }

    public function gameMatch(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class);
    }
}
