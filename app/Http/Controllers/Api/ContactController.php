<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactSetting;
use Illuminate\Http\JsonResponse;

class ContactController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'contact' => ContactSetting::current(),
        ]);
    }
}
