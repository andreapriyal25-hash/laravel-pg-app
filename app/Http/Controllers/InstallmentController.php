<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\FinanceSettlement;
use App\Models\Order;
use App\Models\Payment;
use App\Models\TvChannel;
use App\Models\Vendor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class InstallmentController extends Controller
{
public function index(): View
{
    $payments = Payment::query()
        ->with('order.tvChannel')
        ->latest()
        ->paginate(20);

    $orders = Order::query()
        ->with(['tvChannel', 'vendor'])
        ->where('status', '!=', 'cancelled')
        ->latest()
        ->get();

    $settlements = FinanceSettlement::query()
        ->with('creator')
        ->latest()
        ->paginate(20);

    $vendors = Vendor::query()->orderBy('name')->get();
    $channels = TvChannel::query()->orderBy('name')->get();

    $issuedTotal = (float) FinanceSettlement::where('status', 'issued')->sum('amount');
    $paidSettlementTotal = (float) FinanceSettlement::where('status', 'paid')->sum('amount');

    return view('modules.installment', compact(
        'payments',
        'orders',
        'settlements',
        'vendors',
        'channels',
        'issuedTotal',
        'paidSettlementTotal'
    ));
}

public function store(Request $request): RedirectResponse
{
    $action = (string) $request->input('action', 'create_settlement');

    if ($action === 'mark_settlement_paid') {
        $validated = $request->validate([
            'settlement_id' => ['required', 'integer', 'exists:finance_settlements,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $settlement = FinanceSettlement::lockForUpdate()->findOrFail($validated['settlement_id']);
            $settlement->update([
                'status' => 'paid',
                'paid_at' => $settlement->paid_at ?? now(),
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'finance.settlement.paid',
                'payload' => [
                    'settlement_id' => $settlement->id,
                    'recipient_type' => $settlement->recipient_type,
                    'recipient_name' => $settlement->recipient_name,
                    'amount' => (float) $settlement->amount,
                ],
            ]);
        });

        return redirect()
            ->route('modules.finance.index')
            ->with('status', 'Settlement berhasil ditandai Paid.');
    }

    if ($action === 'update_order_settlement') {
        $validated = $request->validate([
            'order_id' => ['required', 'integer', 'exists:orders,id'],
            'settlement_status' => ['required', 'in:booked,paid'],
        ]);

        DB::transaction(function () use ($validated) {
            $order = Order::lockForUpdate()->findOrFail($validated['order_id']);
            $nextOrderStatus = $validated['settlement_status'] === 'paid' ? 'paid' : 'booked';

            $order->update([
                'settlement_status' => $validated['settlement_status'],
                'status' => $order->status === 'cancelled' ? 'cancelled' : $nextOrderStatus,
            ]);

            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => 'finance.order_settlement.updated',
                'payload' => [
                    'order_id' => $order->id,
                    'settlement_status' => $validated['settlement_status'],
                ],
            ]);
        });

        return redirect()
            ->route('modules.finance.index')
            ->with('status', 'Status settlement order berhasil diperbarui.');
    }

    $validated = $request->validate([
        'recipient_type' => ['required', 'in:vendor,tv_channel,developer'],
        'vendor_id' => ['nullable', 'integer', 'exists:vendors,id'],
        'tv_channel_id' => ['nullable', 'integer', 'exists:tv_channels,id'],
        'recipient_name' => ['nullable', 'string', 'max:150'],
        'reference_number' => ['nullable', 'string', 'max:100'],
        'amount' => ['required', 'numeric', 'min:0.01'],
        'status' => ['required', 'in:issued,paid'],
        'notes' => ['nullable', 'string', 'max:500'],
    ]);

    DB::transaction(function () use ($validated) {
        $recipientId = null;
        $recipientName = trim((string) ($validated['recipient_name'] ?? ''));

        if ($validated['recipient_type'] === 'vendor' && ! empty($validated['vendor_id'])) {
            $vendor = Vendor::find($validated['vendor_id']);
            if ($vendor) {
                $recipientId = $vendor->id;
                $recipientName = $recipientName !== '' ? $recipientName : $vendor->name;
            }
        } elseif ($validated['recipient_type'] === 'tv_channel' && ! empty($validated['tv_channel_id'])) {
            $channel = TvChannel::find($validated['tv_channel_id']);
            if ($channel) {
                $recipientId = $channel->id;
                $recipientName = $recipientName !== '' ? $recipientName : $channel->name;
            }
        }

        if ($recipientName === '') {
            $recipientName = $validated['recipient_type'] === 'developer'
                ? 'Pihak Pengembang'
                : strtoupper($validated['recipient_type']);
        }

        $now = now();
        $settlement = FinanceSettlement::create([
            'recipient_type' => $validated['recipient_type'],
            'recipient_id' => $recipientId,
            'recipient_name' => $recipientName,
            'reference_number' => $validated['reference_number'] ?: ('STL-' . $now->format('Ymd-His')),
            'amount' => (float) $validated['amount'],
            'status' => $validated['status'],
            'issued_at' => $now,
            'paid_at' => $validated['status'] === 'paid' ? $now : null,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'finance.settlement.created',
            'payload' => [
                'settlement_id' => $settlement->id,
                'recipient_type' => $settlement->recipient_type,
                'recipient_name' => $settlement->recipient_name,
                'amount' => (float) $settlement->amount,
                'status' => $settlement->status,
            ],
        ]);
    });

    return redirect()
        ->route('modules.finance.index')
        ->with('status', 'Settlement pembayaran keluar berhasil disimpan.');
}
}
