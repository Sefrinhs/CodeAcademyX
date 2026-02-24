@extends('layouts.volt')

@section('title','Superadmin • Transactions')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .transactions-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .transactions-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }

    /* Header Section */
    .transactions-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 2.5rem 2.5rem 2rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .transactions-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .header-content {
        position: relative;
        z-index: 1;
    }

    .header-badge {
        display: inline-block;
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem 1.25rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .header-title {
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    /* Filter Form */
    .filter-form {
        position: relative;
        z-index: 10;
        display: flex;
        gap: 1.25rem;
        flex-wrap: wrap;
        align-items: center;
        background: rgba(255, 255, 255, 0.15);
        padding: 1.25rem;
        border-radius: 16px;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .filter-group {
        display: flex;
        gap: 0.75rem;
        flex: 1;
        min-width: 300px;
    }

    .filter-form input[type="date"],
    .filter-form select {
        background: white !important;
        border: 2px solid transparent;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        flex: 1;
    }

    .filter-form input[type="date"]:focus,
    .filter-form select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.2);
    }

    .action-group {
        display: flex;
        gap: 0.75rem;
    }

    .filter-btn {
        background: white;
        color: #2563eb;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .filter-btn:hover {
        transform: translateY(-2px);
        background: #f1f5f9;
    }

    .export-btn {
        background: #1e293b;
        color: white;
        border: none;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        text-decoration: none;
    }

    .export-btn:hover {
        background: #0f172a;
        color: white;
        transform: translateY(-2px);
    }

    /* Table Card */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .custom-table {
        width: 100%;
        margin: 0;
    }

    .custom-table thead {
        background: #f8fafc;
    }

    .custom-table thead th {
        padding: 1.25rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: none;
    }

    .custom-table tbody td {
        padding: 1.25rem 1.5rem;
        color: #1e293b;
        border-top: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    /* Status Badges */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 1rem;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .status-badge.paid {
        background: #d1fae5;
        color: #065f46;
    }

    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-badge.failed {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-badge.unknown {
        background: #f1f5f9;
        color: #64748b;
    }

    .invoice-number {
        font-weight: 800;
        color: #2563eb;
        font-family: 'JetBrains Mono', 'Courier New', monospace;
        font-size: 0.9rem;
    }

    .amount-text {
        font-weight: 800;
        color: #1e293b;
    }

    .buyer-info {
        display: flex;
        flex-direction: column;
    }

    .buyer-email {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
    }

    .table-footer {
        padding: 1.5rem 2rem;
        background: white;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
</style>

<div class="transactions-container">
    <div class="transactions-wrapper">

        {{-- Header with Filters --}}
        <div class="transactions-header">
            <div class="header-content">
                <div class="header-badge">
                    <i class="bi bi-wallet2 me-2"></i> Financial Audit
                </div>
                <h1 class="header-title">💸 Transaction History</h1>
                <p class="mb-4 opacity-90">Review and reconcile all academy payments and student enrollments</p>

                {{-- Filter Form --}}
                <form method="GET" class="filter-form">
                    <div class="filter-group">
                        <input type="date" name="from" value="{{ $from }}" title="Start Date">
                        <input type="date" name="to" value="{{ $to }}" title="End Date">
                        
                        <select name="status" onchange="this.form.submit()">
                            <option value="all" {{ $status=='all' ? 'selected':'' }}>All Status</option>
                            <option value="paid" {{ $status=='paid'? 'selected':'' }}>Paid (Success/Settlement)</option>
                            <option value="pending" {{ $status=='pending'? 'selected':'' }}>Pending</option>
                            <option value="failed" {{ $status=='failed'? 'selected':'' }}>Failed</option>
                            <option value="expire" {{ $status=='expire'? 'selected':'' }}>Expired</option>
                        </select>
                    </div>

                    <div class="action-group">
                        <button type="submit" class="filter-btn">
                            <i class="bi bi-funnel-fill"></i> Filter
                        </button>

                        <a href="{{ route('superadmin.transactions.export', request()->query()) }}" class="export-btn">
                            <i class="bi bi-file-earmark-spreadsheet-fill"></i> Export CSV
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Transactions Table --}}
        <div class="table-card">
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Buyer</th>
                            <th>Course</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($payments as $pay)
                            @php
                                $invoice     = $pay->order_id ?? ('INV-'.$pay->id);
                                $buyerEmail  = $pay->user->email   ?? '-';
                                $courseTitle = $pay->course->title ?? '-';
                                $amountText  = 'Rp '.number_format($pay->amount ?? 0, 0, ',', '.');
                                $method      = $pay->payment_type ?? '-';
                                $dateText    = optional($pay->created_at)->format('d M Y, H:i');

                                $rawStatus   = str_replace('_', ' ', strtolower($pay->transaction_status ?? 'unknown'));
                                $badgeClass  = 'unknown';
                                $label       = ucfirst($rawStatus);

                                if (in_array($pay->transaction_status, ['success', 'settlement', 'capture'])) {
                                    $badgeClass = 'paid';
                                    $label = 'Paid';
                                } elseif ($pay->transaction_status === 'pending') {
                                    $badgeClass = 'pending';
                                } elseif (in_array($pay->transaction_status, ['failed', 'expire', 'deny', 'cancel'])) {
                                    $badgeClass = 'failed';
                                }
                            @endphp

                            <tr>
                                <td><span class="invoice-number">#{{ $invoice }}</span></td>
                                <td>
                                    <div class="buyer-info">
                                        <span class="fw-bold">{{ $pay->user->name ?? '-' }}</span>
                                        <span class="buyer-email">{{ $buyerEmail }}</span>
                                    </div>
                                </td>
                                <td><span class="fw-semibold">{{ Str::limit($courseTitle, 35) }}</span></td>
                                <td><span class="amount-text">{{ $amountText }}</span></td>
                                <td><span class="badge bg-light text-dark fw-bold">{{ strtoupper($method) }}</span></td>
                                <td><span class="status-badge {{ $badgeClass }}">{{ $label }}</span></td>
                                <td><span class="text-muted small fw-bold">{{ $dateText }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <i class="bi bi-clipboard-x display-3 mb-3 text-muted"></i>
                                        <p class="h5 text-muted">No transactions recorded for this period</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div class="info-text">
                    Showing <strong>{{ $payments->firstItem() ?? 0 }}–{{ $payments->lastItem() ?? 0 }}</strong>
                    of <strong>{{ $payments->total() }}</strong> transactions
                </div>

                <div>
                    {{ $payments->onEachSide(1)->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
