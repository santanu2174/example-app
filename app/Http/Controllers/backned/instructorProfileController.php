<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileRequest;
use Illuminate\Http\Request;
use App\Services\ProfileService;
use App\Http\Requests\passwordUpdateRequest;
use App\Services\PasswordUpdateService;
use Illuminate\Http\RedirectResponse;

class instructorProfileController extends Controller
{
    protected $profileService,$passwordUpdateService;

    public function __construct(ProfileService $profileService,PasswordUpdateService $passwordUpdateService)
    {
        $this->profileService = $profileService;
        $this->passwordUpdateService = $passwordUpdateService;
    }
    public function index(){
        return view('backned.instrector.profile.index');
    }

    public function store(ProfileRequest $request){

        
       // dd($request->validated());
       //pass data and follow service
       $this->profileService->saveProfile($request->validated(), $request->file('photo'));
       return redirect()->back()->with('success', 'Profile updated successfully.');

    }

    public function setting(){
        return view('backned.instrector.profile.setting');
    }

    public function passwordSetting(passwordUpdateRequest $request){
        $result = $this->passwordUpdateService->updatePassword($request->validated());
        
        if ($result instanceof RedirectResponse) {
             return $result;
        }

        return redirect()->back()->with('success', 'Password updated successfully.');
        
    }
}
