<x-guest-layout>
    {{-- Custom Style --}}
    <style>
        :root {
            --blue-primary: #003366;
            --blue-hover: #004080;
            --blue-accent: #002244;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .instructor-card {
            min-height: 100vh;
            display: flex;
            background: #f8fafc;
        }

        .sidebar-panel {
            width: 450px;
            background: var(--blue-primary);
            color: white;
            padding: 4rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar-panel::before {
            content: "";
            position: absolute;
            top: -20%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.03);
            border-radius: 50%;
        }

        .form-panel {
            flex: 1;
            padding: 4rem 5rem;
            background: white;
        }

        .form-section-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .form-section-header i {
            width: 40px;
            height: 40px;
            background: rgba(0, 51, 102, 0.08);
            color: var(--blue-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 1.2rem;
        }

        .form-section-header h3 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--blue-primary);
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-primary-apply {
            background: var(--blue-primary);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 700;
            border: none;
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(0, 51, 102, 0.2);
        }

        .btn-primary-apply:hover {
            background: var(--blue-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 51, 102, 0.3);
        }

        .form-control-custom {
            border: 2px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 0.8rem 1rem !important;
            transition: all 0.2s ease !important;
        }

        .form-control-custom:focus {
            border-color: var(--blue-primary) !important;
            box-shadow: 0 0 0 4px rgba(0, 51, 102, 0.1) !important;
            outline: none !important;
        }

        @media (max-width: 1024px) {
            .instructor-card {
                flex-direction: column;
            }
            .sidebar-panel {
                width: 100%;
                height: auto;
                position: relative;
                padding: 3rem 2rem;
            }
            .form-panel {
                padding: 3rem 2rem;
            }
        }
    </style>

    <div class="instructor-card animate-fade-in">
        {{-- LEFT PANEL: Sidebar Style --}}
        <div class="sidebar-panel">
            <div>
                <img src="{{ asset('Code.png') }}" alt="Logo" style="height: 48px; margin-bottom: 3rem;">
                
                <div class="mb-5">
                    <span class="px-3 py-1 bg-white/10 border border-white/20 rounded-full text-[10px] font-bold tracking-widest uppercase mb-4 inline-block">
                        Ajar & Inspirasi
                    </span>
                    <h1 class="text-4xl font-extrabold leading-tight mb-4">
                        Bentuk Masa Depan <br> Teknologi Kita
                    </h1>
                    <p class="text-white/70 leading-relaxed text-sm max-w-sm">
                        Bergabunglah dengan jaringan instruktur elit kami. Bangun brand pribadi Anda, bimbing generasi baru, dan raih kesuksesan bersama.
                    </p>
                </div>

                <div class="space-y-6 mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                            <i class="bi bi-clock-history text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold m-0">Kebebasan Jadwal</h4>
                            <p class="text-xs text-white/50 m-0">Atur waktu mengajar Anda sendiri</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center">
                            <i class="bi bi-graph-up-arrow text-xl"></i>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold m-0">Penghasilan Extra</h4>
                            <p class="text-xs text-white/50 m-0">Dapatkan royalti dari setiap Student</p>
                        </div>
                    </div>
                </div>

                {{-- Google Login Shortcut --}}
                <div class="pt-8 border-t border-white/10">
                    <p class="text-[10px] uppercase tracking-widest text-white/40 font-bold mb-4">Sudah Terdaftar?</p>
                    <a href="{{ route('auth.google.redirect') }}" 
                       class="flex items-center justify-center gap-3 w-full py-3 bg-white text-[var(--blue-primary)] rounded-xl font-bold text-sm hover:bg-slate-100 transition-all shadow-lg">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                            <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                            <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                            <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                        </svg>
                        Login Instruktur via Google
                    </a>
                </div>
            </div>

            <div class="text-xs text-white/40">
                &copy; {{ date('Y') }} CodeAkademyX Instructor Program.
            </div>
        </div>

        {{-- RIGHT PANEL: Form Area --}}
        <div class="form-panel custom-scrollbar">
            <div class="max-w-3xl">
                <div class="mb-5">
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">Formulir Pendaftaran</h2>
                    <p class="text-slate-500">Lengkapi data di bawah ini untuk memulai pengajuan Anda.</p>
                </div>

                {{-- Alert Success --}}
                @if (session('ok'))
                    <div class="mb-8 p-5 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-700 flex items-center gap-4">
                        <i class="bi bi-check-circle-fill text-2xl"></i>
                        <div>
                            <div class="font-bold">Berhasil Terkirim!</div>
                            <div class="text-sm opacity-90">{{ session('ok') }}</div>
                        </div>
                    </div>
                @endif

                <form action="{{ route('instructor.apply.store') }}" method="POST" class="space-y-12">
                    @csrf

                    {{-- SECTION 1 --}}
                    <div>
                        <div class="form-section-header">
                            <i class="bi bi-person-fill"></i>
                            <h3>Data Pribadi</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">Nama Lengkap *</label>
                                <input type="text" name="full_name" class="form-control-custom w-full" value="{{ old('full_name') }}" placeholder="Contoh: Budi Santoso" required>
                                @error('full_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">Email Aktif *</label>
                                <input type="email" name="email" class="form-control-custom w-full" value="{{ old('email') }}" placeholder="nama@email.com" required>
                                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">WhatsApp / Telepon</label>
                                <input type="text" name="phone" class="form-control-custom w-full" value="{{ old('phone') }}" placeholder="+62...">
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">Bio Singkat</label>
                                <textarea name="bio" rows="4" class="form-control-custom w-full" placeholder="Ceritakan pengalaman profesional Anda...">{{ old('bio') }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- SECTION 2 --}}
                    <div>
                        <div class="form-section-header">
                            <i class="bi bi-journal-code"></i>
                            <h3>Rencana Pengajaran</h3>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">Judul Kursus Utama *</label>
                                <input type="text" name="planned_course_title" class="form-control-custom w-full" value="{{ old('planned_course_title') }}" placeholder="Contoh: Master Next.js for Beginners" required>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">Kategori Kursus</label>
                                <input type="text" name="planned_course_category" class="form-control-custom w-full" value="{{ old('planned_course_category') }}" placeholder="Contoh: Web Development">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">Target Tingkat Kesulitan</label>
                                <select name="planned_course_level" class="form-control-custom w-full">
                                    <option value="">Pilih Level</option>
                                    <option value="Beginner" {{ old('planned_course_level')=='Beginner'?'selected':'' }}>Pemula</option>
                                    <option value="Intermediate" {{ old('planned_course_level')=='Intermediate'?'selected':'' }}>Menengah</option>
                                    <option value="Advanced" {{ old('planned_course_level')=='Advanced'?'selected':'' }}>Lanjut</option>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <label class="text-xs font-bold text-slate-500 uppercase tracking-wide mb-2 block">URL Portofolio / LinkedIn</label>
                                <input type="text" name="portfolio_url" class="form-control-custom w-full" value="{{ old('portfolio_url') }}" placeholder="https://linkedin.com/in/...">
                            </div>
                        </div>
                    </div>

                    <div class="pt-8 flex items-center justify-between border-t border-slate-100">
                        <a href="{{ route('login') }}" class="text-sm font-bold text-slate-400 hover:text-slate-900 transition-all">
                            &larr; Kembali ke Login
                        </a>
                        <button type="submit" class="btn-primary-apply">
                            Kirim Pengajuan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-guest-layout>
