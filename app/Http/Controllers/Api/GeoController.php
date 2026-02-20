<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SearchHistory;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class GeoController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();
        $ip = $request->query('ip');

        if ($ip) {
            $request->validate([
                'ip' => ['ip'],
            ]);
        }

        try {
            $endpoint = $ip ? "https://ipinfo.io/{$ip}/geo" : 'https://ipinfo.io/geo';
            $response = Http::timeout(10)->acceptJson()->get($endpoint);
        } catch (ConnectionException $exception) {
            return response()->json([
                'message' => 'Unable to reach geolocation provider.',
            ], 503);
        }

        if (! $response->successful()) {
            return response()->json([
                'message' => 'Unable to fetch geolocation information.',
            ], 502);
        }

        $payload = $response->json();

        if ($ip) {
            SearchHistory::create([
                'user_id' => $user->id,
                'ip' => $ip,
                'payload' => $payload,
            ]);
        }

        return response()->json([
            'data' => $payload,
            'is_default' => ! (bool) $ip,
        ]);
    }

    public function history(Request $request): JsonResponse
    {
        $entries = SearchHistory::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get(['id', 'ip', 'payload', 'created_at']);

        return response()->json([
            'history' => $entries,
        ]);
    }

    /**
     * @throws ValidationException
     */
    public function deleteHistory(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['required', 'integer'],
        ]);

        $deleted = SearchHistory::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('id', $validated['ids'])
            ->delete();

        return response()->json([
            'deleted' => $deleted,
        ]);
    }
}
