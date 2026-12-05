<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Course;
use App\Models\Transaction;
use App\Services\MidtransService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class MidtransNotificationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_can_receive_notification_without_auth_and_csrf()
    {
        // Setup data
        $user = User::factory()->create();
        $course = Course::factory()->create(['price' => 100000]);
        $transaction = Transaction::create([
            'user_id' => $user->id,
            'course_id' => $course->id,
            'order_id' => 'ORD-12345',
            'amount' => 100000,
            'transaction_status' => 'pending',
        ]);

        // Simulasikan payload dari Midtrans
        $payload = [
            'order_id' => 'ORD-12345',
            'transaction_status' => 'settlement',
            'payment_type' => 'bank_transfer',
            'gross_amount' => '100000.00',
        ];

        $this->mock(MidtransService::class, function ($mock) use ($payload) {
            $mock->shouldReceive('parseNotification')
                ->once()
                ->andReturn((object) $payload);
        });

        // Pastikan kita bisa POST ke endpoint tanpa token CSRF dan tanpa Login
        $response = $this->postJson(route('payments.notification'), $payload);

        // Harus 200 OK
        $response->assertStatus(200);
        $response->assertJson(['message' => 'OK']);

        // Pastikan status transaksi berubah jadi success
        $this->assertDatabaseHas('transactions', [
            'order_id' => 'ORD-12345',
            'transaction_status' => 'success',
        ]);

        // Pastikan user otomatis terdaftar ke course
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user->id,
            'course_id' => $course->id,
        ]);
    }
}
