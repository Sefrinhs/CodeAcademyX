<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index()
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        $certs = \App\Models\Certificate::with('course')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('certificates.index', compact('certs'));
    }

    public function show($courseId)
    {
        $user = \Illuminate\Support\Facades\Auth::user();
        // Cari sertifikat user untuk course ini
        $cert = \App\Models\Certificate::with('course', 'user')
            ->where('user_id', $user->id)
            ->where('course_id', $courseId)
            ->firstOrFail();

        $settings = \App\Models\PlatformSetting::first();

        return view('certificates.show', compact('cert', 'settings'));
    }
}
