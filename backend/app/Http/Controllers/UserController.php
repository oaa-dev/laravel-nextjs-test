<?php

namespace App\Http\Controllers;

use App\Data\UserData;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use App\Models\UserProfile;
use App\Services\Contracts\UserServiceInterface;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserServiceInterface $userService
    )
    { }

    public function index(Request $request): AnonymousResourceCollection
    {
        $records = $this->userService->list($request);

        return UserResource::collection($records);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $data = UserData::from($request->validated());

        $response = $this->userService->create($data);

        return $this->createdResponse($response);
    }

    public function update(UpdateUserRequest $request, int $id): JsonResponse
    {
        $data = UserData::from($request->validated());

        $response = $this->userService->update($id, $data);

        return $this->successResponse(new UserResource($response), 'Record successfully updated');
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->userService->delete($id);

            return $this->successResponse(null, 'Record successfully updated');
        } catch (\Exception $e) {
            return $this->errorResponse();
        }
    }


}
