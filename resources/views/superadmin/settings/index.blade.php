@extends('layouts.volt')

@section('title','Superadmin • Settings')

@section('content')

<style>
    /* ===== SUPERADMIN THEME - SOLID BLUE ===== */
    .settings-container {
        background: #f8fafc;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
    }

    .settings-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header Section */
    .settings-header {
        background: #2563eb;
        border-radius: 20px;
        padding: 3rem 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 30px rgba(37, 99, 235, 0.2);
        position: relative;
        overflow: hidden;
    }

    .settings-header::before {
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
        line-height: 1.2;
    }

    .header-subtitle {
        font-size: 1.1rem;
        opacity: 0.95;
        margin-bottom: 0;
    }

    /* Settings Cards */
    .settings-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        margin-bottom: 1.5rem;
        transition: all 0.3s ease;
    }

    .settings-card:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .card-header-custom {
        display: flex;
        align-items: center;
        margin-bottom: 2rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .card-header-icon {
        width: 48px;
        height: 48px;
        background: #2563eb;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.3rem;
        margin-right: 1rem;
    }

    .card-header-content h6 {
        font-size: 1.3rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .card-header-content p {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }

    /* Form Styling */
    .form-label {
        display: block;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .form-control,
    .form-select {
        width: 100%;
        padding: 0.875rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
        background: white;
    }

    .form-control:focus,
    .form-select:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    .form-control::placeholder {
        color: #94a3b8;
    }

    /* Switch Toggle */
    .form-check-input {
        width: 3rem;
        height: 1.5rem;
        cursor: pointer;
    }

    .form-check-input:checked {
        background-color: #2563eb;
        border-color: #2563eb;
    }

    .form-check-label {
        font-size: 0.95rem;
        color: #475569;
        margin-left: 0.5rem;
    }

    /* Buttons */
    .btn {
        padding: 0.875rem 2rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn i {
        margin-right: 0.5rem;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.4);
        color: white;
    }

    .btn-outline-secondary {
        background: white;
        color: #64748b;
        border: 2px solid #e2e8f0;
    }

    .btn-outline-secondary:hover {
        border-color: #2563eb;
        background: #eff6ff;
        color: #2563eb;
    }

    .card-footer-custom {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px solid #e2e8f0;
        text-align: right;
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
    }

    /* Alert Messages */
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        font-weight: 500;
    }

    .alert i {
        margin-right: 0.75rem;
        font-size: 1.2rem;
    }

    .alert-success {
        background: #d1fae5;
        color: #065f46;
        border-left: 4px solid #10b981;
    }

    .alert-danger {
        background: #fee2e2;
        color: #991b1b;
        border-left: 4px solid #ef4444;
    }

    /* Preview Area */
    .preview-area {
        margin-top: 1.5rem;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        padding: 3rem 2rem;
        background: #f8fafc;
        text-align: center;
        color: #94a3b8;
    }

    .preview-area img {
        max-height: 80px;
        object-fit: contain;
    }

    .preview-area i {
        font-size: 3rem;
        color: #cbd5e1;
        margin-bottom: 1rem;
    }

    /* Color Picker */
    .form-control-color {
        width: 100%;
        height: 50px;
        border-radius: 10px;
        cursor: pointer;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .settings-container {
            padding: 1.5rem 0.75rem;
        }

        .settings-header {
            padding: 2rem 1.5rem;
        }

        .header-title {
            font-size: 2rem;
        }

        .settings-card {
            padding: 1.5rem;
        }

        .card-footer-custom {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }
</style>

<div class="settings-container">
    <div class="settings-wrapper">

        {{-- Header --}}
        <div class="settings-header">
            <div class="header-content">
                <div class="header-badge">
                    <i class="bi bi-gear-fill me-1"></i>
                    Platform Settings
                </div>
                <h1 class="header-title">⚙️ Platform Configuration</h1>
                <p class="header-subtitle">Manage general settings, email, payment, and branding for your platform</p>
            </div>
        </div>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin: 0.5rem 0 0 1.25rem; padding: 0;">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('superadmin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- GENERAL SETTINGS --}}
                <div class="col-lg-6">
                    <div class="settings-card">
                        <div class="card-header-custom">
                            <div class="card-header-icon">
                                <i class="bi bi-sliders"></i>
                            </div>
                            <div class="card-header-content">
                                <h6>General Settings</h6>
                                <p>Platform name and registration options</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Platform Name</label>
                            <input name="platform_name" 
                                   class="form-control"
                                   placeholder="Enter platform name"
                                   value="{{ old('platform_name', $settings->platform_name) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Default Role for Signup</label>
                            <select name="default_role" class="form-select">
                                <option value="student" {{ old('default_role', $settings->default_role) == 'student' ? 'selected' : '' }}>Student</option>
                                <option value="instructor" {{ old('default_role', $settings->default_role) == 'instructor' ? 'selected' : '' }}>Instructor</option>
                            </select>
                        </div>

                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="toggleSignup"
                                   name="enable_public_registration"
                                   {{ old('enable_public_registration', $settings->enable_public_registration) ? 'checked' : '' }}>
                            <label class="form-check-label" for="toggleSignup">
                                Enable public registration
                            </label>
                        </div>

                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="toggleReview"
                                   name="require_course_review"
                                   {{ old('require_course_review', $settings->require_course_review) ? 'checked' : '' }}>
                            <label class="form-check-label" for="toggleReview">
                                Require admin review for new courses
                            </label>
                        </div>

                        <div class="card-footer-custom">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i>
                                Save Changes
                            </button>
                        </div>
                    </div>
                </div>

                {{-- EMAIL & PAYMENT --}}
                <div class="col-lg-6">
                    <div class="settings-card">
                        <div class="card-header-custom">
                            <div class="card-header-icon">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <div class="card-header-content">
                                <h6>Email & Payment</h6>
                                <p>Configure email sender and payment gateway</p>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sender Name</label>
                            <input name="sender_name" 
                                   class="form-control"
                                   placeholder="e.g., CodeAkademyX Team"
                                   value="{{ old('sender_name', $settings->sender_name) }}">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Sender Email Address</label>
                            <input name="sender_address" 
                                   class="form-control"
                                   type="email"
                                   placeholder="noreply@example.com"
                                   value="{{ old('sender_address', $settings->sender_address) }}">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <label class="form-label">Payment Gateway</label>
                                <select name="payment_gateway" class="form-select">
                                    <option value="midtrans_sandbox" {{ old('payment_gateway', $settings->payment_gateway) == 'midtrans_sandbox' ? 'selected' : '' }}>Midtrans (Sandbox)</option>
                                    <option value="xendit" {{ old('payment_gateway', $settings->payment_gateway) == 'xendit' ? 'selected' : '' }}>Xendit</option>
                                    <option value="duitku" {{ old('payment_gateway', $settings->payment_gateway) == 'duitku' ? 'selected' : '' }}>Duitku</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Currency</label>
                                <select name="currency" class="form-select">
                                    <option value="IDR" {{ old('currency', $settings->currency) == 'IDR' ? 'selected' : '' }}>IDR</option>
                                    <option value="USD" {{ old('currency', $settings->currency) == 'USD' ? 'selected' : '' }}>USD</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-0">
                            <label class="form-label">Webhook Secret</label>
                            <input type="password" 
                                   name="webhook_secret" 
                                   class="form-control"
                                   placeholder="Enter webhook secret key"
                                   value="{{ old('webhook_secret', $settings->webhook_secret) }}">
                        </div>

                        <div class="card-footer-custom">
                            <button type="button" class="btn btn-outline-secondary">
                                <i class="bi bi-send"></i>
                                Test Email
                            </button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i>
                                Save Settings
                            </button>
                        </div>
                    </div>
                </div>



                {{-- CERTIFICATE BRANDING --}}
                <div class="col-lg-12">
                    <div class="settings-card">
                        <div class="card-header-custom">
                            <div class="card-header-icon" style="background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div class="card-header-content">
                                <h6>Certificate Branding</h6>
                                <p>Upload custom background template and signature for student certificates</p>
                            </div>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-5">
                                <div class="mb-4">
                                    <label class="form-label">Background Template (1122x794 px recommended)</label>
                                    <input type="file" name="cert_template" class="form-control" accept="image/*">
                                    <div class="form-text">Choose a high-quality landscape image for the certificate backdrop.</div>
                                    
                                    @if($settings->cert_template_path)
                                        <div class="preview-area mt-3" style="padding: 1rem;">
                                            <img src="{{ asset('storage/' . $settings->cert_template_path) }}" 
                                                 class="img-fluid rounded shadow-sm" 
                                                 style="max-height: 150px; width: 100%; object-fit: cover;" 
                                                 alt="Template Preview">
                                            <p class="small mt-2 mb-0">Current Template</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-4">
                                    <label class="form-label">Instructor Signature (Transparent PNG)</label>
                                    <input type="file" name="cert_signature" class="form-control" accept="image/png">
                                    <div class="form-text">Upload a digital signature with a transparent background.</div>

                                    @if($settings->cert_signature_path)
                                        <div class="preview-area mt-3" style="padding: 1rem; background: #f1f5f9;">
                                            <img src="{{ asset('storage/' . $settings->cert_signature_path) }}" 
                                                 class="img-fluid" 
                                                 style="max-height: 80px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));" 
                                                 alt="Signature Preview">
                                            <p class="small mt-2 mb-0">Current Signature</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="mb-4">
                                    <label class="form-label">Accent Color (Gold/Brand Color)</label>
                                    <input type="color" name="cert_accent_color" 
                                           class="form-control form-control-color" 
                                           value="{{ old('cert_accent_color', $settings->cert_accent_color ?? '#d4af37') }}">
                                    <div class="form-text">Used for names and decorative elements.</div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer-custom">
                            <button type="submit" class="btn btn-primary" style="background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%); border:none; box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);">
                                <i class="bi bi-save2"></i>
                                Save Branding
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>

    </div>
</div>

@endsection
