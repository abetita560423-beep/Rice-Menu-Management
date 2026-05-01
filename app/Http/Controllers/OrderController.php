<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use App\Models\RiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.riceItem', 'payment', 'user'])->latest()->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $riceItems = RiceItem::orderBy('name')->get();

        return view('orders.create', compact('riceItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.rice_item_id' => ['required', 'exists:rice_items,id'],
            'items.*.quantity_kg' => ['nullable', 'numeric', 'min:0'],
        ]);

        $selectedItems = collect($validated['items'])
            ->filter(fn ($item) => isset($item['quantity_kg']) && (float) $item['quantity_kg'] > 0)
            ->values()
            ->all();

        if (count($selectedItems) === 0) {
            throw ValidationException::withMessages([
                'items' => 'Please input quantity for at least one rice item.',
            ]);
        }

        DB::transaction(function () use ($selectedItems, $request) {
            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_amount' => 0,
            ]);

            $total = 0;

            foreach ($selectedItems as $item) {
                $riceItem = RiceItem::lockForUpdate()->findOrFail($item['rice_item_id']);
                $quantity = (float) $item['quantity_kg'];

                if ($riceItem->stock_quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Insufficient stock for {$riceItem->name}.",
                    ]);
                }

                $lineTotal = $quantity * (float) $riceItem->price_per_kg;
                $total += $lineTotal;

                $order->items()->create([
                    'rice_item_id' => $riceItem->id,
                    'quantity_kg' => $quantity,
                    'price_per_kg' => $riceItem->price_per_kg,
                    'total_amount' => $lineTotal,
                ]);

                $riceItem->decrement('stock_quantity', $quantity);
            }

            $order->update(['total_amount' => $total]);

            Payment::create([
                'order_id' => $order->id,
                'amount' => $total,
                'status' => 'Unpaid',
            ]);
        });

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['items.riceItem', 'payment', 'user']);

        return view('orders.show', compact('order'));
    }
}
