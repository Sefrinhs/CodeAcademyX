{{-- resources/views/courses/learn.blade.php --}}
@extends('layouts.volt')

@section('title', 'Belajar • '.$course->title)

@section('content')
<div class="cx-learn-shell">

    {{-- HEADER ATAS --}}
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4 border-bottom pb-4">
        <div>
            <a href="{{ route('dashboard') }}" class="text-decoration-none text-muted small mb-2 d-inline-block">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
            <h2 class="cx-learn-title mb-1">
                {{ $course->title }}
            </h2>
            <p class="cx-learn-subtitle mb-0">
                {{ $course->category ?? 'Kategori' }} <span class="mx-2">•</span> {{ $course->level ?? 'Level' }}
            </p>
        </div>

        <div class="text-end" style="min-width: 200px;">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <div class="cx-learn-stat-label">Progress</div>
                <div class="cx-learn-stat-label">{{ $completed ?? 0 }}%</div>
            </div>
            <div class="progress" style="height: 8px;">
                <div class="progress-bar bg-primary" role="progressbar" 
                     style="width: {{ $completed ?? 0 }}%" 
                     aria-valuenow="{{ $completed ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <div class="text-end mt-1 text-muted small">
                {{ $completedLesson ?? 0 }} dari {{ $totalLesson ?? 0 }} materi selesai
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- SIDEBAR MATERI (KIRI, COL-3) --}}
        <div class="col-12 col-lg-3">
            <div class="cx-panel p-0 overflow-hidden h-100">
                <div class="p-3 bg-light border-bottom">
                    <h6 class="mb-0 text-dark fw-bold small text-uppercase">
                        Daftar Materi
                    </h6>
                </div>

                <div class="cx-panel-sidebar">
                    @forelse($sections as $section)
                        <div class="cx-section-block">
                            <div class="px-3 py-2 bg-white d-flex justify-content-between align-items-center border-bottom text-muted">
                                <span class="small fw-bold">{{ $section->title }}</span>
                                <span class="badge bg-light text-secondary border">{{ $section->lessons->count() }}</span>
                            </div>

                            <div class="cx-lesson-list">
                                @forelse($section->lessons as $lesson)
                                    @php
                                        $videoUrl = '';
                                        if (!empty($lesson->video_url)) {
                                            $videoUrl = $lesson->video_url;
                                        } elseif (!empty($lesson->video_path)) {
                                            $videoUrl = asset('storage/'.$lesson->video_path);
                                        } elseif (!empty($lesson->url)) {
                                            $videoUrl = $lesson->url;
                                        }
                                        $lessonType = strtolower(trim($lesson->type ?? ''));
                                    @endphp

                                    <button type="button"
                                            class="cx-lesson-item w-100 d-flex align-items-center gap-3"
                                            data-lesson-id="{{ $lesson->id }}"
                                            data-lesson-title="{{ $lesson->title }}"
                                            data-lesson-type="{{ $lessonType }}"
                                            data-lesson-desc="{{ $lesson->content ?? 'Deskripsi lesson belum tersedia.' }}"
                                            data-lesson-url="{{ $videoUrl }}"
                                            data-file-path="{{ $lesson->file_path ? asset('storage/'.$lesson->file_path) : '' }}">
                                        
                                        {{-- Icon Status --}}
                                        <div class="cx-lesson-check">
                                            @if(auth()->user()->hasCompletedLesson($lesson->id))
                                                <i class="bi bi-check-circle-fill text-success"></i>
                                            @else
                                                <i class="bi bi-circle"></i>
                                            @endif
                                        </div>

                                        <div class="text-start flex-grow-1 overflow-hidden">
                                            <div class="cx-lesson-title text-truncate">
                                                {{ $lesson->title }}
                                            </div>
                                            <div class="cx-lesson-meta text-truncate d-flex align-items-center gap-1">
                                                @if($lessonType == 'video')
                                                    <i class="bi bi-play-circle"></i> {{ $lesson->duration > 0 ? $lesson->duration . ' menit' : 'Video' }}
                                                @elseif($lessonType == 'file')
                                                    <i class="bi bi-file-earmark-arrow-down"></i> File
                                                @elseif($lessonType == 'text')
                                                    <i class="bi bi-journal-text"></i> Bacaan
                                                @else
                                                    Materi
                                                @endif
                                            </div>
                                        </div>
                                    </button>
                                @empty
                                    <div class="p-3 text-muted small fst-italic text-center">
                                        Kosong
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-muted small">
                            Belum ada materi.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- AREA KONTEN (KANAN, COL-9) --}}
        <div class="col-12 col-lg-9">
            <div class="cx-panel p-0 overflow-hidden mb-4">
                
                {{-- PLAYER WRAPPER --}}
                <div class="ratio ratio-16x9 bg-black position-relative">
                    {{-- Placeholder --}}
                    <div id="player-placeholder" class="d-flex flex-column justify-content-center align-items-center text-white h-100 w-100 position-absolute top-0 start-0" style="z-index: 10;">
                        <i class="bi bi-play-circle display-4 mb-3 opacity-50"></i>
                        <h5 id="js-lesson-title">Pilih materi untuk mulai belajar</h5>
                    </div>

                    {{-- HTML5 Video --}}
                    <video id="video-player" class="d-none w-100 h-100" controls>
                        <source id="video-source" src="">
                    </video>

                    {{-- YouTube Iframe --}}
                    <iframe id="youtube-player" class="d-none w-100 h-100" 
                            src="" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen>
                    </iframe>

                    {{-- FILE DOWNLOAD AREA --}}
                    <div id="file-download-area" class="d-none w-100 h-100 bg-light d-flex flex-column justify-content-center align-items-center text-dark position-absolute top-0 start-0" style="z-index: 20;">
                        <div class="text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-file-earmark-zip-fill text-primary" style="font-size: 3.5rem;"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Materi Berupa File</h5>
                            <p class="text-muted small mb-4">Unduh file materi untuk dipelajari.</p>
                            
                            <a href="#" id="btn-download-file" target="_blank" class="btn btn-primary rounded-pill px-4 shadow-sm">
                                <i class="bi bi-download me-2"></i> Download File
                            </a>
                        </div>
                    </div>

                    {{-- TEXT CONTENT AREA --}}
                    <div id="text-content-area" class="d-none w-100 h-100 bg-white d-flex flex-column justify-content-center align-items-center text-dark position-absolute top-0 start-0" style="z-index: 20;">
                         <div class="text-center p-4">
                            <div class="mb-3">
                                <i class="bi bi-journal-richtext text-success" style="font-size: 3.5rem;"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Materi Bacaan</h5>
                            <p class="text-muted small mb-0">Silakan baca materi lengkap pada kolom deskripsi di bawah.</p>
                        </div>
                    </div>
                </div>

                {{-- CONTROLS BAR --}}
                <div class="p-3 bg-light border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="m-0 fw-bold text-dark text-truncate" style="max-width: 60%;" id="js-lesson-title-bar">
                        Title Lesson
                    </h5>

                    <div class="d-flex align-items-center gap-2">
                        {{-- Speed Control (Hidden for YouTube) --}}
                        <div id="html5-controls" class="d-none align-items-center gap-2 me-2">
                            <span class="text-muted small">Kecepatan:</span>
                            <select class="form-select form-select-sm" id="playback-rate" style="width: 80px;">
                                <option value="0.5">0.5x</option>
                                <option value="0.75">0.75x</option>
                                <option value="1" selected>1x</option>
                                <option value="1.25">1.25x</option>
                                <option value="1.5">1.5x</option>
                                <option value="2">2x</option>
                            </select>
                        </div>

                        <button class="btn btn-primary btn-sm px-4 rounded-pill" id="btn-mark-complete">
                            <i class="bi bi-check-lg me-1"></i> Tandai Selesai
                        </button>
                    </div>
                </div>
            </div>

            {{-- DESKRIPSI LESSON --}}
            <div class="cx-panel p-4 mb-4">
                <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-2">Deskripsi Materi</h6>
                <div id="js-lesson-desc" class="cx-desc-text">
                    {{-- Deskripsi lesson masuk sini --}}
                </div>
            </div>

            {{-- SUCCESS MESSAGE (LOCAL) --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- DESKRIPSI COURSE --}}
            <div class="cx-panel p-4 mb-4">
                <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-2">Tentang Course</h6>
                <div class="cx-desc-text">
                    {{ $course->description ?? 'Tidak ada deskripsi course.' }}
                </div>
            </div>

            {{-- RATING SECTION --}}
            @if(!auth()->user()->hasRated($course->id))
            <div class="cx-panel p-4 mb-4" id="rating-section">
                <h6 class="text-uppercase text-muted small fw-bold mb-3 border-bottom pb-2">Bagaimana pengalaman belajar Anda?</h6>
                <p class="text-muted small mb-4">Ulasan Anda membantu kami meningkatkan kualitas materi dan membantu student lain.</p>
                
                <form action="{{ route('courses.rate', $course->id) }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-dark d-block">Pilih Rating</label>
                        <div class="star-rating d-flex gap-2 fs-2 text-muted">
                            <input type="hidden" name="rating" id="rating-value" value="5" required>
                            <i class="bi bi-star-fill star-item cursor-pointer text-warning" data-value="1"></i>
                            <i class="bi bi-star-fill star-item cursor-pointer text-warning" data-value="2"></i>
                            <i class="bi bi-star-fill star-item cursor-pointer text-warning" data-value="3"></i>
                            <i class="bi bi-star-fill star-item cursor-pointer text-warning" data-value="4"></i>
                            <i class="bi bi-star-fill star-item cursor-pointer text-warning" data-value="5"></i>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="review" class="form-label fw-bold small text-dark">Tulis Ulasan (Opsional)</label>
                        <textarea name="review" id="review" rows="3" class="form-control" placeholder="Apa yang Anda suka atau yang perlu ditingkatkan dari course ini?"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary px-4 rounded-pill fw-bold">
                        Kirim Ulasan
                    </button>
                </form>
            </div>
            @else
            <div class="cx-panel p-4 mb-4 bg-light border-0">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-white rounded-circle p-3 text-success shadow-sm">
                        <i class="bi bi-check2-all fs-3"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-bold">Terima kasih atas ulasan Anda!</h6>
                        <p class="text-muted small mb-0">Ulasan Anda sudah tersimpan dan sangat berarti bagi kami.</p>
                    </div>
                </div>
            </div>
            @endif

        </div>

    </div>
