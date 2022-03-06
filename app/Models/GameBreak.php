<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * @property int $break_id BIGINT UNSIGNED AUTO_INCREMENT
 * @property string $break_name VARCHAR(200) NOT NULL,
 * @property string $break_from DATETIME NOT NULL,
 * @property string $break_to DATETIME NOT NULL,
 * @property bool $break_hidden TINYINT NOT NULL
 * @property Collection<int, Field> $fields
 */
class GameBreak extends Model
{
    protected $table = 'game_breaks';
    protected $primaryKey = 'break_id';

    protected $casts = [
        'break_hidden' => 'bool',
    ];

    protected $attributes = [
        'break_hidden' => false,
    ];

    public function fields(): Relation
    {
        return $this->pivotRelation(Field::class, FieldBreak::class);
    }
}
