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
     * @param callable $filter function(Collection)
     * @return void
     */
    public function addFilter(callable $filter): void
    {
        $this->filters[] = $filter;

        if (static::$constraints) {
            /** @var Collection $filteredModels */
            $filteredModels = $filter(new Collection([$this->child]));
            if ($filteredModels->isEmpty()) {
                /** @noinspection UnusedFunctionResultInspection just $this */
                $this->query->whereNull($this->related->getKeyName());
            }
        }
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
