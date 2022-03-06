<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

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
    public $timestamps = false;

    protected $casts = [
        'break_hidden' => 'bool',
    ];

    public function fields(): HasManyThrough
    {
        return $this->hasManyThrough(Field::class, FieldBreak::class);
    }
}
