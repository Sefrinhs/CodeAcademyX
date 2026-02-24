<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\InstructorApplication;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InstructorRequestController extends Controller
{
    // LIST pengajuan
    public function index(Request $request)
    {
        $applications = InstructorApplication::query()
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('superadmin.instructor_requests.index', compact('applications'));
    }

    // DETAIL satu pengajuan
    public function show(InstructorApplication $application)
    {
        return view('superadmin.instructor_requests.show', compact('application'));
    }

    // APPROVE → buat akun instructor
    public function approve(InstructorApplication $application)
    {
        if ($application->status === 'approved') {
            return back()->with('error', 'Pengajuan ini sudah di-approve sebelumnya.');
        }

        DB::beginTransaction();

        try {
            // --- INI BAGIAN YANG KAMU MINTA ---
            $user = User::create([
                'name'      => $application->full_name,
                'email'     => $application->email,
                'password'  => Hash::make('password123'),   // bisa diganti kirim via email
                'role'      => 'instructor',
                'is_active' => true,
            ]);

            $application->status = 'approved';
            $application->save();

            DB::commit();

            return back()->with('ok', 'Pengajuan disetujui dan akun instructor sudah dibuat.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat approve: '.$e->getMessage());
        }
    }

    // REJECT
    public function reject(InstructorApplication $application)
    {
        if ($application->status === 'rejected') {
            return back()->with('error', 'Pengajuan ini sudah ditolak sebelumnya.');
        }

        $application->status = 'rejected';
        $application->save();

        return back()->with('ok', 'Pengajuan telah ditolak.');
    }
}
