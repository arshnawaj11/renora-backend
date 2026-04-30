<?php

namespace App\Http\Controllers\Api;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\ProductSize;
use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $orders = Order::with(['items.product'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string',
            'district' => 'required|string|max:255',
            'subtotal' => 'required|numeric|min:0',
            'shipping_fee' => 'required|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'coupon_code' => 'nullable|string|max:100',
        ]);

        $user = $request->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $cartItems = Cart::with('product')
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Cart is empty'], 400);
        }

        $calculatedSubtotal = 0;

        foreach ($cartItems as $item) {
            if (!$item->product) {
                return response()->json([
                    'message' => 'One product in your cart is missing.',
                ], 422);
            }

            $unitPrice = $item->product->sale_price &&
                $item->product->sale_price < $item->product->price
                    ? $item->product->sale_price
                    : $item->product->price;

            $calculatedSubtotal += (float) $unitPrice * (int) $item->quantity;
        }

        $shippingFee = (float) $request->shipping_fee;

        $discount = 0;
        $couponCode = null;

        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();

            if ($coupon && $coupon->status) {
                $notExpired = !$coupon->expires_at || now()->lte($coupon->expires_at);
                $usageOk = $coupon->usage_limit === null || $coupon->used_count < $coupon->usage_limit;
                $minOk = $calculatedSubtotal >= $coupon->min_order_amount;

                if ($notExpired && $usageOk && $minOk) {
                    if ($coupon->type === 'percentage') {
                        $discount = ($calculatedSubtotal * $coupon->value) / 100;
                    } else {
                        $discount = $coupon->value;
                    }

                    if ($discount > $calculatedSubtotal) {
                        $discount = $calculatedSubtotal;
                    }

                    $couponCode = $coupon->code;

                    $coupon->used_count += 1;
                    $coupon->save();
                }
            }
        }

        $grandTotal = $calculatedSubtotal + $shippingFee - $discount;

        $order = Order::create([
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address' => $request->address,
            'district' => $request->district,
            'subtotal' => $calculatedSubtotal,
            'shipping_fee' => $shippingFee,
            'coupon_code' => $couponCode,
            'discount_amount' => $discount,
            'total_amount' => $grandTotal,
            'status' => 'pending',
        ]);

        foreach ($cartItems as $item) {
            $unitPrice = $item->product->sale_price &&
                $item->product->sale_price < $item->product->price
                    ? $item->product->sale_price
                    : $item->product->price;

            $size = ProductSize::where('product_id', $item->product_id)
                ->where('size', $item->size)
                ->first();

            if ($size) {
                if ($size->stock < $item->quantity) {
                    return response()->json([
                        'message' => "Not enough stock for {$item->product->name} size {$item->size}",
                    ], 422);
                }

                $size->stock -= $item->quantity;
                $size->save();
            }

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'size' => $item->size,
                'color' => $item->color,
                'quantity' => $item->quantity,
                'price' => $unitPrice,
            ]);
        }

        Cart::where('user_id', $user->id)->delete();

        return response()->json([
            'message' => 'Order placed successfully',
            'order_id' => $order->id,
        ], 201);
    }

    public function adminIndex(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Not logged in'], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $query = Order::with(['items.product', 'user']);

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('full_name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        return response()->json($query->latest()->paginate(10));
    }

    public function adminShow($id)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Not logged in'], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $order = Order::with(['items.product.images', 'user'])
            ->findOrFail($id);

        return response()->json($order);
    }

    public function updateStatus(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Not logged in'], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return response()->json([
            'message' => 'Order status updated successfully',
            'order' => $order,
        ]);
    }

    public function updateAdminNote(Request $request, $id)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Not logged in'], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'admin_note' => 'nullable|string',
        ]);

        $order = Order::findOrFail($id);
        $order->admin_note = $request->admin_note;
        $order->save();

        return response()->json([
            'message' => 'Admin note saved successfully',
            'order' => $order,
        ]);
    }

    public function downloadInvoice($id)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Not logged in'], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $order = Order::with(['items.product', 'user'])
            ->findOrFail($id);

        $pdf = Pdf::loadView('invoice', [
            'order' => $order,
        ]);

        return $pdf->download("renora-invoice-{$order->id}.pdf");
    }
}