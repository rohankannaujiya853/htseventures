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
    public function update(Request $request, $id)
{
    // Validation
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'phone' => 'required|string|max:15',
        'status' => 'required|in:active,inactive',

        // KYC fields can be optional
        'nominee_name' => 'nullable|string',
        'relation' => 'nullable|string',
        'account_holder_name' => 'nullable|string',
        'account_number' => 'nullable|string',
        'ifsc_code' => 'nullable|string',
        'bank_name' => 'nullable|string',
        'branch_name' => 'nullable|string',
        'aadhaar_number' => 'nullable|string',
        'pan_number' => 'nullable|string',
    ]);

    // Member update
    $member = User::findOrFail($id);
    $member->name = $request->name;
    $member->email = $request->email;
    $member->phone = $request->phone;
    $member->status = $request->status;
    $member->save();

    // KYC update or create
    $member->kyc()->updateOrCreate(
        ['user_id' => $member->id],
        [
            'nominee_name' => $request->nominee_name,
            'relation' => $request->relation,
            'account_holder_name' => $request->account_holder_name,
            'account_number' => $request->account_number,
            'ifsc_code' => $request->ifsc_code,
            'bank_name' => $request->bank_name,
            'branch_name' => $request->branch_name,
            'aadhaar_number' => $request->aadhaar_number,
            'pan_number' => $request->pan_number,
        ]
    );

return redirect()->route('members.view.all')->with('success', 'Member updated successfully.');
// ya
return redirect()->back()->with('error', 'Something went wrong.');
}

public function edit($id)
{
    // Find the member
    $member = User::with('kyc')->findOrFail($id);

    // Return edit view
    return view('user_member.member_edit', compact('member'));
}


}
