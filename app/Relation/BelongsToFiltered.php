<?php

namespace App\Relation;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class BelongsToFiltered extends BelongsTo
{
    /** @var callable[] $filters */
    public array $filters = [];

    /**
     * @param Model $parent
     * @param class-string $related
     * @param ?string $foreignKey
     * @param ?string $ownerKey
     * @param ?string $relation
     * @return self
     */
    public static function connect(Model $parent, string $related, ?string $foreignKey = null, ?string $ownerKey = null, ?string $relation = null): self
    {
        // If no relation name was given, we will use this debug backtrace to extract
        // the calling method's name and use that as the relationship name as most
        // of the time this will be what we desire to use for the relationships.
        if (is_null($relation)) {
            $relation = $parent->guessBelongsToRelation();
        }

        $instance = $parent->newRelatedInstance($related);

        // If no foreign key was supplied, we can use a backtrace to guess the proper
        // foreign key name by using the name of the relationship function, which
        // when combined with an "_id" should conventionally match the columns.
        if (is_null($foreignKey)) {
            $foreignKey = Str::snake($relation).'_'.$instance->getKeyName();
        }

        // Once we have the foreign key names, we'll just create a new Eloquent query
        // for the related models and returns the relationship instance which will
        // actually be responsible for retrieving and hydrating every relations.
        $ownerKey = $ownerKey ?: $instance->getKeyName();

        return new self(
            $instance->newQuery(),
            $parent,
            $foreignKey,
            $ownerKey,
            $relation
        );
    }

    /**
     * @param callable $filter function(Collection)
     * @return void
     */
    public function addFilter(callable $filter): void
    {
        $this->filters[] = $filter;
    }

    protected function getEagerModelKeys(array $models): array
    {
        $collection = new Collection($models);
        foreach ($this->filters as $filter) {
            $collection = $filter($collection);
        }

        return parent::getEagerModelKeys($collection->all());
    }
}
