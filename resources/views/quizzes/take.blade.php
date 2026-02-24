@extends('layouts.volt')

@section('title', 'Quiz • '.$lesson->title)

@section('content')
<div class="container-fluid py-3">

    <div class="mb-3">
        <h4 class="text-light mb-1">
            {{ $quiz->title ?? 'Quiz: '.$lesson->title }}
        </h4>
        <p class="text-muted mb-0">
            Lesson: {{ $lesson->title ?? 'Lesson' }} •
            {{ $quiz->questions->count() }} soal pilihan ganda
        </p>
    </div>

    @if(session('quiz_result'))
        @php $r = session('quiz_result'); @endphp
        <div class="alert alert-info">
            Nilai kamu: <strong>{{ $r['score'] }}</strong> ({{ $r['correct'] }}/{{ $r['total'] }} benar)
        </div>
    @endif

    <form action="{{ route('quiz.submit', $lesson->id) }}" method="POST" class="card bg-dark border-secondary text-light">
        @csrf

        <div class="card-body">
            @foreach($quiz->questions as $index => $q)
                <div class="mb-4">
                    <h6 class="mb-2">
                        Soal {{ $index + 1 }}.
                        {{ $q->question_text }}
                    </h6>

                    @foreach($q->options->sortBy('position') as $opt)
                        <div class="form-check mb-1">
                            <input
                                class="form-check-input"
                                type="radio"
                                name="answers[{{ $q->id }}]"
                                id="q{{ $q->id }}_opt{{ $opt->id }}"
                                value="{{ $opt->id }}"
                            >
                            <label class="form-check-label" for="q{{ $q->id }}_opt{{ $opt->id }}">
                                {{ $opt->option_text }}
                            </label>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>

        <div class="card-footer bg-dark border-top border-secondary text-end">
            <button class="btn btn-primary">
                Submit Quiz
            </button>
        </div>
    </form>

</div>
@endsection
