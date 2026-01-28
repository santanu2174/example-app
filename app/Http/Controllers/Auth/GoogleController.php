<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;

class GoogleController extends Controller
{
    /**
     * Redirect to Google for authentication
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle Google callback
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            
            // Check if user already exists with this Google ID
            $user = User::where('google_id', $googleUser->id)->first();
            
            if ($user) {
                // User exists, just login
                Auth::login($user);
                return redirect()->route('frontened.dashboard')->with('success', 'Successfully logged in with Google!');
            }
            
            // Check if user exists with this email
            $user = User::where('email', $googleUser->email)->first();
            
            if ($user) {
                // Update existing user with Google ID
                $user->update([
                    'google_id' => $googleUser->id,
                ]);
                Auth::login($user);
                return redirect()->route('frontened.dashboard')->with('success', 'Successfully logged in with Google!');
            }
            
            // Create new user
            $nameParts = explode(' ', $googleUser->name);
            $firstName = $nameParts[0] ?? '';
            $lastName = isset($nameParts[1]) ? implode(' ', array_slice($nameParts, 1)) : '';
            
            $user = User::create([
                'First_name' => $firstName,
                'Last_name' => $lastName,
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'photo' => $googleUser->avatar,
                'email_verified_at' => now(),
                'password' => null, // No password for Google users
                'role' => 'user',
                'status' => '1',
            ]);
            
            Auth::login($user);
            
            return redirect()->route('frontened.dashboard')->with('success', 'Successfully registered and logged in with Google!');
            
        } catch (Exception $e) {
            return redirect()->route('frontened.login')->with('error', 'Unable to login with Google. Please try again.');
        }
    }
}
