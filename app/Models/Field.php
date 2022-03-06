<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Collection;

/**
 * @property int $field_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property string $field_name VARCHAR(200) NOT NULL
 * @property Collection<int, GameBreak> $breaks
 */
class Field extends Model
{
    protected $table = 'game_fields';
    protected $primaryKey = 'field_id';
    public $timestamps = false;

    public function breaks(): HasManyThrough
    {
        return $this->hasManyThrough(GameBreak::class, FieldBreak::class);
    }
}
