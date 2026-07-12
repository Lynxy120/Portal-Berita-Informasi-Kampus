<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NewsletterApiController extends Controller
{
    public function subscribe(Request $request): JsonResponse
    {
        $user = $request->user();
        $isNowSubscribed = NewsletterSubscriber::toggle($user);

        return response()->json([
            'status' => 'success',
            'message' => $isNowSubscribed
                ? 'Berhasil berlangganan newsletter.'
                : 'Berhasil berhenti berlangganan newsletter.',
            'data' => [
                'subscribed' => $isNowSubscribed,
            ],
        ]);
    }
}
