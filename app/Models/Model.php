<?php

namespace App\Models;

use App\Relation\BelongsToFiltered;
use Illuminate\Database\Eloquent\Model as LaravelModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Relations\Relation;

/**
 * Modified model, for named primary keys, like: fields.field_id
 */
abstract class Model extends LaravelModel
{
    public $timestamps = false;

    /**
     * @param class-string<LaravelModel> $related
     * @param class-string<Pivot> $pivot
     * @return Relation
     */
    public function pivotRelation(string $related, string $pivot): Relation
    {
        $instance = new $related();
        $pivotInstance = new $pivot();

        $relation = new BelongsToMany(
            $instance->newQuery(),
            $this,
            $pivotInstance->getTable(),
            $this->getKeyName(),
            $instance->getKeyName(),
            $this->getKeyName(),
            $instance->getKeyName(),
        );

        $pivotAttributes = $pivotInstance->getAttributes();
        if ($pivotAttributes) {
            $relation->withPivot(array_keys($pivotAttributes));
        }
        $relation->using($pivot);

        return $relation;
    }

    /**
     * @param class-string<LaravelModel> $related
     * @param ?string $foreignKey
     * @param ?string $ownerKey
     * @param ?string $relation
     * @return BelongsToFiltered
     */
    public function belongsToFiltered(string $related, ?string $foreignKey = null, ?string $ownerKey = null, ?string $relation = null): BelongsToFiltered
    {
        // If no relation name was given, we will use this debug backtrace to extract
        // the calling method's name and use that as the relationship name as most
        // of the time this will be what we desire to use for the relationships.
        $relation = $relation ?: $this->guessBelongsToRelation();

        $instance = new $related();

        // If no foreign key was supplied, we can use a backtrace to guess the proper
        // foreign key name by using the name of the relationship function, which
        // when combined with an "_id" should conventionally match the columns.
        $foreignKey = $foreignKey ?: $instance->getKeyName();

        // Once we have the foreign key names, we'll just create a new Eloquent query
        // for the related models and returns the relationship instance which will
        // actually be responsible for retrieving and hydrating every relations.
        $ownerKey = $ownerKey ?: $instance->getKeyName();

        return new BelongsToFiltered(
            $instance->newQuery(),
            $this,
            $foreignKey,
            $ownerKey,
            $relation
        );
    }

    /**
     * @param class-string<LaravelModel> $related
     * @param ?string  $foreignKey
     * @param ?string  $ownerKey
     * @param ?string  $relation
     * @return BelongsTo
     */
    public function belongsTo(
        /*string*/ $related,
        /*?string*/ $foreignKey = null,
        /*?string*/ $ownerKey = null,
        /*?string*/ $relation = null
    ): BelongsTo
    {
        // If no relation name was given, we will use this debug backtrace to extract
        // the calling method's name and use that as the relationship name as most
        // of the time this will be what we desire to use for the relationships.
        $relation = $relation ?: $this->guessBelongsToRelation();

        $instance = new $related();

        // If no foreign key was supplied, we can use a backtrace to guess the proper
        // foreign key name by using the name of the relationship function, which
        // when combined with an "_id" should conventionally match the columns.
        $foreignKey = $foreignKey ?: $instance->getKeyName();

        // Once we have the foreign key names, we'll just create a new Eloquent query
        // for the related models and returns the relationship instance which will
        // actually be responsible for retrieving and hydrating every relations.
        $ownerKey = $ownerKey ?: $instance->getKeyName();

        return new BelongsTo(
            $instance->newQuery(),
            $this,
            $foreignKey,
            $ownerKey,
            $relation,
        );
    }

    /**
     * @param class-string<LaravelModel> $related
     * @param ?string $foreignKey
     * @param ?string $localKey
     * @return HasMany
     */
    public function hasMany(
        /*string*/ $related,
        /*?string*/ $foreignKey = null,
        /*?string*/ $localKey = null
    ): HasMany
    {
        $instance = new $related();

        $foreignKey = $foreignKey ?: $instance->getKeyName();

        $localKey = $localKey ?: $this->getKeyName();

        return new HasMany(
            $instance->newQuery(),
            $this,
            $instance->getTable().'.'.$foreignKey,
            $localKey,
        );
    }
}
