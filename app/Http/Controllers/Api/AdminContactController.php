<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactSettingRequest;
use App\Models\ContactSetting;
use Illuminate\Http\JsonResponse;

class AdminContactController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json([
            'contact' => ContactSetting::current(),
        ]);
    }

    public function update(ContactSettingRequest $request): JsonResponse
    {
        $contact = ContactSetting::current();
        $data = $request->validated();

        $contact->update([
            'phone' => $data['phone'] ?? null,
            'whatsapp' => $this->normalizeWhatsapp($data['whatsapp'] ?? null),
            'zalo' => $data['zalo'] ?? null,
            'email' => $data['email'] ?? null,
            'facebook_url' => $data['facebook_url'] ?? null,
            'instagram_url' => $data['instagram_url'] ?? null,
            'tiktok_url' => $data['tiktok_url'] ?? null,
            'offices' => $this->normalizeOffices($data['offices'] ?? []),
            'payment_methods' => $this->normalizePaymentMethods($data['payment_methods'] ?? []),
        ]);

        return response()->json([
            'message' => 'Contact settings updated successfully',
            'contact' => $contact->fresh(),
        ]);
    }

    private function normalizeWhatsapp(?string $value): ?string
    {
        if ($value === null || trim($value) === '') {
            return null;
        }

        $trimmed = trim($value);
        if (preg_match('#^https?://#i', $trimmed)) {
            return $trimmed;
        }

        return preg_replace('/\D+/', '', $trimmed) ?: $trimmed;
    }

    /**
     * @param  array<int, mixed>  $offices
     * @return array<int, array{city: string, addresses: list<array{line: string, phone: string|null}>}>
     */
    private function normalizeOffices(array $offices): array
    {
        $normalized = [];

        foreach ($offices as $office) {
            if (! is_array($office)) {
                continue;
            }

            $city = trim((string) ($office['city'] ?? ''));
            if ($city === '') {
                continue;
            }

            $addresses = [];
            foreach (($office['addresses'] ?? []) as $address) {
                if (! is_array($address)) {
                    continue;
                }
                $line = trim((string) ($address['line'] ?? ''));
                if ($line === '') {
                    continue;
                }
                $phone = trim((string) ($address['phone'] ?? ''));
                $addresses[] = [
                    'line' => $line,
                    'phone' => $phone !== '' ? $phone : null,
                ];
            }

            $normalized[] = [
                'city' => $city,
                'addresses' => $addresses,
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<int, mixed>  $methods
     * @return list<array{name: string, image_url: string|null}>
     */
    private function normalizePaymentMethods(array $methods): array
    {
        $normalized = [];

        foreach ($methods as $method) {
            if (! is_array($method)) {
                continue;
            }

            $name = trim((string) ($method['name'] ?? ''));
            if ($name === '') {
                continue;
            }

            $image = trim((string) ($method['image_url'] ?? ''));
            $normalized[] = [
                'name' => $name,
                'image_url' => $image !== '' ? $image : null,
            ];
        }

        return $normalized;
    }
}
