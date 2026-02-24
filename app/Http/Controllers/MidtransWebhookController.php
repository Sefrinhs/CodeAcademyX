<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Payment;
use App\Models\Enrollment;

class MidtransWebhookController extends Controller
{
    /**
     * Endpoint webhook dari Midtrans.
     *
     * Route disarankan diletakkan di routes/api.php:
     *
     *  Route::post('/midtrans/webhook', [MidtransWebhookController::class, 'handle'])
     *      ->name('midtrans.webhook');
     */
    public function handle(Request $request)
    {
        // Simpan log dulu biar gampang debugging
        Log::info('Midtrans webhook received', $request->all());

        $payload = $request->all();

        // Pastikan field minimal yang dibutuhkan ada
        if (!isset($payload['order_id'], $payload['status_code'], $payload['gross_amount'], $payload['signature_key'])) {
            Log::warning('Midtrans webhook: payload tidak lengkap', $payload);
            return response()->json(['message' => 'Bad request'], 400);
        }

        $serverKey = config('midtrans.server_key');

        // Signature yang dikirim Midtrans
        $signatureFromMidtrans = $payload['signature_key'];

        // Hitung signature sendiri untuk verifikasi
        $computedSignature = hash(
            'sha512',
            $payload['order_id'] .
            $payload['status_code'] .
            $payload['gross_amount'] .
            $serverKey
        );

        if ($signatureFromMidtrans !== $computedSignature) {
            Log::warning('Midtrans webhook: invalid signature', [
                'from_midtrans' => $signatureFromMidtrans,
                'computed'      => $computedSignature,
            ]);

            return response()->json(['message' => 'Invalid signature'], 403);
        }

        // Cari payment berdasarkan order_id
        $payment = Payment::where('order_id', $payload['order_id'])->first();

        if (! $payment) {
            Log::warning('Midtrans webhook: payment tidak ditemukan', [
                'order_id' => $payload['order_id'],
            ]);

            // Tetap balas 200 supaya Midtrans tidak spam retry,
            // tapi kita catat di log
            return response()->json(['message' => 'Payment not found'], 200);
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $paymentType       = $payload['payment_type'] ?? null;
        $fraudStatus       = $payload['fraud_status'] ?? null;

        // Map status Midtrans -> status internal kita
        $status = $payment->status; // default tidak berubah

        switch ($transactionStatus) {
            case 'capture':
                if ($paymentType === 'credit_card') {
                    if ($fraudStatus === 'challenge') {
                        $status = 'challenge';
                    } else {
                        $status = 'paid';
                    }
                } else {
                    $status = 'paid';
                }
                break;

            case 'settlement':
                $status = 'paid';
                break;

            case 'pending':
                $status = 'pending';
                break;

            case 'deny':
            case 'cancel':
            case 'expire':
                $status = 'failed';
                break;

            case 'refund':
            case 'partial_refund':
                $status = 'refunded';
                break;
        }

        // Update data payment
        $payment->update([
            'status'          => $status,
            'payment_type'    => $paymentType,
            'fraud_status'    => $fraudStatus,
            'transaction_id'  => $payload['transaction_id'] ?? $payment->transaction_id,
            'transaction_time'=> $payload['transaction_time'] ?? $payment->transaction_time,
            'raw_notification'=> json_encode($payload),
        ]);

        // Jika sudah paid → buat / aktifkan enrollment
        if ($status === 'paid') {
            try {
                Enrollment::firstOrCreate(
                    [
                        'user_id'   => $payment->user_id,
                        'course_id' => $payment->course_id,
                    ],
                    [
                        // kolom tambahan silakan sesuaikan
                        'status'   => 'active',
                        'progress' => 0,
                    ]
                );
            } catch (\Throwable $e) {
                Log::error('Gagal membuat enrollment dari webhook Midtrans', [
                    'payment_id' => $payment->id,
                    'error'      => $e->getMessage(),
                ]);
            }
        }

        Log::info('Midtrans webhook processed successfully', [
            'order_id'          => $payment->order_id,
            'final_status'      => $payment->status,
            'transaction_status'=> $transactionStatus,
        ]);

        // Harus balas 200 OK supaya Midtrans berhenti retry
        return response()->json(['message' => 'OK'], 200);
    }
}
