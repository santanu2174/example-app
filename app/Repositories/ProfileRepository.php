<?php

namespace App\Repositories;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Traits\fileUploadTrait;

class ProfileRepository
{

    use fileUploadTrait;  //use the filUploadTrait

    public function findProfile()
    {
        // Logic to find and return the profile
        $user_id = Auth::user()->id;
        return User::where('id', $user_id)->first();
    }
  public function createOrUpdateProfile($data, $photo)
  {
      $profile = $this->findProfile();

      //handle file upload

    if($profile){
        $data['photo'] = $this->uploadFile($photo, 'user', $profile->photo);
    }

      $profile->update($data);
      return $profile;
  }
}