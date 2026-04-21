<?php

namespace App\Services\Contracts;

use App\Data\UserData;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface UserServiceInterface
{   
    public function list(Request $request): LengthAwarePaginator;

    public function create(UserData $data): User;

    public function update(int $id, UserData $data): User;

    public function delete(int $id): bool;

    public function getUserByEmail(string $email): User;
}