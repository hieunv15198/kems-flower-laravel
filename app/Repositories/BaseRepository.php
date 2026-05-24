<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class BaseRepository
{
    public function __construct(
        protected Model $model
    ) {
    }

    protected function query(): Builder
    {
        return $this->model->newQuery();
    }

    protected function findModelById(int $id): Model
    {
        return $this->query()->findOrFail($id);
    }

    protected function createModel(array $attributes): Model
    {
        return $this->query()->create($attributes);
    }

    protected function updateModel(Model $model, array $attributes): Model
    {
        $model->update($attributes);

        return $model->refresh();
    }

    protected function deleteModel(Model $model): void
    {
        $model->delete();
    }
}
