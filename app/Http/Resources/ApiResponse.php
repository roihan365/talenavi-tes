<?php

namespace App\Http\Resources;

use Exception;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\MessageBag;

class ApiResponse extends JsonResource
{
    public static function success($data = null, $message = 'Success', $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data'    => $data,
        ], $code);
    }

    public static function error($message = 'Something went wrong', $code = 500, $exception = null)
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($exception instanceof MessageBag) {
            $response['errors'] = $exception->toArray();
        } elseif (is_array($exception) && config('app.debug')) {
            $response['errors'] = $exception;
        } elseif ($exception instanceof Exception && config('app.debug')) {
            $response['debug'] = [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTrace()
            ];
        }

        return response()->json($response, $code);
    }
}
