<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class LoginService
{
    /**
     * Attempt to login a user with the given credentials.
     *
     * @param array $credentials
     * @param bool $remember
     * @return bool
     */
    public function loginUser(array $credentials, bool $remember = false): bool
    {
        $input = $credentials['name'];
        $password = $credentials['password'];

        // Determine if input is email or username (name)
        $loginType = filter_var($input, FILTER_VALIDATE_EMAIL) ? 'email' : 'name';

        $authData = [
            $loginType => $input,
            'password' => $password,
        ];

        return Auth::attempt($authData, $remember);
    }
}
