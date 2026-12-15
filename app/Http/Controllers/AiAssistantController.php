<?php

namespace App\Http\Controllers;

use App\Services\StoreAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    public function chat(Request $request, StoreAssistantService $assistant): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:500'],
            'current_app' => ['nullable', 'string', 'max:120'],
        ]);

        $response = $assistant->respond(
            message: $validated['message'],
            currentAppSlug: $validated['current_app'] ?? null,
            user: $request->user(),
        );

        return response()->json($response);
    }
}
