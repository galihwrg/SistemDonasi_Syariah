<?php

namespace App\Services;

use App\Models\Donation;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    /**
     * Cek apakah kredensial Midtrans Server Key telah dikonfigurasi secara valid.
     */
    public function hasValidCredentials(): bool
    {
        $serverKey = config('midtrans.server_key');

        return !empty($serverKey)
            && !str_contains($serverKey, 'sample-key')
            && !str_contains($serverKey, 'sample');
    }

    /**
     * Cek apakah sebuah snap token merupakan mock/fallback token lokal.
     */
    public function isMockToken(?string $token): bool
    {
        return empty($token) || str_starts_with($token, 'SNAP-MOCK-');
    }

    /**
     * Buat Snap Token transaksi donasi melalui Midtrans API.
     */
    public function createSnapToken(Donation $donation, ?string $itemTitle = null): ?string
    {
        $serverKey = config('midtrans.server_key');
        $apiUrl = config('midtrans.api_url');

        // Jika kredensial Server Key belum diset, langsung gunakan mode mock/simulasi tanpa menunggu timeout HTTP
        if (!$this->hasValidCredentials()) {
            $mockToken = 'SNAP-MOCK-' . md5($donation->midtrans_order_id . time());
            $donation->update(['midtrans_snap_token' => $mockToken]);
            return $mockToken;
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $donation->midtrans_order_id,
                'gross_amount' => (int) $donation->amount,
            ],
            'customer_details' => [
                'first_name' => $donation->donor_name ?: 'Hamba Allah',
                'email' => str_contains($donation->donor_contact ?? '', '@') 
                    ? $donation->donor_contact 
                    : 'donatur@kuantumpelopor.id',
                'phone' => !str_contains($donation->donor_contact ?? '', '@') && !empty($donation->donor_contact)
                    ? $donation->donor_contact
                    : '081234567890',
            ],
            'item_details' => [
                [
                    'id' => 'ART-' . ($donation->artwork_id ?? 'UMUM'),
                    'price' => (int) $donation->amount,
                    'quantity' => 1,
                    'name' => mb_strimwidth($itemTitle ?: 'Infaq & Donasi Dakwah Visual', 0, 45, '...'),
                ]
            ],
            'callbacks' => [
                'finish' => route('home'),
            ],
        ];

        // Konfigurasi metode pembayaran sesuai pilihan donatur
        if ($donation->payment_method === 'qris') {
            $payload['enabled_payments'] = ['gopay', 'qris', 'shopeepay'];
        } elseif ($donation->payment_method === 'bank_transfer') {
            $payload['enabled_payments'] = ['echannel', 'permata_va', 'bca_va', 'bni_va', 'bri_va', 'other_va'];
        }

        try {
            $response = Http::timeout(5)
                ->withBasicAuth($serverKey, '')
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->post($apiUrl, $payload);

            if ($response->successful()) {
                $token = $response->json()['token'] ?? null;
                if ($token) {
                    $donation->update(['midtrans_snap_token' => $token]);
                    return $token;
                }
            } else {
                Log::warning('Midtrans API Snap Token response error', [
                    'order_id' => $donation->midtrans_order_id,
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('Midtrans API Connection error: ' . $e->getMessage());
        }

        // Mock token fallback untuk lingkungan testing / offline sandbox dev
        $mockToken = 'SNAP-MOCK-' . md5($donation->midtrans_order_id . time());
        $donation->update(['midtrans_snap_token' => $mockToken]);
        return $mockToken;
    }

    /**
     * Verifikasi keaslian signature hash dari callback notifikasi Midtrans.
     * Formula: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = config('midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expectedSignature, $signatureKey);
    }
}
