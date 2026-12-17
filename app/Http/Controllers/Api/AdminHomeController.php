<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\HomeSettingRequest;
use App\Models\HomeSetting;
use Illuminate\Http\JsonResponse;

class AdminHomeController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'home' => HomeSetting::current(),
        ]);
    }

    public function update(HomeSettingRequest $request): JsonResponse
    {
        $home = HomeSetting::current();
        $data = $request->validated();
        $defaults = HomeSetting::defaults();

        $home->update([
            'hero_title' => $data['hero_title'] ?? $home->hero_title,
            'hero_image' => $data['hero_image'] ?? null,
            'hero_media_type' => ($data['hero_media_type'] ?? 'image') === 'video' ? 'video' : 'image',
            'hero_video_url' => isset($data['hero_video_url'])
                ? (trim((string) $data['hero_video_url']) ?: null)
                : null,
            'trust_items' => array_values(array_filter(
                array_map('trim', $data['trust_items'] ?? []),
                fn ($v) => $v !== '',
            )),
            'sections' => $this->mergeSections($defaults['sections'], $data['sections'] ?? []),
            'packages' => $this->normalizePackages($data['packages'] ?? []),
            'specialists' => $this->normalizeSpecialists($data['specialists'] ?? []),
            'reviews' => $this->normalizeReviews($data['reviews'] ?? []),
        ]);

        return response()->json([
            'message' => 'Home settings updated successfully',
            'home' => $home->fresh(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function mergeSections(array $defaults, array $incoming): array
    {
        $merged = $defaults;
        foreach ($incoming as $key => $value) {
            if (! is_array($value)) {
                continue;
            }
            $merged[$key] = array_merge($defaults[$key] ?? [], $value);
        }

        return $merged;
    }

    /**
     * @param  array<int, mixed>  $items
     * @return list<array{title: string, image: string|null}>
     */
    private function normalizePackages(array $items): array
    {
        $out = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $out[] = [
                'title' => $title,
                'image' => isset($item['image']) && $item['image'] !== '' ? (string) $item['image'] : null,
            ];
        }

        return $out;
    }

    /**
     * @param  array<int, mixed>  $items
     * @return list<array{name: string, role: string|null, quote: string|null, image: string|null, tiktok_url: string|null}>
     */
    private function normalizeSpecialists(array $items): array
    {
        $out = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $tiktokUrl = trim((string) ($item['tiktok_url'] ?? ''));
            $out[] = [
                'name' => $name,
                'role' => trim((string) ($item['role'] ?? '')) ?: null,
                'quote' => trim((string) ($item['quote'] ?? '')) ?: null,
                'image' => isset($item['image']) && $item['image'] !== '' ? (string) $item['image'] : null,
                'tiktok_url' => $tiktokUrl !== '' ? $tiktokUrl : null,
            ];
        }

        return $out;
    }

    /**
     * @param  array<int, mixed>  $items
     * @return list<array{name: string, date: string|null, rating: int, text: string|null, image: string|null, tiktok_url: string|null}>
     */
    private function normalizeReviews(array $items): array
    {
        $out = [];
        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $tiktokUrl = trim((string) ($item['tiktok_url'] ?? ''));
            $out[] = [
                'name' => $name,
                'date' => trim((string) ($item['date'] ?? '')) ?: null,
                'rating' => max(1, min(5, (int) ($item['rating'] ?? 5))),
                'text' => trim((string) ($item['text'] ?? '')) ?: null,
                'image' => isset($item['image']) && $item['image'] !== '' ? (string) $item['image'] : null,
                'tiktok_url' => $tiktokUrl !== '' ? $tiktokUrl : null,
            ];
        }

        return $out;
    }
}
