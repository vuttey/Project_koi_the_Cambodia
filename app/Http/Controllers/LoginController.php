<?php

namespace App\Http\Controllers;

use App\Models\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    public function index()
    {
        $logins = Login::with(['staff', 'member'])->get();
        return response()->json($logins);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:logins',
            'password' => 'required|string|min:6',
            'staff_id' => 'nullable|exists:staff,staff_id',
            'member_id' => 'nullable|exists:members,member_id'
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $login = Login::create($validated);
        return response()->json($login->load(['staff','member']), 201);
    }

    public function show($id)
    {
        $login = Login::with(['staff','member'])->findOrFail($id);
        return response()->json($login);
    }

    public function update(Request $request, $id)
    {
        $login = Login::findOrFail($id);

        $validated = $request->validate([
            'username' => 'sometimes|required|string|max:255|unique:logins,username,' . $id . ',login_id',
            'password' => 'sometimes|required|string|min:6',
            'staff_id' => 'nullable|exists:staff,staff_id',
            'member_id' => 'nullable|exists:members,member_id'
        ]);

        if (isset($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        }

        $login->update($validated);
        return response()->json($login->load(['staff','member']));
    }

    public function destroy($id)
    {
        $login = Login::findOrFail($id);
        $login->delete();
        return response()->json(null, 204);
    }

    public function authenticate(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string'
        ]);

        // Fetch login with staff or member (and membership if applicable)
        $login = Login::with(['staff', 'member.membership'])
                    ->where('username', $validated['username'])
                    ->first();

        if (!$login) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Verify password
        if (!Hash::check($validated['password'], $login->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Determine type and set session
        $sessionData = ['login_id' => $login->login_id, 'login_username' => $login->username];

        if ($login->staff) {
            $sessionData['staff_name'] = $login->staff->first_name . ' ' . $login->staff->last_name;
        } elseif ($login->member) {
            $sessionData['member_first_name'] = $login->member->first_name;
            $sessionData['member_last_name'] = $login->member->last_name;
        } else {
            // If neither staff nor member exists, this is an invalid login record
            return response()->json(['message' => 'No associated staff or member'], 401);
        }

        session($sessionData);

        return response()->json([
            'message' => 'Login successful',
            'login' => $login
        ]);
    }

    public function recentUsers()
    {
        $recentUsers = Login::with(['staff', 'member'])
            ->orderBy('login_id', 'desc')
            ->limit(5)
            ->get();

        $users = $recentUsers->map(function($login) {
            if ($login->staff) {
                return ['name' => $login->staff->name, 'username' => $login->username];
            } elseif ($login->member) {
                return [
                    'name' => $login->member->first_name . ' ' . $login->member->last_name,
                    'username' => $login->username
                ];
            }
        });

        return response()->json($users);
    }

}
