<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;

class ContactSubmissionController extends Controller
{
    public function store(StoreContactRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['source'] = $data['source'] ?? 'website';
        $data['status'] = 'new';

        $contact = Contact::query()->create($data);

        return response()->json([
            'message' => 'Contact submitted successfully',
            'contact' => $contact,
        ], 201);
    }
}
