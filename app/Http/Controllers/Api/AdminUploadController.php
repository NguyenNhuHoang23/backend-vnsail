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

    public function videos(Request $request): JsonResponse
    {
        $request->validate([
            'videos' => ['required', 'array', 'min:1', 'max:3'],
            'videos.*' => [
                'required',
                'file',
                'mimetypes:video/mp4,video/webm,video/quicktime',
                'mimes:mp4,webm,mov',
                'max:51200', // 50MB — short clips only
            ],
            'folder' => ['nullable', 'string', Rule::in(['home', 'about'])],
        ]);

        $folder = $request->input('folder', 'home');
        $urls = [];

        foreach ($request->file('videos', []) as $file) {
            $path = $file->store($folder.'/videos', 'public');
            $urls[] = '/storage/'.$path;
        }

        return response()->json([
            'message' => 'Upload successful',
            'urls' => $urls,
        ]);
    }
}
