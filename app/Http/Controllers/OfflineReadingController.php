<?php

namespace App\Http\Controllers;

use App\Jobs\BroadcastPushNotification;
use App\Models\Meter;
use App\Models\Reading;
use Illuminate\Http\Request;

class OfflineReadingController extends Controller
{
    public function store(Request $request, Meter $meter) {
        $data = $request->validate([
            'value' => ['required','numeric'],
            'noted_at' => ['required','date'],
            'notes' => ['nullable','string'],
        ]);

        $data['meter_id'] = $meter->id;

        $reading = Reading::create($data);

        return response()->json([
            'status' => 'ok',
            'reading' => $reading,
        ]);

    }

    public function update(Request $request, Meter $meter, Reading $reading) {
        $data = $request->validate([
            'value' => ['required','numeric'],
            'noted_at' => ['required','date'],
            'notes' => ['nullable','string'],
        ]);

        $reading->update($data);

        $payload = [
            'title' => 'Meter Reading Updated',
            'body' => "{$meter->name} reading was updated to {$reading->value}",
            'url' => route('meters.show', ['meter' => $meter])
        ];

        BroadcastPushNotification::dispatch($payload);

        return response()->json([
            'status' => 'ok',
            'reading' => $reading,
        ]);
    }

}
