<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Category;
use App\Models\SubCategory;
use App\Services\CourseService;
use App\Http\Requests\CourseRequest;
use App\Models\User;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewCourse;

class CourseController extends Controller
{
    protected $courseService;
    public function __construct(CourseService $courseService)
    {
        $this->courseService = $courseService;
    }
    public function index()
    {
        $instructor_id = Auth::user()->id;
        $all_courses = Course::where('instructor_id', $instructor_id)->latest()->get();
        return view('backned.instrector.course.index', compact('all_courses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $all_categories = Category::all();
        return view('backned.instrector.course.create', compact('all_categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourseRequest $request)
    {
        try {
            $course = $this->courseService->saveCourse($request->all(), $request->file('image'));

            // Send Notification to all users
            $users = User::where('role', 'user')->get();
            foreach ($users as $user) {
                Notification::send($user, new NewCourse($course->course_name));
            }

            $notification = array(
                'message' => 'Course Created Successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('instructor.course.index')->with($notification);
        } catch (\Throwable $e) {
            $notification = array(
                'message' => 'Error creating course: ' . $e->getMessage(),
                'alert-type' => 'error'
            );

            //managed course goal
            if(!empty($validated['course_goals'])){
                $this->courseService->createCourseGoals($course->id,$validatedData['course_goals']);
            }

            return redirect()->back()->withInput()->with($notification);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = Course::findOrFail($id);
        $course_wise_lecture = \App\Models\CourseSection::where('course_id',$id)->get();
        return view('backned.instrector.course-section.index', compact('course', 'course_wise_lecture'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $course = Course::findOrFail($id);
        $all_categories = Category::latest()->get();
        $subcategories = SubCategory::where('category_id', $course->category_id)->get();
        return view('backned.instrector.course.edit', compact('course', 'all_categories', 'subcategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, string $id)
    {
        try {
            $this->courseService->updateCourse($id, $request->all(), $request->file('image'));

            $notification = array(
                'message' => 'Course Updated Successfully',
                'alert-type' => 'success'
            );

            return redirect()->route('instructor.course.index')->with($notification);
        } catch (\Throwable $e) {
            $notification = array(
                'message' => 'Error updating course: ' . $e->getMessage(),
                'alert-type' => 'error'
            );

            return redirect()->back()->withInput()->with($notification);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $this->courseService->deleteCourse($id);

            $notification = array(
                'message' => 'Course Deleted Successfully',
                'alert-type' => 'success'
            );

            return redirect()->back()->with($notification);

        } catch (\Throwable $e) {
            $notification = array(
                'message' => 'Error deleting course: ' . $e->getMessage(),
                'alert-type' => 'error'
            );

            return redirect()->back()->with($notification);
        }
    }
    public function getSubCategory($category_id){
        $subcat = SubCategory::where('category_id',$category_id)->orderBy('name','ASC')->get();
        return json_encode($subcat);
    }
}
