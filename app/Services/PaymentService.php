<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentService
{
    private string $keyId;

    private string $keySecret;

    public function __construct()
    {
        $this->keyId = config('services.razorpay.key', 'rzp_live_Io1s9ctQtD0G1b');
        $this->keySecret = config('services.razorpay.secret', 'HO60ThPu65xyvH7ewH5eVcWp');
    }

    public function createRazorpayOrder(int $amount)
    {
        try {
            $response = Http::withBasicAuth($this->keyId, $this->keySecret)
                ->post('https://api.razorpay.com/v1/orders', [
                    'amount' => (int) ($amount * 100), // In paise
                    'currency' => 'INR',
                    'receipt' => 'txn_'.round(microtime(true) * 1000),
                ]);

            if ($response->successful()) {
                return (object) $response->json();
            }

            Log::warning('Razorpay Order API response not successful: '.$response->body());

            // Fallback for dev / mock
            return (object) [
                'id' => 'order_mock_'.round(microtime(true) * 1000),
                'amount' => $amount * 100,
                'currency' => 'INR',
            ];
        } catch (\Exception $e) {
            Log::error('Razorpay Order Exception: '.$e->getMessage());

            return (object) [
                'id' => 'order_mock_'.round(microtime(true) * 1000),
                'amount' => $amount * 100,
                'currency' => 'INR',
            ];
        }
    }

    public function refundPayment(string $paymentId)
    {
        try {
            $response = Http::withBasicAuth($this->keyId, $this->keySecret)
                ->post("https://api.razorpay.com/v1/payments/{$paymentId}/refund", []);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Razorpay Refund Error: '.$e->getMessage());

            return null;
        }
    }
}
