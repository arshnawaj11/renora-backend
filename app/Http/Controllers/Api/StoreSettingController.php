<?php

namespace App\Http\Controllers\Api;

use App\Models\StoreSetting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class StoreSettingController extends Controller
{
    // GET SETTINGS (PUBLIC)
    public function index()
    {
        $settings = StoreSetting::first();

        return response()->json($settings);
    }

    // UPDATE SETTINGS (ADMIN)
    public function update(Request $request)
    {
        $settings = StoreSetting::first();

        if (!$settings) {
            $settings = StoreSetting::create($request->all());
        } else {
            $settings->update($request->all());
        }

        return response()->json([
            'message' => 'Settings updated successfully',
            'data' => $settings
        ]);
    }
}