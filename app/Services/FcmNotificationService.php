<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmNotificationService
{
    public static function send(
        ?string $fcmToken,
        string $title,
        string $body,
        array $data = []
    ): bool {
        if (empty($fcmToken)) {
            Log::warning('FCM: token kosong, notifikasi dibatalkan.');

            return false;
        }

        $keyFilePath = self::resolveCredentialsPath();
        if ($keyFilePath === null) {
            Log::error(
                'FCM: file kredensial tidak ditemukan. '
                . 'Letakkan firebase-auth.json di storage/app/ '
                . 'atau set FIREBASE_CREDENTIALS di .env'
            );

            return false;
        }

        try {
            $jsonContent = json_decode(file_get_contents($keyFilePath), true);
            $projectId = $jsonContent['project_id'] ?? null;

            if (!$projectId) {
                Log::error('FCM: project_id tidak ada di firebase-auth.json');

                return false;
            }

            $credentials = new ServiceAccountCredentials(
                ['https://www.googleapis.com/auth/firebase.messaging'],
                $keyFilePath
            );
            $accessToken = $credentials->fetchAuthToken()['access_token'];

            $endpoint = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";

            $payload = [
                'message' => [
                    'token' => $fcmToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],
                    'data' => array_map('strval', $data),
                ],
            ];

            $response = Http::withToken($accessToken)->post($endpoint, $payload);

            if ($response->successful()) {
                Log::info('FCM berhasil dikirim', ['title' => $title]);

                return true;
            }

            Log::error('FCM gagal: ' . $response->body());

            return false;
        } catch (\Throwable $e) {
            Log::error('FCM exception: ' . $e->getMessage());

            return false;
        }
    }

    public static function resolveCredentialsPath(): ?string
    {
        $candidates = array_filter([
            env('FIREBASE_CREDENTIALS'),
            storage_path('app/firebase-auth.json'),
            storage_path('app/public/firebase-auth.json.json'),
        ]);

        foreach ($candidates as $path) {
            if (is_string($path) && file_exists($path)) {
                return $path;
            }
        }

        return null;
    }
}
