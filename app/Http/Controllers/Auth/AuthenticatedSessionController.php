<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use App\Http\Requests\Auth\LoginRequest;

class AuthenticatedSessionController extends Controller
{
    public function store(loginRequest $request):RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();
        $user = $request->user();
        if ($user->isAdmin()) {
            return Redirect::intended('/admin/dashboard');
        } elseif ($user->isInstructor()) {
            return Redirect::intended('/instructor/dashboard');
        } else {
            return Redirect::intended('/dashboard');
        }
    }
}
