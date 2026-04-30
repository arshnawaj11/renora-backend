<?php

namespace App\Http\Controllers\Api;

use App\Models\SizeGuide;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SizeGuideController extends Controller
{
    // GET ALL
    public function index()
    {
        return SizeGuide::orderBy('id')->get();
    }

    // STORE
    public function store(Request $request)
    {
        return SizeGuide::create($request->all());
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $guide = SizeGuide::findOrFail($id);
        $guide->update($request->all());

        return response()->json(['message' => 'Updated']);
    }

    // DELETE
    public function destroy($id)
    {
        SizeGuide::findOrFail($id)->delete();

        return response()->json(['message' => 'Deleted']);
    }
}