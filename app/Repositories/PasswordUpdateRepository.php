<?php

namespace App\Repositories;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Traits\fileUploadTrait;

class PasswordUpdateRepository
{

    use fileUploadTrait;  //use the filUploadTrait

    public function findProfile()
    {
        // Logic to find and return the profile
        $user_id = Auth::user()->id;
        return User::where('id', $user_id)->first();
    }
  public function updatePassword($data)
  {
    $user_id = Auth::user()->id;
      $user = User::where('id', $user_id)->first();

      //check if the current password is correct
      if (!Hash::check($data['current_password'], $user->password)) {
        return back()->with('error', 'Current password is incorrect');
      }
       //update the password
       $user->update([
        'password' => Hash::make($data['new_password'])
       ]);
       $user->save();
     return $user;
  }
}