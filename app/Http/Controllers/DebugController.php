<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DebugController extends Controller
{
    public function test(Request $request)
    {
        return response()->json([
            'method' => $request->method(),
            'all' => $request->all(),
            'headers' => $request->headers->all(),
        ]);
    }
}