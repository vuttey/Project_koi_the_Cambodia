<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::with(['branch', 'staff'])->get();
        return response()->json($positions);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'position_name' => 'required|string|max:255',
            'branch_id' => 'required|exists:branch,branch_id'
        ]);

        $position = Position::create($validated);
        return response()->json($position->load('branch'), 201);
    }

    public function show($id)
    {
        $position = Position::with(['branch', 'staff'])->findOrFail($id);
        return response()->json($position);
    }

    public function update(Request $request, $id)
    {
        $position = Position::findOrFail($id);
        
        $validated = $request->validate([
            'position_name' => 'sometimes|required|string|max:255',
            'branch_id' => 'sometimes|required|exists:branch,branch_id'
        ]);

        $position->update($validated);
        return response()->json($position->load('branch'));
    }

    public function destroy($id)
    {
        $position = Position::findOrFail($id);
        $position->delete();
        return response()->json(null, 204);
    }
}