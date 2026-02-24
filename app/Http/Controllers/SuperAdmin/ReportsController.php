<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Course;
use App\Models\User;

class ReportsController extends Controller
{
    public function index(Request $request)
    {
        // RANGE FILTER
        $range = $request->get('range', '30');

        if ($range === '90') {
            $start = now()->subDays(90);
        } elseif ($range === 'ytd') {
            $start = now()->startOfYear();
        } else {
            $start = now()->subDays(30);
            $range = '30';
        }

        $successStatuses = ['success', 'settlement', 'capture'];

        // ======================
        // GMV
        // ======================
        $gmv = Transaction::whereIn('transaction_status', $successStatuses)
            ->where('created_at', '>=', $start)
            ->sum('amount');

        // PAID ORDERS
        $paidOrders = Transaction::whereIn('transaction_status', $successStatuses)
            ->where('created_at', '>=', $start)
            ->count();

        // REFUND RATE (tidak ada refund di database → selalu 0)
        $refundRate = 0;

        // NEW INSTRUCTORS
        $newInstructors = User::where('role', 'instructor')
            ->where('created_at', '>=', $start)
            ->count();

        // SALES TREND CHART
        $salesTrend = Transaction::select([
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(amount) as total')
            ])
            ->whereIn('transaction_status', $successStatuses)
            ->where('created_at', '>=', $start)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date')
            ->get();

        $topCourses = Course::select('courses.*')
            ->join('transactions', 'transactions.course_id', '=', 'courses.id')
            ->whereIn('transactions.transaction_status', $successStatuses)
            ->groupBy('courses.id')
            ->selectRaw('COUNT(transactions.id) as orders, SUM(transactions.amount) as revenue')
            ->orderByDesc('revenue')
            ->limit(10)
            ->get();

        // TOP CATEGORIES
        $topCategories = Course::select('category', DB::raw('count(*) as count'))
            ->groupBy('category')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        return view('superadmin.reports.index', [
            'range'          => $range,
            'gmv'            => $gmv,
            'paidOrders'     => $paidOrders,
            'refundRate'     => $refundRate,
            'newInstructors' => $newInstructors,
            'salesTrend'     => $salesTrend,
            'topCourses'     => $topCourses,
            'topCategories'  => $topCategories,
        ]);
    }
}
