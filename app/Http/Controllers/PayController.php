<?php

namespace App\Http\Controllers;

use App\Services\YooKassaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class PayController extends Controller
{
    public function hook(Request $request, YooKassaService $yooKassa): JsonResponse
    {
        try {
            $payload = json_decode($request->getContent(), true, flags: JSON_THROW_ON_ERROR);
            $yooKassa->handleNotification(is_array($payload) ? $payload : []);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json(['error' => 'Invalid notification'], 400);
        }

        return response()->json(['success' => true]);
    }
}
