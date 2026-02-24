<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    /**
     * List transaksi (dengan filter sederhana).
     */
    public function index(Request $request)
    {
        // filter dari query string
        $from   = $request->input('from');    // format: YYYY-MM-DD
        $to     = $request->input('to');      // format: YYYY-MM-DD
        $status = $request->input('status', 'all');

        // ambil transaction + relasi user & course
        $query = Transaction::with(['user', 'course'])->latest();

        // filter tanggal
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }

        // filter status
        if ($status && $status !== 'all') {
            if ($status === 'paid') {
                $query->whereIn('transaction_status', ['success', 'settlement', 'capture']);
            } else {
                $query->where('transaction_status', $status);
            }
        }

        // paginate
        $payments = $query->paginate(20)->withQueryString();

        return view('superadmin.transactions.index', [
            'payments' => $payments,
            'from'     => $from,
            'to'       => $to,
            'status'   => $status,
        ]);
    }

    /**
     * Export filters to CSV
     */
    public function exportCsv(Request $request)
    {
        $from   = $request->input('from');
        $to     = $request->input('to');
        $status = $request->input('status', 'all');

        $query = Transaction::with(['user', 'course'])->latest();

        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }
        if ($status && $status !== 'all') {
            $query->where('transaction_status', $status);
        }

        $payments = $query->get();

        $filename = "transactions-" . date('Y-m-d-His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($payments) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['Invoice', 'Buyer', 'Course', 'Amount', 'Method', 'Status', 'Date']);

            foreach ($payments as $pay) {
                // Determine status label same as view
                $rawStatus = strtolower($pay->transaction_status ?? 'unknown');
                $statusLabel = ucfirst($rawStatus);
                if (in_array($rawStatus, ['success', 'settlement', 'capture'])) {
                    $statusLabel = 'Paid';
                }

                fputcsv($file, [
                    $pay->order_id ?? ('INV-'.$pay->id),
                    $pay->user->email ?? '-',
                    $pay->course->title ?? '-',
                    number_format($pay->amount, 0, ',', '.'),
                    $pay->payment_type ?? '-',
                    $statusLabel,
                    optional($pay->created_at)->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
