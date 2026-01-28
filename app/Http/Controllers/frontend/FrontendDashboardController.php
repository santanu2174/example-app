<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\InfoBox;
use Illuminate\Support\Facades\Auth;
use App\Models\Course;
use App\Models\Category;
use App\Models\SubCategory;
use App\Models\Partner;
use App\Models\Subscriber;
use App\Models\Order;
use App\Models\Wishlist;

class FrontendDashboardController extends Controller
{


    public function home()
    {
        $all_sliders = Slider::latest()->get();
        $all_info = InfoBox::all();
        $categories = Category::with(['courses' => function($q){
            $q->where('status', 1)->with('instructor');
        }])->latest()->get();
        $partners = Partner::latest()->get();
        return view('frontened.pages.home.index', compact('all_sliders','all_info', 'categories', 'partners'));
    }

    public function subscriberStore(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $subscriber = Subscriber::where('email', $request->email)->first();

        if ($subscriber) {
            // Toggle Status
            $newStatus = ($subscriber->status == 'Active') ? 'Inactive' : 'Active';
            $subscriber->update(['status' => $newStatus]);
            
            $message = ($newStatus == 'Active') ? 'Subscribed Successfully' : 'Unsubscribed Successfully';
            $alertType = ($newStatus == 'Active') ? 'success' : 'info'; // or error/warning
        } else {
            // Create New
            Subscriber::create([
                'email' => $request->email,
                'status' => 'Active',
            ]);
            $newStatus = 'Active';
            $message = 'Subscribed Successfully';
            $alertType = 'success';
        }

        return response()->json([
            'status' => $newStatus,
            'message' => $message,
            'alert-type' => $alertType
        ]);
    }

    public function courseDetails($id, $slug)
    {
        $course = Course::with(['instructor', 'category', 'subcategory', 'course_sections.lectures', 'reviews.user'])->find($id);
        $categories = Category::with('courses.instructor')->latest()->get();
        $relatedCourses = Course::where('category_id', $course->category_id)->where('id', '!=', $id)->latest()->limit(5)->get();
        return view('frontened.section.course-details', compact('course', 'categories', 'relatedCourses'));
    }

    public function login()
    {
        return view('frontened.pages.login.index');
    }

    public function register()
    {
        return view('frontened.pages.signup.index');
    }

    public function aboutUs()
    {
        $categories = Category::with('courses.instructor')->latest()->get();
        return view('frontened.pages.about.about', compact('categories'));
    }

    public function dashboard()
    {
        $user = auth()->user();
        $categories = Category::with('courses.instructor')->latest()->get();
        
        $enrolled_courses = Order::where('user_id', $user->id)->count();
        $wishlist_courses = Wishlist::where('user_id', $user->id)->count();
        $total_purchase = Order::where('user_id', $user->id)->sum('price');

        return view('frontened.pages.users.dashboard', compact('user', 'categories', 'enrolled_courses', 'wishlist_courses', 'total_purchase'));
    }

    public function allCategory()
    {
        $categories = Category::latest()->get();
        return view('frontened.pages.category.allcategory', compact('categories'));
    }

    public function allCourse()
    {
        $courses = Course::where('status', '1')->latest()->paginate(6);
        $categories = Category::with(['courses' => function($query) {
            $query->where('status', 1);
        }])->orderBy('name','ASC')->get();
        return view('frontened.pages.category.course-grid', compact('courses', 'categories'));
    }
}
