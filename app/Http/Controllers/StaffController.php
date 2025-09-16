<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index()
    {
        $staff = Staff::with(['position.branch', 'logins', 'orders'])->get();
        return response()->json($staff);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'gender' => 'required|string|in:Male,Female,Other',
            'tel' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'status' => 'required|string|max:50',
            'hire_date' => 'required|date',
            'position_id' => 'required|exists:position,position_id'
        ]);

        $staff = Staff::create($validated);
        return response()->json($staff->load('position.branch'), 201);
    }

    public function show($id)
    {
        $staff = Staff::with(['position.branch', 'logins', 'orders'])->findOrFail($id);
        return response()->json($staff);
    }

    public function update(Request $request, $id)
    {
        $staff = Staff::findOrFail($id);
        
        $validated = $request->validate([
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'gender' => 'sometimes|required|string|in:Male,Female,Other',
            'tel' => 'sometimes|required|string|max:20',
            'address' => 'sometimes|required|string|max:255',
            'status' => 'sometimes|required|string|max:50',
            'hire_date' => 'sometimes|required|date',
            'position_id' => 'sometimes|required|exists:position,position_id'
        ]);

        $staff->update($validated);
        return response()->json($staff->load('position.branch'));
    }

    public function destroy($id)
    {
        $staff = Staff::findOrFail($id);
        $staff->delete();
        return response()->json(null, 204);
    }
}