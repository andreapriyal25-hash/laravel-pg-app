<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService
    ) {}

    public function store(StoreOrderRequest $request): JsonResponse|RedirectResponse
    {
        $user = $request->user() ?? User::firstOrFail();
        $validated = $request->validated();

        try {
            $order = $this->orderService->create([
                'user_id' => $user->id,
                'items' => $validated['items'],
            ], $user);
        } catch (RuntimeException $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $exception->getMessage(),
                ], 422);
            }

            return back()
                ->withInput()
                ->withErrors(['stock' => $exception->getMessage()]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Order berhasil dibuat.',
                'data' => $order->load('items'),
            ], 201);
        }

        return back()->with('success', "Order #{$order->order_number} berhasil dibuat.");
    }
}
