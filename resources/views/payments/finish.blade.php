@extends('layouts.volt')

@section('title', 'Status Pembayaran')

@section('content')
<style>
    .status-wrapper {
        max-width: 720px;
        margin: 0 auto;
        padding-top: 2rem;
    }

    .status-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
        background: #fff;
        text-align: center;
        padding: 3rem 2rem;
    }

    .status-icon-box {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    
    .status-success { background: #dcfce7; color: #16a34a; }
    .status-pending { background: #fef9c3; color: #ca8a04; }
    .status-failed  { background: #fee2e2; color: #dc2626; }

    .detail-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 1.5rem;
        margin-top: 2rem;
        text-align: left;
    }

    .btn-action {
        border-radius: 0.75rem;
        padding: 0.75rem 2rem;
        font-weight: 600;
        margin-top: 1rem;
    }
</style>

<div class="status-wrapper">
    
    <div class="card status-card">
        
        @php
            $status = strtolower($transactionStatus ?? 'pending');
            // Mapping status
            if(in_array($status, ['capture', 'settlement', 'success'])) {
                $finalStatus = 'success';
            } elseif($status == 'pending') {
                $finalStatus = 'pending';
            } else {
                $finalStatus = 'failed';
            }
        @endphp

        {{-- ICON --}}
        @if($finalStatus == 'success')
            <div class="status-icon-box status-success">
                <i class="bi bi-check-lg" style="font-size: 3rem;"></i>
            </div>
            <h2 class="fw-bold mb-2">Pembayaran Berhasil!</h2>
            <p class="text-muted">Terima kasih, pembayaran kamu telah dikonfirmasi.</p>
        @elseif($finalStatus == 'pending')
            <div class="status-icon-box status-pending">
                <i class="bi bi-hourglass-split" style="font-size: 3rem;"></i>
            </div>
            <h2 class="fw-bold mb-2">Menunggu Pembayaran</h2>
            <p class="text-muted">Silakan selesaikan pembayaran kamu sesuai instruksi.</p>
        @else
            <div class="status-icon-box status-failed">
                <i class="bi bi-x-lg" style="font-size: 3rem;"></i>
            </div>
            <h2 class="fw-bold mb-2">Pembayaran Gagal</h2>
            <p class="text-muted">Maaf, transaksi kamu gagal atau dibatalkan.</p>
        @endif

        {{-- DETAILS --}}
        <div class="detail-box">
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Order ID</span>
                <span class="fw-medium text-dark">{{ $orderId ?? '-' }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Course</span>
                <span class="fw-medium text-dark text-end" style="max-width: 60%;">
                    {{ $course->title ?? '-' }}
                </span>
            </div>
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">Total Bayar</span>
                <span class="fw-bold text-dark">
                    Rp {{ number_format($grossAmount ?? 0, 0, ',', '.') }}
                </span>
            </div>
            <div class="d-flex justify-content-between mb-0">
                <span class="text-muted">Metode</span>
                <span class="fw-medium text-uppercase text-dark">
                    {{ $paymentType ?? '-' }}
                </span>
            </div>
        </div>

        {{-- ACTIONS --}}
        <div class="mt-4">
            @if($finalStatus == 'success')
                <a href="{{ route('enroll.index') }}" class="btn btn-primary btn-action w-100 mb-2">
                    <i class="bi bi-journal-check me-2"></i> Mulai Belajar (My Courses)
                </a>
            @elseif($finalStatus == 'pending')
                <a href="{{ route('enroll.index') }}" class="btn btn-outline-primary btn-action w-100">
                    Cek Status di My Courses
                </a>
            @else
                <a href="{{ route('marketplace') }}" class="btn btn-primary btn-action w-100">
                    Cari Course Lain
                </a>
            @endif
            
            <a href="{{ route('dashboard') }}" class="btn btn-link text-muted text-decoration-none mt-2">
                Kembali ke Dashboard
            </a>
        </div>

    </div>

</div>
@endsection
