<?php

namespace App\Http\Controllers\Api;

use App\Models\DropSubscriber;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class DropSubscriberController extends Controller
{
    // ==============================
    // STORE (Customer join drop)
    // ==============================
    public function store(Request $request)
    {
        $request->validate([
            'drop_id' => 'nullable|exists:drops,id',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string|max:20',
        ]);

        // Prevent duplicate email for same drop
        $exists = DropSubscriber::where('drop_id', $request->drop_id)
            ->where('email', $request->email)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'You already joined this drop.'
            ], 400);
        }

        $subscriber = DropSubscriber::create([
            'drop_id' => $request->drop_id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        return response()->json([
            'message' => 'Successfully joined the drop!',
            'data' => $subscriber
        ]);
    }

    // ==============================
    // ADMIN: LIST SUBSCRIBERS
    // ==============================
    public function adminIndex()
    {
        $subscribers = DropSubscriber::with('drop')
            ->latest()
            ->get();

        return response()->json($subscribers);
    }

    // ==============================
    // ADMIN: DELETE
    // ==============================
    public function destroy($id)
    {
        $subscriber = DropSubscriber::findOrFail($id);
        $subscriber->delete();

        return response()->json([
            'message' => 'Subscriber deleted successfully'
        ]);
    }
}
