{{-- resources/views/messages/show.blade.php --}}
@extends('layouts.volt')

@section('title', 'Messages')

@section('content')

<div class="cx-page-shell cx-page-messages">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h2 class="cx-page-title mb-1">
                Diskusi — {{ $thread['course'] ?? 'Course' }}
            </h2>
            <p class="cx-page-subtitle mb-0">
                Percakapan bersama instruktur & peserta lain.
            </p>
        </div>
    </div>

    {{-- CARD WRAPPER --}}
    <div class="cx-chat-card">

        {{-- FLASH MESSAGE --}}
        @if(session('ok'))
            <div class="alert alert-success mb-3 py-2 px-3 small">
                {{ session('ok') }}
            </div>
        @endif

        {{-- THREAD INFO --}}
        <div class="cx-thread-header mb-4 pb-3 border-bottom">
            <h4 class="mb-1">
                {{ $forum->title ?? 'Diskusi' }}
            </h4>
            <div class="text-muted small">
                Dibuat oleh: {{ $thread['name'] ?? ($forum->user->name ?? '-') }}
            </div>

            @if(!empty($thread['last_message']))
                <div class="text-xs text-muted mt-1">
                    Terakhir pesan: {{ \Illuminate\Support\Str::limit($thread['last_message'], 80) }}
                </div>
            @endif
        </div>

        {{-- CHAT AREA --}}
        <div class="cx-chat-area" id="chat-area">

            @forelse ($messages as $msg)
                @php
                    $from  = $msg['from'] ?? 'other';
                    $isMe  = $from === 'me';
                    $name  = $msg['sender_name'] ?? ($isMe ? 'Saya' : 'User');
                    $text  = $msg['text'] ?? '';
                    $time  = $msg['time'] ?? '';
                @endphp

                <div class="chat-row {{ $isMe ? 'justify-end' : 'justify-start' }}">

                    <div class="chat-bubble {{ $isMe ? 'chat-bubble-me' : 'chat-bubble-other' }}">
                        <div class="mb-1 fw-semibold">
                            {{ $name }}
                        </div>

                        <div>{{ $text }}</div>

                        <div class="chat-time">
                            {{ $time }}
                        </div>
                    </div>

                </div>
            @empty
                <p class="text-center text-muted py-4">
                    Belum ada pesan pada diskusi ini.
                </p>
            @endforelse

        </div>

        {{-- INPUT FORM (BALAS PESAN) --}}
        <form action="{{ route('messages.reply', $thread['id']) }}"
              method="POST"
              class="mt-4 pt-3 border-top">
            @csrf

            <div class="mb-2">
                <textarea
                    name="content"
                    class="form-control @error('content') is-invalid @enderror"
                    rows="2"
                    placeholder="Tulis pesan kamu..."
                    required>{{ old('content') }}</textarea>

                @error('content')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mt-2 text-end">
                <button type="submit" class="btn btn-primary px-4">
                    Kirim Pesan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- ============================
     STYLE
=============================== --}}
<style>
    .cx-page-shell.cx-page-messages {
        margin: -1.8rem;
        padding: 2.5rem 3rem;
        min-height: 100vh;
        background: transparent;
        color: var(--slate-900);
    }

    .cx-page-title {
        font-weight: 800;
        color: var(--slate-900);
    }

    .cx-page-subtitle {
        font-size: 1.1rem;
        color: var(--slate-600);
    }

    .cx-chat-card {
        background: var(--white);
        border: 1px solid var(--border-color);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border-radius: 1rem;
        padding: 2rem;
        max-width: 900px;
        margin: 0 auto;
    }

    .cx-thread-header h4 {
        font-weight: 700;
        color: var(--slate-900);
    }

    .cx-chat-area {
        max-height: 60vh;
        overflow-y: auto;
        padding-right: 10px;
        margin-bottom: 1.5rem;
    }

    /* Custom Scrollbar for Chat Area */
    .cx-chat-area::-webkit-scrollbar {
        width: 6px;
    }
    .cx-chat-area::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 99px;
    }
    .cx-chat-area::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 99px;
    }
    .cx-chat-area::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .chat-row {
        display: flex;
        margin-bottom: 1rem;
    }

    .chat-bubble {
        max-width: 75%;
        padding: 1rem 1.25rem;
        border-radius: 1rem;
        font-size: .95rem;
        position: relative;
        line-height: 1.5;
        box-shadow: 0 1px 2px rgba(0,0,0,0.05);
    }

    .chat-bubble-me {
        background: #6f42c1; /* Purple */
        color: #ffffff;
        border-top-right-radius: 0;
    }

    .chat-bubble-other {
        background: #f8fafc; /* Slate 50 */
        border: 1px solid var(--border-color);
        color: var(--slate-900);
        border-top-left-radius: 0;
    }

    .chat-time {
        font-size: .75rem;
        margin-top: 0.5rem;
        text-align: right;
        opacity: 0.75;
    }
    
    .form-control {
        background-color: #fff;
        border: 1px solid var(--border-color);
        color: var(--slate-900);
    }
    
    .form-control:focus {
        border-color: #6f42c1;
        box-shadow: 0 0 0 3px rgba(111, 66, 193, 0.1);
    }
</style>

@endsection
