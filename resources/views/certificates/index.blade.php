@extends('layouts.volt')

@section('content')
<style>
    /* PAGE WRAPPER */
    .cx-cert-shell {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: calc(100vh - 64px);
        background: transparent;
        color: var(--slate-900);
    }

    .cert-header {
        margin-bottom: 2.5rem;
    }
    
    .cert-header h2 {
        color: var(--slate-900);
        font-weight: 800;
        letter-spacing: -0.025em;
    }

    .cert-header p {
        color: var(--slate-600);
        font-size: 1rem;
    }

    /* CERTIFICATE CARD */
    .cert-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 1.25rem;
        transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        position: relative;
    }

    .cert-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        border-color: var(--dd-accent);
    }

    .cert-visual {
        height: 140px;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .cert-visual::after {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background-image: radial-gradient(var(--dd-accent) 0.5px, transparent 0.5px);
        background-size: 15px 15px;
        opacity: 0.1;
    }

    .cert-badge-icon {
        font-size: 4rem;
        color: #c5a059; /* Gold */
        filter: drop-shadow(0 4px 6px rgba(197, 160, 89, 0.3));
        z-index: 1;
    }

    .cert-body {
        padding: 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .cert-title {
        color: var(--slate-900);
        font-weight: 700;
        margin-bottom: 0.75rem;
        font-size: 1.15rem;
        line-height: 1.4;
    }

    .cert-info-row {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.85rem;
        color: var(--slate-600);
        margin-bottom: 0.5rem;
    }

    .cert-info-row i {
        color: var(--dd-accent);
        font-size: 1rem;
    }

    .btn-view-cert {
        margin-top: 1.5rem;
        width: 100%;
        background: var(--dd-accent);
        color: white;
        border: none;
        padding: 0.85rem;
        border-radius: 0.75rem;
        font-weight: 700;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
    }

    .btn-view-cert:hover {
        background: var(--dd-accent-hover);
        color: #fff;
        box-shadow: 0 4px 12px rgba(111, 66, 193, 0.3);
        transform: scale(1.02);
    }

    /* EMPTY STATE */
    .cert-empty {
        text-align: center;
        padding: 5rem 2rem;
        background: var(--white);
        border-radius: 1.5rem;
        border: 2px dashed var(--border-color);
    }
</style>

<div class="cx-cert-shell">
    <div class="container-fluid px-0">
        
        <div class="cert-header">
            <h2 class="mb-1">My Certificates</h2>
            <p>Bukti nyata dari setiap skill yang telah Anda kuasai.</p>
        </div>

        <div class="row g-4">
            @forelse($certs as $cert)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="cert-card">
                        <div class="cert-visual">
                            @if($cert->course->thumbnail)
                                <img src="{{ asset('storage/' . $cert->course->thumbnail) }}" 
                                     class="w-100 h-100 object-fit-cover">
                            @else
                                <i class="bi bi-award-fill cert-badge-icon"></i>
                            @endif
                        </div>
                        <div class="cert-body">
                            <h5 class="cert-title text-truncate-2">{{ $cert->course->title ?? 'Judul Pelatihan' }}</h5>
                            
                            <div class="mt-auto">
                                <div class="cert-info-row">
                                    <i class="bi bi-calendar-check"></i>
                                    <span>Lulus pada: <strong>{{ $cert->issued_at->format('d M Y') }}</strong></span>
                                </div>
                                <div class="cert-info-row">
                                    <i class="bi bi-shield-check"></i>
                                    <span>ID: <code class="text-primary">{{ $cert->certificate_code }}</code></span>
                                </div>
                                
                                <a href="{{ route('certificates.show', $cert->course_id) }}" class="btn btn-view-cert text-decoration-none">
                                    <i class="bi bi-eye"></i> Lihat Sertifikat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="cert-empty">
                        <div class="mb-4">
                            <i class="bi bi-award text-muted opacity-25" style="font-size: 5rem;"></i>
                        </div>
                        <h4>Belum ada sertifikat</h4>
                        <p class="text-muted mb-4">Selesaikan satu course untuk mendapatkan sertifikat kelulusan resmi Anda.</p>
                        <a href="{{ route('marketplace') }}" class="btn btn-primary px-4 rounded-pill">
                            Cari Course Sekarang
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
