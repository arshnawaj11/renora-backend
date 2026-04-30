<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GenesisItem;
use Illuminate\Http\Request;

class GenesisController extends Controller
{
    // =========================
    // PUBLIC - Homepage
    // =========================
    public function index()
    {
        return GenesisItem::where('is_active', true)
            ->orderBy('sort_order')
            ->get();
    }

    // =========================
    // ADMIN - LIST ALL
    // =========================
    public function adminIndex()
    {
        return GenesisItem::orderBy('sort_order')->get();
    }

    // =========================
    // ADMIN - CREATE
    // =========================
    public function store(Request $request)
    {
        $data = $request->all();

        if ($request->hasFile('preview_image')) {
            $path = $request->file('preview_image')->store('genesis', 'public');
            $data['preview_image'] = $path;
        }

        if ($request->hasFile('main_image')) {
            $path = $request->file('main_image')->store('genesis', 'public');
            $data['main_image'] = $path;
        }

        // multiple images
        if ($request->hasFile('sub_images')) {
            $images = [];
            foreach ($request->file('sub_images') as $file) {
                $images[] = $file->store('genesis', 'public');
            }
            $data['sub_images'] = $images;
        }

        $item = GenesisItem::create($data);

        return response()->json($item);
    }

    // =========================
    // ADMIN - SHOW
    // =========================
    public function show($id)
    {
        return GenesisItem::findOrFail($id);
    }

    // =========================
    // ADMIN - UPDATE
    // =========================
    public function update(Request $request, $id)
    {
        $item = GenesisItem::findOrFail($id);

        $data = $request->all();

        if ($request->hasFile('preview_image')) {
            $path = $request->file('preview_image')->store('genesis', 'public');
            $data['preview_image'] = $path;
        }

        if ($request->hasFile('main_image')) {
            $path = $request->file('main_image')->store('genesis', 'public');
            $data['main_image'] = $path;
        }

        if ($request->hasFile('sub_images')) {
            $images = [];
            foreach ($request->file('sub_images') as $file) {
                $images[] = $file->store('genesis', 'public');
            }
            $data['sub_images'] = $images;
        }

        $item->update($data);

        return response()->json($item);
    }

    // =========================
    // ADMIN - DELETE
    // =========================
    public function destroy($id)
    {
        GenesisItem::findOrFail($id)->delete();

        return response()->json(['message' => 'Deleted successfully']);
    }
}