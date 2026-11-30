<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use App\Models\Donation;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function __construct(
        protected MidtransService $midtransService
    ) {}

    /**
     * Simpan transaksi infaq / donasi apresiasi karya dakwah dan kembalikan Snap Token.
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'artwork_id' => ['nullable', 'exists:artworks,id'],
            'amount' => ['required', 'numeric', 'min:5000'],
            'donor_name' => ['nullable', 'string', 'max:100'],
            'donor_contact' => ['nullable', 'string', 'max:100'],
            'prayer_message' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:qris,bsi_va,bank_transfer'],
        ], [
            'amount.required' => 'Nominal donasi wajib dipilih atau diisi.',
            'amount.min' => 'Nominal donasi minimal Rp 5.000.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'payment_method.in' => 'Metode pembayaran tidak valid.',
        ]);

        // Jika artwork_id kosong (misal infaq umum jadwal salat), ambil karya dakwah pertama yang disetujui sebagai rujukan
        $artworkId = $validated['artwork_id'] ?? null;
        $artworkTitle = 'Infaq Dakwah Visual Umat';
        if ($artworkId) {
            $art = Artwork::find($artworkId);
            if ($art) $artworkTitle = $art->title;
        } else {
            $firstArt = Artwork::where('status', 'approved')->first();
            $artworkId = $firstArt?->id ?? 1;
        }

        $orderId = 'INFAQ-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $donation = Donation::create([
            'artwork_id' => $artworkId,
            'donor_name' => $validated['donor_name'] ?: 'Hamba Allah',
            'donor_contact' => $validated['donor_contact'],
            'prayer_message' => $validated['prayer_message'],
            'amount' => $validated['amount'],
            'payment_method' => $validated['payment_method'],
            'payment_status' => 'pending',
            'midtrans_order_id' => $orderId,
        ]);

        // Buat Snap Token Midtrans
        $snapToken = $this->midtransService->createSnapToken($donation, $artworkTitle);
        $isMock = $this->midtransService->isMockToken($snapToken);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Niat infaq Anda telah tercatat dengan amanah.',
                'order_id' => $orderId,
                'snap_token' => $snapToken,
                'is_mock' => $isMock,
                'donation' => $donation,
            ]);
        }

        return redirect()->back()->with('success', 'Alhamdulillah, data infaq Anda telah tercatat.');
    }

    /**
     * Endpoint API JSON untuk generate / refresh Snap Token.
     */
    public function getSnapToken(Request $request): JsonResponse
    {
        return $this->store($request);
    }

    /**
     * Simulasi pelunasan donasi instan untuk lingkungan pengujian dev / sandbox mock.
     */
    public function simulateSettlement(Request $request, string $orderId): JsonResponse
    {
        $donation = Donation::where('midtrans_order_id', $orderId)->first();

        if (!$donation) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi donasi tidak ditemukan.',
            ], 404);
        }

        $donation->update([
            'payment_status' => 'settlement',
            'settled_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Simulasi pelunasan infaq berhasil diselesaikan.',
            'order_id' => $orderId,
            'payment_status' => 'settlement',
            'donation' => $donation,
        ]);
    }

    /**
     * Webhook Notification Handler resmi dari Midtrans API.
     */
    public function handleWebhook(Request $request): JsonResponse
    {
        $payload = $request->all();

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;
        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount) {
            return response()->json(['status' => 'error', 'message' => 'Payload tidak lengkap'], 400);
        }

        // Cari transaksi donasi berdasarkan order_id
        $donation = Donation::where('midtrans_order_id', $orderId)->first();
        if (!$donation) {
            return response()->json(['status' => 'error', 'message' => 'Transaksi tidak ditemukan'], 404);
        }

        // Verifikasi keaslian signature jika signature_key disertakan
        if ($signatureKey && !$this->midtransService->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning("Midtrans Webhook: Signature verification failed for order {$orderId}");
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        // Petakan status transaksi Midtrans ke status aplikasi
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $donation->update(['payment_status' => 'pending']);
            } else if ($fraudStatus === 'accept') {
                $donation->update([
                    'payment_status' => 'settlement',
                    'settled_at' => now(),
                ]);
            }
        } elseif ($transactionStatus === 'settlement') {
            $donation->update([
                'payment_status' => 'settlement',
                'settled_at' => now(),
            ]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            $donation->update(['payment_status' => 'cancel']);
        } elseif ($transactionStatus === 'pending') {
            $donation->update(['payment_status' => 'pending']);
        }

        Log::info("Midtrans Webhook processed: Order {$orderId} status set to {$donation->payment_status}");

        return response()->json([
            'status' => 'success',
            'message' => 'Notifikasi berhasil diproses',
            'order_id' => $orderId,
            'payment_status' => $donation->payment_status,
        ]);
    }
}

