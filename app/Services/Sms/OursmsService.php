<?php
namespace App\Services\Sms;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Config;

class OursmsService
{
    public function send($phone, $msg)
    {
        // Get SMS config
        $smsConfig = Config::get('services.oursms');

        // Create data object for OursmsService
        $data = (object) [
            'token' => $smsConfig['token'] ?? null,
            'api_key' => $smsConfig['api_key'] ?? null,
            'user_name' => $smsConfig['user_name'] ?? null,
            'sender_name' => $smsConfig['sender_name'] ?? 'Kammel App',
        ];

        $apiKey = $data->token ?? $data->api_key ?? $data->user_name; // Use token/api_key if available, fallback to user_name
        $src = $data->sender_name;

        // Ensure dests is an array (API requires array)
        $dests = is_array($phone) ? $phone : [$phone];

        $response = Http::withToken($apiKey)
            ->post('https://api.oursms.com/msgs/sms', [
                'src' => $src,
                'dests' => $dests,
                'body' => $msg,
            ]);

        if ($response->successful()) {
            // Request successful
            return [
                'success' => true,
                'message' => 'SMS sent successfully.',
                'response' => $response->body()
            ];
        } else {
            // Request failed
            return [
                'success' => false,
                'message' => 'Failed to send SMS. Error: ' . $response->body(),
                'response' => $response->body()
            ];
        }
    }
}

