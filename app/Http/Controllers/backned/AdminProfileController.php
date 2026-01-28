<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;
use App\Services\ProfileService;
use App\Http\Requests\passwordUpdateRequest;
use App\Services\PasswordUpdateService;
use Illuminate\Http\RedirectResponse;

class AdminProfileController extends Controller
{
    protected $profileService, $passwordUpdateService;

    public function __construct(ProfileService $profileService, PasswordUpdateService $passwordUpdateService)
    {
        $this->profileService = $profileService;
        $this->passwordUpdateService = $passwordUpdateService;
    }

    public function index(){
        return view('backned.admin.profile.index');
    }

    public function store(ProfileRequest $request){
       $this->profileService->saveProfile($request->validated(), $request->file('photo'));
       return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function setting(){
        return view('backned.admin.profile.setting');
    }

    public function passwordSetting(passwordUpdateRequest $request){
        $result = $this->passwordUpdateService->updatePassword($request->validated());
        
        if ($result instanceof RedirectResponse) {
             return $result;
        }

        return redirect()->back()->with('success', 'Password updated successfully.');
    }
}
