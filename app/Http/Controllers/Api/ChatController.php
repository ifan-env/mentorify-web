<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\TutorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Daftar semua conversation milik user yang sedang login.
     */
    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::with(['latestMessage', 'student', 'tutor', 'tutor.tutorProfile'])
            ->where('student_id', $userId)
            ->orWhere('tutor_id', $userId)
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function ($conv) use ($userId) {
                $other = $conv->student_id === $userId ? $conv->tutor : $conv->student;

                return [
                    'id'             => $conv->id,
                    'other_user'     => [
                        'id'     => $other->id,
                        'name'   => $other->name,
                        'avatar' => $other->tutorProfile?->avatar
                            ? $this->storageUrl($other->tutorProfile->avatar)
                            : null,
                    ],
                    'last_message'   => $conv->latestMessage?->message,
                    'last_message_type' => $conv->latestMessage?->message_type,
                    'last_message_at' => $conv->last_message_at?->toIso8601String(),
                    'unread_count'   => $conv->unreadCount($userId),
                ];
            });

        return response()->json(['data' => $conversations]);
    }

    /**
     * Buat atau ambil conversation yang sudah ada antara student dan tutor.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tutor_id'   => 'required|exists:users,id',
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        $studentId = Auth::id();
        $tutorId   = $request->tutor_id;

        if ($studentId === $tutorId) {
            return response()->json(['message' => 'Tidak bisa chat dengan diri sendiri.'], 422);
        }

        $isTutor = \App\Models\TutorProfile::where('user_id', $tutorId)
            ->where('status', 'approved')
            ->exists();

        if (! $isTutor) {
            return response()->json(['message' => 'User yang dituju bukan tutor.'], 422);
        }

        $conversation = Conversation::firstOrCreate(
            ['student_id' => $studentId, 'tutor_id' => $tutorId],
            ['booking_id' => $request->booking_id]
        );

        return response()->json(['data' => $this->formatConversation($conversation, $studentId)], 201);
    }

    /**
     * Detail satu conversation.
     */
    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        return response()->json(['data' => $this->formatConversation($conversation, Auth::id())]);
    }

    /**
     * Ambil pesan dalam sebuah conversation (paginated, terbaru di atas).
     */
    public function messages(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $messages = $conversation->messages()
            ->with('sender:id,name')
            ->orderByDesc('created_at')
            ->paginate(30);

        return response()->json([
            'data' => $messages->items(),
            'meta' => [
                'current_page' => $messages->currentPage(),
                'last_page'    => $messages->lastPage(),
                'per_page'     => $messages->perPage(),
                'total'        => $messages->total(),
            ],
        ]);
    }

    /**
     * Kirim pesan ke dalam conversation.
     */
    public function sendMessage(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $request->validate([
            'message'        => 'nullable|string|max:5000',
            'message_type'   => 'in:text,image,file',
            'attachment'     => 'nullable|file|max:10240',
        ]);

        $userId     = Auth::id();
        $receiverId = $conversation->student_id === $userId
            ? $conversation->tutor_id
            : $conversation->student_id;

        $attachmentUrl = null;
        if ($request->hasFile('attachment')) {
            $attachmentUrl = $request->file('attachment')->store('chat-attachments', 'public');
        }

        $messageType = $request->input('message_type', 'text');

        if (! $request->filled('message') && ! $attachmentUrl) {
            return response()->json(['message' => 'Pesan atau attachment harus diisi.'], 422);
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id'       => $userId,
            'receiver_id'     => $receiverId,
            'message'         => $request->message,
            'message_type'    => $messageType,
            'attachment_url'  => $attachmentUrl
                ? $this->storageUrl($attachmentUrl)
                : null,
            'is_read'         => false,
        ]);

        $conversation->update(['last_message_at' => now()]);

        try {
            broadcast(new MessageSent($message));
        } catch (\Exception $e) {
            // Reverb/broadcast gagal tidak boleh membatalkan pengiriman pesan
            \Log::warning('Broadcast failed: ' . $e->getMessage());
        }

        return response()->json(['data' => $message->load('sender:id,name')], 201);
    }

    /**
     * Tandai semua pesan yang belum dibaca dalam conversation sebagai sudah dibaca.
     */
    public function markAsRead(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $conversation->messages()
            ->where('receiver_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['message' => 'Semua pesan telah ditandai sebagai dibaca.']);
    }

    /**
     * Total pesan belum dibaca dari semua conversation milik user.
     */
    public function unreadCount()
    {
        $userId = Auth::id();

        $count = Message::where('receiver_id', $userId)
            ->where('is_read', false)
            ->count();

        return response()->json(['unread_count' => $count]);
    }

    // ── Helpers ─────────────────────────────────────────────────────────────

    private function authorizeConversation(Conversation $conversation): void
    {
        $userId = Auth::id();

        if ($conversation->student_id !== $userId && $conversation->tutor_id !== $userId) {
            abort(403, 'Kamu tidak punya akses ke conversation ini.');
        }
    }

    private function formatConversation(Conversation $conversation, int $userId): array
    {
        $conversation->load(['student', 'tutor', 'tutor.tutorProfile', 'latestMessage']);

        $other = $conversation->student_id === $userId
            ? $conversation->tutor
            : $conversation->student;

        return [
            'id'          => $conversation->id,
            'booking_id'  => $conversation->booking_id,
            'other_user'  => [
                'id'     => $other->id,
                'name'   => $other->name,
                'avatar' => $other->tutorProfile?->avatar
                    ? $this->storageUrl($other->tutorProfile->avatar)
                    : null,
                'title'  => $other->tutorProfile?->title,
            ],
            'last_message'    => $conversation->latestMessage?->message,
            'last_message_at' => $conversation->last_message_at?->toIso8601String(),
            'unread_count'    => $conversation->unreadCount($userId),
        ];
    }

    private function storageUrl(string $path): string
    {
        return request()->getSchemeAndHttpHost() . '/storage/' . $path;
    }
}
