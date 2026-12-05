<?php

namespace App\Services;

use Midtrans\Config;
use Midtrans\Snap;
use App\Models\Course;
use App\Models\User;

class MidtransService
{
    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = (bool) config('midtrans.is_production', false);
        Config::$isSanitized  = (bool) config('midtrans.is_sanitized', true);
        Config::$is3ds        = (bool) config('midtrans.is_3ds', true);

        // kalau mau cek, pakai Log::info, jangan dd():
        // \Log::info('Midtrans config', [
        //     'server_key'    => Config::$serverKey,
        //     'is_production' => Config::$isProduction,
        // ]);
    }

    /** Buat Snap Token dari payload mentah */
    public function createSnapToken(array $params): string
    {
        return Snap::getSnapToken($params);
    }

    /** Helper: Snap untuk 1 course */
    public function createSnapForCourse(User $user, Course $course): array
    {
        $price = (int) ($course->price ?? 0);
        $orderId = 'COURSE-' . $course->id . '-' . time();

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $price,
            ],
            'item_details' => [[
                'id'       => (string) $course->id,
                'price'    => $price,
                'quantity' => 1,
                'name'     => mb_substr($course->title, 0, 50),
            ]],
            'customer_details' => [
                'first_name' => $user->name,
                'email'      => $user->email,
            ],
            'metadata' => [
                'course_id' => $course->id,
                'user_id'   => $user->id,
            ],
        ];

        $snapToken = Snap::getSnapToken($payload);

        return [
            'order_id'   => $orderId,
            'snap_token' => $snapToken,
            'payload'    => $payload,
        ];
    }

    public function parseNotification(): object
    {
        $notif = new \Midtrans\Notification();

        return (object) [
            'order_id'           => $notif->order_id,
            'transaction_status' => $notif->transaction_status,
            'payment_type'       => $notif->payment_type,
            'fraud_status'       => $notif->fraud_status ?? null,
            'gross_amount'       => $notif->gross_amount ?? null,
        ];
    }

    public function handleNotification()
    {
        // opsional nanti kalau mau rapihin notif di sini
    }
}
