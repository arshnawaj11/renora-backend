<?php

namespace App\Http\Controllers\Api;

use App\Models\ShippingZone;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ShippingZoneController extends Controller
{
    // PUBLIC + ADMIN: GET ALL DISTRICTS
    public function index()
    {
        return response()->json(
            ShippingZone::orderBy('district_name')->get()
        );
    }

    // ADMIN: ADD NEW DISTRICT
    public function store(Request $request)
    {
        $request->validate([
            'district_name' => 'required|string|max:255|unique:shipping_zones,district_name',
            'shipping_fee' => 'required|numeric|min:0',
        ]);

        $zone = ShippingZone::create([
            'district_name' => $request->district_name,
            'shipping_fee' => $request->shipping_fee,
        ]);

        return response()->json([
            'message' => 'Shipping zone added successfully',
            'data' => $zone,
        ]);
    }

    // ADMIN: UPDATE DISTRICT FEE
    public function update(Request $request, $id)
    {
        $zone = ShippingZone::findOrFail($id);

        $request->validate([
            'district_name' => 'required|string|max:255|unique:shipping_zones,district_name,' . $zone->id,
            'shipping_fee' => 'required|numeric|min:0',
        ]);

        $zone->update([
            'district_name' => $request->district_name,
            'shipping_fee' => $request->shipping_fee,
        ]);

        return response()->json([
            'message' => 'Shipping zone updated successfully',
            'data' => $zone,
        ]);
    }

    // ADMIN: DELETE DISTRICT
    public function destroy($id)
    {
        $zone = ShippingZone::findOrFail($id);
        $zone->delete();

        return response()->json([
            'message' => 'Shipping zone deleted successfully',
        ]);
    }
}