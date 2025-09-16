<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with(['membership', 'orders'])->get();
        return response()->json($members);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'tel' => 'required|string|max:20',
            'dob' => 'required|date',
            'email' => 'required|email|unique:member'
        ]);

        $member = Member::create($validated);
        return response()->json($member, 201);
    }

    public function show($id)
    {
        $member = Member::with(['membership', 'orders'])->findOrFail($id);
        return response()->json($member);
    }

    public function update(Request $request, $id)
    {
        $member = Member::findOrFail($id);
        
        $validated = $request->validate([
            'last_name' => 'sometimes|required|string|max:255',
            'first_name' => 'sometimes|required|string|max:255',
            'tel' => 'sometimes|required|string|max:20',
            'dob' => 'sometimes|required|date',
            'email' => 'sometimes|required|email|unique:member,email,' . $id . ',member_id'
        ]);

        $member->update($validated);
        return response()->json($member);
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();
        return response()->json(null, 204);
    }
}