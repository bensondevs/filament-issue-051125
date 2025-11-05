<?php

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ReturnsJsonResponse
{
    public function responseJsonOk(mixed $data = []): JsonResponse
    {
        return response()->json($data, Response::HTTP_OK);
    }

    public function responseJsonCreated(mixed $data = []): JsonResponse
    {
        return response()->json($data, Response::HTTP_CREATED);
    }

    public function responseJsonNotFound(mixed $data = []): JsonResponse
    {
        return response()->json($data, Response::HTTP_NOT_FOUND);
    }

    public function responseJsonUnprocessableEntity(mixed $data = []): JsonResponse
    {
        return response()->json($data, Response::HTTP_UNPROCESSABLE_ENTITY);
    }

    public function responseJsonNotModified(mixed $data = []): JsonResponse
    {
        return response()->json($data, Response::HTTP_NOT_MODIFIED);
    }
}
