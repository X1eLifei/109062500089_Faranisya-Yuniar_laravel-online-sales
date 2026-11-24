<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::with(['user', 'shippingService'])
            ->withCount('items')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->string('q')->toString();
                $query->where(function ($q) use ($keyword) {
                    $q->where('order_number', 'like', "%{$keyword}%")
                        ->orWhere('recipient_name', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')->toString()))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'shippingService', 'items.product']);

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100'],
        ]);

        if ($order->status === 'cancelled' && $data['status'] !== 'cancelled') {
            return back()->withErrors([
                'status' => 'Pesanan yang sudah dibatalkan tidak dapat diubah kembali statusnya.',
            ]);
        }

        DB::transaction(function () use ($request, $order, $data) {
            if ($data['status'] === 'cancelled' && $order->status !== 'cancelled') {
                $order->load('items');

                foreach ($order->items as $item) {
                    $product = Product::whereKey($item->product_id)->lockForUpdate()->first();

                    if ($product) {
                        $product->increment('stock', $item->quantity);

                        StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => $request->user()->id,
                            'type' => 'IN',
                            'quantity' => $item->quantity,
                            'unit_cost' => null,
                            'reference' => $order->order_number,
                            'note' => 'Pengembalian stok pembatalan pesanan '.$order->order_number,
                            'movement_at' => now(),
                        ]);
                    }
                }
            }

            $order->update([
                'status' => $data['status'],
                'tracking_number' => $data['tracking_number'],
            ]);
        });

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}