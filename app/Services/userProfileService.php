<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class userProfileService
{
    public function updateUserProfile(Request $request, $userId)
    {
        $user = User::find($userId);

        $user->name = $request->name;
        $user->First_name = $request->First_name;
        $user->Last_name = $request->Last_name;
        $user->phone = $request->phone;
        $user->bio = $request->bio;

        if ($request->file('photo')) {
            $file = $request->file('photo');
            @unlink(public_path('upload/user_images/'.$user->photo));
            $filename = date('YmdHi').$file->getClientOriginalName();
            $file->move(public_path('upload/user_images'), $filename);
            $user->photo = $filename;
        }

        $user->save();
        return $user;
    }

    public function updateUserPassword(Request $request, $user)
    {
        if (!Hash::check($request->old_password, $user->password)) {
           return false;
        }

        User::whereId($user->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        return true;
    }
}
