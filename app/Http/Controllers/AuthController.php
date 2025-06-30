<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vender;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
 use Illuminate\Support\Str;
 use App\Http\Controllers\EpinController;
 use App\Models\Epin;




class AuthController extends Controller
{

    // Check if current user is admin
public function isAdmin()
{
    return Auth::check() && Auth::user()->role === 'admin';
}

// Check if current user is member
public function isMember()
{
    return Auth::check() && Auth::user()->role === 'member';
}



    public function index()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // public function storeRegistration(Request $request)
    // {
    //     // Validate input
    //     $request->validate([
    //         'name' => 'required|string|max:255',
    //         'email' => 'required|email|unique:users,email',
    //         'password' => 'required|string|min:6',

    //         // Optional additional fields (only if available in the form)
    //         'SponsorId' => 'nullable|string',
    //         'SponsorIdname' => 'nullable|string',
    //         'country' => 'nullable|string',
    //         'phone' => 'nullable|string',
    //         'upi' => 'nullable|string',
    //         'epin' => 'nullable|string',
    //     ]);



    //     // Create user
    //     $user = User::create([
    //         'name' => $request->name,
    //         'email' => $request->email,
    //         'password' => Hash::make($request->password),
    //         'SponsorId' => $request->SponsorId,
    //         'SponsorIdname' => $request->SponsorIdname,
    //         'country' => $request->country,
    //         'phone' => $request->phone,
    //         'upi' => $request->upi,
    //         'epin' => $request->epin,
    //     ]);

    // //     // Create related vender (if vendor system is required)
    // //     $vender = Vender::create([
    // //         'vender_name' => $request->name,
    // //         'email' => $request->email,
    // //         'userid' => $request->userid,
    // //         'mobile' => $request->number,
    // //         'status' => 'inactive',
    // //         'password' => Hash::make($request->password),
    // //     ]);

    // //     // Redirect to login page
    //     return redirect()->route('login.index')->with('success', 'Registration successful! Please login.');
    // }






// public function storeRegistration(Request $request)
// {
//     // Validate input
//     $request->validate([
//         'name' => 'required|string|max:255',
//         'email' => 'required|email|unique:users,email',
//         'password' => 'required|string|min:6',

//         // Optional additional fields
//         'sponsorId' => 'nullable|string',
//         'SponsorIdname' => 'nullable|string',
//         'country' => 'nullable|string',
//         'phone' => 'nullable|string',
//         'upi' => 'nullable|string',
//         'epin' => 'nullable|string',
//     ]);

//     // ✅ Check if this email already has 10 users
//     if (User::where('email', $request->email)->count() >= 10) {
//     return redirect()->back()->with('error', 'Maximum 10 accounts per email allowed.')->withInput();
//     }



//     // ✅ Check if E-PIN exists
//     $epinData = Epin::where('epin_number', $request->epin)->first();

//     if (!$epinData) {
//         // ❌ E-PIN does not exist
//         return redirect()->back()->with('error', 'E-PIN does not exist.')->withInput();
//     }

//     if ($epinData->status === 'used') {
//         // ❌ E-PIN already used
//         return redirect()->back()->with('error', 'This E-PIN is already used.')->withInput();
//     }

//     // ✅ Generate Unique Member ID
//     // $memberId = $this->generateUniqueMemberId();


//     // ✅ Generate Unique Member ID (FSF + 7 digit)
//     $memberId = $this->generateUniqueMemberId();

//     // Create user
//     $user = User::create([
//         'name' => $request->name,
//         'email' => $request->email,
//         'password' => Hash::make($request->password),
//         'SponsorId' => $request->sponsorId,
//         'SponsorIdname' => $request->SponsorIdname,
//         'country' => $request->country,
//         'phone' => $request->phone,
//         'upi' => $request->upi,
//         'epin' => $request->epin,
//         'memberId' => $memberId, // ✅ Save generated Member ID
//     ]);

//      // ✅ Update E-PIN status to "used" and save details
//     $epinData->status = 'used';
//     $epinData->used_member_details = $user->name . ' (' . $memberId . ')';
//     $epinData->login_member_details = 'Self'; // ya current logged-in user ka naam
//     $epinData->date_of_use = now();
//     $epinData->save();

//     return redirect()->route('login.index')->with('success', 'Registration successful! Please login.');
// }

public function storeRegistration(Request $request)
{
    // ✅ Validate input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email',
        'password' => 'required|string|min:6',

        // Optional
        'sponsorId' => 'nullable|string',
        'SponsorIdname' => 'nullable|string',
        'country' => 'nullable|string',
        'phone' => 'nullable|string',
        'upi' => 'nullable|string',
        'epin' => 'nullable|string',
    ]);

    // ✅ Check if this email has already created 10 users
    $emailRegistrationCount = User::where('email', $request->email)->count();

    if ($emailRegistrationCount >= 10) {
        return redirect()->back()->with('error', 'Maximum 10 accounts allowed for this email.')->withInput();
    }

    // ✅ Check if E-PIN exists
    $epinData = Epin::where('epin_number', $request->epin)->first();

    if (!$epinData) {
        return redirect()->back()->with('error', 'E-PIN does not exist.')->withInput();
    }

    if ($epinData->status === 'used') {
        return redirect()->back()->with('error', 'This E-PIN is already used.')->withInput();
    }

    // ✅ Generate Unique Member ID
    $memberId = $this->generateUniqueMemberId();

    // ✅ Create User
    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'SponsorId' => $request->sponsorId,
        'SponsorIdname' => $request->SponsorIdname,
        'country' => $request->country,
        'phone' => $request->phone,
        'upi' => $request->upi,
        'epin' => $request->epin,
        'memberId' => $memberId,
        'email_parent' => $request->email, // ✅ Store the registering email for tracking
        'status' => 'inactive',
    ]);

    // ✅ Update E-PIN details
    $epinData->status = 'used';
    $epinData->used_member_details = $user->name . ' (' . $memberId . ')';
    $epinData->login_member_details = 'Self';
    $epinData->date_of_use = now();
    $epinData->save();

    return redirect()->route('login.index')->with('success', 'Registration successful! Please login.');
}

