<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use App\Models\Reply;
use App\Models\Course;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForumController extends Controller
{
    /**
     * List semua thread yang terkait course-user (MODE C).
     */
    public function index()
    {
        $user = Auth::user();

        // SUPERADMIN -> lihat semua
        if ($user->role === 'superadmin') {
            $threads = Forum::with(['course', 'user', 'replies'])
                ->latest()
                ->get();

            return view('messages.index', compact('threads'));
        }

        // Course yang user ikuti (student)
        $courseIdsStudent = Enrollment::where('user_id', $user->id)
            ->pluck('course_id')
            ->toArray();

        // Course yang user ajar (instructor)
        $courseIdsInstructor = Course::where('instructor_id', $user->id)
            ->pluck('id')
            ->toArray();

        $courseIds = array_unique(array_merge($courseIdsStudent, $courseIdsInstructor));

        // Kalau belum ada course sama sekali -> kosong
        if (empty($courseIds)) {
            $threads = collect(); // collection kosong
            return view('messages.index', compact('threads'));
        }

        $threads = Forum::with(['course', 'user', 'replies'])
            ->whereIn('course_id', $courseIds)
            ->latest()
            ->get();

        return view('messages.index', compact('threads'));
    }

    /**
     * Form buat bikin diskusi baru.
     */
    public function create()
    {
        $user = Auth::user();

        // Course yang dia ikuti sebagai student
        $courseIdsStudent = Enrollment::where('user_id', $user->id)
            ->pluck('course_id');

        // Course yang dia ajar sebagai instructor
        $courseIdsInstructor = Course::where('instructor_id', $user->id)
            ->pluck('id');

        $courseIds = $courseIdsStudent->merge($courseIdsInstructor)->unique();

        $courses = Course::whereIn('id', $courseIds)
            ->orderBy('title')
            ->get();

        return view('messages.create', compact('courses'));
    }

    /**
     * Simpan thread baru + pesan pertama.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title'     => ['required', 'string', 'max:255'],
            'content'   => ['required', 'string'],
        ]);

        // Validasi: user benar-benar punya akses ke course itu (student atau instruktur)
        $allowedCourseIds = $this->getUserCourseIds($user);

        if (! in_array($data['course_id'], $allowedCourseIds)) {
            abort(403, 'Kamu tidak punya akses ke course ini.');
        }

        // Buat forum/thread
        $forum = Forum::create([
            'course_id' => $data['course_id'],
            'user_id'   => $user->id,
            'title'     => $data['title'],
            'content'   => $data['content'], // deskripsi/isi awal
        ]);

        // Pesan pertama
        Reply::create([
            'forum_id' => $forum->id,
            'user_id'  => $user->id,
            'content'  => $data['content'],
        ]);

        return redirect()
            ->route('messages.show', $forum->id)
            ->with('ok', 'Diskusi baru berhasil dibuat.');
    }

    /**
     * Detail satu thread + semua reply.
     */
    public function show($threadId)
    {
        $user  = Auth::user();
        $forum = Forum::with(['course', 'user', 'replies.user'])
            ->findOrFail($threadId);

        // Cek hak akses (MODE C)
        $this->authorizeForumAccess($forum, $user);

        // last reply
        $latestReply = $forum->replies->sortByDesc('created_at')->first();

        $thread = [
            'id'           => $forum->id,
            'name'         => $forum->user->name,
            'course'       => optional($forum->course)->title ?? '-',
            'last_message' => $latestReply?->content,
        ];

        // mapping ke struktur messages (array)
        $messages = $forum->replies
            ->sortBy('created_at')
            ->map(function ($reply) use ($user) {
                return [
                    'from'        => $reply->user_id === $user->id ? 'me' : 'other',
                    'sender_name' => $reply->user->name,
                    'text'        => $reply->content,
                    'time'        => $reply->created_at?->format('d M Y H:i'),
                ];
            })
            ->values()
            ->toArray();

        return view('messages.show', compact('thread', 'messages', 'forum'));
    }

    /**
     * Simpan reply baru.
     */
    public function reply(Request $request, $threadId)
    {
        $user  = Auth::user();
        $forum = Forum::with('course')->findOrFail($threadId);

        // Cek hak akses sebelum balas
        $this->authorizeForumAccess($forum, $user);

        $request->validate([
            'content' => ['required', 'string'],
        ]);

        Reply::create([
            'forum_id' => $forum->id,
            'user_id'  => $user->id,
            'content'  => $request->input('content'),
        ]);

        return redirect()
            ->route('messages.show', $forum->id)
            ->with('ok', 'Pesan terkirim.');
    }

    /**
     * Instruktur / superadmin menghapus thread (moderasi).
     */
    public function destroy($threadId)
    {
        $user  = Auth::user();
        $forum = Forum::with('course')->findOrFail($threadId);

        if (! $this->canModerate($forum, $user)) {
            abort(403, 'Kamu tidak punya izin untuk menghapus diskusi ini.');
        }

        // hapus semua reply dulu
        $forum->replies()->delete();
        $forum->delete();

        return redirect()
            ->route('messages.index')
            ->with('ok', 'Diskusi berhasil dihapus.');
    }

    /**
     * Instruktur / superadmin menghapus satu reply.
     */
    public function destroyReply($threadId, $replyId)
    {
        $user  = Auth::user();
        $forum = Forum::with('course')->findOrFail($threadId);
        $reply = Reply::where('forum_id', $forum->id)->findOrFail($replyId);

        if (! $this->canModerate($forum, $user)) {
            abort(403, 'Kamu tidak punya izin untuk menghapus pesan ini.');
        }

        $reply->delete();

        return redirect()
            ->route('messages.show', $forum->id)
            ->with('ok', 'Pesan berhasil dihapus.');
    }

    // =========================================================
    // HELPER: ambil semua course id yang boleh diakses user ini
    // =========================================================
    protected function getUserCourseIds($user): array
    {
        if ($user->role === 'superadmin') {
            return Course::pluck('id')->toArray();
        }

        $courseIdsStudent = Enrollment::where('user_id', $user->id)
            ->pluck('course_id')
            ->toArray();

        $courseIdsInstructor = Course::where('instructor_id', $user->id)
            ->pluck('id')
            ->toArray();

        return array_unique(array_merge($courseIdsStudent, $courseIdsInstructor));
    }

    /**
     * Cek apakah user boleh akses forum ini (lihat/balas).
     */
    protected function authorizeForumAccess(Forum $forum, $user): void
    {
        if ($user->role === 'superadmin') {
            return;
        }

        $allowedCourseIds = $this->getUserCourseIds($user);

        if (! in_array($forum->course_id, $allowedCourseIds)) {
            abort(403, 'Kamu tidak punya akses ke diskusi ini.');
        }
    }

    /**
     * Cek apakah user boleh moderasi forum ini (hapus thread / reply).
     */
    protected function canModerate(Forum $forum, $user): bool
    {
        if ($user->role === 'superadmin') {
            return true;
        }

        // Instruktur course itu boleh moderasi
        return optional($forum->course)->instructor_id === $user->id;
    }
}
