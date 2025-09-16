<?php

namespace App\Http\Controllers;

use App\Models\Addon;
use Illuminate\Http\Request;

class AddonController extends Controller
{
    public function index()
    {
        $addons = Addon::with(['details', 'orderDetails'])->get();
        return response()->json($addons);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'addondetail_id' => 'required|exists:addondetail,addondetail_id'
        ]);

        $addon = Addon::create($validated);
        return response()->json($addon->load('details'), 201);
    }

    public function show($id)
    {
        $addon = Addon::with(['details', 'orderDetails'])->findOrFail($id);
        return response()->json($addon);
    }

    public function update(Request $request, $id)
    {
        $addon = Addon::findOrFail($id);
        
        $validated = $request->validate([
            'addondetail_id' => 'sometimes|required|exists:addondetail,addondetail_id'
        ]);

        $addon->update($validated);
        return response()->json($addon->load('details'));
    }

    public function destroy($id)
    {
        $addon = Addon::findOrFail($id);
        $addon->delete();
        return response()->json(null, 204);
    }
}