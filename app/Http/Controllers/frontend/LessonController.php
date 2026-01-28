<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\QuestionReply;
use App\Models\Course;
use App\Models\CourseLecture;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LessonController extends Controller
{
    public function lessonDetails(Request $request, $course_id)
    {
        $course = Course::with(['course_sections.lectures'])->findOrFail($course_id);

        $lectureId = $request->query('lecture_id');
        $currentLecture = null;

        if ($lectureId) {
            $currentLecture = CourseLecture::find($lectureId);
        } else {
            // Default to first lecture
            foreach ($course->course_sections as $section) {
                if ($section->lectures->isNotEmpty()) {
                    $currentLecture = $section->lectures->first();
                    break;
                }
            }
        }

        $questions = Question::with(['user', 'replies.user'])->where('course_id', $course_id)->latest()->get();

        return view('frontened.pages.users.lession.lession-details', compact('course', 'currentLecture', 'questions'));
    }

    public function saveQuestion(Request $request) {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'course_id' => 'required'
        ]);

        Question::create([
            'course_id' => $request->course_id,
            'user_id' => Auth::id(),
            'lecture_id' => $request->lecture_id,
            'title' => $request->title,
            'content' => $request->content,
            'created_at' => \Carbon\Carbon::now(),
        ]);

        $notification = array(
            'message' => 'Question Posted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }

    public function saveReply(Request $request) {
        $request->validate([
            'content' => 'required',
            'question_id' => 'required'
        ]);

        QuestionReply::create([
            'question_id' => $request->question_id,
            'user_id' => Auth::id(),
            'content' => $request->content,
            'created_at' => Carbon::now(),
        ]);

        $notification = array(
            'message' => 'Reply Posted Successfully',
            'alert-type' => 'success'
        );
        return redirect()->back()->with($notification);
    }
}
