<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Course;


class AdminCourseController extends Controller
{
    public function allCourse()
    {
        $courses = Course::latest()->get();
        return view('backned.admin.course.all_course', compact('courses'));
    }

    public function updateCourseStatus(Request $request)
    {
        $course_id = $request->id;
        $is_checked = $request->is_checked;

        $course = Course::findOrFail($course_id);
        $course->status = $is_checked;
        $course->save();

        return response()->json(['message' => 'Course Status Updated Successfully']);
    }

    public function courseDetails($id)
    {
        $course = \App\ModelsCourse::findOrFail($id);
        return view('backned.admin.course.course_details', compact('course'));
    }
}