</div>

<style>
    /* RESET BODY & WRAPPER TO MATCH LAYOUT */
    .cx-learn-shell {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
        background: transparent;
        color: var(--slate-800);
    }
    
    .cx-learn-title {
        font-weight: 800;
        color: var(--slate-900);
        letter-spacing: -0.03em;
    }
    .cx-learn-subtitle {
        color: var(--slate-600);
        font-size: 0.95rem;
    }

    .cx-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05); /* Halus */
    }

    /* SIDEBAR STYLES */
    .cx-panel-sidebar {
        max-height: 600px;
        overflow-y: auto;
    }
    
    .cx-section-block {
        border-bottom: 1px solid #f1f5f9;
    }

    /* LESSON ITEM REDESIGN */
    .cx-lesson-item {
        border: none;
        background: transparent;
        padding: 0.85rem 1rem;
        width: 100%;
        text-align: left;
        border-left: 3px solid transparent; /* Border active indicator */
        transition: all 0.2s;
    }
    
    .cx-lesson-item:hover {
        background: #f8fafc;
        color: var(--primary);
    }
    
    .cx-lesson-item.active {
        background: rgba(99, 102, 241, 0.08); /* Transparent Purple */
        border-left-color: var(--primary);
        color: var(--primary);
    }
    
    .cx-lesson-title {
        font-size: 0.9rem;
        font-weight: 500;
        line-height: 1.4;
        margin-bottom: 2px;
    }
    
    .cx-lesson-meta {
        font-size: 0.75rem;
        color: #94a3b8;
    }
    .cx-lesson-item.active .cx-lesson-title {
        font-weight: 700;
    }
    .cx-lesson-item.active .cx-lesson-meta {
        color: var(--primary);
        opacity: 0.8;
    }
    
    .cx-lesson-check i {
        font-size: 1.1rem;
        color: #cbd5e1;
    }

    /* CONTENT STYLES */
    .cx-desc-text {
        font-size: 1rem;
        line-height: 1.7;
        color: #334155;
    }

    /* STAR RATING */
    .star-item {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .star-item:hover {
        transform: scale(1.2);
    }
    .star-item.inactive {
        color: #e2e8f0 !important;
    }
    
    /* SCROLLBAR */
    .cx-panel-sidebar::-webkit-scrollbar {
        width: 5px;
    }
    .cx-panel-sidebar::-webkit-scrollbar-track {
        background: transparent;
    }
    .cx-panel-sidebar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const buttons       = document.querySelectorAll('.cx-lesson-item');
        
        // UI Elements
        const titleEl       = document.getElementById('js-lesson-title-bar');
        const descDisplay   = document.getElementById('js-lesson-desc');
        const placeholder   = document.getElementById('player-placeholder');
        
        // Player Elements
        const videoPlayer   = document.getElementById('video-player');
        const videoSource   = document.getElementById('video-source');
        const youtubePlayer = document.getElementById('youtube-player');
        
        // New UI Elements
        const fileArea      = document.getElementById('file-download-area');
        const fileBtn       = document.getElementById('btn-download-file');
        const textArea      = document.getElementById('text-content-area');

        const html5Controls = document.getElementById('html5-controls');
        
        // Controls
        const playbackRate  = document.getElementById('playback-rate');
        const markBtn       = document.getElementById('btn-mark-complete');

        let currentLessonId = null;
        let courseId        = "{{ $course->id }}";

        // Reset Player State
        function resetPlayer() {
            placeholder.classList.add('d-none'); // Hide placeholder by default when switching
            videoPlayer.classList.add('d-none');
            youtubePlayer.classList.add('d-none');
            fileArea.classList.add('d-none');
            textArea.classList.add('d-none');
            html5Controls.classList.add('d-none');
            
            try { videoPlayer.pause(); } catch (e) {}
            videoSource.src = '';
            youtubePlayer.src = '';
        }

        // Helper: Convert URL to Youtube Embed
        function toYoutubeEmbed(url) {
            if (!url) return '';
            let videoId = '';
            
            if (url.includes('youtu.be/')) {
                videoId = url.split('youtu.be/')[1].split(/[?&]/)[0];
            } else if (url.includes('watch?v=')) {
                videoId = url.split('watch?v=')[1].split('&')[0];
            } else if (url.includes('embed/')) {
                videoId = url.split('embed/')[1].split(/[?&]/)[0];
            }
            
            return videoId ? 'https://www.youtube.com/embed/' + videoId : url;
        }

        // Handle Click Lesson
        buttons.forEach(btn => {
            btn.addEventListener('click', () => {
                const title = btn.dataset.lessonTitle || 'Lesson';
                const type  = (btn.dataset.lessonType || 'video').trim();
                const url   = (btn.dataset.lessonUrl  || '').trim();
                const filePath = (btn.dataset.filePath || '').trim();
                const desc  = btn.dataset.lessonDesc || 'Tidak ada deskripsi.';
                const id    = btn.dataset.lessonId;
                
                // Set Global State
                currentLessonId = id;

                // Update UI Text
                if(titleEl) titleEl.textContent = title;
                if(descDisplay) descDisplay.innerHTML = desc.replace(/\n/g, '<br>');

                // Set Active Class
                buttons.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                // Reset Views
                resetPlayer();

                // LOGIC DISPLAY BASED ON TYPE
                if (type === 'file') {
                    // Tampilkan area download
                    fileArea.classList.remove('d-none');
                    if (filePath) {
                        fileBtn.href = filePath;
                        fileBtn.classList.remove('disabled');
                        fileBtn.innerHTML = '<i class="bi bi-download me-2"></i> Download File';
                    } else {
                        fileBtn.href = '#';
                        fileBtn.classList.add('disabled');
                        fileBtn.innerHTML = 'File tidak tersedia';
                    }

                } else if (type === 'text') {
                    // Tampilkan area bacaan
                    textArea.classList.remove('d-none');
                    // Fokus user diarahkan ke deskripsi di bawah

                } else {
                    // Default: Video
                    if (!url) {
                       // Kalau video url kosong tapi harusnya video?? fallback ke text area saja
                       textArea.classList.remove('d-none');
                       // Optional: info user
                       return;
                    }

                    if (url.includes('youtu') || url.includes('youtube')) {
                        // YOUTUBE
                        youtubePlayer.src = toYoutubeEmbed(url);
                        youtubePlayer.classList.remove('d-none');
                    } else {
                        // HTML5
                        videoSource.src = url;
                        videoPlayer.load();
                        videoPlayer.classList.remove('d-none');
                        html5Controls.classList.remove('d-none'); // Show speed controls
                        videoPlayer.play().catch(() => {});
                    }
                }
            });
        });

        // Speed Control (HTML5 Only)
        if (playbackRate) {
            playbackRate.addEventListener('change', function () {
                videoPlayer.playbackRate = parseFloat(this.value || '1');
            });
        }

        // Mark Complete Logic
        if (markBtn) {
            markBtn.addEventListener('click', function () {
                if (!currentLessonId) {
                    alert('Pilih materi terlebih dahulu!');
                    return;
                }

                const originalText = markBtn.innerHTML;
                markBtn.disabled = true;
                markBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Simpan...';

                fetch(`/courses/${courseId}/lessons/${currentLessonId}/complete`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({})
                })
                .then(res => res.json())
                .then(data => {
                    markBtn.disabled = false;
                    markBtn.innerHTML = originalText;

                    if (data.success) {
                        // Update Icon Check di sidebar secara visual
                        const activeBtn = document.querySelector(`.cx-lesson-item[data-lesson-id="${currentLessonId}"] .cx-lesson-check i`);
                        if(activeBtn) {
                            activeBtn.className = 'bi bi-check-circle-fill text-success';
                        }
                        
                        alert('✅ Materi selesai!');
                        
                        if (data.allCompleted && data.certificateUrl) {
                            if(confirm("🎉 Selamat! Course selesai. Lihat sertifikat?")) {
                                window.location.href = data.certificateUrl;
                            }
                        } else {
                             // Jangan reload agar tidak ganggu player/state visual
                             // Update progress bar manual? (opsional, user bisa refresh kalau mau lihat progress bar update)
                        }
                    } else {
                        alert('Gagal menyimpan progress.');
                    }
                })
                .catch(err => {
                    console.error(err);
                    markBtn.disabled = false;
                    markBtn.innerHTML = originalText;
                    alert('Kesalahan jaringan.');
                });
            });
        }

        // Auto-select first lesson
        if (buttons.length > 0) {
            buttons[0].click();
        }

        // STAR RATING LOGIC
        const stars = document.querySelectorAll('.star-item');
        const ratingInput = document.getElementById('rating-value');

        if (stars.length > 0 && ratingInput) {
            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const val = parseInt(this.dataset.value);
                    ratingInput.value = val;
                    
                    // Update visuals
                    stars.forEach(s => {
                        const sVal = parseInt(s.dataset.value);
                        if (sVal <= val) {
                            s.classList.remove('inactive');
                            s.classList.add('text-warning');
                        } else {
                            s.classList.add('inactive');
                            s.classList.remove('text-warning');
                        }
                    });
                });
            });
        }
    });
</script>
@endsection
