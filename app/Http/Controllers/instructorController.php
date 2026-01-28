<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class instructorController extends Controller
{
    public function login(){
        return view('backned.instrector.login.index');
    }
    public function dashboard(){
        return view('backned.instrector.dashboard.index');
    }

    public function store(Request $request){
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('instructor')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('instructor.dashboard', absolute: false));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    public function destroy(Request $request):RedirectResponse{
        Auth::guard('instructor')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/instructor/login');
    }
}
