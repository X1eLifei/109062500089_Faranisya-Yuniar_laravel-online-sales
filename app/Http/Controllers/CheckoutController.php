<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCheckoutRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ShippingService;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $products = Product::active()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $subtotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product || $product->stock < 1) {
                continue;
            }

            $qty = min((int) $quantity, $product->stock);
            $lineSubtotal = $product->price * $qty;
            $subtotal += $lineSubtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $qty,
                'subtotal' => $lineSubtotal,
            ];
        }

        if (empty($items)) {
            return redirect()->route('cart.index');
        }

        $shippingServices = ShippingService::where('is_active', true)
            ->orderBy('courier')
            ->orderBy('service')
            ->get();

        return view('checkout.index', compact('items', 'subtotal', 'shippingServices'));
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $order = DB::transaction(function () use ($request, $cart) {
            $shipping = ShippingService::where('is_active', true)
                ->findOrFail($request->integer('shipping_service_id'));

            $products = Product::whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $orderLines = [];
            $subtotal = 0;

            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                $qty = (int) $quantity;

                if (! $product || ! $product->is_active || $product->stock < $qty) {
                    $name = $product?->name ?? 'Produk';
                    throw ValidationException::withMessages([
                        'cart' => "Stok {$name} tidak mencukupi untuk diproses.",
                    ]);
                }

                $lineSubtotal = $product->price * $qty;
                $subtotal += $lineSubtotal;

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $shippingCost = $shipping->cost;
            $total = $subtotal + $shippingCost;

            $order = Order::create([
                'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
                'user_id' => $request->user()->id,
                'shipping_service_id' => $shipping->id,
                'recipient_name' => $request->input('recipient_name'),
                'recipient_phone' => $request->input('recipient_phone'),
                'shipping_address' => $request->input('shipping_address'),
                'note' => $request->input('note'),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($orderLines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $qty = $line['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'subtotal' => $line['subtotal'],
                ]);

                $product->decrement('stock', $qty);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'OUT',
                    'quantity' => $qty,
                    'unit_cost' => null,
                    'reference' => $order->order_number,
                    'note' => 'Penjualan pesanan '.$order->order_number,
                    'movement_at' => now(),
                ]);
            }

            session()->forget('cart');

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat.');
    }
}