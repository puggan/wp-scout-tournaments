<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/**
 * @property int $team_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property int $class_id BIGINT UNSIGNED NOT NULL,
 * @property int $group_id BIGINT UNSIGNED NULL,
 * @property string $team_name VARCHAR(200) NOT NULL
 * @property ?Attendance $attendance
 * @property ?Group $group
 * @property ?TeamClass $teamClass
 * @property Collection<int, PlayOff> $playoffs
 */
class Team extends Model
{
    protected $table = 'game_teams';
    protected $primaryKey = 'team_id';
    public $timestamps = false;

    public function teamClass(): BelongsTo
    {
        return $this->belongsTo(TeamClass::class, 'class_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function attendance(): BelongsTo
    {
        return $this->belongsTo(Attendance::class, 'team_id');
    }

    public function playoffs(): HasManyThrough
    {
        return $this->hasManyThrough(PlayOff::class, PlayOffTeam::class);
    }
}
