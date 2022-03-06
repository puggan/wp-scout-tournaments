<?php

namespace App\Models;

use App\Enum\MatchStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $match_id BIGINT UNSIGNED NOT NULL
 * @property int $field_id BIGINT UNSIGNED NOT NULL,
 * @property string $match_time DATETIME NOT NULL,
 * @property MatchStatus $match_status ENUM ('QUEUE', 'STARTED', 'PLAYED') NULL
 * @property GameMatch $gameMatch
 */
class MatchTime extends Model
{
    protected $table = 'game_match_time';
    protected $primaryKey = 'match_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $casts = [
        'match_status' => MatchStatus::class,
    ];

    public function gameMatch(): BelongsTo
    {
        return $this->belongsTo(GameMatch::class, 'match_id', 'match_id');
    }
}
