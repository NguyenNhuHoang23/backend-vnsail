<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = News::query()
            ->where('is_published', true)
            ->latest('published_at')
            ->latest('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category') && $request->query('category') !== 'All') {
            $query->where('category', $request->query('category'));
        }

        $perPage = min(50, max(1, (int) $request->query('per_page', 12)));

        return response()->json($query->paginate($perPage));
    }

    public function show(string $slug): JsonResponse
    {
        $news = News::query()
            ->where('is_published', true)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = News::query()
            ->where('is_published', true)
            ->where('id', '!=', $news->id)
            ->where('category', $news->category)
            ->latest('published_at')
            ->limit(4)
            ->get();

        return response()->json([
            'news' => $news,
            'related' => $related,
        ]);
    }
}
