<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CourseLecture;

class lectureController extends Controller
{
    public function saveLecture(Request $request){
        $course_id = $request->course_id;
        $section_id = $request->section_id;

        \App\Models\CourseLecture::insert([
            'course_id' => $course_id,
            'section_id' => $section_id,
            'lecture_title' => $request->lecture_title,
            'url' => $request->url,
            'content' => $request->content,
        ]);

        $notification = array(
            'message' => 'Lecture Saved Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function updateLecture(Request $request){
        $id = $request->id;

        CourseLecture::find($id)->update([
            'lecture_title' => $request->lecture_title,
            'url' => $request->url,
            'content' => $request->content,
        ]);

        $notification = array(
            'message' => 'Lecture Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function deleteLecture($id){
        CourseLecture::findOrFail($id)->delete();

        $notification = array(
            'message' => 'Lecture Deleted Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
