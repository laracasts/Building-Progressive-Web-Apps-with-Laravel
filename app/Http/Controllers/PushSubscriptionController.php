<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\Request;

class PushSubscriptionController extends Controller
{
    public function store(Request $request) {
        $data = $request->validate([
            'endpoint' => ['required', 'string'],
            'keys.p256dh' => ['required', 'string'],
            'keys.auth' => ['required', 'string'],
        ]);

        PushSubscription::updateOrCreate(
            ['endpoint' => $data['endpoint']],
            [
                'user_id' => $request->user()->id,
                'p256dh' => $data['keys']['p256dh'],
                'auth' => $data['keys']['auth'],
            ] 
        );

        return response()->json(['status' => 'ok']);
    }

    public function destroy(Request $request) {
        $data = $request->validate([
            'endpoint' => ['required', 'string'],
        ]);

        $request()
            ->user()
            ->pushSubscriptions()
            ->where('endpoint', $data['endpoint'])
            ->delete();
        
        return response()->json(['status' => 'ok']);
    }
}
