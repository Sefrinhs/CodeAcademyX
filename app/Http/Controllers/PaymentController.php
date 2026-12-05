<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Transaction;
use App\Models\Enrollment;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * @var \App\Services\MidtransService
     */
    protected $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * Halaman checkout untuk 1 course.
     *
     * GET /payments/{course}/checkout
     */
    public function checkout(Request $request, Course $course)
    {
        $user = Auth::user();

        // Kalau course gratis, langsung enroll tanpa pembayaran
        if ((int) ($course->price ?? 0) <= 0) {
            Enrollment::firstOrCreate([
                'user_id'   => $user->id,
                'course_id' => $course->id,
            ]);

            return redirect()
                ->route('enroll.index')
                ->with('ok', 'Kamu berhasil mendaftar course gratis.');
        }

        // Generate order_id unik
        $orderId = 'ORD-' . date('YmdHis') . '-' . $user->id . '-' . $course->id;

        // Simpan transaksi (status pending)
        $transaction = Transaction::create([
            'user_id'            => $user->id,
            'course_id'          => $course->id,
            'order_id'           => $orderId,
            'amount'             => $course->price,
            'transaction_status' => 'pending',
        ]);

        // Susun payload untuk Midtrans Snap
        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) $course->price,
            ],
            'item_details' => [[
                'id'       => (string) $course->id,
                'price'    => (int) $course->price,
                'quantity' => 1,
                'name'     => mb_substr($course->title, 0, 50),
            ]],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
            ],
        ];

        try {
            $snapToken = $this->midtrans->createSnapToken($params);

            if (! $snapToken) {
                throw new \Exception('Snap token tidak ditemukan.');
            }

            return view('payments.checkout', [
                'course'      => $course,
                'snapToken'   => $snapToken,
                'orderId'     => $orderId,
                'transaction' => $transaction,
            ]);
        } catch (\Exception $e) {
            dd('Midtrans error: ' . $e->getMessage());
        }
    }

    /**
     * Halaman finish dari client (form POST dari Snap).
     *
     * POST /payments/finish
     *
     * Di checkout.blade.php:
     *  - hidden input name="result_data" diisi JSON dari Snap (onSuccess / onPending / onError)
     */
    public function finish(Request $request)
    {
        $resultJson = $request->input('result_data');
        $data       = null;

        if ($resultJson) {
            $data = json_decode($resultJson);
        }

        // Ambil data dari JSON kalau ada, kalau tidak fallback ke query param
        $orderId           = $data->order_id           ?? $request->get('order_id');
        $statusCode        = $data->status_code        ?? $request->get('status_code');
        $transactionStatus = $data->transaction_status ?? $request->get('transaction_status');
        $paymentType       = $data->payment_type       ?? $request->get('payment_type');
        $grossAmount       = $data->gross_amount       ?? $request->get('gross_amount');

        $transaction = null;
        $course      = null;

        if ($orderId) {
            $transaction = Transaction::where('order_id', $orderId)->first();
            $course      = $transaction?->course;
            
            // FIX FOR LOCALHOST:
            // Karena localhost tidak bisa terima Webhook Midtrans,
            // kita update status manual berdasarkan kembalian dari Snap (Frontend)
            if ($transaction && ($transactionStatus == 'capture' || $transactionStatus == 'settlement')) {
                // Simpan status success
                $transaction->update(['transaction_status' => 'success']);
                
                // Enroll user
                Enrollment::firstOrCreate([
                    'user_id'   => $transaction->user_id,
                    'course_id' => $transaction->course_id,
                ]);
            }
        }

        return view('payments.finish', [
            'transaction'        => $transaction,
            'course'             => $course,
            'orderId'            => $orderId,
            'statusCode'         => $statusCode,
            'transactionStatus'  => $transactionStatus,
            'paymentType'        => $paymentType,
            'grossAmount'        => $grossAmount,
            'rawResult'          => $data,
        ]);
    }

    /**
     * Endpoint notifikasi Midtrans (server-to-server).
     *
     * POST /payments/notification
     */
    public function notification(Request $request)
    {
        try {
            // Baca notifikasi dari Midtrans SDK melalui MidtransService
            $notif = $this->midtrans->parseNotification();

            $orderId           = $notif->order_id;
            $transactionStatus = $notif->transaction_status;
            $paymentType       = $notif->payment_type;
            $fraudStatus       = $notif->fraud_status ?? null;
            $grossAmount       = $notif->gross_amount ?? null;

            $transaction = Transaction::where('order_id', $orderId)->first();

            if (! $transaction) {
                Log::warning('Midtrans notif: transaksi tidak ditemukan', [
                    'order_id' => $orderId,
                ]);

                return response()->json(['message' => 'Transaction not found'], 404);
            }

            // Update status transaksi
            $status = $transaction->transaction_status;

            switch ($transactionStatus) {
                case 'capture':
                    if ($paymentType == 'credit_card') {
                        if ($fraudStatus == 'challenge') {
                            $status = 'challenge';
                        } else {
                            $status = 'success';
                        }
                    } else {
                        $status = 'success';
                    }
                    break;

                case 'settlement':
                    $status = 'success';
                    break;

                case 'pending':
                    $status = 'pending';
                    break;

                case 'deny':
                case 'expire':
                case 'cancel':
                    $status = 'failed';
                    break;
            }

            $transaction->transaction_status = $status;
            $transaction->payment_type = $paymentType;
            // Kalau punya kolom raw_response baru isi ini:
            // $transaction->raw_response = json_encode($notif);
            $transaction->save();

            // Jika sukses → enroll user ke course
            if ($status === 'success') {
                Enrollment::firstOrCreate([
                    'user_id'   => $transaction->user_id,
                    'course_id' => $transaction->course_id,
                ]);
            }

            return response()->json(['message' => 'OK']);
        } catch (\Exception $e) {
            Log::error('Midtrans notif error: ' . $e->getMessage());

            return response()->json(['message' => 'Error'], 500);
        }
    }
}
