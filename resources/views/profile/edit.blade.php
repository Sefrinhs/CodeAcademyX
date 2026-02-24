@php
    // Pilih layout sesuai role
    $user   = auth()->user();
    $layout = $user && $user->role === 'instructor'
                ? 'layouts.instructor'
                : 'layouts.volt';
@endphp

@extends($layout)

@section('title', 'Profil Saya')

@section('content')

<style>
    /* ===== MODERN PROFILE PAGE - DEEP OCEAN BLUE THEME ===== */
    :root {
        --profile-bg: #f8fafc;
        --profile-card: #ffffff;
        --profile-border: #e2e8f0;
        --profile-text: #1e293b;
        --profile-muted: #64748b;
        --profile-primary: #003366; /* Deep Ocean Blue */
        --profile-primary-light: #004080; /* Lighter shade for hover */
    }

    .profile-container {
        background: transparent;
        min-height: calc(100vh - 56px);
        padding: 2.5rem 1rem;
        color: var(--profile-text);
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .profile-wrapper {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header Section */
    .profile-header {
        background: var(--profile-primary);
        border: none;
        border-radius: 16px;
        padding: 3rem 2.5rem;
        margin-bottom: 2rem;
        color: white;
        box-shadow: 0 10px 25px rgba(0, 51, 102, 0.25);
        position: relative;
        overflow: hidden;
    }

    /* Decorative Circle */
    .profile-header::after {
        content: "";
        position: absolute;
        top: -50%;
        right: -10%;
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        pointer-events: none;
    }

    .profile-header h1 {
        font-size: 2.2rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        color: white;
        line-height: 1.2;
    }

    .profile-header p {
        opacity: 0.9;
        font-size: 1.05rem;
        color: rgba(255, 255, 255, 0.8);
    }

    /* Main Grid Layout */
    .profile-grid {
        display: grid;
        grid-template-columns: 350px 1fr;
        gap: 2rem;
    }

    /* Sidebar - Photo & Info */
    .profile-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .profile-card {
        background: var(--profile-card);
        border: 1px solid var(--profile-border);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .profile-card:hover {
        box-shadow: 0 12px 24px -6px rgba(0, 51, 102, 0.1);
        border-color: rgba(0, 51, 102, 0.2);
        transform: translateY(-2px);
    }

    /* Photo Section */
    .photo-section {
        text-align: center;
        background: white;
    }

    .photo-wrapper {
        position: relative;
        width: 160px;
        height: 160px;
        margin: 0 auto 1.5rem;
    }

    .photo-img {
        width: 160px;
        height: 160px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid white;
        box-shadow: 0 8px 20px rgba(0, 51, 102, 0.15);
    }

    .photo-badge {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 40px;
        height: 40px;
        background: var(--profile-primary);
        border-radius: 50%;
        border: 4px solid white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.1rem;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .upload-section {
        margin-top: 1rem;
    }

    .upload-section input[type="file"] {
        display: none;
    }

    .upload-label {
        display: inline-block;
        padding: 0.75rem 1.5rem;
        background: #f0f9ff;
        color: var(--profile-primary);
        border: 1px solid rgba(0, 51, 102, 0.15);
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s ease;
    }

    .upload-label:hover {
        background: var(--profile-primary);
        color: white;
    }

    .upload-label i {
        margin-right: 0.5rem;
    }

    /* User Info Card */
    .user-info-item {
        display: flex;
        align-items: center;
        padding: 1rem;
        background: #f8fafc;
        border: 1px solid var(--profile-border);
        border-radius: 12px;
        margin-bottom: 0.75rem;
        transition: all 0.2s ease;
    }

    .user-info-item:hover {
        background: white;
        border-color: rgba(0, 51, 102, 0.2);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.03);
    }
    
    .user-info-item:last-child {
        margin-bottom: 0;
    }

    .user-info-item i {
        width: 42px;
        height: 42px;
        background: rgba(0, 51, 102, 0.08);
        color: var(--profile-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-right: 1rem;
    }

    .user-info-content {
        flex: 1;
    }

    .user-info-label {
        font-size: 0.75rem;
        color: var(--profile-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }

    .user-info-value {
        font-size: 0.95rem;
        color: var(--profile-primary);
        font-weight: 700;
    }

    /* Main Content Area */
    .profile-main {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    /* Section Headers */
    .section-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f1f5f9;
    }

    .section-header i {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--profile-primary), #004080);
        color: white;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        margin-right: 1rem;
        box-shadow: 0 4px 10px rgba(0, 51, 102, 0.2);
    }

    .section-header-content h3 {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--slate-900);
        margin: 0 0 0.25rem 0;
    }

    .section-header-content p {
        font-size: 0.875rem;
        color: var(--profile-muted);
        margin: 0;
    }

    /* Form Styling */
    .form-group {
        margin-bottom: 1.5rem;
    }

    .form-label {
        display: block;
        font-weight: 600;
        color: var(--slate-700);
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .form-control {
        width: 100%;
        padding: 0.875rem 1rem;
        background: #fff;
        border: 2px solid #e2e8f0;
        color: var(--slate-900);
        border-radius: 10px;
        font-size: 0.95rem;
        transition: all 0.2s ease;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--profile-primary);
        box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1);
    }

    .form-control:disabled {
        background: #f1f5f9;
        color: #94a3b8;
        cursor: not-allowed;
    }

    /* Buttons */
    .btn {
        padding: 0.875rem 2rem;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn i {
        margin-right: 0.5rem;
    }

    .btn-primary {
        background: var(--profile-primary);
        color: white;
        box-shadow: 0 4px 12px rgba(0, 51, 102, 0.3);
    }

    .btn-primary:hover {
        background: var(--profile-primary-light);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 51, 102, 0.4);
    }

    .btn-outline {
        background: white;
        color: var(--profile-primary);
        border: 2px solid var(--profile-border);
    }

    .btn-outline:hover {
        border-color: var(--profile-primary);
        background: #f0f9ff;
        color: var(--profile-primary);
        transform: translateY(-2px);
    }

    /* Alert Messages */
    .alert {
        padding: 1rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        font-weight: 500;
        font-size: 0.9rem;
        animation: fadeIn 0.4s ease-out;
    }

    .alert i {
        margin-right: 0.75rem;
        font-size: 1.25rem;
    }

    .alert-success {
        background: #ecfdf5;
        color: #059669;
        border: 1px solid #d1fae5;
    }

    .alert-error {
        background: #fef2f2;
        color: #dc2626;
        border: 1px solid #fee2e2;
    }

    /* Responsive */
    @media (max-width: 992px) {
        .profile-grid {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            order: 2;
        }

        .profile-main {
            order: 1;
        }
    }

    @media (max-width: 768px) {
        .profile-header {
            padding: 2rem 1.5rem;
        }

        .profile-header h1 {
            font-size: 1.75rem;
        }

        .profile-card {
            padding: 1.5rem;
        }

        .photo-wrapper,
        .photo-img {
            width: 140px;
            height: 140px;
        }
    }
</style>

<div class="profile-container">
    <div class="profile-wrapper">

        {{-- Header --}}
        <div class="profile-header">
            <h1>👋 Halo, {{ auth()->user()->name }}!</h1>
            <p>Kelola informasi profil dan keamanan akun Anda di sini</p>
        </div>

        {{-- Success/Error Messages --}}
        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle-fill"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <i class="bi bi-exclamation-triangle-fill"></i>
                {{ session('error') }}
            </div>
        @endif

        {{-- Main Grid Layout --}}
        <div class="profile-grid">

            {{-- SIDEBAR: Photo & User Info --}}
            <div class="profile-sidebar">
                
                {{-- Photo Card --}}
                <div class="profile-card photo-section">
                    <div class="photo-wrapper">
                        <img src="{{ auth()->user()->photo
                            ? asset('storage/' . auth()->user()->photo)
                            : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=003366&color=fff' }}"
                             alt="Foto Profil"
                             class="photo-img">
                        <div class="photo-badge">
                            <i class="bi bi-camera-fill"></i>
                        </div>
                    </div>

                    <h4 style="margin-bottom: 0.5rem; color: var(--profile-text);">{{ auth()->user()->name }}</h4>
                    <p style="color: var(--profile-muted); font-size: 0.9rem; margin-bottom: 1.5rem;">
                        @if(auth()->user()->role === 'instructor')
                            <i class="bi bi-mortarboard-fill"></i> Instructor
                        @elseif(auth()->user()->role === 'superadmin')
                            <i class="bi bi-shield-fill-check"></i> Super Admin
                        @else
                            <i class="bi bi-person-fill"></i> Student
                        @endif
                    </p>

                    {{-- Upload Form --}}
                    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data" class="upload-section">
                        @csrf
                        @method('PATCH')
                        
                        <input type="file" name="photo" id="photo-input" accept="image/*" onchange="this.form.submit()">
                        <label for="photo-input" class="upload-label" style="background: var(--profile-primary); color: white; border: none; padding: 0.75rem 1.5rem; border-radius: 10px; cursor: pointer; display: inline-flex; align-items: center; gap: 0.5rem;">
                            <i class="bi bi-upload"></i>
                            Ganti Foto
                        </label>
                    </form>
                </div>

                {{-- User Info Card --}}
                <div class="profile-card">
                    <h5 style="margin-bottom: 1.25rem; color: var(--profile-text); font-weight: 700;">Informasi Akun</h5>
                    
                    <div class="user-info-item">
                        <i class="bi bi-envelope-fill"></i>
                        <div class="user-info-content">
                            <div class="user-info-label">Email</div>
                            <div class="user-info-value">{{ auth()->user()->email }}</div>
                        </div>
                    </div>

                    <div class="user-info-item">
                        <i class="bi bi-shield-check"></i>
                        <div class="user-info-content">
                            <div class="user-info-label">Role</div>
                            <div class="user-info-value">{{ ucfirst(auth()->user()->role) }}</div>
                        </div>
                    </div>

                    <div class="user-info-item" style="margin-bottom: 0;">
                        <i class="bi bi-calendar-check"></i>
                        <div class="user-info-content">
                            <div class="user-info-label">Bergabung</div>
                            <div class="user-info-value">{{ auth()->user()->created_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- MAIN CONTENT: Forms --}}
            <div class="profile-main">

                {{-- Update Profile Card --}}
                <div class="profile-card">
                    <div class="section-header">
                        <i class="bi bi-person-circle"></i>
                        <div class="section-header-content">
                            <h3>Edit Profil</h3>
                            <p>Perbarui informasi nama dan email Anda</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" 
                                   name="name" 
                                   class="form-control"
                                   value="{{ old('name', auth()->user()->name) }}" 
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            @error('name')
                                <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Alamat Email</label>
                            <input type="email" 
                                   name="email" 
                                   class="form-control"
                                   value="{{ old('email', auth()->user()->email) }}" 
                                   placeholder="email@example.com"
                                   required>
                            @error('email')
                                <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div style="text-align: right;">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg"></i>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Change Password Card --}}
                <div class="profile-card">
                    <div class="section-header">
                        <i class="bi bi-shield-lock-fill"></i>
                        <div class="section-header-content">
                            <h3>Keamanan Akun</h3>
                            <p>Ubah password untuk menjaga keamanan akun</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label class="form-label">Password Saat Ini</label>
                            <input type="password" 
                                   name="current_password" 
                                   class="form-control"
                                   placeholder="Masukkan password lama"
                                   required>
                            @error('current_password')
                                <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Password Baru</label>
                            <input type="password" 
                                   name="password" 
                                   class="form-control"
                                   placeholder="Minimal 8 karakter"
                                   required>
                            @error('password')
                                <div style="color: #ef4444; font-size: 0.85rem; margin-top: 0.5rem;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   class="form-control"
                                   placeholder="Ketik ulang password baru"
                                   required>
                        </div>

                        <div style="text-align: right;">
                            <button type="submit" class="btn btn-outline">
                                <i class="bi bi-arrow-repeat"></i>
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>

            </div>

        </div>

    </div>
</div>

@endsection
