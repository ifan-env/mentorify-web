<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        // Ambil user yang sedang login
        $user = $request->user();

        $activeRole = $request->query('role', 'student');

        // Ambil semua notifikasi, filter berdasarkan intended_for
        $notifications = $user->notifications->filter(function ($notif) use ($activeRole) {
            $intendedFor = $notif->data['intended_for'] ?? null;
            
            if ($intendedFor !== null) {
                return $intendedFor === $activeRole;
            }

            // Fallback untuk notifikasi lama yang belum punya 'intended_for'
            if (str_contains($notif->type, 'Booking') || str_contains($notif->type, 'Tutor')) {
                return $activeRole === 'tutor';
            }

            return $activeRole === 'student';
        })->values();

        // Ubah (map) format data Laravel agar sesuai dengan model di Flutter
        $formattedNotifications = $notifications->map(function ($notif) {
            return [
                'id' => $notif->id,
                // Mengambil nilai dari kolom 'data' yang berformat JSON
                'title' => $notif->data['title'] ?? 'Pemberitahuan',
                'body' => $notif->data['message'] ?? $notif->data['body'] ?? '',
                'type' => $notif->data['type'] ?? 'system', // tipe: payment, class, chat, system

                // Jika read_at tidak null, berarti sudah dibaca
                'is_read' => $notif->read_at !== null,

                'created_at' => $notif->created_at->toIso8601String(),
            ];
        });

        return response()->json([
            'status' => 'success',
            'data' => $formattedNotifications
        ]);
    }
}
