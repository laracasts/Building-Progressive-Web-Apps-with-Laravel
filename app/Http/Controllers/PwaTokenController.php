<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PwaTokenController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = $request->user();
        $user->tokens()->where('name', 'pwa-token')->delete();
        $token = $user
            ->createtoken('pwa-token', ['sync-offline'])
            ->plainTextToken;

        return response()->json([
            'token' => $token
        ]);
    }
}
