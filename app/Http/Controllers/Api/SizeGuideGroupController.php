<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SizeGuideGroup;
use App\Models\SizeGuideRow;
use Illuminate\Http\Request;

class SizeGuideGroupController extends Controller
{
    public function index()
    {
        return SizeGuideGroup::with('rows')->latest()->get();
    }

    public function store(Request $request)
    {
        $group = SizeGuideGroup::create([
            'name' => $request->name,
            'fit_tips' => $request->fit_tips,
            'highlight_text' => $request->highlight_text,
            'status' => $request->status ?? 1,
        ]);

        return response()->json([
            'message' => 'Size guide group created',
            'data' => $group->load('rows'),
        ]);
    }

    public function update(Request $request, $id)
    {
        $group = SizeGuideGroup::findOrFail($id);

        $group->update([
            'name' => $request->name,
            'fit_tips' => $request->fit_tips,
            'highlight_text' => $request->highlight_text,
            'status' => $request->status ?? 1,
        ]);

        return response()->json([
            'message' => 'Size guide group updated',
            'data' => $group->load('rows'),
        ]);
    }

    public function destroy($id)
    {
        SizeGuideGroup::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Size guide group deleted',
        ]);
    }

    public function storeRow(Request $request, $groupId)
    {
        $row = SizeGuideRow::create([
            'size_guide_group_id' => $groupId,
            'size' => $request->size,
            'chest' => $request->chest,
            'length' => $request->length,
        ]);

        return response()->json([
            'message' => 'Size row added',
            'data' => $row,
        ]);
    }

    public function updateRow(Request $request, $rowId)
    {
        $row = SizeGuideRow::findOrFail($rowId);

        $row->update([
            'size' => $request->size,
            'chest' => $request->chest,
            'length' => $request->length,
        ]);

        return response()->json([
            'message' => 'Size row updated',
            'data' => $row,
        ]);
    }

    public function destroyRow($rowId)
    {
        SizeGuideRow::findOrFail($rowId)->delete();

        return response()->json([
            'message' => 'Size row deleted',
        ]);
    }
}