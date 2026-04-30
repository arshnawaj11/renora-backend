<?php

namespace App\Http\Controllers\Api;

use App\Models\Address;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AddressController extends Controller
{
    // GET ALL USER ADDRESSES
    public function index(Request $request)
    {
        return response()->json(
            Address::where('user_id', $request->user()->id)
                ->latest()
                ->get()
        );
    }

    // CREATE ADDRESS
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
        ]);

        $user = $request->user();

        // if first address → make default
        $isDefault = Address::where('user_id', $user->id)->count() === 0;

        $address = Address::create([
            'user_id' => $user->id,
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'address_line' => $request->address_line,
            'city' => $request->city,
            'postal_code' => $request->postal_code,
            'is_default' => $isDefault,
        ]);

        return response()->json($address);
    }

    // UPDATE ADDRESS
    public function update(Request $request, $id)
    {
        $address = Address::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address_line' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
        ]);

        $address->update($request->all());

        return response()->json($address);
    }

    // DELETE ADDRESS
    public function destroy(Request $request, $id)
    {
        $address = Address::where('user_id', $request->user()->id)
            ->where('id', $id)
            ->firstOrFail();

        $address->delete();

        return response()->json(['message' => 'Deleted']);
    }

    // SET DEFAULT ADDRESS
    public function setDefault(Request $request, $id)
    {
        $userId = $request->user()->id;

        Address::where('user_id', $userId)->update(['is_default' => false]);

        $address = Address::where('user_id', $userId)
            ->where('id', $id)
            ->firstOrFail();

        $address->is_default = true;
        $address->save();

        return response()->json(['message' => 'Default updated']);
    }
}