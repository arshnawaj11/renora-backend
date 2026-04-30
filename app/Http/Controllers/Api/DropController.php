<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Drop;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DropController extends Controller
{
    // PUBLIC: active drops for frontend
    public function index()
    {
        $drops = Drop::where('status', 1)
            ->orderBy('launch_date', 'asc')
            ->get();

        return response()->json($drops);
    }

    // ADMIN: all drops
    public function adminIndex()
    {
        $drops = Drop::orderBy('id', 'desc')->get();

        return response()->json($drops);
    }

    // ADMIN: add drop
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'launch_date' => 'nullable|date',
            'status' => 'required|boolean',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;

        while (Drop::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $drop = Drop::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'launch_date' => $request->launch_date,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Drop created successfully',
            'drop' => $drop,
        ], 201);
    }

    // ADMIN: single drop
    public function show($id)
    {
        $drop = Drop::findOrFail($id);

        return response()->json($drop);
    }

    // ADMIN: update drop
    public function update(Request $request, $id)
    {
        $drop = Drop::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'launch_date' => 'nullable|date',
            'status' => 'required|boolean',
        ]);

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $count = 1;

        while (
            Drop::where('slug', $slug)
                ->where('id', '!=', $drop->id)
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        $drop->update([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
            'launch_date' => $request->launch_date,
            'status' => $request->status,
        ]);

        return response()->json([
            'message' => 'Drop updated successfully',
            'drop' => $drop,
        ]);
    }

    // ADMIN: delete drop
    public function destroy($id)
    {
        $drop = Drop::findOrFail($id);
        $drop->delete();

        return response()->json([
            'message' => 'Drop deleted successfully',
        ]);
    }
}