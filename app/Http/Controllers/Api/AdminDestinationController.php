<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\DestinationRequest;
use App\Models\Destination;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminDestinationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Destination::query()->orderBy('sort_order')->orderBy('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('tagline', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->has('is_active')) {
            $query->where(
                'is_active',
                filter_var($request->query('is_active'), FILTER_VALIDATE_BOOLEAN),
            );
        }

        return response()->json($query->paginate((int) $request->query('per_page', 50)));
    }

    public function store(DestinationRequest $request): JsonResponse
    {
        $destination = Destination::query()->create($this->prepareData($request->validated()));

        return response()->json([
            'message' => 'Destination created successfully',
            'destination' => $destination,
        ], 201);
    }

    public function show(Destination $destination): JsonResponse
    {
        return response()->json([
            'destination' => $destination,
        ]);
    }

    public function update(DestinationRequest $request, Destination $destination): JsonResponse
    {
        $destination->update($this->prepareData($request->validated(), $destination->id));

        return response()->json([
            'message' => 'Destination updated successfully',
            'destination' => $destination->fresh(),
        ]);
    }

    public function destroy(Destination $destination): JsonResponse
    {
        $destination->delete();

        return response()->json([
            'message' => 'Destination deleted successfully',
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
        $data['slug'] = $slug !== '' ? $slug : Destination::makeSlug($name, $ignoreId);
        $data['tagline'] = $data['tagline'] ?? null;
        $data['description'] = $data['description'] ?? null;
        $data['image'] = $data['image'] ?? null;
        $data['highlights'] = array_values(array_filter(
            array_map('trim', $data['highlights'] ?? []),
            fn ($v) => $v !== '',
        ));
        $data['bay_match'] = array_values(array_filter(
            array_map(
                fn ($v) => strtolower(trim((string) $v)),
                $data['bay_match'] ?? [],
            ),
            fn ($v) => $v !== '',
        ));
        $data['cruise_count'] = (int) ($data['cruise_count'] ?? 0);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['show_on_home'] = array_key_exists('show_on_home', $data)
            ? (bool) $data['show_on_home']
            : false;
        $data['is_active'] = array_key_exists('is_active', $data)
            ? (bool) $data['is_active']
            : true;

        return $data;
    }
}
