<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class WishlistController extends Controller
{
    public function AddToWishList(Request $request, $course_id)
    {
        if (Auth::check()) {
            $exists = Wishlist::where('user_id', Auth::id())->where('course_id', $course_id)->first();

            if (!$exists) {
                Wishlist::insert([
                    'user_id' => Auth::id(),
                    'course_id' => $course_id,
                    'created_at' => Carbon::now(),
                ]);
                return response()->json(['success' => 'Course Added to Wishlist']);
            } else {
                Wishlist::where('user_id', Auth::id())->where('course_id', $course_id)->delete();
                return response()->json(['info' => 'Course Removed from Wishlist']);
            }
        } else {
            return response()->json(['error' => 'Please login to your account first']);
        }
    }

    public function GetWishlistCourse()
    {
        $wishlist = Wishlist::with('course.instructor')->where('user_id', Auth::id())->latest()->get();
        $wishQty = Wishlist::where('user_id', Auth::id())->count();

        return response()->json([
            'wishlist' => $wishlist,
            'wishQty' => $wishQty,
        ]);
    }

    public function RemoveWishlistCourse($id)
    {
        Wishlist::where('user_id', Auth::id())->where('id', $id)->delete();
        return response()->json(['success' => 'Successfully course removed']);
    }
}
