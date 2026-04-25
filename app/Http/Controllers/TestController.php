<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TestController extends Controller
{
    public function test(Request $request)
    {
        $response = [
            'success' => true,
            'method' => $request->method(),
            'all' => $request->all(),
            'post' => $request->post()->all(),
            'raw' => $request->getContent(),
        ];
        
        return response()->json($response);
    }
}