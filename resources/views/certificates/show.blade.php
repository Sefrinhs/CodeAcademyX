@extends('layouts.volt')

@section('title', 'Sertifikat - ' . ($cert->course->title ?? 'Course'))

@section('content')
{{-- Import Elegant Fonts --}}
<link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@400;700&family=Playfair+Display:ital,wght@0,700;1,700&display=swap" rel="stylesheet">

<style>
    @php
        $accentColor = $cert->course->cert_accent_color ?? $settings->cert_accent_color ?? '#c5a059';
        $templatePath = $cert->course->cert_template_path ?? $settings->cert_template_path ?? null;
        $signaturePath = $cert->course->cert_signature_path ?? $settings->cert_signature_path ?? null;
    @endphp

    :root {
        --cert-gold: {{ $accentColor }};
        --cert-gold-light: {{ $accentColor }}80;
        --cert-navy: #1b1b2f;
    }

    /* PAGE WRAPPER */
    .cx-cert-page {
        margin: -1.8rem;
        padding: 3rem;
        min-height: 100vh;
        background: var(--dd-bg-body);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 2rem;
    }

    /* THE CERTIFICATE CARD */
    .certificate-wrapper {
        background: #fff;
        padding: 15px; /* Outer margin for the main border */
        position: relative;
        width: 100%;
        max-width: 950px;
        aspect-ratio: 1.414 / 1; /* A4 Landscape Ratio approx */
        box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        border: 1px solid #ddd;
    }

    .certificate-border {
        border: 4px solid var(--cert-gold);
        height: 100%;
        position: relative;
        padding: 40px;
        background: radial-gradient(circle at center, #ffffff 0%, #fafbfc 100%);
        
        @if($templatePath)
        background-image: url("{{ asset('storage/' . $templatePath) }}");
        background-size: cover;
        background-position: center;
        border: none !important;
        @endif

        overflow: hidden;
    }

    /* BACKGROUND ORNAMENT (Subtle) */
    .cert-pattern {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        opacity: 0.03;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23000000' fill-opacity='1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        z-index: 0;
    }

    .cert-content {
        position: relative;
        z-index: 1;
        height: 100%;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        @if(!$templatePath)
        border: 1px solid var(--cert-gold-light); 
        @endif
        padding-top: 50px;
    }

    /* TYPOGRAPHY */
    .cert-header {
        font-family: 'Playfair Display', serif;
        font-size: 2.8rem;
        color: var(--cert-navy);
        text-transform: uppercase;
        letter-spacing: 4px;
        margin-bottom: 5px;
    }

    .cert-subheader {
        font-family: 'Montserrat', sans-serif;
        font-size: 1.1rem;
        color: #64748b;
        letter-spacing: 2px;
        margin-bottom: 50px;
    }

    .cert-presented-to {
        font-family: 'Montserrat', sans-serif;
        font-style: italic;
        color: #94a3b8;
        margin-bottom: 20px;
    }

    .cert-user-name {
        font-family: 'Great Vibes', cursive;
        font-size: 5rem;
        color: var(--cert-gold);
        margin-bottom: 20px;
        line-height: 1;
    }

    .cert-course-text {
        font-family: 'Montserrat', sans-serif;
        color: #475569;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }

    .cert-course-title {
        font-family: 'Playfair Display', serif;
        font-size: 2rem;
        color: var(--cert-navy);
        font-weight: 700;
        max-width: 80%;
    }

    /* FOOTER (Signatures & Seal) */
    .cert-footer {
        width: 100%;
        margin-top: auto;
        padding: 0 80px 50px;
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .footer-col {
        width: 200px;
        text-align: center;
    }

    .cert-signature {
        font-family: 'Great Vibes', cursive;
        font-size: 2.2rem;
        color: #1e293b;
        border-bottom: 1px solid #cbd5e1;
        margin-bottom: 10px;
        padding-bottom: 5px;
    }

    .cert-signer-label {
        font-family: 'Montserrat', sans-serif;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #64748b;
    }

    .cert-seal {
        width: 120px;
        height: 120px;
        background: var(--cert-gold);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 4px double #fff;
        box-shadow: 0 0 0 4px var(--cert-gold);
        transform: rotate(-15deg);
        position: relative;
    }

    .cert-seal-inner {
        color: #fff;
        line-height: 1;
        text-align: center;
    }

    .cert-seal-text {
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
    }

    .cert-seal-icon {
        font-size: 1.8rem;
        margin-bottom: 2px;
    }

    .cert-id {
        position: absolute;
        bottom: 15px;
        right: 40px;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.7rem;
        color: #94a3b8;
    }

    /* ACTION BUTTONS */
    .cert-actions {
        display: flex;
        gap: 1rem;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 0;
        }
        
        /* Hide UI components */
        aside.sidebar, 
        .cert-actions,
        .btn-back-wrap {
            display: none !important;
        }
        
        .content {
            margin-left: 0 !important;
            padding: 0 !important;
            animation: none !important;
        }

        .cx-cert-page {
            padding: 0 !important;
            background: #fff !important;
            margin: 0 !important;
            height: 100vh;
            width: 100vw;
            justify-content: center;
        }

        .certificate-wrapper {
            box-shadow: none !important;
            border: none !important;
            max-width: none !important;
            width: 100% !important;
            height: 100% !important;
            padding: 0 !important;
        }

        .certificate-border {
            border: 10px solid var(--cert-gold) !important;
        }
    }
</style>

<div class="cx-cert-page">
    
    {{-- Back Link --}}
    <div class="w-100 max-width-950 btn-back-wrap" style="max-width: 950px;">
        <a href="{{ route('certificates.index') }}" class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar Sertifikat
        </a>
    </div>

    {{-- Certificate Container --}}
    <div class="certificate-wrapper">
        <div class="certificate-border">
            <div class="cert-pattern"></div>
            
            <div class="cert-content">
                <div class="cert-header">Sertifikat</div>
                <div class="cert-subheader">Tanda Kelulusan Program</div>

                <div class="cert-presented-to">Diberikan dengan hormat kepada:</div>
                <h1 class="cert-user-name">{{ $cert->user->name ?? 'Student Name' }}</h1>

                <p class="cert-course-text">Atas keberhasilannya dalam menyelesaikan pelatihan:</p>
                <div class="cert-course-title">{{ $cert->course->title ?? 'Course Title' }}</div>

                {{-- Footer Section --}}
                <div class="cert-footer">
                    <div class="footer-col">
                        <div class="cert-signature">{{ $cert->issued_at->format('d M Y') }}</div>
                        <div class="cert-signer-label">Tanggal Terbit</div>
                    </div>

                    <div class="cert-seal">
                        <div class="cert-seal-inner">
                            <i class="bi bi-patch-check-fill cert-seal-icon"></i>
                            <div class="cert-seal-text">Code<br>AkademyX</div>
                        </div>
                    </div>

                    <div class="footer-col">
                        @if($signaturePath)
                            <img src="{{ asset('storage/' . $signaturePath) }}" 
                                 style="max-height: 100px; margin-bottom: -15px; position: relative; z-index: 2;" 
                                 alt="Signature">
                        @else
                            <div class="cert-signature">{{ $cert->course->instructor->name ?? 'The Director' }}</div>
                        @endif
                        <div class="cert-signer-label">Instruktur Pengajar</div>
                    </div>
                </div>

                <div class="cert-id">
                    ID Sertifikat: {{ $cert->certificate_code }}
                </div>
            </div>
        </div>
    </div>

    {{-- Action Buttons --}}
    <div class="cert-actions">
        <button onclick="window.print()" class="btn btn-primary btn-lg px-5 rounded-pill shadow">
            <i class="bi bi-printer-fill me-2"></i> Download as PDF / Print
        </button>
        <button onclick="alert('Link sertifikat disalin!')" class="btn btn-outline-primary btn-lg px-4 rounded-pill">
            <i class="bi bi-share-fill me-2"></i> Bagikan
        </button>
    </div>

</div>
@endsection
