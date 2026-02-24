{{-- resources/views/messages/index.blade.php --}}
@extends('layouts.volt')

@section('title', 'Messages')

@section('content')

<div class="cx-dashboard-wrapper">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="cx-page-title mb-1">Messages</h2>
            <p class="cx-page-subtitle mb-0">Diskusi, notifikasi, dan pesan dari course.</p>
        </div>

        <div class="d-flex align-items-center gap-3">

            {{-- Total Pesan --}}
            <span class="badge rounded-pill bg-gradient-primary text-white px-3 py-2">
                {{ $threads->count() }} Pesan
            </span>

            {{-- TOMBOL CREATE DISKUSI --}}
            <a href="{{ route('messages.create') }}" 
               class="btn btn-primary px-3 py-2 fw-semibold">
                + Buat Diskusi
            </a>
        </div>
    </div>


    {{-- MESSAGE CARD --}}
    <div class="cx-msg-card">

        @forelse($threads as $t)
            @php
                // handle dua jenis (Array / Model)
                $id          = is_array($t) ? ($t['id'] ?? null) : ($t->forum_id ?? $t->id);
                $title       = is_array($t) ? ($t['title'] ?? '-') : ($t->title ?? '-');
                $courseName  = is_array($t)
                                ? ($t['course_name'] ?? null)
                                : optional($t->course)->title;

                $updatedAt   = is_array($t)
                                ? ($t['updated_at'] ?? null)
                                : optional($t->updated_at)->format('d M Y H:i');

                // preview dari reply terakhir
                if (!is_array($t)) {
                    $lastReply = $t->replies->sortByDesc('created_at')->first();
                    $preview   = $lastReply?->content
                                ?? $t->content
                                ?? 'Klik untuk membuka percakapan';
                } else {
                    $preview   = $t['last_message'] ?? 'Klik untuk membuka percakapan';
                }

                $preview = Str::limit($preview, 80);
            @endphp

            {{-- ITEM --}}
            <a href="{{ route('messages.show', $id) }}"
               class="cx-msg-item d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center gap-3">

                    {{-- Avatar --}}
                    <div class="cx-msg-avatar">
                        <i class="bi bi-chat-dots"></i>
                    </div>

                    {{-- Text --}}
                    <div>
                        <div class="cx-msg-title">{{ $title }}</div>

                        @if($courseName)
                            <div class="cx-msg-course">{{ $courseName }}</div>
                        @endif

                        <div class="cx-msg-preview">{{ $preview }}</div>
                    </div>
                </div>

                <div class="text-end">
                    @if($updatedAt)
                        <div class="cx-msg-time mb-1">{{ $updatedAt }}</div>
                    @endif
                    <i class="bi bi-chevron-right cx-msg-arrow"></i>
                </div>

            </a>
        @empty

            {{-- EMPTY STATE --}}
            <div class="cx-msg-empty text-center py-4">
                <h6 class="text-dark mb-1">Tidak ada pesan.</h6>
                <p class="text-muted small">Mulai mengikuti course untuk melihat atau membuat diskusi.</p>

                <a href="{{ route('messages.create') }}" 
                   class="btn btn-outline-secondary mt-3">
                    + Buat Diskusi Baru
                </a>
            </div>

        @endforelse

    </div>
</div>


{{-- ============================
     STYLING HALAMAN MESSAGES
=============================== --}}
<style>
    .cx-dashboard-wrapper {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
        background: transparent;
        color: var(--slate-900);
    }

    .cx-page-title { font-weight: 800; color: var(--slate-900); }
    .cx-page-subtitle { font-size: 1rem; color: var(--slate-600); }

    .badge.bg-gradient-primary {
        background: #6f42c1 !important;
        color: white !important;
        box-shadow: 0 4px 6px rgba(111, 66, 193, 0.2);
    }
    
    .btn-primary {
        background-color: #6f42c1;
        border-color: #6f42c1;
    }
    .btn-primary:hover {
        background-color: #5a32a3;
        border-color: #5a32a3;
    }

    .cx-msg-card {
        border-radius: 1rem;
        padding: 0;
        background: var(--white);
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .cx-msg-item {
        display: flex;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border-color);
        transition: all .2s ease-in-out;
        color: var(--slate-900);
        text-decoration: none;
        align-items: center;
    }

    .cx-msg-item:last-child {
        border-bottom: none;
    }

    .cx-msg-item:hover {
        background: #f8fafc;
        transform: translateY(-2px);
    }

    .cx-msg-title { font-weight: 700; font-size: 1rem; color: var(--slate-900); }
    .cx-msg-course { font-size: .75rem; color: #6f42c1; font-weight: 600; }
    .cx-msg-preview { font-size: .85rem; color: var(--slate-600); }
    .cx-msg-time { font-size: .75rem; color: var(--slate-500); }

    .cx-msg-arrow { color: var(--slate-400); transition: .2s; }
    .cx-msg-item:hover .cx-msg-arrow { transform: translateX(3px); color: #6f42c1; }

    .cx-msg-avatar {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f4f6;
        color: #6f42c1;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
</style>

@endsection