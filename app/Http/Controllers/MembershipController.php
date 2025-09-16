<?php

namespace App\Http\Controllers;

use App\Models\Membership;
use Illuminate\Http\Request;

class MembershipController extends Controller
{
    public function index()
    {
        $memberships = Membership::with('member')->get();
        return response()->json($memberships);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'membership_level' => 'required|string|max:255',
            'membership_point' => 'required|string|max:255',
            'expire_date' => 'required|date',
            'member_id' => 'required|exists:member,member_id|unique:membership,member_id'
        ]);

        $membership = Membership::create($validated);
        return response()->json($membership->load('member'), 201);
    }

    public function show($id)
    {
        $membership = Membership::with('member')->findOrFail($id);
        return response()->json($membership);
    }

    public function update(Request $request, $id)
    {
        $membership = Membership::findOrFail($id);
        
        $validated = $request->validate([
            'membership_level' => 'sometimes|required|string|max:255',
            'membership_point' => 'sometimes|required|string|max:255',
            'expire_date' => 'sometimes|required|date',
            'member_id' => 'sometimes|required|exists:member,member_id|unique:membership,member_id,' . $id . ',membership_id'
        ]);

        $membership->update($validated);
        return response()->json($membership->load('member'));
    }

    public function destroy($id)
    {
        $membership = Membership::findOrFail($id);
        $membership->delete();
        return response()->json(null, 204);
    }
}