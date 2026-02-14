<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class Controller
{
    function formatResponse($data = null, $error = null, $message = null, $more = null, $status = 201){
        return response()->json(['data' => $data, 'error' => $error, 'message' => $message, 'more' => $more ], $status);
    }
}
