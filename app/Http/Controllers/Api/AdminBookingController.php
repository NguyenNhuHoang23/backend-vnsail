<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBookingStatusRequest;
use App\Models\Booking;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminBookingController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Booking::query()->with('tour:id,name,slug')->latest('id');

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('tour_name', 'like', "%{$search}%")
                    ->orWhere('tour_slug', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->query('status'));
        }

        return response()->json($query->paginate((int) $request->query('per_page', 20)));
    }

    public function show(Booking $booking): JsonResponse
    {
        $booking->load('tour:id,name,slug,bay');

        return response()->json([
            'booking' => $booking,
        ]);
    }

    public function updateStatus(UpdateBookingStatusRequest $request, Booking $booking): JsonResponse
    {
        $booking->update([
            'status' => $request->validated('status'),
        ]);

        return response()->json([
            'message' => 'Booking status updated',
            'booking' => $booking->fresh()->load('tour:id,name,slug'),
        ]);
    }

    public function destroy(Booking $booking): JsonResponse
    {
        $booking->delete();

        return response()->json([
            'message' => 'Booking deleted successfully',
        ]);
    }

    public function destroyMany(Request $request): JsonResponse
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $deleted = Booking::query()->whereIn('id', $data['ids'])->delete();

        return response()->json([
            'message' => 'Bookings deleted successfully',
            'deleted' => $deleted,
        ]);
    }

    public function destroyAll(): JsonResponse
    {
        $deleted = Booking::query()->delete();

        return response()->json([
            'message' => 'All bookings deleted successfully',
            'deleted' => $deleted,
        ]);
    }
}
