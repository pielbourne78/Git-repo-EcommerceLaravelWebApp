<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function store(Request $request)
    {
        $product = Product::findOrFail($request->input('product_id'));
        $quantity = $request->input('quantity', 1);

        if ($product->stock < $quantity) {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        Cart::add([
            'id' => $product->id,
            'name' => $product->name,
            'qty' => $quantity,
            'price' => $product->price,
            'options' => ['image' => 'default.jpg'],
        ]);

        if ($product->stock < $quantity) {
            return redirect()->back()->with('error', 'Not enough stock available!');
        }

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    public function destroy($rowId)
    {
        Cart::remove($rowId);
        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        Cart::destroy();
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function index()
    {
        $cartItems = Cart::content();
        $cartTotal = (float) str_replace(',', '', Cart::total());
        $cartCount = Cart::count();

        // ✅ Pass total and count to view
        return view('cart.index', compact('cartItems', 'cartTotal', 'cartCount'));
    }

    public function update(Request $request, $rowId)
    {
        Cart::update($rowId, $request->qty);
        return redirect()->route('cart.index')->with('success', 'Cart updated successfully!');
    }

    // ✅ NEW FUNCTION: get total items and collection total (no interference with existing logic)
    public function cartSummary()
    {
        return response()->json([
            'total_items' => Cart::count(),
            'total_amount' => (float) str_replace(',', '', Cart::total()),
        ]);
    }
}
        