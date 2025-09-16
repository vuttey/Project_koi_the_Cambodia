<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Login;

class UserInfoController extends Controller
{
    public function index()
    {
        $loginId = session('login_id');

        if (!$loginId) {
            return redirect()->route('home'); // not logged in
        }

        $login = Login::with(['staff', 'member.membership'])->find($loginId);

        $userInfo = [];

        if ($login->staff) {
            $userInfo = [
                'first_name' => $login->staff->first_name,
                'last_name' => $login->staff->last_name,
                'username' => $login->username,
            ];
        } elseif ($login->member) {
            $userInfo = [
                'last_name' => $login->member->last_name,
                'first_name' => $login->member->first_name,
                'membership_level' => $login->member->membership->membership_level ?? null,
                'membership_point' => $login->member->membership->membership_point ?? null,
                'expire_date' => $login->member->membership->expire_date ?? null,
                'username' => $login->username,
            ];
        }

        return view('userinfo', compact('userInfo'));
    }
}