<?php

use App\Http\Controllers\backned\AdminController;
use App\Http\Controllers\instructorController;
use App\Http\Controllers\backned\instructorProfileController;
use App\Http\Controllers\backned\AdminProfileController;
use App\Http\Controllers\backend\CategoryController;
use App\Http\Controllers\backend\SubcategoryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\FrontendDashboardController;
use App\Http\Controllers\backend\SliderController;
use App\Http\Controllers\backned\InfoController;
use App\Http\Controllers\backned\AdmininstructorController;
use App\Http\Controllers\backned\CourseController;
use App\Http\Controllers\backned\CourseSectionController;
use App\Http\Controllers\backned\lectureController;
use App\Http\Controllers\frontend\CourseReviewController;
use App\Http\Controllers\frontend\loginController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\frontend\userProfileController;
use App\Http\Controllers\frontend\userController;
use App\Http\Controllers\frontend\WishlistController;
use App\Http\Controllers\frontend\CartController;
use App\Http\Controllers\frontend\BillingController;
use App\Http\Controllers\backned\CouponController;
use App\Http\Controllers\backned\SettingController;
use App\Http\Controllers\backned\AdminCourseController;
use App\Http\Controllers\backned\AdminOrderController;
use App\Http\Controllers\backned\PartnerController;
use App\Http\Controllers\backned\SubscriberController;

use App\Http\Controllers\frontend\LessonController;

//admin login pages
Route::get('/admin/login',[AdminController::class,'login'])->name('login');
Route::post('/admin/login',[AdminController::class,'store'])->name('login.store');

Route::middleware(['auth:admin', 'verified', 'role:admin'])->prefix('admin')->group(function(){
    Route::get('/dashboard', [AdminController::class,'dashboard'])->name('admin.dashboard');
    Route::post('/logout',[AdminController::class, 'destroy'])->name('admin.logout');
    
    // Admin Profile Routes
    Route::get('/profile',[AdminProfileController::class, 'index'])->name('admin.profile');
    Route::post('/profile/store', [AdminProfileController::class, 'store'])->name('admin.profile.store');
    Route::get('/setting',[AdminProfileController::class, 'setting'])->name('admin.setting');
    Route::post('password/setting', [AdminProfileController::class, 'passwordSetting'])->name('admin.password.setting');

    Route::as('admin.')->group(function(){
        Route::resource('category', CategoryController::class);
        Route::resource('subcategory', SubcategoryController::class);
        Route::resource('slider', SliderController::class);
        Route::resource('info', InfoController::class);
        Route::resource('partner', PartnerController::class);
        Route::resource('subscriber', SubscriberController::class);
        //control instructor
        Route::resource('instructor', AdmininstructorController::class);
        Route::post('/update-status',[AdmininstructorController::class,'updateStatus'])->name('instructor.status');
        Route::get('/instructor-active-list', [AdmininstructorController::class, 'instructorActive'])->name('instructor.active');

        // Setting Routes
        Route::controller(SettingController::class)->group(function(){
            Route::get('/smtp/setting' , 'SmtpSetting')->name('smtp.setting');
            Route::post('/smtp/update' , 'SmtpUpdate')->name('smtp.update');
            
            Route::get('/stripe/setting' , 'StripeSetting')->name('stripe.setting');
            Route::post('/stripe/update' , 'StripeUpdate')->name('stripe.update');
            
            Route::get('/google/setting' , 'GoogleSetting')->name('google.setting');
            Route::post('/google/update' , 'GoogleUpdate')->name('google.update');
            
            Route::get('/razorpay/setting' , 'RazorPaySetting')->name('razorpay.setting');
            Route::post('/razorpay/update' , 'RazorPayUpdate')->name('razorpay.update');
        });

        // Admin Course Route
        Route::controller(AdminCourseController::class)->group(function(){
            Route::get('/all/course', 'allCourse')->name('all.course');
            Route::post('/update/course/status', 'updateCourseStatus')->name('update.course.status');
            Route::get('/course/details/{id}', 'courseDetails')->name('course.details');
        });

        // Admin Order Route
        Route::controller(AdminOrderController::class)->group(function(){
            Route::get('/orders', 'index')->name('orders');
            Route::get('/orders/details/{id}', 'orderDetails')->name('order.details');
        });
    });
});
//Instructor login pages
Route::get('/instructor/login',[instructorController::class,'login'])->name('instructor.login');
Route::post('/instructor/login',[instructorController::class,'store'])->name('instructor.login.store');
Route::middleware(['auth:instructor', 'set_guard:instructor', 'verified', 'role:instructor', 'instructor.status'])->prefix('instructor')->group(function(){
    Route::get('/dashboard', [instructorController::class,'dashboard'])->name('instructor.dashboard');
    Route::post('/logout',[instructorController::class, 'destroy'])->name('instructor.logout');

    //PROFILE rOUTES
   Route::get('/profile',[instructorProfileController::class, 'index'])->name('instructor.profile');
   Route::post('/profile/store', [instructorProfileController::class, 'store'])->name('instructor.profile.store');
   Route::get('/setting',[instructorProfileController::class, 'setting'])->name('instructor.setting');
   Route::post('password/setting', [instructorProfileController::class, 'passwordSetting'])->name('instructor.password.setting');

   //Manage Course
   Route::as('instructor.')->group(function(){
        Route::resource('course', CourseController::class);

          Route::resource('course-section', CourseSectionController::class);
          Route::post('/save-lecture', [lectureController::class, 'saveLecture'])->name('save-lecture');
          Route::post('/update-lecture', [lectureController::class, 'updateLecture'])->name('update-lecture');
          Route::delete('/delete-lecture/{id}', [lectureController::class, 'deleteLecture'])->name('delete-lecture');

        Route::get('/sub-category/{id}', [CourseController::class, 'getSubCategory']);
        
        Route::resource('coupon', CouponController::class);


   });
});

