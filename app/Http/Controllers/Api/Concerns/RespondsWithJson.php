<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Concerns;

use Illuminate\Http\JsonResponse;

trait RespondsWithJson
{
    /**
     * Return a JSON validation/error response with a consistent shape.
     *
     * @param  array<string, array<int, string>>  $errors
     */
    protected function error(string $message, int $status = 422, array $errors = []): JsonResponse
    {
        $payload = ['message' => $message];
        if ($errors !== []) {
            $payload['errors'] = $errors;
        }

        return response()->json($payload, $status);
    }
}
