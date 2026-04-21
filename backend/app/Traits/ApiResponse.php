<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ApiResponse
{
    protected function successResponse(mixed $data = null, string $message = 'Success', int $code = 200): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    protected function errorResponse(string $message = "An error occured", int $code = 400, array $errors = []): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if(!empty($errors)) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $code);
    }

    public function createdResponse(mixed $data = null, string $message = 'Record successfully created!')
    {
        return $this->successResponse($data, $message, 201);
    }

    public function notFoundResponse(string $message = 'Resource not found')
    {
        return $this->errorResponse($message, 404);
    }
}