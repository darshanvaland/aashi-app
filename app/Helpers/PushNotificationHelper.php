<?php
namespace App\Helpers;
use Illuminate\Support\Facades\Log;

class PushNotificationHelper
{
    public static function sendNotification($token, $title, $body)
    {
        $url = 'https://fcm.googleapis.com/fcm/send';

        $fields = [
            'to' => $token,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'sound' => 'default',
            ],
            'priority' => 'high',
        ];

        $headers = [
            'Authorization: key=' . env('FIREBASE_SERVER_KEY'),
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        // **Log even if Firebase fails**
        Log::info('Notification sent', [
            'to' => $token,
            'title' => $title,
            'body' => $body,
            'result' => $result,
            'http_code' => $httpCode
        ]);

        return $result;
    }
}