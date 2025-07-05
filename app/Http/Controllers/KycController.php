<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kyc;
use App\Models\User;

class KycController extends Controller
{
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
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

        Kyc::create($validated);

        return redirect()->route('kyc.create')->with('success', 'KYC Submitted Successfully!');
    }

    // public function index()
    // {
    //     $kycs = Kyc::with('user')->get();
    //     return view('kyc.kyc_list', compact('kycs'));
    // }

   public function index()
{
    $user = auth()->user();
    $kyc = Kyc::where('user_id', $user->id)->first();
    return view('kyc.index', compact('user', 'kyc'));
}

public function edit()
{
    $user = auth()->user();
    $kyc = Kyc::where('user_id', $user->id)->first();
    return view('kyc.edit', compact('user', 'kyc'));
}

public function update(Request $request)
{
    $request->validate([
        'user_id' => 'required|exists:users,id'
    ]);

    Kyc::updateOrCreate(
        ['user_id' => $request->user_id],
        $request->only([
            'nominee_name', 'relation', 'account_holder_name', 'account_number',
            'ifsc_code', 'bank_name', 'branch_name', 'aadhaar_number','pan_number'
        ])
    );

    User::where('id', $request->user_id)->update([
        'country' => $request->country,
        'upi' => $request->upi,
    ]);

    return redirect()->route('kyc.index')->with('success', 'KYC updated successfully!');
}
}

