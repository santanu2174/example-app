<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseSection;
use App\Models\Course;

class CourseSectionController extends Controller
{
    public function index()
    {
        //
    }

    public function store(Request $request)
    {
         $course_id = $request->course_id;
         
         CourseSection::insert([
            'course_id' => $course_id,
            'section_title' => $request->section_title,
         ]);

         $notification = array(
            'message' => 'Course Section Inserted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
    public function show(string $id){
        $course = Course::find($id);
        $course_wise_lecture = CourseSection::where('course_id',$id)->get();
        return view('backned.instrector.course-section.index', compact('course', 'course_wise_lecture'));
    }

    public function destroy($id){
        CourseSection::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Course Section Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }


}
