<?php

namespace App\Http\Controllers;

use App\Services\PushNotificationService;
use Illuminate\Http\Request;

class TestPushController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request, PushNotificationService $notifier)
    {
        $user = $request->user();

        if (!$user->pushSubscriptions()->exists()) {
            return response()->json([
                'status' => 'no-subscriptions',
                'message' => 'You have no push subscriptions'
            ]);
        }

        $notifier->sendToUser($user, [
            'title' => 'Field Logger Push Notification Test',
            'body' => 'This is a test push notification',
            'url' => 'https://field-logger.test/meters/2',
        ]);
    }
}
