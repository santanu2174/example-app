<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\CourseReview;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Http\Requests\CourseReviewRequest;

class CourseReviewController extends Controller
{
    public function store(CourseReviewRequest $request){
        
        $course = $request->course_id;

        CourseReview::insert([
            'course_id' => $request->course_id,
            'user_id' => Auth::id(),
            'comment' => $request->message,
            'rating' => $request->rate,
            'created_at' => Carbon::now(),
        ]);

         $notification = array(
            'message' => 'Review Will Approve By Admin',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
}
