<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateContactStatusRequest;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminContactSubmissionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Contact::query()->latest('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        if ($request->filled('source')) {
            $query->where('source', $request->query('source'));
        }

        return response()->json($query->paginate((int) $request->query('per_page', 20)));
    }

    public function show(Contact $contact): JsonResponse
    {
        return response()->json([
            'contact' => $contact,
        ]);
    }

    public function updateStatus(UpdateContactStatusRequest $request, Contact $contact): JsonResponse
    {
        $contact->update([
            'status' => $request->validated('status'),
        ]);

        return response()->json([
            'message' => 'Contact status updated',
            'contact' => $contact->fresh(),
        ]);
    }
}
