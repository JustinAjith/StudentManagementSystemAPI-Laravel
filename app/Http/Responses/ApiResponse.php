<?php

namespace App\Http\Responses;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ApiResponse implements Responsable
{
    public function __construct(
        protected mixed $data = [],
        protected string $message = '',
        protected int $status = Response::HTTP_OK,
        protected mixed $errors = null,
        protected array $headers = []
    ) {}

    /**
     * Create an HTTP response that represents the object.
     */
    public function toResponse($request): JsonResponse
    {
        return response()->json([
            'success' => $this->status >= 200 && $this->status < 300,
            'message' => $this->message,
            'data'    => $this->data,
            'errors'  => $this->errors,
        ], $this->status, $this->headers);
    }

    // Named constructors for cleaner syntax
    public static function success(mixed $data = [], string $message = 'Success', int $status = Response::HTTP_OK): self
    {
        return new self(data: $data, message: $message, status: $status);
    }

    public static function error(string $message = 'Error', int $status = Response::HTTP_BAD_REQUEST, mixed $errors = null): self
    {
        return new self(message: $message, status: $status, errors: $errors);
    }
}