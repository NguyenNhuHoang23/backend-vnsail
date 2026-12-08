<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\HomeSetting;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'home' => HomeSetting::current(),
        ]);
    }
}
