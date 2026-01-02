<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ResponseMessage
{
    public static function Send(string $message, int $code = 200, ?array $data = null): JsonResponse
    {
        $response = [
            'success' => $code < 300,
            'message' => $message,
            'data' => $data
        ];
        if ($data === null) unset($response['data']);
        return response()->json($response, $code);
    }
}
