<?php

namespace App\Exceptions;

use Exception;

class AIException extends Exception
{
    public function __construct(
        string $message = 'AI service temporarily unavailable',
        int $code = 503,
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $code, $previous);
    }

    public function render(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
            'success' => false,
        ], $this->getCode());
    }
}
