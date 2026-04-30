<?php

namespace App\Http\Controllers\Api;

use App\Models\Cart;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    // GET CART
    public function index(Request $request)
    {
        $cart = Cart::with('product.images', 'product.sizes', 'product.colors')
            ->where('user_id', $request->user()->id)
            ->get();

        return response()->json($cart);
    }

    // ADD TO CART
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'size' => 'required',
            'color' => 'required',
            'quantity' => 'required|integer|min:1'
        ]);

        $user = $request->user();

        // Check stock by selected size
        $size = ProductSize::where('product_id', $request->product_id)
            ->where('size', $request->size)
            ->first();

        if (!$size) {
            return response()->json(['message' => 'Selected size not found'], 404);
        }

        if ($size->stock < $request->quantity) {
            return response()->json(['message' => 'Not enough stock'], 400);
        }

        // Check if same product + same size + same color already exists
        $cartItem = Cart::where('user_id', $user->id)
            ->where('product_id', $request->product_id)
            ->where('size', $request->size)
            ->where('color', $request->color)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $request->quantity;

            if ($newQuantity > $size->stock) {
                return response()->json(['message' => 'Not enough stock'], 400);
            }

            $cartItem->quantity = $newQuantity;
            $cartItem->save();
        } else {
            Cart::create([
                'user_id' => $user->id,
                'product_id' => $request->product_id,
                'size' => $request->size,
                'color' => $request->color,
                'quantity' => $request->quantity
            ]);
        }

        return response()->json(['message' => 'Added to cart']);
    }

    // UPDATE QUANTITY
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart = Cart::findOrFail($id);

        $size = ProductSize::where('product_id', $cart->product_id)
            ->where('size', $cart->size)
            ->first();

        if (!$size) {
            return response()->json(['message' => 'Selected size not found'], 404);
        }

        if ($request->quantity > $size->stock) {
            return response()->json(['message' => 'Not enough stock'], 400);
        }

        $cart->quantity = $request->quantity;
        $cart->save();

        return response()->json(['message' => 'Cart updated']);
    }

    // DELETE ITEM
    public function destroy($id)
    {
        Cart::findOrFail($id)->delete();

        return response()->json(['message' => 'Removed']);
    }
}