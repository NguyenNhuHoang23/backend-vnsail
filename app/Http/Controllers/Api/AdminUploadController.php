<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminUploadController extends Controller
{
    public function images(Request $request): JsonResponse
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:12'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'folder' => ['nullable', 'string', Rule::in(['tours', 'categories', 'news', 'destinations', 'home', 'about', 'contact'])],



        ]);

        $folder = $request->input('folder', 'tours');
        $urls = [];

        foreach ($request->file('images', []) as $file) {
            $path = $file->store($folder, 'public');
            $urls[] = '/storage/'.$path;
        }

        return response()->json([
            'message' => 'Upload successful',
            'urls' => $urls,
        ]);
    }
}
