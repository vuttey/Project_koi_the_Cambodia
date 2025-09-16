<?php

namespace App\Http\Controllers;

use App\Models\AddonDetail;
use Illuminate\Http\Request;

class AddonDetailController extends Controller
{
    public function index()
    {
        $addonDetails = AddonDetail::with('addons')->get();
        return response()->json($addonDetails);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:addondetail',
            'price' => 'required|numeric|min:0'
        ]);

        $addonDetail = AddonDetail::create($validated);
        return response()->json($addonDetail, 201);
    }

    public function show($id)
    {
        $addonDetail = AddonDetail::with('addons')->findOrFail($id);
        return response()->json($addonDetail);
    }

    public function update(Request $request, $id)
    {
        $addonDetail = AddonDetail::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255|unique:addondetail,name,' . $id . ',addondetail_id',
            'price' => 'sometimes|required|numeric|min:0'
        ]);

        $addonDetail->update($validated);
        return response()->json($addonDetail);
    }

    public function destroy($id)
    {
        $addonDetail = AddonDetail::findOrFail($id);
        $addonDetail->delete();
        return response()->json(null, 204);
    }
}