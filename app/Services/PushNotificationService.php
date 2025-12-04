<?php

namespace App\Services;

use App\Models\PushSubscription;
use App\Models\User;
use Minishlink\WebPush\WebPush;
use Minishlink\WebPush\Subscription as WebPushSubscription;

class PushNotificationService {
    protected WebPush $webPush;

    public function __construct() {
        $this->webPush = new WebPush([
            'VAPID' => [
                'subject' => config('push.vapid.subject'),
                'publicKey' => config('push.vapid.public_key'),
                'privateKey' => config('push.vapid.private_key'),
            ]
        ]);
    }

    public function sendToUser(User $user, array $payload) {
        $subscriptions = $user->pushSubscriptions;

        $this->queueForSubscriptions($subscriptions, $payload);
    }

    public function sendToAllSubscribers(array $payload, ?callable $scope = null) {
        $query = PushSubscription::query();

        if ($scope) {
            $scope($query);
        }

        $query->chunkById(100, function($subscriptions) use ($payload) {
            if ($subscriptions->isEmpty()) {
                return;
            }

            $this->queueForSubscriptions($subscriptions, $payload);
        });
    }

    protected function queueForSubscriptions(iterable $subscriptions, array $payload) {
        foreach ($subscriptions as $subscription) {
            $webPushSubscription = WebPushSubscription::create([
                'endpoint' => $subscription->endpoint,
                'keys' => [
                    'p256dh' => $subscription->p256dh,
                    'auth' => $subscription->auth
                ]
            ]);

            $this->webPush->queueNotification(
                $webPushSubscription,
                json_encode($payload)
            );

            foreach ($this->webPush->flush() as $report) {
                $statusCode = $report->getResponse()?->getStatusCode();

                if (!$report->isSuccess() && in_array($statusCode, [404, 410], true)) {
                    $endpoint = (string) $report->getRequest()->getUri();

                    PushSubscription::where('endpoint', $endpoint)
                        ->delete();
                }
            }
        }
    }



}