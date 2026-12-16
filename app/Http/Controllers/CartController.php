<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(): View
    {
        $cart = session('cart', []);

        $total = collect($cart)->sum(
            fn (array $item) => $item['price'] * $item['quantity']
        );

        return view('pages.cart', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $quantity = $validated['quantity'];

        if ($quantity > $product->stock) {
            return back()->withErrors([
                'quantity' => 'La quantité demandée dépasse le stock disponible.',
            ]);
        }

        $cart = session('cart', []);

        $productId = (string) $product->getKey();

        $currentQuantity = $cart[$productId]['quantity'] ?? 0;

        if ($currentQuantity + $quantity > $product->stock) {
            return back()->withErrors([
                'quantity' => 'La quantité totale dépasse le stock disponible.',
            ]);
        }

        $cart[$productId] = [
            'product_id' => $product->getKey(),
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->price,
            'image' => $product->image_path,
            'quantity' => $currentQuantity + $quantity,
        ];

        session(['cart' => $cart]);

        return back()->with(
            'success',
            'Le produit a été ajouté à votre panier.'
        );
    }

    public function update(Request $request, Product $product): \Illuminate\Http\RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $cart = session('cart', []);
        $productId = (string) $product->getKey();

        if (!isset($cart[$productId])) {
            return back()->with('error', 'Produit absent du panier.');
        }

        if ($validated['quantity'] > $product->stock) {
            return back()->withErrors([
                'quantity' => 'Stock insuffisant.',
            ]);
        }

        $cart[$productId]['quantity'] = $validated['quantity'];

        session(['cart' => $cart]);

        return back()->with('success', 'Panier mis à jour.');
    }

    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);

        unset($cart[(string) $product->getKey()]);

        session(['cart' => $cart]);

        return back()->with('success', 'Produit retiré du panier.');
    }
}
