<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AboutSettingRequest;
use App\Models\AboutSetting;
use Illuminate\Http\JsonResponse;

class AdminAboutController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'about' => AboutSetting::current(),
        ]);
    }

    public function update(AboutSettingRequest $request): JsonResponse
    {
        $about = AboutSetting::current();
        $data = $request->validated();
        $defaults = AboutSetting::defaults();

        $about->update([
            'hero_title' => $data['hero_title'] ?? $about->hero_title,
            'hero_subtitle' => $data['hero_subtitle'] ?? $about->hero_subtitle,
            'hero_image' => $data['hero_image'] ?? null,
            'hero_media_type' => ($data['hero_media_type'] ?? 'image') === 'video' ? 'video' : 'image',
            'hero_video_url' => isset($data['hero_video_url'])
                ? (trim((string) $data['hero_video_url']) ?: null)
                : null,
            'about_block' => $this->mergeBlock($defaults['about_block'], $data['about_block'] ?? []),
            'love_block' => $this->mergeBlock($defaults['love_block'], $data['love_block'] ?? []),
            'mission' => $this->mergeBlock($defaults['mission'], $data['mission'] ?? []),
            'why' => $this->normalizeWhy($defaults['why'], $data['why'] ?? []),
            'steps' => $this->normalizeSteps($defaults['steps'], $data['steps'] ?? []),
            'memory' => $this->mergeBlock($defaults['memory'], $data['memory'] ?? []),
            'reviews' => $this->normalizeReviews($defaults['reviews'], $data['reviews'] ?? []),
            'top_cruises_title' => $data['top_cruises_title'] ?? $about->top_cruises_title,
            'gallery' => $this->normalizeGallery($defaults['gallery'], $data['gallery'] ?? []),
        ]);

        return response()->json([
            'message' => 'About page updated successfully',
            'about' => $about->fresh(),
        ]);
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function mergeBlock(array $defaults, array $incoming): array
    {
        $merged = array_merge($defaults, $incoming);
        if (isset($incoming['paragraphs']) && is_array($incoming['paragraphs'])) {
            $merged['paragraphs'] = array_values(array_filter(
                array_map(fn ($v) => trim((string) $v), $incoming['paragraphs']),
                fn ($v) => $v !== '',
            ));
        }

        return $merged;
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function normalizeWhy(array $defaults, array $incoming): array
    {
        $merged = array_merge($defaults, $incoming);
        $items = [];
        foreach (($incoming['items'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $items[] = [
                'title' => $title,
                'text' => trim((string) ($item['text'] ?? '')),
            ];
        }
        $merged['items'] = $items;

        return $merged;
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function normalizeSteps(array $defaults, array $incoming): array
    {
        $merged = array_merge($defaults, $incoming);
        $items = [];
        foreach (($incoming['items'] ?? []) as $index => $item) {
            if (! is_array($item)) {
                continue;
            }
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }
            $step = trim((string) ($item['step'] ?? ''));
            if ($step === '') {
                $step = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
            }
            $items[] = [
                'step' => $step,
                'title' => $title,
                'text' => trim((string) ($item['text'] ?? '')),
            ];
        }
        $merged['items'] = $items;

        return $merged;
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function normalizeReviews(array $defaults, array $incoming): array
    {
        $merged = array_merge($defaults, $incoming);
        $items = [];
        foreach (($incoming['items'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $items[] = [
                'name' => $name,
                'text' => trim((string) ($item['text'] ?? '')),
            ];
        }
        $merged['items'] = $items;

        return $merged;
    }

    /**
     * @param  array<string, mixed>  $defaults
     * @param  array<string, mixed>  $incoming
     * @return array<string, mixed>
     */
    private function normalizeGallery(array $defaults, array $incoming): array
    {
        $merged = array_merge($defaults, $incoming);
        $images = [];
        foreach (($incoming['images'] ?? []) as $image) {
            $src = trim((string) $image);
            if ($src !== '') {
                $images[] = $src;
            }
        }
        $merged['images'] = $images;

        return $merged;
    }
}
