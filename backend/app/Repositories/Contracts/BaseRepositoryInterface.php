<?php

namespace App\Repositories\Contracts;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function create(array $data): Model;

    public function update(int $id, array $data): Model;
    
    public function delete(int $id): bool;

    public function find(int $id, array $columns = ['*']): Model;

    public function findOrFail(int $id, array $columns = ['*']): Model;

    public function findBy(string $field, mixed $value, array $column = ['*']): Model;

    public function all(array $column = ['*']): Collection;

    public function query();
}