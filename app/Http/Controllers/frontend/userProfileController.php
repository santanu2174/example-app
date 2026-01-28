<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Services\userProfileService;
use App\Http\Requests\userProfileUpdateRequest;

class userProfileController extends Controller
{
    public function editProfile()
    {
        $user = auth()->user();
        $categories = Category::with('courses.instructor')->latest()->get();
        return view('frontened.pages.users.section.update-profile', compact('user', 'categories'));
    }

    public function userProfileUpdate(userProfileUpdateRequest $request, userProfileService $service)
    {
        $service->updateUserProfile($request, auth()->id());

        \Illuminate\Support\Facades\Notification::send(auth()->user(), new \App\Notifications\ProfileUpdate('Your profile updated successfully'));

        $notification = array(
            'message' => 'User Profile Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function userPasswordUpdate(Request $request, userProfileService $service)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        $status = $service->updateUserPassword($request, auth()->user());

        if (!$status) {
            $notification = array(
                'message' => 'Old Password Does not Match!',
                'alert-type' => 'error'
            );
            return back()->with($notification);
        }

        \Illuminate\Support\Facades\Notification::send(auth()->user(), new \App\Notifications\ProfileUpdate('Your password Changed Successfully'));

        $notification = array(
            'message' => 'Password Changed Successfully',
            'alert-type' => 'success'
        );

        return back()->with($notification);
    }
}
