<div class="dashboard-header mb-5">
    <div class="d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            @if(Route::is('frontened.cart') || Route::is('frontened.wishlist') || Route::is('frontened.checkout'))
            <div class="logo-box mr-4">
                <a href="{{ route('frontend.home') }}" class="logo"><img src="{{ asset('frontened/images/logo.png') }}" alt="logo"></a>
            </div>
            @endif
            
            <div class="shop-category-option d-flex align-items-center mr-4">
                <div class="dropdown">
                    <a class="dropdown-toggle font-weight-medium text-color" href="#" role="button" id="categoryDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        Categories <i class="la la-angle-down ml-1 fs-13"></i>
                    </a>
                    <div class="dropdown-menu" aria-labelledby="categoryDropdown">
                         @php
                            $categories = App\Models\Category::with('subcategory')->latest()->get();
                         @endphp
                         @foreach ($categories as $cat)
                            <div class="dropdown-item-wrap">
                                <a class="dropdown-item d-flex align-items-center justify-content-between" href="{{ route('category.courses', ['id' => $cat->id, 'slug' => $cat->slug]) }}">
                                    {{ $cat->name }}
                                    @if($cat->subcategory->count() > 0)
                                        <i class="la la-angle-right"></i>
                                    @endif
                                </a>
                                @if($cat->subcategory->count() > 0)
                                    <ul class="sub-menu">
                                        @foreach ($cat->subcategory as $subCat)
                                            <li><a href="{{ route('subcategory.courses', ['id' => $subCat->id, 'slug' => $subCat->slug]) }}">{{ $subCat->name }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                         @endforeach
                    </div>
                </div>
            </div>

            <div class="dashboard-search position-relative">
            <form action="#">
                <div class="form-group mb-0">
                    <input class="form-control form--control pl-3" type="text" placeholder="Search for anything">
                    <span class="search-icon position-absolute" style="right: 15px; top: 50%; transform: translateY(-50%); color: #6c727c;">
                        <i class="la la-search fs-20"></i>
                    </span>
                </div>
            </form>
        </div>
        
        </div>
        
        <div class="dashboard-action d-flex align-items-center">
            <div class="dropdown mr-4">
                <a class="dropdown-toggle text-color font-weight-medium" href="#" role="button" id="myCoursesDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    My Courses
                    <i class="la la-angle-down ml-1 fs-13"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-right p-0" aria-labelledby="myCoursesDropdown" style="width: 300px;">
                    <div class="dropdown-item-list border-bottom border-bottom-gray pb-2">
                        @php
                            $orders = Auth::user()->orders()->with('course')->latest()->get();
                        @endphp
                        @foreach($orders as $order)
                        @php
                            $course = $order->course;
                        @endphp
                        @if($course)
                        <div class="media media-card p-3">
                             <a href="{{ route('course.details', [$course->id, $course->course_name_slug ?? \Str::slug($course->course_name)]) }}" class="media-img mr-3" style="width: 60px; height: 60px;">
                                <img src="{{ asset($course->course_image) }}" alt="Course image" class="rounded-lg w-100 h-100" style="object-fit: cover;">
                             </a>
                             <div class="media-body">
                                 <h5 class="fs-15"><a href="{{ route('course.details', [$course->id, $course->course_name_slug ?? \Str::slug($course->course_name)]) }}">{{ \Str::limit($course->course_name, 20) }}</a></h5>
                                 <div class="progress mt-2" style="height: 5px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                                 </div>
                             </div>
                        </div>
                        @endif
                        @endforeach
                    </div>
                    <div class="p-3">
                        <a href="{{ route('frontened.course.enroll') }}" class="btn theme-btn w-100">Got to my course <i class="la la-arrow-right icon ml-1"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="action-list mr-4">
                <ul class="list-unstyled d-flex align-items-center mb-0">
                    
                    <li class="mr-3">
                        <div class="shop-cart notification-cart">
                            <ul>
                                <li>
                                    <p class="shop-cart-btn d-flex align-items-center position-relative">
                                        <i class="la la-bell fs-22"></i>
                                        <span class="dot-status bg-1"></span>
                                    </p>
                                    <ul class="cart-dropdown-menu notification-dropdown-menu custom-scrollbar-styled">
                                        <li class="dropdown-menu-header d-flex align-items-center justify-content-between">
                                            <h6 class="dropdown-header-title">Notifications</h6>
                                            <span class="badge badge-warning text-white">{{ Auth::user()->unreadNotifications()->count() }}</span>
                                        </li>
                                        <li>
                                            <div class="dropdown-item-list">
                                                 @forelse(Auth::user()->notifications()->latest()->limit(5)->get() as $notification)
                                                <a href="#" class="media media-card align-items-center">
                                                    <div class="media-img-wrap">
                                                        <div class="icon-element icon-element-sm bg-1 text-white shadow-sm">
                                                            <i class="la la-bell"></i>
                                                        </div>
                                                    </div>
                                                    <div class="media-body">
                                                        <h5 class="fs-14 font-weight-semi-bold">{{ $notification->data['message'] }}</h5>
                                                        <p class="fs-13">{{ $notification->created_at->diffForHumans() }}</p>
                                                    </div>
                                                </a>
                                                @empty
                                                <a href="#" class="media media-card align-items-center">
                                                    <div class="media-body">
                                                        <h5 class="fs-14 font-weight-semi-bold">No Notifications Found</h5>
                                                    </div>
                                                </a>
                                                @endforelse
                                            </div>
                                        </li>
                                        <li class="p-3">
                                            <a href="{{ route('user.notifications') }}" class="btn theme-btn w-100">Show All Notifications <i class="la la-arrow-right icon ml-1"></i></a>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
            
            <div class="user-action text-right">
                <div class="dropdown">
                    <a class="dropdown-toggle position-relative d-block" href="#" role="button" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <img src="{{ Auth::user()->photo_url }}" alt="User" class="rounded-circle shadow-sm profile-img-header" style="width: 40px; height: 40px; object-fit: cover;">
                        <span class="notification-dot profile-dot"></span>
                    </a>
                    
                    <div class="dropdown-menu dropdown-menu-right p-0 border-0 shadow-lg user-dropdown-menu" aria-labelledby="userDropdown">
                        <div class="dropdown-header d-flex align-items-center p-4 border-dashed-bottom">
                            <div class="avatar avatar-md mr-3">
                                <img src="{{ Auth::user()->photo_url }}" alt="User" class="rounded-circle profile-img-dropdown" style="width: 50px; height: 50px; object-fit: cover;">
                            </div>
                            <div>
                                <h6 class="dropdown-header-title mb-1">{{ Auth::user()->name }}</h6>
                                <p class="dropdown-header-email mb-0">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                        
                        <div class="dropdown-item-list border-dashed-bottom py-2">
                            <div class="d-flex align-items-center justify-content-center p-2 text-color font-weight-medium cursor-pointer hover-bg-light">
                                <i class="la la-moon mr-2 fs-18"></i> Dark Mode
                            </div>
                        </div>
                        
                        <div class="dropdown-item-list py-2">
                            <a class="dropdown-item d-flex align-items-center hover-bg-light" href="{{ route('frontened.course.enroll') }}">
                                <i class="la la-play-circle mr-2"></i> My courses
                            </a>
                            <a class="dropdown-item d-flex align-items-center hover-bg-light" href="{{ route('frontened.cart') }}">
                                <i class="la la-shopping-basket mr-2"></i> My cart
                            </a>
                            <a class="dropdown-item d-flex align-items-center hover-bg-light" href="{{ route('frontened.wishlist') }}">
                                <i class="la la-heart-o mr-2"></i> My wishlist
                            </a>
                             <a class="dropdown-item d-flex align-items-center hover-bg-light" href="{{ route('frontened.edit.profile') }}">
                                <i class="la la-edit mr-2"></i> Edit profile
                            </a>
                            <a class="dropdown-item d-flex align-items-center hover-bg-light text-danger" href="{{ route('frontened.logout') }}">
                                <i class="la la-power-off mr-2"></i> Logout
                            </a>
                        </div>
                        

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Dashboard Search */
.dashboard-search .form-control {
    background-color: #f0f2f5;
    border: 1px solid transparent;
    padding-right: 40px;
    width: 320px;
    border-radius: 4px;
    transition: all 0.3s;
}
.dashboard-search .form-control:focus {
    background-color: #fff;
    border-color: #2d86eb;
    box-shadow: 0 0 10px rgba(45, 134, 235, 0.1);
}

/* Indicators */
.notification-dot {
    position: absolute;
    top: -2px;
    right: -2px;
    width: 10px;
    height: 10px;
    background-color: #ec5252;
    border-radius: 50%;
    border: 2px solid #fff;
}
.notification-dot.profile-dot {
    top: 0;
    right: 0;
}
.text-color {
    color: #333;
}
.action-list .la {
    color: #0d233e;
    transition: color 0.3s;
}
.action-list a:hover .la {
    color: #2d86eb;
}

/* User Dropdown Custom Light Theme */
.user-dropdown-menu {
    width: 280px;
    background-color: #fff !important;
    border-radius: 8px;
    margin-top: 15px;
    box-shadow: 0 0 40px rgba(82, 85, 90, 0.1) !important;
    padding: 0;
}
/* Show dropdown on hover */
.user-action .dropdown:hover .user-dropdown-menu {
    display: block;
}
.border-dashed-bottom {
    border-bottom: 1px dashed #e5e5e5;
}
.text-black-50 {
    color: rgba(0, 0, 0, 0.7) !important;
}
.hover-bg-light:hover {
    background-color: #f7f8fa;
    color: #2d86eb !important;
}
.hover-bg-light:hover i {
    color: #2d86eb;
}
.status-badge {
    background-color: #2d86eb;
    color: #fff;
    font-size: 10px;
    padding: 3px 6px;
    border-radius: 4px;
    font-weight: 600;
}
.dropdown-item {
    font-size: 16px;
    color: #6c727c;
    transition: all 0.3s;
}
.dropdown-item i {
    width: 25px;
    font-size: 18px;
    color: #6c727c;
    transition: all 0.3s;
}
.dropdown-header-title {
    color: #333;
    font-weight: 700;
}
.dropdown-header-email {
    color: #7f8897;
    font-size: 13px;
}
/* Nested Dropdown CSS */
.dropdown-item-wrap {
    position: relative;
}
.sub-menu {
    position: absolute;
    top: 0;
    left: 100%;
    width: 220px;
    background-color: #fff;
    box-shadow: 0 0 40px rgba(82, 85, 90, 0.1);
    border-radius: 8px;
    padding: 10px 0;
    visibility: hidden;
    opacity: 0;
    transition: all 0.3s;
    z-index: 1000;
    list-style: none;
}
.dropdown-item-wrap:hover .sub-menu {
    visibility: visible;
    opacity: 1;
}
.sub-menu li a {
    display: block;
    padding: 8px 20px;
    font-size: 16px;
    color: #6c727c;
    transition: all 0.3s;
    text-decoration: none;
}
.sub-menu li a:hover {
    color: #2d86eb;
    background-color: #f7f8fa;
}

/* Notification Dropdown Style */
.notification-dropdown-menu {
    width: 350px !important;
    padding: 0 !important;
}
.dropdown-menu-header {
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
}
.notification-dropdown-menu .media-card {
    padding: 15px 20px;
    border-bottom: 1px solid #f1f1f1;
    transition: all 0.3s;
}
.notification-dropdown-menu .media-card:hover {
    background-color: #f8f9fa;
}
.notification-dropdown-menu .media-img-wrap {
    margin-right: 15px;
}
.notification-dropdown-menu .icon-element-sm {
    width: 35px;
    height: 35px;
    line-height: 35px;
    font-size: 16px;
}
.bg-1 { background-color: #ec5252 !important; }
.bg-2 { background-color: #7234e4 !important; }
.bg-3 { background-color: #f38f26 !important; }

.dot-status {
    position: absolute;
    top: -2px;
    right: -2px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid #fff;
}
</style>