// ✅ Helper Function to Generate Unique Member ID
// private function generateUniqueMemberId()
// {
//     do {
//         $randomNumber = mt_rand(100000, 999999); // 8 digit number
//         $memberId = 'FS' . $randomNumber;
//     } while (User::where('memberId', $memberId)->exists());

//     return $memberId;
// }


private function generateUniqueMemberId()
{
    $maxAttempts = 1000; // avoid infinite loop
    $attempt = 0;

    do {
        $attempt++;

        // Randomly decide 2 or 3 letters (A-Z)
        $lettersCount = rand(2, 3);
        $letters = '';
        for ($i = 0; $i < $lettersCount; $i++) {
            $letters .= chr(rand(65, 90)); // A-Z
        }

        // Fill the rest with digits to make total 8-character ID
        $digitsCount = 8 - $lettersCount;
        $digits = '';
        for ($i = 0; $i < $digitsCount; $i++) {
            $digits .= rand(0, 9);
        }

        // Final member ID
        $memberId = $letters . $digits;

        // Safety check: break after too many attempts
        if ($attempt >= $maxAttempts) {
            throw new \Exception("Unable to generate unique Member ID after $maxAttempts attempts.");
        }

    } while (User::where('memberId', $memberId)->exists());

    return $memberId;
}





    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            return redirect()->intended('dashboard')->with('success', 'Login successful!');
        }

        // If login fails
        return redirect()->back()->withErrors(['error' => 'Invalid credentials'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login.index')->with('success', 'You have been logged out!');
    }

public function dashboard()
{
    $user = Auth::user(); // logged in user ka data
    return view('home.dashboard', compact('user')); // user ko blade me bhej rahe
}




 public function getReferalName(Request $request)
{
    $sponsorId = $request->sponsorId;

    $user = User::where('memberId', $sponsorId)->first();

    if ($user) {
        return response()->json(['status' => 'success', 'name' => $user->name]); // Or SponsorIdname
    } else {
        return response()->json(['status' => 'error']);
    }
}


//  public function check(Request $request)
//     {
//         $epin = $request->input('epin');
//         $epinData = Epin::where('epin_number', $epin)->first();

//         if (!$epinData) {
//             return response()->json([
//                 'status' => 'not_found',
//                 'message' => 'E-Pin does not exist.'
//             ]);
//         }

//         if ($epinData->status === 'un-used') {
//             return response()->json([
//                 'status' => 'unused',
//                 'message' => 'E-Pin is valid and un-used.'
//             ]);
//         } else {
//             return response()->json([
//                 'status' => 'used',
//                 'message' => 'This E-Pin is already used.'
//             ]);
//         }
//     }


public function check(Request $request)
{


    $epin = $request->input('epin');
    $epinData =Epin::where('epin_number', $epin)->first();

    if (!$epinData) {
        return response()->json([
            'status' => 'not_found',
            'message' => 'E-Pin does not exist.'
        ]);
    }

    if ($epinData->status === 'un-used') {
        return response()->json([
            'status' => 'un-used',
            'message' => 'E-Pin is valid and unused.'
        ]);
    } else {
        return response()->json([
            'status' => 'used',
            'message' => 'This E-Pin is already used.'
        ]);
    }
}

    public function changePassword()
    {
        return view('auth.changepassword');
    }

}
