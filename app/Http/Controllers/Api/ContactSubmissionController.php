<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Mail\ContactSubmissionMail;
use App\Models\Contact;
use App\Models\ContactSetting;
use App\Services\SubmissionThrottle;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactSubmissionController extends Controller
{
    public function __construct(private readonly SubmissionThrottle $throttle)
    {
    }

    public function store(StoreContactRequest $request): JsonResponse
    {
        $data = $request->validated();
        $honeypot = $data['website'] ?? null;
        unset($data['website']);

        $data['email'] = strtolower(trim((string) ($data['email'] ?? '')));
        $this->throttle->guard('contact', $data['email'], $honeypot);

        $data['source'] = $data['source'] ?? 'website';
        $data['status'] = 'new';

        $contact = Contact::query()->create($data);

        $adminEmail = trim((string) (ContactSetting::current()->email ?: config('mail.from.address')));

        if ($adminEmail !== '') {
            try {
                Mail::to($adminEmail)->send(new ContactSubmissionMail($contact));
            } catch (Throwable $e) {
                report($e);
            }
        }

        return response()->json([
            'message' => 'Contact submitted successfully',
            'contact' => $contact,
        ], 201);
    }
}
