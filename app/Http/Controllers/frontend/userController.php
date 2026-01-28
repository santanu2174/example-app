<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\registerRequest;
use App\Services\RegisterService;
use Illuminate\Http\RedirectResponse;
use App\Models\Course;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\BillingDetails;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Wishlist;

class userController extends Controller
{
    protected $registerService;

    public function __construct(RegisterService $registerService)
    {
        $this->registerService = $registerService;
    }

    /**
     * Handle user registration
     *
     * @param registerRequest $request
     * @return RedirectResponse
     */
    public function register(registerRequest $request): RedirectResponse
    {
        try {
            // Register the user using the service
            $user = $this->registerService->register($request->validated());

            // Auto-login the user
            \Illuminate\Support\Facades\Auth::login($user);

            // Redirect to dashboard with success message
            return redirect()->route('frontened.dashboard')
                ->with('success', 'Registration successful! Welcome to your dashboard.');

        } catch (\Exception $e) {
            // Redirect back with error message
            return redirect()->back()
                ->withInput()
                ->with('error', 'Registration failed. Please try again.');
        }
    }

    public function courseEnroll()
    {
        $user = auth()->user();
        $orders = Order::where('user_id', auth()->id())->with('course.instructor')->latest()->get();
        return view('frontened.pages.users.section.courses', compact('user', 'orders'));
    }
    public function myProfile()
    {
        $user = auth()->user();
        return view('frontened.pages.users.section.my_profile', compact('user'));
    }

    public function messages()
    {
        $user = auth()->user();
        return view('frontened.pages.users.section.message', compact('user'));
    }

    public function reviews()
    {
        $user = auth()->user();
        return view('frontened.pages.users.section.reviews', compact('user'));
    }

    public function earnings()
    {
        $user = auth()->user();
        return view('frontened.pages.users.section.earning', compact('user'));
    }

    public function cart()
    {
        $user = auth()->user();
        $carts = Cart::with('course.instructor', 'course.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        return view('frontened.pages.users.section.cart', compact('user', 'carts'));
    }

    public function checkout()
    {
        $user = auth()->user();
        $billing = BillingDetails::where('user_id', auth()->id())->first();
        $carts = Cart::with('course.instructor', 'course.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        return view('frontened.pages.users.section.checkout', compact('user', 'carts', 'billing'));
    }

    public function wishlist()
    {
        $user = auth()->user();
        $wishlists = Wishlist::with('course.instructor', 'course.category')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();
        return view('frontened.pages.users.section.courses', compact('user', 'wishlists'));
    }

    public function categoryCourse($id, $slug)
    {
        $categories = Category::with(['courses' => function($q){
            $q->where('status', 1)->with('instructor');
        }])->latest()->get();
        $category = Category::where('id', $id)->first();
        $courses = Course::where('category_id', $id)->where('status', '1')->latest()->get();
        return view('frontened.pages.category.category_courses', compact('categories', 'category', 'courses'));
    }

    public function subCategoryCourse($id, $slug)
    {
        $categories = Category::with(['courses' => function($q){
            $q->where('status', 1)->with('instructor');
        }])->latest()->get();
        $subcategory = SubCategory::where('id', $id)->first();
        $courses = Course::where('subcategory_id', $id)->where('status', '1')->latest()->get();
        return view('frontened.pages.category.subcategory_courses', compact('categories', 'subcategory', 'courses'));
    }

    public function contact()
    {
        $categories = Category::with('courses.instructor')->latest()->get();
        return view('frontened.section.contact', compact('categories'));
    }

    public function allNotifications()
    {
        $notifications = auth()->user()->notifications()->latest()->get();
        auth()->user()->unreadNotifications->markAsRead();
        return view('frontened.pages.users.notifications', compact('notifications'));
    }
}
