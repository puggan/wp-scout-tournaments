<?php

namespace App\Relation;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\Relation;

class UnionRelation extends Relation
{
    /** @var Relation[] */
    protected array $relations;

    public function __construct(
        Model $parent,
        array $relations,
    )
    {
        $this->relations = $relations;
        parent::__construct($parent->newQuery(), $parent);
    }

    public function addConstraints(): void
    {
        foreach ($this->relations as $relation) {
            $relation->addConstraints();
        }
    }

    public function addEagerConstraints(array $models): void
    {
        foreach ($this->relations as $relation) {
            $relation->addEagerConstraints($models);
        }
    }

    public function initRelation(array $models, $relation): array
    {
        foreach ($models as $model) {
            $model->setRelation($relation, new Collection());
        }
        return $models;
    }

    /**
     * @param Model[] $models
     * @param Collection $results
     * @param string $relationName
     * @return Model[]
     */
    public function match(array $models, Collection $results, $relationName): array
    {
        $map = [];
        foreach ($models as $modelIndex => $model) {
            $map[$modelIndex] = [];
        }
        foreach ($this->relations as $relation) {
            $clones = [];
            foreach ($models as $modelIndex => $model) {
                $clones[$modelIndex] = clone $model;
            }
            /** @noinspection UnusedFunctionResultInspection */
            $relation->match($clones, $results, $relationName);
            foreach ($models as $modelIndex => $model) {
                /** @var Collection $cloneCollection */
                $cloneCollection = $clones[$modelIndex]->getRelation($relationName);
                if ($cloneCollection->isEmpty()) {
                    continue;
                }
                $map[$modelIndex][] = $cloneCollection->all();
            }
        }
        foreach ($models as $modelIndex => $model) {
            $model->setRelation($relationName, new Collection(array_merge(...$map[$modelIndex])));
        }
        return $models;
    }

    public function getResults(): Collection
    {
        $results = [];
        foreach ($this->relations as $relation) {
            $results[] = $relation->getResults()->all();
        }
        if (!$results) {
            return new Collection();
        }
        $models = array_merge(...$results);
        /** @var Model $firstModel */
        $firstModel = $models[0];
        $key = $firstModel->getKeyName();
        return new Collection(array_column($models, null, $key));
    }

    public function get($columns = ['*']): Collection
    {
        $results = [];
        foreach ($this->relations as $relation) {
            $results[] = $relation->get()->all();
        }
        if (!$results) {
            return new Collection();
        }
        $models = array_merge(...$results);
        /** @var Model $firstModel */
        $firstModel = $models[0];
        $key = $firstModel->getKeyName();
        return new Collection(array_column($models, null, $key));
    }
}
