<?php

namespace App\Http\Controllers;

use App\Models\InstructorApplication;
use Illuminate\Http\Request;


class InstructorApplicationController extends Controller
{
    /**
     * Tampilkan form pengajuan instructor.
     * Route: GET /instructor/apply
     */
    public function create()
    {
        return view('instructor.apply');
    }

    /**
     * Simpan pengajuan instructor.
     * Route: POST /instructor/apply
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'                  => ['required', 'string', 'max:150'],
            'email'                      => ['required', 'email', 'max:150'],
            'phone'                      => ['nullable', 'string', 'max:50'],
            'bio'                        => ['nullable', 'string'],
            'expertise_area'             => ['nullable', 'string', 'max:150'],
            'planned_course_title'       => ['required', 'string', 'max:200'],
            'planned_course_category'    => ['nullable', 'string', 'max:150'],
            'planned_course_level'       => ['nullable', 'string', 'max:50'],
            'planned_course_description' => ['nullable', 'string'],
            'portfolio_url'              => ['nullable', 'string', 'max:255'],
        ]);

        // Status default: pending
        $data['status'] = 'pending';

        InstructorApplication::create($data);

        return redirect()
            ->route('instructor.apply')
            ->with('ok', 'Pengajuan kamu sudah dikirim. Mohon tunggu persetujuan dari tim admin.');
    }
}
