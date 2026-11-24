<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);
        $products = Product::with('category')
            ->active()
            ->whereIn('id', array_keys($cart))
            ->get()
            ->keyBy('id');

        $items = [];
        $total = 0;
        $cleanedCart = [];

        foreach ($cart as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product || $product->stock < 1) {
                continue;
            }

            $validQty = min((int) $quantity, $product->stock);
            $cleanedCart[$productId] = $validQty;
            $subtotal = $product->price * $validQty;
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $validQty,
                'subtotal' => $subtotal,
            ];
        }

        if ($cleanedCart !== $cart) {
            session(['cart' => $cleanedCart]);
        }

        return view('cart.index', compact('items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        abort_unless($product->is_active, 404);

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$product->id] ?? 0);
        $newQty = $currentQty + (int) $data['quantity'];

        if ($newQty > $product->stock) {
            return back()->withErrors([
                'quantity' => "Stok {$product->name} tidak mencukupi (tersedia {$product->stock} unit).",
            ]);
        }

        $cart[$product->id] = $newQty;
        session(['cart' => $cart]);

        return redirect()->route('cart.index')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);

        if (! isset($cart[$product->id])) {
            return back();
        }

        if ((int) $data['quantity'] > $product->stock) {
            return back()->withErrors([
                'quantity' => "Stok {$product->name} hanya tersedia {$product->stock} unit.",
            ]);
        }

        $cart[$product->id] = (int) $data['quantity'];
        session(['cart' => $cart]);

        return back()->with('success', 'Jumlah produk di keranjang diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}