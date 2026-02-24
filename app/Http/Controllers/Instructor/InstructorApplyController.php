<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\InstructorApplication;
use Illuminate\Http\Request;

class InstructorApplyController extends Controller
{
    // Tampilkan form apply (public, tidak perlu login)
    public function create()
    {
        return view('instructor.apply');
    }

    // Simpan pengajuan ke database
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'                  => ['required', 'string', 'max:255'],
            'email'                      => ['required', 'email', 'max:255', 'unique:instructor_applications,email'],
            'phone'                      => ['nullable', 'string', 'max:50'],
            'bio'                        => ['nullable', 'string'],
            'expertise_area'             => ['nullable', 'string', 'max:255'],
            'planned_course_title'       => ['required', 'string', 'max:255'],
            'planned_course_category'    => ['nullable', 'string', 'max:255'],
            'planned_course_level'       => ['nullable', 'string', 'max:50'],
            'planned_course_description' => ['nullable', 'string'],
            'portfolio_url'              => ['nullable', 'string', 'max:255'],
        ]);

        // status default pending
        $data['status'] = 'pending';

        InstructorApplication::create($data);

        return redirect()
            ->route('instructor.apply')
            ->with('ok', 'Pengajuan instructor berhasil dikirim! Tunggu persetujuan superadmin.');
    }
}
