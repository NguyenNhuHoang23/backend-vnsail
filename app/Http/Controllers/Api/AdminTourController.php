<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TourRequest;
use App\Models\Tour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminTourController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Tour::query()->latest();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('bay', 'like', "%{$search}%");
            });
        }

        if ($request->filled('bay')) {
            $query->where('bay', $request->query('bay'));
        }

        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        if ($request->has('is_published')) {
            $query->where('is_published', filter_var($request->query('is_published'), FILTER_VALIDATE_BOOLEAN));
        }

        $tours = $query->paginate((int) $request->query('per_page', 20));

        return response()->json($tours);
    }

    public function store(TourRequest $request): JsonResponse
    {
        $data = $this->prepareData($request->validated());
        $tour = Tour::query()->create($data);

        return response()->json([
            'message' => 'Tour created successfully',
            'tour' => $tour,
        ], 201);
    }

    public function show(Tour $tour): JsonResponse
    {
        return response()->json([
            'tour' => $tour,
        ]);
    }

    public function update(TourRequest $request, Tour $tour): JsonResponse
    {
        $data = $this->prepareData($request->validated(), $tour->id);
        $tour->update($data);

        return response()->json([
            'message' => 'Tour updated successfully',
            'tour' => $tour->fresh(),
        ]);
    }

    public function destroy(Tour $tour): JsonResponse
    {
        $tour->delete();

        return response()->json([
            'message' => 'Tour deleted successfully',
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepareData(array $data, ?int $ignoreId = null): array
    {
        $name = $data['name'];
        $slug = trim((string) ($data['slug'] ?? ''));
        $data['slug'] = $slug !== '' ? $slug : Tour::makeSlug($name, $ignoreId);

        $data['cover_image'] = $data['cover_image'] ?? null;
        $data['gallery_images'] = $data['gallery_images'] ?? [];
        $data['map_image'] = $data['map_image'] ?? null;
        $data['amenities'] = $data['amenities'] ?? [];
        $data['types'] = $data['types'] ?? [];
        $data['activities'] = $data['activities'] ?? [];
        $data['highlights'] = $data['highlights'] ?? [];
        $data['included'] = $data['included'] ?? [];
        $data['excluded'] = $data['excluded'] ?? [];
        $data['facilities'] = $data['facilities'] ?? [];
        $data['itinerary_2d1n'] = $data['itinerary_2d1n'] ?? [];
        $data['itinerary_3d2n'] = $data['itinerary_3d2n'] ?? [];
        $data['rooms'] = $data['rooms'] ?? [];
        $data['faqs'] = $data['faqs'] ?? [];
        $data['available_seats'] = max(0, (int) ($data['available_seats'] ?? 0));
        $data['is_published'] = array_key_exists('is_published', $data)
            ? (bool) $data['is_published']
            : true;

        if ($data['available_seats'] <= 0) {
            $data['is_published'] = false;
            $data['available_seats'] = 0;
        }

        return $data;
    }
}
