<?php

$categories = getCategories();

?>

<header class="header-menu-area bg-white">
    <div class="header-top pr-150px pl-150px border-bottom border-bottom-gray py-1">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="header-widget">
                        <ul class="generic-list-item d-flex flex-wrap align-items-center fs-14">
                            <li class="d-flex align-items-center pr-3 mr-3 border-right border-right-gray"><i class="la la-phone mr-1"></i><a href="tel:00123456789"> (00) 123 456 789</a></li>
                            <li class="d-flex align-items-center"><i class="la la-envelope-o mr-1"></i><a href="mailto:contact@aduca.com"> contact@aduca.com</a></li>
                        </ul>
                    </div><!-- end header-widget -->
                </div><!-- end col-lg-6 -->
                <div class="col-lg-6">
                    <div class="header-widget d-flex flex-wrap align-items-center justify-content-end">
                        <div class="theme-picker d-flex align-items-center">
                            <button class="theme-picker-btn dark-mode-btn" title="Dark mode">
                                <svg id="moon" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                                </svg>
                            </button>
                            <button class="theme-picker-btn light-mode-btn" title="Light mode">
                                <svg id="sun" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="5"></circle>
                                    <line x1="12" y1="1" x2="12" y2="3"></line>
                                    <line x1="12" y1="21" x2="12" y2="23"></line>
                                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
                                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
                                    <line x1="1" y1="12" x2="3" y2="12"></line>
                                    <line x1="21" y1="12" x2="23" y2="12"></line>
                                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
                                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
                                </svg>
                            </button>
                        </div>
                        <ul class="generic-list-item d-flex flex-wrap align-items-center fs-14 border-left border-left-gray pl-3 ml-3">
                            @auth
                                <li class="d-flex align-items-center pr-3 mr-3 border-right border-right-gray"><i class="la la-user mr-1"></i><a href="#"> {{ Auth::user()->name }}</a></li>
                                <li class="d-flex align-items-center"><i class="la la-sign-out mr-1"></i><a href="{{ route('frontened.logout') }}"> Logout</a></li>
                            @else
                                <li class="d-flex align-items-center pr-3 mr-3 border-right border-right-gray"><i class="la la-sign-in mr-1"></i><a href="{{ route('frontened.login') }}"> Login</a></li>
                                <li class="d-flex align-items-center"><i class="la la-user mr-1"></i><a href="{{ route('frontened.register') }}"> Register</a></li>
                            @endauth
                        </ul>
                    </div><!-- end header-widget -->
                </div><!-- end col-lg-6 -->
            </div><!-- end row -->
        </div><!-- end container-fluid -->
    </div><!-- end header-top -->
    <div class="header-menu-content pr-150px pl-150px bg-white">
        <div class="container-fluid">
            <div class="main-menu-content">
                <a href="#" class="down-button"><i class="la la-angle-down"></i></a>
                <div class="row align-items-center">
                    <div class="col-lg-2">
                        <div class="logo-box">
                            <a href="{{ route('frontend.home') }}" class="logo"><img src="{{ asset('frontened/images/logo.png') }}" alt="logo"></a>
                            <div class="user-btn-action">
                                <div class="search-menu-toggle icon-element icon-element-sm shadow-sm mr-2" data-toggle="tooltip" data-placement="top" title="Search">
                                    <i class="la la-search"></i>
                                </div>
                                <div class="off-canvas-menu-toggle cat-menu-toggle icon-element icon-element-sm shadow-sm mr-2" data-toggle="tooltip" data-placement="top" title="Category menu">
                                    <i class="la la-th-large"></i>
                                </div>
                                <div class="off-canvas-menu-toggle main-menu-toggle icon-element icon-element-sm shadow-sm" data-toggle="tooltip" data-placement="top" title="Main menu">
                                    <i class="la la-bars"></i>
                                </div>
                            </div>
                        </div>
                    </div><!-- end col-lg-2 -->
                    <div class="col-lg-10">
                        <div class="menu-wrapper">
                            <div class="menu-category">
                                <ul>
                                    <li>
                                        <a href="#">Categories <i class="la la-angle-down fs-12"></i></a>
                                        <ul class="cat-dropdown-menu">

                                        @foreach ($categories as $item)
                                            <li>
                                                <a href="{{ route('frontend.home') }}#cat-{{ $item->id }}">{{ $item->name }} <i class="la la-angle-right"></i></a>
                                                <ul class="sub-menu">
                                                    @foreach ($item->subcategory as $subCategory)
                                                        <li><a href="{{ route('frontend.home') }}#cat-{{ $item->id }}">{{ $subCategory->name }}</a></li>
                                                    @endforeach
                                                </ul>
                                            </li>
                                      @endforeach
                                            
                                            
                                        </ul>
                                    </li>
                                </ul>
                            </div><!-- end menu-category -->
                            <form method="post">
                                <div class="form-group mb-0">
                                    <input class="form-control form--control pl-3" type="text" name="search" placeholder="Search for anything">
                                    <span class="la la-search search-icon"></span>
                                </div>
                            </form>
                            <nav class="main-menu">
                                <ul>
                                    <li>
                                        <a href="{{ route('frontend.home') }}">Home</a>
                                    </li>
                                    <li>
                                        <a href="#">courses <i class="la la-angle-down fs-12"></i></a>
                                        <ul class="dropdown-menu-item">
                                            @php
                                                $courses = \App\Models\Course::with(['instructor', 'category'])
                                                    ->where('status', '1')
                                                    ->latest()
                                                    ->limit(10)
                                                    ->get();
                                            @endphp
                                            
                                            @forelse($courses as $course)
                                                <li>
                                                    <a href="{{ route('course.details', [$course->id, $course->course_name_slug ?? \Str::slug($course->course_name ?? 'course-' . $course->id)]) }}">
                                                        {{ \Str::limit($course->course_name ?? 'Untitled Course', 40) }}
                                                    </a>
                                                </li>
                                            @empty
                                                <li><a href="#">No courses available</a></li>
                                            @endforelse
                                            
                                            <li class="border-top mt-2 pt-2">
                                                <a href="#" class="text-color font-weight-medium">
                                                    View All Courses <i class="la la-arrow-right"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="mega-menu-has">
                                        <a href="#">pages <i class="la la-angle-down fs-12"></i></a>
                                        <div class="dropdown-menu-item mega-menu">
                                            <ul class="row no-gutters">
                                                <li class="col-lg-3">
                                                    <a href="{{ route('frontened.dashboard') }}">Dashboard</a>
                                                    <a href="{{ route('frontend.about') }}">About Us</a>
                                                    <a href="{{ route('frontend.contact') }}">Contact Us</a>
                                                    <a href="{{ route('instructor.login') }}">Instructor Login</a>
                                                </li>
                                                <li class="col-lg-3">
                                                    <a href="{{ route('frontend.all.course') }}">All Courses</a>
                                                    <a href="{{ route('all.category') }}">All Categories</a>
                                                    <a href="{{ route('frontened.cart') }}">Shopping Cart</a>
                                                    <a href="{{ route('frontened.checkout') }}">Checkout</a>
                                                </li>
                                                <li class="col-lg-3">
                                                    <a href="{{ route('frontened.wishlist') }}">Wishlist</a>
                                                    @auth
                                                        <a href="{{ route('frontened.logout') }}">Logout</a>
                                                    @else
                                                        <a href="{{ route('frontened.login') }}">Login</a>
                                                        <a href="{{ route('frontened.register') }}">Register</a>
                                                    @endauth
                                                </li>
                                                <li class="col-lg-3">
                                                    <div class="menu-banner position-relative h-100">
                                                        <div class="overlay rounded-rounded opacity-4"></div>
                                                        <div class="menu-banner-content p-4 position-absolute bottom-0 left-0">
                                                            <h4 class="fs-20 font-weight-bold pb-3 text-white">30 days free trail for new users</h4>
                                                            <a href="{{ route('frontened.register') }}" class="btn theme-btn theme-btn-sm theme-btn-white">Start Learning <i class="la la-arrow-right icon ml-1"></i></a>
                                                        </div>
                                                        <img src="{{ asset('frontened/images/menu-banner-img.jpg') }}" alt="menu banner image" class="w-100 h-100 rounded-rounded">
                                                    </div>
                                                </li>
                                            </ul>
                                        </div>
                                    </li>

                                </ul><!-- end ul -->
                            </nav><!-- end main-menu -->
                            <div class="shop-cart wishlist-cart pr-3 mr-3 border-right border-right-gray">
                                <ul>
                                    <li>
                                        <p class="shop-cart-btn d-flex align-items-center">
                                            <i class="la la-heart-o"></i>
                                            <span class="product-count" id="wishQty">0</span>
                                        </p>
                                        <ul class="cart-dropdown-menu" id="wishlistCourses">
                                            <!-- Wishlist data will be loaded here via AJAX -->
                                        </ul>
                                    </li>
                                </ul>
                            </div><!-- end shop-cart -->
                            <div class="shop-cart mr-4">
                                <ul>
                                    <li>
                                        <p class="shop-cart-btn d-flex align-items-center">
                                            <i class="la la-shopping-cart"></i>
                                            <span class="product-count" id="cartQty">0</span>
                                        </p>
                                        <ul class="cart-dropdown-menu" id="cartCourses">
                                            <li class="media media-card">
                                                <a href="shopping-cart.html" class="media-img">
                                                    <img src="{{ asset('frontened/images/small-img.jpg') }}" alt="Cart image">
                                                </a>
                                                <div class="media-body">
                                                    <h5><a href="course-details.html">The Complete JavaScript Course 2021: From Zero to Expert!</a></h5>
                                                    <span class="d-block lh-18 py-1">Kamran Ahmed</span>
                                                    <p class="text-black font-weight-semi-bold lh-18">$12.99 <span class="before-price fs-14">$129.99</span></p>
                                                </div>
                                            </li>
                                            <li class="media media-card">
                                                <a href="shopping-cart.html" class="media-img">
                                                    <img src="images/small-img.jpg" alt="Cart image">
                                                </a>
                                                <div class="media-body">
                                                    <h5><a href="course-details.html">The Complete JavaScript Course 2021: From Zero to Expert!</a></h5>
                                                    <span class="d-block lh-18 py-1">Kamran Ahmed</span>
                                                    <p class="text-black font-weight-semi-bold lh-18">$12.99 <span class="before-price fs-14">$129.99</span></p>
                                                </div>
                                            </li>
                                            <li class="media media-card">
                                                <div class="media-body fs-16">
                                                    <p class="text-black font-weight-semi-bold lh-18">Total: <span class="cart-total">$12.99</span> <span class="before-price fs-14">$129.99</span></p>
                                                </div>
                                            </li>
                                            <li>
                                                <a href="shopping-cart.html" class="btn theme-btn w-100">Got to cart <i class="la la-arrow-right icon ml-1"></i></a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </div><!-- end shop-cart -->
                            @guest
                            <div class="nav-right-button">
                                <a href="admission.html" class="btn theme-btn d-none d-lg-inline-block"><i class="la la-user-plus mr-1"></i> Admission</a>
                            </div><!-- end nav-right-button -->
                            @endguest
                        </div><!-- end menu-wrapper -->
                    </div><!-- end col-lg-10 -->
                </div><!-- end row -->
            </div>
        </div><!-- end container-fluid -->
    </div><!-- end header-menu-content -->
    <div class="off-canvas-menu custom-scrollbar-styled main-off-canvas-menu">
        <div class="off-canvas-menu-close main-menu-close icon-element icon-element-sm shadow-sm" data-toggle="tooltip" data-placement="left" title="Close menu">
            <i class="la la-times"></i>
        </div><!-- end off-canvas-menu-close -->
        <ul class="generic-list-item off-canvas-menu-list pt-90px">
            <li>
                <a href="{{ route('frontend.home') }}">Home</a>
            </li>
            <li>
                <a href="#">courses</a>
                <ul class="sub-menu">
                    @php
                        $mobileCourses = \App\Models\Course::with(['instructor', 'category'])
                            ->where('status', '1')
                            ->latest()
                            ->limit(10)
                            ->get();
                    @endphp
                    
                    @forelse($mobileCourses as $course)
                        <li>
                            <a href="{{ route('course.details', [$course->id, $course->course_name_slug ?? \Str::slug($course->course_name ?? 'course-' . $course->id)]) }}">
                                {{ \Str::limit($course->course_name ?? 'Untitled Course', 50) }}
                            </a>
                        </li>
                    @empty
                        <li><a href="#">No courses available</a></li>
                    @endforelse
                    
                    <li class="border-top mt-2 pt-2">
                        <a href="#" class="text-color font-weight-medium">View All Courses</a>
                    </li>
                </ul>
            </li>

            <li>
                <a href="#">pages</a>
                <ul class="sub-menu">
                    <li><a href="{{ route('frontened.dashboard') }}">Dashboard</a></li>
                    <li><a href="{{ route('frontend.about') }}">About Us</a></li>
                    <li><a href="{{ route('frontend.contact') }}">Contact Us</a></li>
                    <li><a href="{{ route('frontend.all.course') }}">All Courses</a></li>
                    <li><a href="{{ route('all.category') }}">All Categories</a></li>
                    <li><a href="{{ route('frontened.cart') }}">Shopping Cart</a></li>
                    <li><a href="{{ route('frontened.checkout') }}">Checkout</a></li>
                    <li><a href="{{ route('frontened.wishlist') }}">Wishlist</a></li>
                    <li><a href="{{ route('instructor.login') }}">Instructor Login</a></li>
                    @auth
                        <li><a href="{{ route('frontened.logout') }}">Logout</a></li>
                    @else
                        <li><a href="{{ route('frontened.login') }}">Login</a></li>
                        <li><a href="{{ route('frontened.register') }}">Register</a></li>
                    @endauth
                </ul>
            </li>

        </ul>
    </div><!-- end off-canvas-menu -->
    <div class="off-canvas-menu custom-scrollbar-styled category-off-canvas-menu">
        <div class="off-canvas-menu-close cat-menu-close icon-element icon-element-sm shadow-sm" data-toggle="tooltip" data-placement="left" title="Close menu">
            <i class="la la-times"></i>
        </div><!-- end off-canvas-menu-close -->
        <ul class="generic-list-item off-canvas-menu-list pt-90px">
            @foreach ($categories as $item)
            <li>
                <a href="{{ route('frontend.home') }}#cat-{{ $item->id }}">{{ $item->name }}</a>
                <ul class="sub-menu">
                    @foreach ($item->subcategory as $subCategory)
                    <li><a href="{{ route('frontend.home') }}#cat-{{ $item->id }}">{{ $subCategory->name }}</a></li>
                    @endforeach
                </ul>
            </li>
            @endforeach
        </ul>
    </div><!-- end off-canvas-menu -->
    <div class="mobile-search-form">
        <div class="d-flex align-items-center">
            <form method="post" class="flex-grow-1 mr-3">
                <div class="form-group mb-0">
                    <input class="form-control form--control pl-3" type="text" name="search" placeholder="Search for anything">
                    <span class="la la-search search-icon"></span>
                </div>
            </form>
            <div class="search-bar-close icon-element icon-element-sm shadow-sm">
                <i class="la la-times"></i>
            </div><!-- end off-canvas-menu-close -->
        </div>
    </div><!-- end mobile-search-form -->
    <div class="body-overlay"></div>
</header>