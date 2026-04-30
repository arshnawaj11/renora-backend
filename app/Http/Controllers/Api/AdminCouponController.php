<?php

namespace App\Http\Controllers\Api;

use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AdminCouponController extends Controller
{
    private function checkAdmin()
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Not logged in'], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return null;
    }

    public function index()
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        return response()->json(
            Coupon::latest()->get()
        );
    }

    public function store(Request $request)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $request->validate([
            'code' => 'required|string|max:100|unique:coupons,code',
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:1',
            'min_order_amount' => 'nullable|numeric|min:0',
            'expires_at' => 'nullable|date',
            'usage_limit' => 'nullable|integer|min:1',
            'status' => 'required|boolean',
        ]);

        $coupon = Coupon::create([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'expires_at' => $request->expires_at,
            'usage_limit' => $request->usage_limit,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Coupon created successfully',
            'coupon' => $coupon,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $coupon = Coupon::findOrFail($id);

        $request->validate([
            'code' => 'required|string|max:100|unique:coupons,code,' . $coupon->id,
            'type' => 'required|in:fixed,percentage',
            'value' => 'required|numeric|min:1',
            'min_order_amount' => 'nullable|numeric|min:0',
            'expires_at' => 'nullable|date',
            'usage_limit' => 'nullable|integer|min:1',
            'status' => 'required|boolean',
        ]);

        $coupon->update([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'min_order_amount' => $request->min_order_amount ?? 0,
            'expires_at' => $request->expires_at,
            'usage_limit' => $request->usage_limit,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Coupon updated successfully',
            'coupon' => $coupon,
        ]);
    }

    public function destroy($id)
    {
        if ($response = $this->checkAdmin()) {
            return $response;
        }

        $coupon = Coupon::findOrFail($id);
        $coupon->delete();

        return response()->json([
            'message' => 'Coupon deleted successfully',
        ]);
    }
}