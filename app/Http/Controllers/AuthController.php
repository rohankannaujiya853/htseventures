<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vender;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function index()
    {
        return view('auth.login');
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function storeRegistration(Request $request)
    {
        // Validate input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',

            // Optional additional fields (only if available in the form)
            'SponsorId' => 'nullable|string',
            'SponsorIdname' => 'nullable|string',
            'country' => 'nullable|string',
            'phone' => 'nullable|string',
            'upi' => 'nullable|string',
            'epin' => 'nullable|string',
        ]);

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'SponsorId' => $request->SponsorId,
            'SponsorIdname' => $request->SponsorIdname,
            'country' => $request->country,
            'phone' => $request->phone,
            'upi' => $request->upi,
            'epin' => $request->epin,
        ]);

    //     // Create related vender (if vendor system is required)
    //     $vender = Vender::create([
    //         'vender_name' => $request->name,
    //         'email' => $request->email,
    //         'userid' => $request->userid,
    //         'mobile' => $request->number,
    //         'status' => 'inactive',
    //         'password' => Hash::make($request->password),
    //     ]);

    //     // Redirect to login page
        return redirect()->route('login.index')->with('success', 'Registration successful! Please login.');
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
    return view('home.dashboard'); // dashboard.blade.php को return करेगा
}

}
