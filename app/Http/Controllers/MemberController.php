<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Models\User;
use App\Models\Epin;


use Illuminate\Http\Request;


class MemberController extends Controller
{
     public function active()
    {
        $members = User::where('status', 'active')->get();
        return view('user_member.active_member', compact('members'));
    }

    public function inactive()
    {
        $members = User::where('status', 'inactive')->get();
        return view('user_member.inactive_member', compact('members'));
    }

 public function viewAll(Request $request)
    {
        $members = User::orderBy('id', 'DESC')->paginate(10);
        return view('user_member.view_all_members', compact('members'));
    }

    // ✅ AJAX Live Search Method
    public function liveSearch(Request $request)
    {
        $search = $request->input('search');

        $members = User::query()
            ->where('name', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->orWhere('phone', 'LIKE', "%$search%")
            ->orWhere('country', 'LIKE', "%$search%")
            ->orWhere('memberId', 'LIKE', "%$search%")
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($members);
    }
}
