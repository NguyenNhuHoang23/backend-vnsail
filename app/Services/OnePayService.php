<?php

namespace App\Services;

use App\Models\PaymentSession;
use Illuminate\Support\Str;

class OnePayService
{
    /**
     * @param  array<string, mixed>  $payload
     */
    public function createPaymentSession(array $payload, int $amountUsd): PaymentSession
    {
        $amountUsd = max(1, $amountUsd);
        $rate = max(1, (float) config('onepay.usd_vnd_rate', 25000));
        $amountVnd = (int) round($amountUsd * $rate);

        $merchTxnRef = 'VNS'.now()->format('YmdHis').Str::upper(Str::random(6));

        return PaymentSession::query()->create([
            'merch_txn_ref' => $merchTxnRef,
            'order_info' => Str::limit(
                (string) ($payload['tour_name'] ?? 'VNSAILS Booking'),
                34,
                '',
            ),
            'payload' => $payload,
            'amount_vnd' => $amountVnd,
            'amount_usd' => $amountUsd,
            'currency' => (string) config('onepay.currency', 'VND'),
            'status' => 'pending',
        ]);
    }

    public function buildRedirectUrl(PaymentSession $session, string $clientIp): string
    {
        $params = [
            'vpc_Version' => (string) config('onepay.version', '2'),
            'vpc_Command' => (string) config('onepay.command', 'pay'),
            'vpc_AccessCode' => (string) config('onepay.access_code'),
            'vpc_Merchant' => (string) config('onepay.merchant_id'),
            'vpc_Locale' => (string) config('onepay.locale', 'en'),
            'vpc_Currency' => (string) config('onepay.currency', 'VND'),
            'vpc_ReturnURL' => (string) config('onepay.return_url'),
            'vpc_MerchTxnRef' => $session->merch_txn_ref,
            'vpc_OrderInfo' => (string) ($session->order_info ?: $session->merch_txn_ref),
            'vpc_Amount' => (string) ((int) $session->amount_vnd * 100),
            'vpc_TicketNo' => $clientIp !== '' ? $clientIp : '127.0.0.1',
            'AgainLink' => (string) config('onepay.again_link'),
            'Title' => (string) config('onepay.title', 'VNSAILS Payment'),
        ];

        if (! empty($session->payload['email'])) {
            $params['vpc_Customer_Email'] = Str::limit((string) $session->payload['email'], 24, '');
        }
        if (! empty($session->payload['phone'])) {
            $params['vpc_Customer_Phone'] = Str::limit((string) $session->payload['phone'], 16, '');
        }

        $params['vpc_SecureHash'] = $this->sign($params);

        return rtrim((string) config('onepay.payment_url'), '?').'?'.http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }

    /**
     * @param  array<string, mixed>  $params
     */
    public function sign(array $params): string
    {
        $hashData = $this->hashData($params);
        $secret = (string) config('onepay.hash_code');

        return strtoupper(hash_hmac('sha256', $hashData, pack('H*', $secret)));
    }

    /**
     * @param  array<string, mixed>  $params
     */
    public function verify(array $params): bool
    {
        $secureHash = strtoupper((string) ($params['vpc_SecureHash'] ?? ''));
        if ($secureHash === '') {
            return false;
        }

        unset($params['vpc_SecureHash'], $params['vpc_SecureHashType']);

        return hash_equals($secureHash, $this->sign($params));
    }

    public function isSuccessResponseCode(?string $code): bool
    {
        return (string) $code === '0';
    }

    /**
     * @param  array<string, mixed>  $params
     */
    private function hashData(array $params): string
    {
        $filtered = [];
        foreach ($params as $key => $value) {
            $key = (string) $key;
            $value = is_scalar($value) ? trim((string) $value) : '';
            if ($value === '') {
                continue;
            }
            if (str_starts_with($key, 'vpc_') || str_starts_with($key, 'user_')) {
                if (in_array($key, ['vpc_SecureHash', 'vpc_SecureHashType'], true)) {
                    continue;
                }
                $filtered[$key] = $value;
            }
        }

        ksort($filtered);

        $parts = [];
        foreach ($filtered as $key => $value) {
            $parts[] = $key.'='.$value;
        }

        return implode('&', $parts);
    }
}
