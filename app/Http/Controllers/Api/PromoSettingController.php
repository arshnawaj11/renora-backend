<?php

namespace App\Http\Controllers\Api;

use App\Models\PromoSetting;
use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PromoSettingController extends Controller
{
    public function index()
    {
        $settings = PromoSetting::first();

        if (!$settings) {
            $settings = PromoSetting::create([
                'popup_enabled' => false,
                'popup_title' => 'Limited Drop Offer',
                'popup_message' => 'Get 10% OFF your first order.',
                'coupon_code' => 'RENORA10',
                'checkout_hint_enabled' => false,
                'checkout_hint_text' => 'Try RENORA10 to save 10%',
            ]);
        }

        if ($settings->coupon_code) {
            $coupon = Coupon::where('code', strtoupper($settings->coupon_code))->first();

            if (!$coupon) {
                $settings->popup_enabled = false;
                $settings->checkout_hint_enabled = false;
            } else {
                $isExpired =
                    $coupon->expires_at &&
                    now()->gt($coupon->expires_at);

                $isLimitReached =
                    $coupon->usage_limit !== null &&
                    $coupon->used_count >= $coupon->usage_limit;

                if (!$coupon->status || $isExpired || $isLimitReached) {
                    $settings->popup_enabled = false;
                    $settings->checkout_hint_enabled = false;
                }
            }
        }

        return response()->json($settings);
    }

    public function update(Request $request)
    {
        if (!auth()->check()) {
            return response()->json(['message' => 'Not logged in'], 401);
        }

        if (strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'popup_enabled' => 'required|boolean',
            'popup_title' => 'nullable|string|max:255',
            'popup_message' => 'nullable|string',
            'coupon_code' => 'nullable|string|max:100',
            'checkout_hint_enabled' => 'required|boolean',
            'checkout_hint_text' => 'nullable|string|max:255',
        ]);

        $settings = PromoSetting::first();

        if (!$settings) {
            $settings = new PromoSetting();
        }

        $settings->popup_enabled = $request->popup_enabled;
        $settings->popup_title = $request->popup_title;
        $settings->popup_message = $request->popup_message;
        $settings->coupon_code = $request->coupon_code
            ? strtoupper($request->coupon_code)
            : null;
        $settings->checkout_hint_enabled = $request->checkout_hint_enabled;
        $settings->checkout_hint_text = $request->checkout_hint_text;
        $settings->save();

        return response()->json([
            'message' => 'Promo settings updated successfully',
            'settings' => $settings,
        ]);
    }
}