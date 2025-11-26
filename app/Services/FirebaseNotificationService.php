<?php

namespace App\Services;

use App\Helpers\MyApp;
use App\Models\Configuration;
use Illuminate\Contracts\Database\Eloquent\DeviatesCastableAttributes;
use Illuminate\Support\Facades\Http;

class FirebaseNotificationService
{
    private $apiKey;

    public function __construct()
    {
        $configData = MyApp::getConfig('firebase', true);
        $this->apiKey = $configData && isset($configData->config_value['server_key']) ? $configData->config_value['server_key'] : '';
    }
    /**
     * Send a notification to a topic and a specific device token.
     *
     * @param string $topic
     * @param string $deviceToken
     * @param string $title
     * @param string $body
     * @param array $data
     * @return bool
     */
    // public function sendNotification($topic, $deviceToken, $title, $body, $data = [])
    // {
    //     // Send notification to the topic
    //     $this->sendToTopic($topic, $title, $body, $data);

    //     // Send notification to the specific device
    //     $this->sendToDevice($deviceToken, $title, $body, $data);

    //     return true;
    // }

    /**
     * Send a notification to a specific FCM topic using HTTP.
     *
     * @param string $topic
     * @param string $title
     * @param string $body
     * @param array $data
     * @return bool
     */
    public function sendToTopic($topic, $title, $body, $data)
    {
        $response = Http::withHeaders([
            'Authorization' => 'key=' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://fcm.googleapis.com/fcm/send', [
            'to' => "/topics/{$topic}",
            'data' => [
                'title' => $title,
                'body' => $body,
                ...$data
            ],
            'notification' => [
                'title' => $title,
                'body' => $body,
                ...$data
            ],
        ]);
        return $response->successful();
    }

    /**
     * Send a notification to a specific FCM device token using HTTP.
     *
     * @param string $deviceToken
     * @param string $title
     * @param string $body
     * @param array $data
     * @return bool
     */
    public function sendToDevice($deviceToken, $title, $body, $data)
    {
        $response = Http::withHeaders([
            'Authorization' => 'key=' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://fcm.googleapis.com/fcm/send', [
            'to' => $deviceToken,
            'data' => [
                'title' => $title,
                'body' => $body,
                ...$data
            ],
            'notification' => [
                'title' => $title,
                'body' => $body,
                ...$data
            ],
        ]);
        return $response->successful();
    }
}
