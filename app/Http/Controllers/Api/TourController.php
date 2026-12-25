<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tour;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TourController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Tour::query()
            ->where('is_published', true)
            ->where('available_seats', '>', 0);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('bay', 'like', "%{$search}%")
                    ->orWhere('pickup', 'like', "%{$search}%");
            });
        }

        $bays = $this->csv($request->query('bay'));
        if ($bays) {
            $query->where(function ($q) use ($bays) {
                foreach ($bays as $bay) {
                    $q->orWhere('bay', $bay)->orWhere('bay', 'like', "%{$bay}%");
                }
            });
        }

        $durations = $this->csv($request->query('duration'));
        if ($durations) {
            $query->whereIn('duration', $durations);
        }

        if ($request->filled('category') && $request->query('category') !== 'all') {
            $query->where('category', $request->query('category'));
        }

        if ($request->filled('min_price')) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('price')
                    ->orWhere('price', '>=', (int) $request->query('min_price'));
            });
        }

        if ($request->filled('max_price')) {
            $query->where(function ($q) use ($request) {
                $q->whereNull('price')
                    ->orWhere('price', '<=', (int) $request->query('max_price'));
            });
        }

        if ($request->filled('rating') && (int) $request->query('rating') > 0) {
            $query->where('rating', '>=', (int) $request->query('rating'));
        }

        $types = $this->csv($request->query('types'));
        if ($types) {
            $query->where(function ($q) use ($types) {
                foreach ($types as $type) {
                    if (strcasecmp($type, 'All') === 0) {
                        continue;
                    }
                    $q->orWhereJsonContains('types', $type);
                }
            });
        }

        $activities = $this->csv($request->query('activities'));
        if ($activities) {
            $query->where(function ($q) use ($activities) {
                foreach ($activities as $activity) {
                    $q->orWhereJsonContains('activities', $activity);
                }
            });
        }

        $facilities = $this->csv($request->query('facilities'));
        if ($facilities) {
            $query->where(function ($q) use ($facilities) {
                foreach ($facilities as $facility) {
                    $q->orWhereJsonContains('amenities', $facility)
                        ->orWhereJsonContains('facilities', $facility);
                }
            });
        }

        $sort = (string) $request->query('sort', 'latest');
        match ($sort) {
            'price-asc' => $query->orderByRaw('price is null')->orderBy('price'),
            'price-desc' => $query->orderByRaw('price is null')->orderByDesc('price'),
            'rating-desc' => $query->orderByDesc('rating')->orderByDesc('id'),
            default => $query->latest('id'),
        };

        $perPage = min(100, max(1, (int) $request->query('per_page', 20)));
        $page = $query->paginate($perPage);
        $page->setCollection(
            $page->getCollection()->map(fn (Tour $tour) => $tour->toPublicArray()),
        );

        return response()->json($page);
    }

    public function show(string $slug): JsonResponse
    {
        $tour = Tour::query()
            ->where('is_published', true)
            ->where('available_seats', '>', 0)
            ->where('slug', $slug)
            ->firstOrFail();

        $related = Tour::query()
            ->where('is_published', true)
            ->where('available_seats', '>', 0)
            ->where('id', '!=', $tour->id)
            ->where(function ($q) use ($tour) {
                $q->where('bay', $tour->bay)
                    ->orWhere('category', $tour->category);
            })
            ->latest()
            ->limit(4)
            ->get();

        return response()->json([
            'tour' => $tour->toPublicArray(),
            'related' => $related->map(fn (Tour $item) => $item->toPublicArray())->values(),
        ]);
    }

    /**
     * @return list<string>
     */
    private function csv(mixed $value): array
    {
        if (is_array($value)) {
            return array_values(array_filter(array_map(
                static fn ($item) => trim((string) $item),
                $value,
            )));
        }

        $raw = trim((string) ($value ?? ''));
        if ($raw === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $raw))));
    }
}
