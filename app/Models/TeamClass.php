<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $class_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property string $class_name VARCHAR(200) NOT NULL
 * @property Collection<int, Group> $groups
 * @property Collection<int, PlayOff> $playOffs
 * @property Collection<int, Team> $teams
 */
class TeamClass extends Model
{
    protected $table = 'game_classes';
    protected $primaryKey = 'class_id';

    public function groups(): HasMany
    {
        return $this->hasMany(Group::class);
    }

    public function playOffs(): HasMany
    {
        return $this->hasMany(PlayOff::class);
    }

    public function teams(): HasMany
    {
        return $this->hasMany(Team::class);
    }
}
