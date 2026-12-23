<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return redirect()->intended('/admin/dashboard');
            }
            if ($user->isExamController()) {
                return redirect()->intended('/exam-controller/dashboard');
            }
            if ($user->isSupport()) {
                return redirect()->intended('/support-desk/dashboard');
            }
            if ($user->isFranchiseOwner()) {
                return redirect()->intended('/franchise-owner/dashboard');
            }
            if ($user->isStaff()) {
                return redirect()->intended('/faculty/dashboard');
            }
            if ($user->isCentre()) {
                return redirect()->intended('/centre/dashboard');
            }
            if ($user->isStudent()) {
                return redirect()->intended('/student/dashboard');
            }
        }
        return view('pages.centre-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|string',
            'password' => 'required|string',
        ]);

        $field = filter_var($credentials['email'], FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        if (Auth::attempt([$field => $credentials['email'], 'password' => $credentials['password'], 'is_active' => true], $request->filled('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->isSuperAdmin() || $user->isAdmin()) {
                return redirect()->intended('/admin/dashboard')->with('success', "Welcome back, {$user->name}!");
            }
            if ($user->isExamController()) {
                return redirect()->intended('/exam-controller/dashboard')->with('success', "Welcome to Examination Controller Panel!");
            }
            if ($user->isSupport()) {
                return redirect()->intended('/support-desk/dashboard')->with('success', "Welcome to Support & Verification Panel!");
            }
            if ($user->isFranchiseOwner()) {
                return redirect()->intended('/franchise-owner/dashboard')->with('success', "Welcome to Franchise Owner Panel!");
            }
            if ($user->isStaff()) {
                return redirect()->intended('/faculty/dashboard')->with('success', "Welcome to Faculty Panel!");
            }
            if ($user->isCentre()) {
                return redirect()->intended('/centre/dashboard')->with('success', "Welcome to your Academy Dashboard!");
            }
            if ($user->isStudent()) {
                return redirect()->intended('/student/dashboard')->with('success', "Welcome to your Student Portal!");
            }

            return redirect()->route('home')->with('success', "Logged in successfully.");
        }

        return back()->withInput($request->only('email', 'remember'))
            ->with('error', 'Invalid login credentials or your account is inactive. Please contact Head Office.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out securely.');
    }
}
