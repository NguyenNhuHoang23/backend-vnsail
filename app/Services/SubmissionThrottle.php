<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Contact;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;

class SubmissionThrottle
{
    /**
     * Reject bot honeypot fills and rapid repeat submissions.
     */
    public function guard(string $action, string $email, ?string $honeypot = null, int $cooldownSeconds = 120): void
    {
        if (filled(trim((string) $honeypot))) {
            throw ValidationException::withMessages([
                'email' => ['Unable to submit right now. Please try again later.'],
            ]);
        }

        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail === '') {
            return;
        }

        $cacheKey = "submit-throttle:{$action}:{$normalizedEmail}";
        if (Cache::has($cacheKey)) {
            throw ValidationException::withMessages([
                'email' => ['Please wait a couple of minutes before submitting again.'],
            ]);
        }

        if ($action === 'contact') {
            $recent = Contact::query()
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->where('created_at', '>=', now()->subSeconds($cooldownSeconds))
                ->exists();
            if ($recent) {
                throw ValidationException::withMessages([
                    'email' => ['Please wait a couple of minutes before submitting again.'],
                ]);
            }
        }

        if ($action === 'booking-check') {
            $recent = Booking::query()
                ->where('type', 'check')
                ->whereRaw('LOWER(email) = ?', [$normalizedEmail])
                ->where('created_at', '>=', now()->subSeconds($cooldownSeconds))
                ->exists();
            if ($recent) {
                throw ValidationException::withMessages([
                    'email' => ['Please wait a couple of minutes before submitting again.'],
                ]);
            }
        }

        Cache::put($cacheKey, 1, $cooldownSeconds);
    }
}
