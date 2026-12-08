<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\PaymentSession;
use App\Models\Tour;
use App\Services\OnePayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class OnePayController extends Controller
{
    public function __construct(private readonly OnePayService $onePay)
    {
    }

    public function return(Request $request): RedirectResponse
    {
        $result = $this->finalizePayment($request->query());

        $query = http_build_query([
            'status' => $result['status'],
            'ref' => $result['ref'],
            'booking_id' => $result['booking_id'],
            'message' => $result['message'],
        ]);

        $base = rtrim((string) config('onepay.frontend_result_url'), '?');

        return redirect()->away($base.'?'.$query);
    }

    public function ipn(Request $request): Response
    {
        $result = $this->finalizePayment($request->all());

        return response(
            $result['status'] === 'success' ? 'responsecode=1' : 'responsecode=0',
            200,
            ['Content-Type' => 'text/plain'],
        );
    }

    public function status(string $ref): JsonResponse
    {
        $session = PaymentSession::query()
            ->where('merch_txn_ref', $ref)
            ->with('booking:id,status,name,email,total_price,payment_ref,paid_at')
            ->firstOrFail();

        return response()->json([
            'session' => [
                'merch_txn_ref' => $session->merch_txn_ref,
                'status' => $session->status,
                'amount_vnd' => $session->amount_vnd,
                'amount_usd' => $session->amount_usd,
                'vpc_txn_response_code' => $session->vpc_txn_response_code,
                'vpc_message' => $session->vpc_message,
                'booking_id' => $session->booking_id,
                'paid_at' => $session->paid_at,
            ],
            'booking' => $session->booking,
        ]);
    }

    /**
     * @param  array<string, mixed>  $params
     * @return array{status: string, ref: string|null, booking_id: int|null, message: string}
     */
    private function finalizePayment(array $params): array
    {
        $ref = (string) ($params['vpc_MerchTxnRef'] ?? '');
        $responseCode = isset($params['vpc_TxnResponseCode'])
            ? (string) $params['vpc_TxnResponseCode']
            : null;
        $message = (string) ($params['vpc_Message'] ?? $params['vpc_TxnResponseCode'] ?? 'Unknown');

        if ($ref === '') {
            return [
                'status' => 'failed',
                'ref' => null,
                'booking_id' => null,
                'message' => 'Missing transaction reference',
            ];
        }

        if (! $this->onePay->verify($params)) {
            Log::warning('OnePay invalid secure hash', ['ref' => $ref]);

            return [
                'status' => 'failed',
                'ref' => $ref,
                'booking_id' => null,
                'message' => 'Invalid payment signature',
            ];
        }

        try {
            $outcome = DB::transaction(function () use ($params, $ref, $responseCode, $message) {
                /** @var PaymentSession|null $session */
                $session = PaymentSession::query()
                    ->where('merch_txn_ref', $ref)
                    ->lockForUpdate()
                    ->first();

                if (! $session) {
                    return [
                        'status' => 'failed',
                        'ref' => $ref,
                        'booking_id' => null,
                        'message' => 'Payment session not found',
                    ];
                }

                if ($session->status === 'paid' && $session->booking_id) {
                    return [
                        'status' => 'success',
                        'ref' => $session->merch_txn_ref,
                        'booking_id' => $session->booking_id,
                        'message' => 'Payment already completed',
                    ];
                }

                $session->fill([
                    'vpc_txn_response_code' => $responseCode,
                    'vpc_transaction_no' => isset($params['vpc_TransactionNo'])
                        ? (string) $params['vpc_TransactionNo']
                        : null,
                    'vpc_message' => $message,
                    'response' => $params,
                ]);

                if (! $this->onePay->isSuccessResponseCode($responseCode)) {
                    $session->status = 'failed';
                    $session->save();

                    return [
                        'status' => 'failed',
                        'ref' => $session->merch_txn_ref,
                        'booking_id' => null,
                        'message' => $message !== '' ? $message : 'Payment was not successful',
                    ];
                }

                $booking = $this->createBookingFromSession($session, $params);

                $session->status = 'paid';
                $session->booking_id = $booking->id;
                $session->paid_at = now();
                $session->save();

                return [
                    'status' => 'success',
                    'ref' => $session->merch_txn_ref,
                    'booking_id' => $booking->id,
                    'message' => 'Payment successful',
                ];
            });

            return $outcome;
        } catch (ValidationException $e) {
            $first = collect($e->errors())->flatten()->first();

            return [
                'status' => 'failed',
                'ref' => $ref,
                'booking_id' => null,
                'message' => is_string($first) ? $first : 'Unable to create booking after payment',
            ];
        } catch (\Throwable $e) {
            Log::error('OnePay finalize failed', [
                'ref' => $ref,
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'ref' => $ref,
                'booking_id' => null,
                'message' => 'Unable to finalize payment',
            ];
        }
    }

    /**
     * @param  array<string, mixed>  $params
     */
    private function createBookingFromSession(PaymentSession $session, array $params): Booking
    {
        $data = $session->payload;
        $data['children'] = (int) ($data['children'] ?? 0);
        $data['infants'] = (int) ($data['infants'] ?? 0);
        $data['status'] = 'confirmed';
        $data['type'] = 'booking';
        $data['payment_method'] = 'onepay';
        $data['payment_ref'] = $session->merch_txn_ref;
        $data['payment_txn_no'] = isset($params['vpc_TransactionNo'])
            ? (string) $params['vpc_TransactionNo']
            : null;
        $data['paid_amount_vnd'] = (int) $session->amount_vnd;
        $data['paid_at'] = now();

        $tour = null;

        if (! empty($data['tour_id'])) {
            $tour = Tour::query()->lockForUpdate()->find($data['tour_id']);
        } elseif (! empty($data['tour_slug'])) {
            $tour = Tour::query()
                ->lockForUpdate()
                ->where('slug', $data['tour_slug'])
                ->first();
        }

        if ($tour) {
            $data['tour_id'] = $tour->id;
            $data['tour_slug'] = $data['tour_slug'] ?? $tour->slug;
            $data['tour_name'] = $data['tour_name'] ?? $tour->name;

            if (! $tour->isOpen()) {
                throw ValidationException::withMessages([
                    'tour_id' => ['This tour is closed or fully booked.'],
                ]);
            }

            $needed = $tour->seatsNeededForBooking(
                (int) $data['adults'],
                (int) $data['children'],
            );

            if ($needed < 1) {
                throw ValidationException::withMessages([
                    'adults' => ['Please select at least one passenger.'],
                ]);
            }

            if ($needed > (int) $tour->available_seats) {
                throw ValidationException::withMessages([
                    'adults' => [
                        "Only {$tour->available_seats} seat(s) left for this tour.",
                    ],
                ]);
            }
        }

        $booking = Booking::query()->create($data);

        if ($tour) {
            $tour->consumeSeats(
                $tour->seatsNeededForBooking(
                    (int) $data['adults'],
                    (int) $data['children'],
                ),
            );
        }

        return $booking;
    }
}
