<?php

namespace App\Traits;

trait ApiResponseTrait
{
    protected function successResponse($data = [], $message = 'تم بنجاح', $status = 200)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    protected function errorResponse($message = 'حدث خطأ ما', $status = 400)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => null
        ], $status);
    }
}
