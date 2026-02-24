<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalUsers'      => User::count(),
            'totalCourses'    => Course::count(),
            'pendingCourses'  => Course::where('status','pending')->count(),
            'enrollments'     => Enrollment::count(),
            'revenue'         => class_exists(Payment::class) 
                                   ? (Payment::where('status','success')->sum('amount') ?? 0)
                                   : 0,
        ]);
    }
}
