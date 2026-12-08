<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminNewsController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = News::query()->latest('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        if ($request->has('is_published')) {
            $query->where(
                'is_published',
                filter_var($request->query('is_published'), FILTER_VALIDATE_BOOLEAN),
            );
        }

        return response()->json($query->paginate((int) $request->query('per_page', 20)));
    }

    public function store(NewsRequest $request): JsonResponse
    {
        $news = News::query()->create($this->prepareData($request->validated()));

        return response()->json([
            'message' => 'News created successfully',
            'news' => $news,
        ], 201);
    }

    public function show(News $news): JsonResponse
    {
        return response()->json([
            'news' => $news,
        ]);
    }

    public function update(NewsRequest $request, News $news): JsonResponse
    {
        $news->update($this->prepareData($request->validated(), $news->id));

        return response()->json([
            'message' => 'News updated successfully',
            'news' => $news->fresh(),
        ]);
    }

    public function destroy(News $news): JsonResponse
    {
        $news->delete();

        return response()->json([
            'message' => 'News deleted successfully',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareData(array $data, ?int $ignoreId = null): array
    {
        $title = $data['title'];
        $slug = trim((string) ($data['slug'] ?? ''));
        $data['slug'] = $slug !== '' ? $slug : News::makeSlug($title, $ignoreId);
        $data['excerpt'] = $data['excerpt'] ?? null;
        $data['cover_image'] = $data['cover_image'] ?? null;
        $data['content'] = $data['content'] ?? '';
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_published'] = array_key_exists('is_published', $data)
            ? (bool) $data['is_published']
            : true;

        if ($data['is_published'] && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        return $data;
    }
}