//Frontened Routes

Route::get('/', [FrontendDashboardController::class, 'home'])->name('frontend.home');
Route::get('/about-us', [FrontendDashboardController::class, 'aboutUs'])->name('frontend.about');
Route::get('/course/{id}/{slug}', [FrontendDashboardController::class, 'courseDetails'])->name('course.details');
Route::get('/category/{id}/{slug}', [userController::class, 'categoryCourse'])->name('category.courses');
Route::get('/subcategory/{id}/{slug}', [userController::class, 'subCategoryCourse'])->name('subcategory.courses');
Route::get('/contact', [userController::class, 'contact'])->name('frontend.contact');
Route::get('/all/category', [FrontendDashboardController::class, 'allCategory'])->name('all.category');
Route::get('/courses', [FrontendDashboardController::class, 'allCourse'])->name('frontend.all.course');
Route::post('/subscribe', [FrontendDashboardController::class, 'subscriberStore'])->name('subscriber.store');


Route::post('/course/review/store', [CourseReviewController::class, 'store'])->name('store.course.review')->middleware('auth');
Route::get('/login', [FrontendDashboardController::class, 'login'])->name('frontened.login');
Route::post('/login', [loginController::class, 'login'])->name('frontened.login.submit');
Route::get('/logout', [loginController::class, 'logout'])->name('frontened.logout');
Route::get('/register', [FrontendDashboardController::class, 'register'])->name('frontened.register');
Route::post('/register', [userController::class, 'register'])->name('frontened.register.submit');

// Google OAuth Routes
Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// User Dashboard (Protected Route)
Route::middleware(['auth'])->group(function() {
    Route::get('/dashboard', [FrontendDashboardController::class, 'dashboard'])->name('frontened.dashboard');
    Route::get('/dashboard/edit-profile', [userProfileController::class, 'editProfile'])->name('frontened.edit.profile');
    Route::post('/dashboard/user-profile-update', [userProfileController::class, 'userProfileUpdate'])->name('user.profile.update');
    Route::post('/dashboard/user-password-update', [userProfileController::class, 'userPasswordUpdate'])->name('user.password.update');
    Route::get('/dashboard/my-courses', [userController::class, 'courseEnroll'])->name('frontened.course.enroll');
    Route::get('/dashboard/my-profile', [userController::class, 'myProfile'])->name('frontened.my.profile');
    Route::get('/dashboard/messages', [userController::class, 'messages'])->name('frontened.messages');
    Route::get('/dashboard/reviews', [userController::class, 'reviews'])->name('frontened.reviews');
    Route::get('/dashboard/earnings', [userController::class, 'earnings'])->name('frontened.earnings');
    Route::get('/dashboard/cart', [userController::class, 'cart'])->name('frontened.cart');
    Route::get('/dashboard/checkout', [userController::class, 'checkout'])->name('frontened.checkout');
    Route::get('/dashboard/wishlist', [userController::class, 'wishlist'])->name('frontened.wishlist');
    Route::get('/dashboard/notifications', [userController::class, 'allNotifications'])->name('user.notifications');
    Route::post('/dashboard/checkout/store-billing', [BillingController::class, 'storeBilling'])->name('store.billing');
    Route::get('/lesson/{id}', [LessonController::class, 'lessonDetails'])->name('lesson.details');
    Route::post('/question/store', [LessonController::class, 'saveQuestion'])->name('save.question');
    Route::post('/reply/store', [LessonController::class, 'saveReply'])->name('save.reply');
});

// Wishlist Routes
Route::post('/wishlist/add/{course_id}', [WishlistController::class, 'AddToWishList']);
Route::get('/wishlist/get-course/', [WishlistController::class, 'GetWishlistCourse']);
Route::get('/wishlist/remove/{id}', [WishlistController::class, 'RemoveWishlistCourse'])->middleware('auth');
// Cart Routes
Route::post('/cart/add/{course_id}', [CartController::class, 'AddToCart']);
Route::get('/cart/get-course/', [CartController::class, 'GetCartCourse']);
Route::get('/cart/remove/{id}', [CartController::class, 'RemoveCartCourse'])->middleware('auth');
Route::post('/cart/update-quantity', [CartController::class, 'UpdateCartQuantity'])->middleware('auth');
Route::post('/cart/apply-coupon', [CartController::class, 'ApplyCoupon'])->name('coupon.apply')->middleware('auth');
Route::get('/cart/remove-coupon', [CartController::class, 'RemoveCoupon'])->name('coupon.remove')->middleware('auth');
Route::post('/payment/process', [CartController::class, 'PaymentProcess'])->name('payment.process')->middleware('auth');
Route::get('/payment/process', function() { return redirect()->route('frontened.checkout'); });
Route::post('/payment/razorpay/success', [CartController::class, 'RazorpaySuccess'])->name('razorpay.success')->middleware('auth');
Route::get('/payment/stripe/success', [CartController::class, 'StripeSuccess'])->name('stripe.success')->middleware('auth');
