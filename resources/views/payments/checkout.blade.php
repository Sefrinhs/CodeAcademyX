@extends('layouts.volt')

@section('title', 'Checkout Pembayaran')

@section('content')
<style>
    /* Gunakan variabel dari layouts.volt jika ada, atau fallback */
    :root {
        --cx-primary: #6366f1; /* Indigo */
        --cx-primary-hover: #4f46e5;
    }

    .checkout-wrapper {
        max-width: 900px;
        margin: 0 auto;
        padding-top: 1rem;
    }

    /* Card Styling to match Student Theme */
    .checkout-card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
        background: #fff;
        overflow: hidden;
    }

    .checkout-header {
        background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); /* Indigo Gradient */
        color: white;
        padding: 2rem;
        border-radius: 1rem 1rem 0 0;
        position: relative;
    }

    .checkout-header::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(circle at 10% 20%, rgba(255,255,255,0.1) 0%, transparent 20%);
        pointer-events: none;
    }

    .checkout-body {
        padding: 2rem;
    }

    .summary-box {
        background: #f8fafc; /* Slate 50 */
        border: 1px solid #e2e8f0;
        border-radius: 1rem;
        padding: 1.5rem;
    }

    .btn-pay {
        background: var(--cx-primary);
        color: white;
        font-weight: 600;
        padding: 0.8rem;
        border-radius: 0.75rem;
        border: none;
        transition: all 0.2s;
    }
    .btn-pay:hover {
        background: var(--cx-primary-hover);
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.25);
    }

    .course-thumb {
        width: 80px;
        height: 80px;
        border-radius: 0.75rem;
        object-fit: cover;
        background-color: #e2e8f0;
    }
</style>

<div class="checkout-wrapper">
    
    {{-- Breadcrumb / Back Link --}}
    <div class="mb-4">
        <a href="{{ route('courses.show', $course->id) }}" class="text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Course
        </a>
    </div>

    <div class="row g-4">
        
        {{-- Section Kiri: Detail Item --}}
        <div class="col-lg-8">
            <div class="card checkout-card mb-4">
                <div class="checkout-header">
                    <h3 class="fw-bold m-0">Checkout</h3>
                    <p class="m-0 opacity-75">Selesaikan pembayaran untuk mulai belajar.</p>
                </div>

                <div class="checkout-body">
                    <div class="d-flex align-items-start gap-3">
                        {{-- Thumbnail --}}
                        @if($course->thumbnail)
                            <img src="{{ asset('storage/' . $course->thumbnail) }}" alt="{{ $course->title }}" class="course-thumb">
                        @else
                            <div class="course-thumb d-flex align-items-center justify-content-center text-secondary">
                                <i class="bi bi-image fs-3"></i>
                            </div>
                        @endif

                        <div>
                            <h5 class="fw-bold text-dark mb-1">{{ $course->title }}</h5>
                            <span class="badge bg-light text-secondary border">
                                {{ $course->category ?? 'General' }}
                            </span>
                            <span class="badge bg-light text-secondary border ms-1">
                                {{ $course->level ?? 'All Level' }}
                            </span>
                            
                            <p class="text-muted mt-2 small mb-0">
                                {{ Str::limit($course->short_description, 120) }}
                            </p>
                        </div>
                    </div>
                    
                    <hr class="my-4 text-muted opacity-25">

                    <div class="alert alert-primary bg-primary bg-opacity-10 border-0 text-primary d-flex align-items-center mb-0">
                        <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                        <div>
                            <strong>Akses Selamanya</strong> &middot; Kamu bisa mengakses materi ini kapan saja tanpa batas waktu setelah pembayaran berhasil.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Section Kanan: Ringkasan Order --}}
        <div class="col-lg-4">
            <div class="card checkout-card h-100">
                <div class="p-4">
                    <h5 class="fw-bold mb-4">Ringkasan Pembayaran</h5>
                    
                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Harga Course</span>
                        <span class="fw-medium text-dark">
                            Rp {{ number_format($course->price, 0, ',', '.') }}
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Pajak (PPN)</span>
                        <span class="fw-medium text-dark">Rp 0</span>
                    </div>

                    <div class="d-flex justify-content-between mb-3 text-secondary">
                        <span>Biaya Layanan</span>
                        <span class="fw-medium text-dark">Rp 0</span>
                    </div>

                    <hr class="text-muted opacity-25">

                    <div class="d-flex justify-content-between mb-4 align-items-center">
                        <span class="fw-bold h5 mb-0">Total</span>
                        <span class="fw-bold h4 text-primary mb-0">
                            Rp {{ number_format($course->price, 0, ',', '.') }}
                        </span>
                    </div>

                    {{-- FORM UNTUK MENERIMA RESULT DARI SNAP --}}
                    <form id="payment-form" method="POST" action="{{ route('payments.finish') }}">
                        @csrf
                        <input type="hidden" name="course_id" value="{{ $course->id }}">
                        <input type="hidden" name="result_data" id="result-data">

                        <button type="button" id="pay-button" class="btn btn-pay w-100 py-3">
                            <i class="bi bi-credit-card-2-front me-2"></i> Bayar Sekarang
                        </button>
                    </form>

                    <div class="mt-3 text-center">
                        <small class="text-muted" style="font-size: 0.75rem;">
                            <i class="bi bi-shield-lock-fill me-1"></i> Pembayaran aman & terenkripsi oleh Midtrans
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
    {{-- Load Snap.js (Sandbox vs Production) --}}
    @php
        $snapUrl = config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    @endphp
    <script src="{{ $snapUrl }}" data-client-key="{{ config('midtrans.client_key') }}"></script>

    <script>
        document.getElementById('pay-button')?.addEventListener('click', function (e) {
            e.preventDefault();

            // Cek apakah user mengklik tombol bayar
            // Trigger Snap Popup
            snap.pay('{{ $snapToken }}', {
                onSuccess: function (result) {
                    console.log('success', result);
                    document.getElementById('result-data').value = JSON.stringify(result);
                    document.getElementById('payment-form').submit();
                },
                onPending: function (result) {
                    console.log('pending', result);
                    document.getElementById('result-data').value = JSON.stringify(result);
                    document.getElementById('payment-form').submit();
                },
                onError: function (result) {
                    console.log('error', result);
                    alert('Terjadi kesalahan saat memproses pembayaran.');
                    document.getElementById('result-data').value = JSON.stringify(result);
                    document.getElementById('payment-form').submit();
                },
                onClose: function () {
                    console.log('customer closed the popup without finishing the payment');
                }
            });
        });
    </script>
@endpush
