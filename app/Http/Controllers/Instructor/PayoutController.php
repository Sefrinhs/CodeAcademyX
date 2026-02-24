<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payout;
use App\Models\Payment;

class PayoutController extends Controller
{
    /**
     * Tampilkan halaman saldo & riwayat payout instruktur.
     *
     * Route contoh (di web.php):
     *
     * Route::prefix('instructor')
     *   ->name('instructor.')
     *   ->middleware(RoleMiddleware::class . ':instructor')
     *   ->group(function () {
     *       Route::get('/payouts', [PayoutController::class, 'index'])->name('payouts.index');
     *       Route::post('/payouts', [PayoutController::class, 'store'])->name('payouts.store');
     *   });
     */
    public function index(Request $request)
    {
        $instructorId = Auth::id();

        // Saldo yang bisa ditarik
        $balance = $this->calculateInstructorBalance($instructorId);

        // Riwayat payout instruktur
        $payouts = Payout::where('instructor_id', $instructorId)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('instructor.payouts.index', compact('balance', 'payouts'));
    }

    /**
     * Ajukan permintaan payout (withdraw) baru.
     */
    public function store(Request $request)
    {
        $instructorId = Auth::id();

        // Hitung saldo saat ini
        $currentBalance = $this->calculateInstructorBalance($instructorId);

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:10000'], // contoh minimal 10.000
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        // Cek apakah saldo cukup
        if ($data['amount'] > $currentBalance) {
            return back()
                ->withErrors(['amount' => 'Nominal melebihi saldo yang tersedia.'])
                ->withInput();
        }

        // Buat record payout baru dengan status pending
        Payout::create([
            'instructor_id' => $instructorId,
            'amount'        => $data['amount'],
            'status'        => 'pending',       // pending | approved | rejected | paid
            'note'          => $data['note'] ?? null,
            'requested_at'  => now(),
        ]);

        return redirect()
            ->route('instructor.payouts.index')
            ->with('ok', 'Permintaan penarikan berhasil diajukan. Admin akan memproses payout kamu.');
    }

    /**
     * Hitung saldo instruktur yang bisa ditarik.
     *
     * Asumsi:
     *  - Tabel payments punya kolom:
     *      - instructor_id  (ID instruktur pemilik course)
     *      - status         (paid / pending / failed / refunded)
     *      - instructor_amount (nilai yang menjadi hak instruktur per transaksi)
     *  - Tabel payouts punya kolom:
     *      - instructor_id
     *      - amount
     *      - status (pending, approved, paid, rejected)
     *
     * Rumus saldo:
     *  total_earning = SUM(instructor_amount dari payments status 'paid')
     *  total_withdraw = SUM(amount dari payouts status != 'rejected')
     *  balance = total_earning - total_withdraw
     */
    protected function calculateInstructorBalance(int $instructorId): int|float
    {
        // Total hak instruktur dari transaksi yang sudah "paid"
        $totalEarning = Payment::where('instructor_id', $instructorId)
            ->where('status', 'paid')
            ->sum('instructor_amount');

        // Total yang sudah / sedang ditarik (pending, approved, paid)
        $totalWithdraw = Payout::where('instructor_id', $instructorId)
            ->whereIn('status', ['pending', 'approved', 'paid'])
            ->sum('amount');

        $balance = $totalEarning - $totalWithdraw;

        // Jangan sampai minus (jaga-jaga)
        return max($balance, 0);
    }
}
