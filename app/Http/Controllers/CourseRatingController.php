<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseRatingController extends Controller
{
    /**
     * Simpan rating dan review dari student.
     */
    public function store(Request $request, Course $course)
    {
        $user = Auth::user();

        // 1. Cek apakah sudah enroll
        if (!$user->isEnrolled($course->id)) {
            return back()->with('error', 'Anda harus terdaftar di course ini untuk memberikan rating.');
        }

        // 2. Cek apakah sudah pernah rate
        if ($user->hasRated($course->id)) {
            return back()->with('error', 'Anda sudah memberikan rating untuk course ini.');
        }

        // 3. Validasi
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        // 4. Simpan
        CourseRating::create([
            'user_id'   => $user->id,
            'course_id' => $course->id,
            'rating'    => $request->rating,
            'review'    => $request->review,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
