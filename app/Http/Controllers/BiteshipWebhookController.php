<?php

namespace App\Http\Controllers;

use App\Services\Shipping\BiteshipService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BiteshipWebhookController extends Controller
{
    public function __invoke(Request $request, BiteshipService $biteship): JsonResponse
    {
        $secret = (string) config('services.biteship.webhook_secret');
        abort_if($secret === '', 503);
        abort_unless(hash_equals($secret, (string) $request->header((string) config('services.biteship.webhook_header', 'X-Biteship-Token'))), 401);
        $biteship->handleWebhook($request->all());

        return response()->json(['success' => true]);
    }
}
