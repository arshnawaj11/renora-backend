<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BestsellerItem;
use Illuminate\Http\Request;

class BestsellerItemController extends Controller
{
    // PUBLIC: get active best seller items for homepage
    public function index()
    {
        $items = BestsellerItem::with('product')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return response()->json($items);
    }

    // ADMIN: get all items
    public function adminIndex()
    {
        $items = BestsellerItem::with('product')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return response()->json($items);
    }

    // ADMIN: create item
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'title' => 'nullable|string|max:255',
            'card_image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
            'hover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $cardImagePath = $request->file('card_image')->store('bestsellers', 'public');

        $hoverImagePath = null;
        if ($request->hasFile('hover_image')) {
            $hoverImagePath = $request->file('hover_image')->store('bestsellers', 'public');
        }

        $item = BestsellerItem::create([
            'product_id' => $request->product_id ?: null,
            'title' => $request->title,
            'card_image' => $cardImagePath,
            'hover_image' => $hoverImagePath,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->is_active,
        ]);

        return response()->json([
            'message' => 'Best seller item created successfully',
            'item' => $item->load('product'),
        ], 201);
    }

    // ADMIN: show single item
    public function show($id)
    {
        $item = BestsellerItem::with('product')->findOrFail($id);

        return response()->json($item);
    }

    // ADMIN: update item
    public function update(Request $request, $id)
    {
        $item = BestsellerItem::findOrFail($id);

        $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'title' => 'nullable|string|max:255',
            'card_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'hover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        $data = [
            'product_id' => $request->product_id ?: null,
            'title' => $request->title,
            'sort_order' => $request->sort_order ?? 0,
            'is_active' => $request->is_active,
        ];

        if ($request->hasFile('card_image')) {
            $data['card_image'] = $request->file('card_image')->store('bestsellers', 'public');
        }

        if ($request->hasFile('hover_image')) {
            $data['hover_image'] = $request->file('hover_image')->store('bestsellers', 'public');
        }

        $item->update($data);

        return response()->json([
            'message' => 'Best seller item updated successfully',
            'item' => $item->fresh()->load('product'),
        ]);
    }

    // ADMIN: delete item
    public function destroy($id)
    {
        $item = BestsellerItem::findOrFail($id);
        $item->delete();

        return response()->json([
            'message' => 'Best seller item deleted successfully',
        ]);
    }
}