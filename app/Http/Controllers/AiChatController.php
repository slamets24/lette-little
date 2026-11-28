<?php

namespace App\Http\Controllers;

use App\Models\StoreContentSetting;
use App\Services\GeminiChatService;
use App\Services\WhatsappNumber;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiChatController extends Controller
{
    public function __construct(
        protected GeminiChatService $chatService
    ) {}

    /**
     * Handle incoming chat message for customer support.
     */
    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
            'history' => ['nullable', 'array', 'max:15'],
            'history.*.role' => ['required', 'string', 'in:user,model,assistant'],
            'history.*.content' => ['required', 'string', 'max:4000'],
        ]);

        $message = strip_tags(trim($validated['message']));
        $history = $validated['history'] ?? [];

        $result = $this->chatService->reply($history, $message);

        $waNumber = WhatsappNumber::valid(StoreContentSetting::value('whatsapp_number', config('services.whatsapp.number')));
        $waUrl = $waNumber ? 'https://wa.me/'.$waNumber.'?text='.rawurlencode('Halo Admin Lette Little, saya butuh bantuan terkait produk / pesanan.') : null;

        return response()->json([
            'success' => true,
            'reply' => $result['reply'],
            'status' => $result['status'],
            'whatsapp_url' => $waUrl,
        ]);
    }
}
