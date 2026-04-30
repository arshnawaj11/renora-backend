<?php

namespace App\Http\Controllers\Api;

use App\Models\PageSetting;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageSettingController extends Controller
{
    // 🔹 GET pages (frontend)
    public function index()
    {
        $page = PageSetting::first();

        if (!$page) {
            $page = PageSetting::create([
                'shipping' => 'Add your shipping info here...',
                'returns' => 'Add your return policy here...',
                'faq' => 'Add your FAQ here...',
            ]);
        }

        return response()->json($page);
    }

    // 🔹 UPDATE pages (admin)
    public function update(Request $request)
    {
        if (!auth()->check() || strtolower(auth()->user()->role) !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'shipping' => 'nullable|string',
            'returns' => 'nullable|string',
            'faq' => 'nullable|string',
        ]);

        $page = PageSetting::first() ?? new PageSetting();

        $page->shipping = $request->shipping;
        $page->returns = $request->returns;
        $page->faq = $request->faq;
        $page->save();

        return response()->json([
            'message' => 'Pages updated successfully',
            'data' => $page
        ]);
    }
}