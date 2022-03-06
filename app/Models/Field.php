<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * @property int $field_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property string $field_name VARCHAR(200) NOT NULL
 * @property Collection<int, GameBreak> $breaks
 */
class Field extends Model
{
    protected $table = 'game_fields';
    protected $primaryKey = 'field_id';

    public function breaks(): Relation
    {
        return $this->pivotRelation(GameBreak::class, FieldBreak::class);
    }
}
