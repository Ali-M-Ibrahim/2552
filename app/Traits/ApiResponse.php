<?php

namespace App\Traits;

trait ApiResponse
{
    public function successResponse($data = [], $message = null, $code = 200){
        return response()->json(['data' => $data, 'message' => $message, 'success' => true],$code);
    }


    public function errorResponse($data = [], $message = null, $code = 400){
        return response()->json(['data' => $data, 'message' => $message, 'success' => false],$code);
    }

}
