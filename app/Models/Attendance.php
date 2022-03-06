<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $team_id BIGINT UNSIGNED NOT NULL
 * @property string $attendance_status TINYTEXT NOT NULL
 * @property Team $team
 */
class Attendance extends Model
{
    protected $table = 'game_attendance';
    protected $primaryKey = 'team_id';
    public $incrementing = false;
    public $timestamps = false;

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class, 'team_id');
    }
}
