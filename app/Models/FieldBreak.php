<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * @property int $field_id BIGINT UNSIGNED NOT NULL,
 * @property int $break_id BIGINT UNSIGNED NOT NULL,
 * @see Field
 * @see GameBreak
 */
class FieldBreak extends Pivot
{
    protected $table = 'game_field_breaks';
    public $timestamps = false;
}
