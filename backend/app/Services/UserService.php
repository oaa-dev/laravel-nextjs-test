<?php

namespace App\Services;

use App\Data\UserData;
use App\Models\User;
use App\Repositories\UserRepository;
use App\Services\Contracts\UserServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Spatie\LaravelData\Optional;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class UserService implements UserServiceInterface 
{
    protected UserRepository $repository;

    public function __construct(UserRepository $repository)
    {
        $this->repository = $repository;
    }

    public function list(Request $request): LengthAwarePaginator
    {
        return QueryBuilder::for($this->repository->query())
            ->allowedFilters(
                AllowedFilter::partial('name'),
                AllowedFilter::exact('email'),
            )
            ->allowedSorts('name', 'email')
            ->defaultSort('email')
            ->paginate($request->per_page ?? 15)
            ->appends($request->query());
    }

    public function create(UserData $data): User
    {
        $createData = collect($data->toArray())
                ->reject(fn($value) => $value instanceof Optional)
                ->toArray();

        return $this->repository->create($createData);
    }

    public function update(int $id, UserData $data): User
    {
        $updateData = collect($data->toArray())
                ->reject(function($value) {
                    return $value instanceof Optional;
                })->toArray();

        return $this->repository->update($id, $updateData);
    }

    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    public function getUserByEmail(string $email): User
    {
        return $this->repository->findBy('email', $email);
    }
}