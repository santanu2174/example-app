
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Aduca -  Education HTML Template</title>

   @include('frontened.pages.users.section.link')
</head>
<body>

<!-- start cssload-loader -->
<div class="preloader">
    <div class="loader">
        <svg class="spinner" viewBox="0 0 50 50">
            <circle class="path" cx="25" cy="25" r="20" fill="none" stroke-width="5"></circle>
        </svg>
    </div>
</div>
<!-- end cssload-loader -->

@include('frontened.pages.users.header')

<!-- ================================
    START BREADCRUMB AREA
================================= -->
<section class="breadcrumb-area py-3 bg-white pattern-bg">
    <div class="container-fluid">
        <div class="breadcrumb-content">
            <div class="section-heading">
                <h2 class="section__title fs-35">My Courses</h2>
            </div><!-- end section-heading -->
            <ul class="nav nav-tabs generic-tab pt-30px" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('frontened.wishlist') ? '' : 'active' }}" id="all-course-tab" data-toggle="tab" href="#all-course" role="tab" aria-controls="all-course" aria-selected="{{ Route::is('frontened.wishlist') ? 'false' : 'true' }}">
                        All Courses
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="collections-tab" data-toggle="tab" href="#collections" role="tab" aria-controls="collections" aria-selected="true">
                        Collections
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('frontened.wishlist') ? 'active' : '' }}" id="wishlist-tab" data-toggle="tab" href="#wishlist" role="tab" aria-controls="wishlist" aria-selected="{{ Route::is('frontened.wishlist') ? 'true' : 'false' }}">
                        Wishlist
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="archived-tab" data-toggle="tab" href="#archived" role="tab" aria-controls="archived" aria-selected="false">
                        Archived
                    </a>
                </li>
            </ul>
        </div><!-- end breadcrumb-content -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->
<!-- ================================
    END BREADCRUMB AREA
================================= -->

<!-- ================================
       START MY COURSES
================================= -->
<section class="my-courses-area pt-20px pb-50px">
    <div class="container-fluid">
        <div class="my-course-content-wrap">
            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade {{ Route::is('frontened.wishlist') ? '' : 'show active' }}" id="all-course" role="tabpanel" aria-labelledby="all-course-tab">
                    <div class="my-course-body">
                        <div class="alert alert-info alert-dismissible fade show course-alert-info" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="la la-users fs-40"></i> <a href="invite.html" class="alert-link font-weight-medium pl-4">Share Aduca with friends</a>
                            </div>
                            <button type="button" class="close fs-20" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true" class="la la-times"></span>
                            </button>
                        </div><!-- end alert -->
                        <div class="my-course-filter-wrap d-flex align-items-center pt-2">
                            <div class="my-course-filter-item my-course-sort-by-content">
                                <span class="fs-14 font-weight-semi-bold">Sort by</span>
                                <div class="select-container w-100 pt-2">
                                    <select class="select-container-select">
                                        <option value="0" selected="">Recently Accessed</option>
                                        <option value="1">Recently Enrolled</option>
                                        <option value="2">Title: A-to-Z</option>
                                        <option value="3">Title: Z-to-A</option>
                                        <option value="4">Completion: 0% to 100%</option>
                                        <option value="5">Completion: 100% to 0%</option>
                                    </select>
                                </div>
                            </div><!-- end my-course-filter-item -->
                            <div class="my-course-filter-item my-course-filter-by-content">
                                <span class="fs-14 font-weight-semi-bold">Filter by</span>
                                <div class="my-course-filter-by-content-inner d-flex align-items-center pt-2">
                                    <div class="select-container">
                                        <select class="select-container-select">
                                            <option value="0" selected="">Categories</option>
                                            <option value="1">Favorites</option>
                                            <option value="2">Archived</option>
                                            <option value="3">All Categories</option>
                                            <option value="4">Development</option>
                                            <option value="5">Design</option>
                                            <option value="6">Business</option>
                                            <option value="7">Marketing</option>
                                            <option value="8">IT & Software</option>
                                            <option value="9">Finance & Accounting</option>
                                            <option value="10">Personal Development</option>
                                            <option value="11">Office Productivity</option>
                                            <option value="12">Teaching & Academics</option>
                                            <option value="13">Lifestyle</option>
                                            <option value="14">Aduca Free Resource Center</option>
                                        </select>
                                    </div>
                                    <div class="select-container">
                                        <select class="select-container-select">
                                            <option value="0" selected="">Progress</option>
                                            <option value="1">Not Started</option>
                                            <option value="2">In Progress</option>
                                            <option value="3">Completed</option>
                                        </select>
                                    </div>
                                    <div class="select-container">
                                        <select class="select-container-select">
                                            <option selected>All Instructor</option>
                                            <option value="1">Aduca Instructor Team</option>
                                            <option value="1">Aatef Jaberi</option>
                                            <option value="2">Abdul Wali</option>
                                            <option value="3">Abhay Talreja</option>
                                            <option value="4">Akshay Goel</option>
                                            <option value="5">Al Sweigart</option>
                                            <option value="6">Alagappan K</option>
                                            <option value="7">Bluelime Learning Solutions</option>
                                            <option value="8">Boris Paskhaver</option>
                                            <option value="9">Brent Dalley</option>
                                            <option value="10">Brian Jackson</option>
                                            <option value="11">Bruce Chamoff</option>
                                            <option value="12">Carl Heaton</option>
                                            <option value="13">Chad Tennant</option>
                                            <option value="14">Chris Lele</option>
                                            <option value="15">Daniel Kalish</option>
                                            <option value="16">Daniel White</option>
                                            <option value="17">Darrel Wilson</option>
                                            <option value="18">EDUmobile Academy</option>
                                            <option value="19">Eduonix Learning Solutions</option>
                                            <option value="20">Eduonix-Tech</option>
                                            <option value="21">Ermin Kreponic</option>
                                            <option value="22">Fahad Chaudhry</option>
                                            <option value="23">Federico Fort</option>
                                            <option value="24">Frahaan Hussain</option>
                                            <option value="25">Gabriel Both</option>
                                            <option value="26">Gandhi Kumarasamy Sezhian</option>
                                            <option value="27">Hayley - Creative Mind Ch</option>
                                            <option value="28">Hussein Al Rubaye</option>
                                            <option value="29">Infinite Skills</option>
                                            <option value="30">Irfan Dayan</option>
                                            <option value="31">James Canzanella</option>
                                            <option value="32">James G</option>
                                            <option value="33">Kawser Ahmed</option>
                                            <option value="34">Kraig Mathias</option>
                                            <option value="35">Krisztina Rudnay</option>
                                            <option value="36">Laurence Svekis</option>
                                            <option value="37">Lawrence Kim</option>
                                            <option value="17">M Darwish</option>
                                            <option value="38">Maggie Osama</option>
                                            <option value="39">Nader Hantash</option>
                                            <option value="40">Naeem Hussain</option>
                                            <option value="41">Phil Ebiner</option>
                                            <option value="42">Rufeena Jones S</option>
                                            <option value="43">Richard Miles</option>
                                            <option value="44">Sandor Kiss</option>
                                            <option value="45">Saranya Srinidhi</option>
                                            <option value="46">Think Forward Online Training</option>
                                            <option value="47">Tim Sharp</option>
                                            <option value="48">Usman Raoof</option>
                                            <option value="49">Victoria White</option>
                                            <option value="50">Wayne Walker</option>
                                            <option value="51">Yohann Taieb</option>
                                            <option value="52">Zac Johnson</option>
                                            <option value="53">Zach Miller</option>
                                        </select>
                                    </div>
                                    <div class="reset-btn-box">
                                        <button class="btn text-gray" type="button">Reset</button>
                                    </div>
                                </div>
                            </div><!-- end my-course-filter-item -->
                            <div class="my-course-filter-item my-course-search-content">
                                <span class="fs-14 font-weight-semi-bold">Search</span>
                                <form method="post" class="pt-2">
                                    <div class="input-group mb-0">
                                        <input class="form-control form--control form--control-gray pl-3" type="text" name="search" placeholder="Search courses">
                                        <div class="input-group-append">
                                            <button class="btn theme-btn shadow-none"><i class="la la-search"></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div><!-- end my-course-filter-item -->
                        </div>
                        <div class="my-course-cards pt-40px">
                            <div class="row">
                                @foreach($orders as $item)
                                <div class="col-lg-4 responsive-column-half">
                                    <div class="card card-item">
                                        <div class="card-image">
                                            <a href="{{ route('lesson.details', $item->course->id) }}" class="d-block">
                                                <img class="card-img-top lazy" src="{{ asset($item->course->course_image) }}" alt="Card image cap">
                                                <div class="play-button">
                                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                        <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                </div>
                                            </a>
                                        </div><!-- end card-image -->
                                        <div class="card-body">
                                            <h5 class="card-title"><a href="{{ route('lesson.details', $item->course->id) }}">{{ $item->course->course_name }}</a></h5>
                                            <p class="card-text lh-22 pt-2"><a href="#">{{ $item->course->instructor->name }}</a><span>, {{ $item->course->instructor->job_title ?? 'Instructor' }}</span></p>
                                            <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                <p class="skillbar-title">Complete:</p>
                                                <div class="skillbar-box">
                                                    <div class="skillbar skillbar-skillbar-2" data-percent="0%">
                                                        <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                    </div><!-- End Skill Bar -->
                                                </div>
                                                <div class="skill-bar-percent">0%</div>
                                            </div><!-- end my-course-progress-bar-wrap -->
                                            <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                <div class="review-stars">
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                </div>
                                                <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                            </div><!-- end rating-wrap -->
                                        </div><!-- end card-body -->
                                    </div><!-- end card -->
                                </div><!-- end col-lg-4 -->
                                @endforeach
                            </div><!-- end row -->

                            <div class="text-center pt-3">
                                <nav aria-label="Page navigation example" class="pagination-box">
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Previous">
                                                <span aria-hidden="true"><i class="la la-arrow-left"></i></span>
                                                <span class="sr-only">Previous</span>
                                            </a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#" aria-label="Next">
                                                <span aria-hidden="true"><i class="la la-arrow-right"></i></span>
                                                <span class="sr-only">Next</span>
                                            </a>
                                        </li>
                                    </ul>
                                </nav>
                                <p class="fs-14 pt-2">Showing 1-6 of 56 results</p>
                            </div>
                        </div><!-- end my-course-cards -->
                    </div><!-- end my-course-body -->
                </div><!-- end tab-pane -->
                <div class="tab-pane fade" id="collections" role="tabpanel" aria-labelledby="collections-tab">
                    <div class="my-course-body">
                        <div class="my-collection-item">
                            <div class="my-course-info pb-40px">
                                <div class="d-flex align-items-center pb-2">
                                    <h3 class="fs-22 font-weight-semi-bold">Javascript</h3>
                                    <div class="my-course-info-action ml-2">
                                        <span class="la la-edit icon-element icon-element-xs cursor-pointer shadow-sm" data-toggle="modal" data-target="#editCollectionModal" title="Edit"></span>
                                        <span class="la la-trash icon-element icon-element-xs cursor-pointer shadow-sm" data-toggle="modal" data-target="#deleteModal" title="Delete"></span>
                                    </div>
                                </div>
                                <p>Leading the basics fundamentals</p>
                            </div><!-- end my-course-info -->
                            <div class="my-course-cards">
                                <div class="row">
                                    <div class="col-lg-4 responsive-column-half">
                                        <div class="card card-item">
                                            <div class="card-image">
                                                <a href="lesson-details.html" class="d-block">
                                                    <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img8.jpg" alt="Card image cap">
                                                    <div class="play-button">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                            <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                    </div>
                                                </a>
                                                <div class="course-badge-labels course--badge-labels">
                                                    <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                        <div class="dropdown">
                                                            <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="collectionMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="la la-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="collectionMenuLink">
                                                                <a href="javascript:void(0)" class="dropdown-item">
                                                                    Remove from Collection
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end card-image -->
                                            <div class="card-body">
                                                <h5 class="card-title"><a href="lesson-details.html">The Complete Full-Stack JavaScript Course!</a></h5>
                                                <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                                <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                    <p class="skillbar-title">Complete:</p>
                                                    <div class="skillbar-box">
                                                        <div class="skillbar skillbar-skillbar-2" data-percent="70%">
                                                            <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                        </div><!-- End Skill Bar -->
                                                    </div>
                                                    <div class="skill-bar-percent">70%</div>
                                                </div><!-- end my-course-progress-bar-wrap -->
                                                <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                    <div class="review-stars">
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                    </div>
                                                    <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                                </div><!-- end rating-wrap -->
                                            </div><!-- end card-body -->
                                        </div><!-- end card -->
                                    </div><!-- end col-lg-4 -->
                                    <div class="col-lg-4 responsive-column-half">
                                        <div class="card card-item">
                                            <div class="card-image">
                                                <a href="lesson-details.html" class="d-block">
                                                    <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img9.jpg" alt="Card image cap">
                                                    <div class="play-button">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                            <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                    </div>
                                                </a>
                                                <div class="course-badge-labels course--badge-labels">
                                                    <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                        <div class="dropdown">
                                                            <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="collectionMenuLinkTwo" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="la la-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="collectionMenuLinkTwo">
                                                                <a href="javascript:void(0)" class="dropdown-item">
                                                                    Remove from Collection
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end card-image -->
                                            <div class="card-body">
                                                <h5 class="card-title"><a href="lesson-details.html">Modern JavaScript From The Beginning</a></h5>
                                                <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                                <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                    <p class="skillbar-title">Complete:</p>
                                                    <div class="skillbar-box">
                                                        <div class="skillbar skillbar-skillbar-2" data-percent="0%">
                                                            <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                        </div><!-- End Skill Bar -->
                                                    </div>
                                                    <div class="skill-bar-percent">0%</div>
                                                </div><!-- end my-course-progress-bar-wrap -->
                                                <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                    <div class="review-stars">
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                    </div>
                                                    <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                                </div><!-- end rating-wrap -->
                                            </div><!-- end card-body -->
                                        </div><!-- end card -->
                                    </div><!-- end col-lg-4 -->
                                    <div class="col-lg-4 responsive-column-half">
                                        <div class="card card-item">
                                            <div class="card-image">
                                                <a href="lesson-details.html" class="d-block">
                                                    <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img10.jpg" alt="Card image cap">
                                                    <div class="play-button">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                            <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                    </div>
                                                </a>
                                                <div class="course-badge-labels course--badge-labels">
                                                    <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                        <div class="dropdown">
                                                            <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="collectionMenuLinkThree" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="la la-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="collectionMenuLinkThree">
                                                                <a href="javascript:void(0)" class="dropdown-item">
                                                                    Remove from Collection
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end card-image -->
                                            <div class="card-body">
                                                <h5 class="card-title"><a href="lesson-details.html">The Complete JavaScript Course 2020: Build Real Projects!</a></h5>
                                                <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                                <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                    <p class="skillbar-title">Complete:</p>
                                                    <div class="skillbar-box">
                                                        <div class="skillbar skillbar-skillbar-2" data-percent="0%">
                                                            <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                        </div><!-- End Skill Bar -->
                                                    </div>
                                                    <div class="skill-bar-percent">0%</div>
                                                </div><!-- end my-course-progress-bar-wrap -->
                                                <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                    <div class="review-stars">
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                    </div>
                                                    <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                                </div><!-- end rating-wrap -->
                                            </div><!-- end card-body -->
                                        </div><!-- end card -->
                                    </div><!-- end col-lg-4 -->
                                </div><!-- end row -->
                            </div><!-- end my-course-cards -->
                        </div><!-- end my-collection-item -->
                        <div class="my-collection-item">
                            <div class="my-course-info pb-40px">
                                <div class="d-flex align-items-center pb-2">
                                    <h3 class="fs-22 font-weight-semi-bold">Business</h3>
                                    <div class="my-course-info-action ml-2">
                                        <span class="la la-edit icon-element icon-element-xs cursor-pointer shadow-sm" data-toggle="modal" data-target="#editCollectionModal" title="Edit"></span>
                                        <span class="la la-trash icon-element icon-element-xs cursor-pointer shadow-sm" data-toggle="modal" data-target="#deleteModal" title="Delete"></span>
                                    </div>
                                </div>
                                <p>Leading the basics fundamentals</p>
                            </div><!-- end my-course-info -->
                            <div class="my-course-cards">
                                <div class="row">
                                    <div class="col-lg-4 responsive-column-half">
                                        <div class="card card-item">
                                            <div class="card-image">
                                                <a href="lesson-details.html" class="d-block">
                                                    <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img11.jpg" alt="Card image cap">
                                                    <div class="play-button">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                            <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                    </div>
                                                </a>
                                                <div class="course-badge-labels course--badge-labels">
                                                    <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                        <div class="dropdown">
                                                            <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="collectionMenuLinkFour" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="la la-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="collectionMenuLinkFour">
                                                                <a href="javascript:void(0)" class="dropdown-item">
                                                                    Remove from Collection
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end card-image -->
                                            <div class="card-body">
                                                <h5 class="card-title"><a href="lesson-details.html">An Entire MBA in 1 Course:Award Winning Business School Prof</a></h5>
                                                <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                                <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                    <p class="skillbar-title">Complete:</p>
                                                    <div class="skillbar-box">
                                                        <div class="skillbar skillbar-skillbar-2" data-percent="70%">
                                                            <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                        </div><!-- End Skill Bar -->
                                                    </div>
                                                    <div class="skill-bar-percent">70%</div>
                                                </div><!-- end my-course-progress-bar-wrap -->
                                                <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                    <div class="review-stars">
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                    </div>
                                                    <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                                </div><!-- end rating-wrap -->
                                            </div><!-- end card-body -->
                                        </div><!-- end card -->
                                    </div><!-- end col-lg-4 -->
                                    <div class="col-lg-4 responsive-column-half">
                                        <div class="card card-item">
                                            <div class="card-image">
                                                <a href="lesson-details.html" class="d-block">
                                                    <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img12.jpg" alt="Card image cap">
                                                    <div class="play-button">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                            <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                    </div>
                                                </a>
                                                <div class="course-badge-labels course--badge-labels">
                                                    <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                        <div class="dropdown">
                                                            <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="collectionMenuLinkFive" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="la la-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="collectionMenuLinkFive">
                                                                <a href="javascript:void(0)" class="dropdown-item">
                                                                    Remove from Collection
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end card-image -->
                                            <div class="card-body">
                                                <h5 class="card-title"><a href="lesson-details.html">The Complete Financial Analyst Course 2020</a></h5>
                                                <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                                <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                    <p class="skillbar-title">Complete:</p>
                                                    <div class="skillbar-box">
                                                        <div class="skillbar skillbar-skillbar-2" data-percent="0%">
                                                            <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                        </div><!-- End Skill Bar -->
                                                    </div>
                                                    <div class="skill-bar-percent">0%</div>
                                                </div><!-- end my-course-progress-bar-wrap -->
                                                <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                    <div class="review-stars">
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                    </div>
                                                    <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                                </div><!-- end rating-wrap -->
                                            </div><!-- end card-body -->
                                        </div><!-- end card -->
                                    </div><!-- end col-lg-4 -->
                                    <div class="col-lg-4 responsive-column-half">
                                        <div class="card card-item">
                                            <div class="card-image">
                                                <a href="lesson-details.html" class="d-block">
                                                    <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img13.jpg" alt="Card image cap">
                                                    <div class="play-button">
                                                        <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                            <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                    </div>
                                                </a>
                                                <div class="course-badge-labels course--badge-labels">
                                                    <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                        <div class="dropdown">
                                                            <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="collectionMenuLinkSix" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                <i class="la la-ellipsis-v"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="collectionMenuLinkSix">
                                                                <a href="javascript:void(0)" class="dropdown-item">
                                                                    Remove from Collection
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end card-image -->
                                            <div class="card-body">
                                                <h5 class="card-title"><a href="lesson-details.html">Ninja Writing: The Four Levels Of Writing Mastery</a></h5>
                                                <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                                <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                    <p class="skillbar-title">Complete:</p>
                                                    <div class="skillbar-box">
                                                        <div class="skillbar skillbar-skillbar-2" data-percent="0%">
                                                            <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                        </div><!-- End Skill Bar -->
                                                    </div>
                                                    <div class="skill-bar-percent">0%</div>
                                                </div><!-- end my-course-progress-bar-wrap -->
                                                <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                    <div class="review-stars">
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                        <span class="la la-star-o"></span>
                                                    </div>
                                                    <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                                </div><!-- end rating-wrap -->
                                            </div><!-- end card-body -->
                                        </div><!-- end card -->
                                    </div><!-- end col-lg-4 -->
                                </div><!-- end row -->
                            </div><!-- end my-course-cards -->
                        </div><!-- end my-collection-item -->
                    </div><!-- end my-course-body -->
                </div><!-- end tab-pane -->
                <div class="tab-pane fade {{ Route::is('frontened.wishlist') ? 'show active' : '' }}" id="wishlist" role="tabpanel" aria-labelledby="wishlist-tab">
                    <div class="my-course-body">
                        <div class="my-course-info pb-40px d-flex flex-wrap align-items-center justify-content-between">
                            <h3 class="fs-22 font-weight-semi-bold">My wishlist</h3>
                            <form method="post">
                                <div class="input-group">
                                    <input class="form-control form--control form--control-gray pl-3" type="text" name="search" placeholder="Search courses">
                                    <div class="input-group-append">
                                        <button class="btn theme-btn shadow-none"><i class="la la-search"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div><!-- end my-course-info -->
                        <div class="my-course-cards">
                            <div class="row">
                                @forelse($wishlists ?? [] as $wishlist)
                                <div class="col-lg-4 responsive-column-half">
                                    <div class="card card-item">
                                        <div class="card-image">
                                            <a href="{{ route('course.details', [$wishlist->course->id, $wishlist->course->course_name_slug]) }}" class="d-block">
                                                <img class="card-img-top" src="{{ asset($wishlist->course->course_image) }}" alt="{{ $wishlist->course->course_name }}">
                                            </a>
                                            @if($wishlist->course->bestseller || $wishlist->course->discount_price)
                                            <div class="course-badge-labels">
                                                @if($wishlist->course->bestseller)
                                                <div class="course-badge">Bestseller</div>
                                                @endif
                                                @if($wishlist->course->discount_price)
                                                <div class="course-badge blue">-{{ round((($wishlist->course->selling_price - $wishlist->course->discount_price) / $wishlist->course->selling_price) * 100) }}%</div>
                                                @endif
                                            </div>
                                            @endif
                                        </div><!-- end card-image -->
                                        <div class="card-body">
                                            <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{ $wishlist->course->label ?? 'All Levels' }}</h6>
                                            <h5 class="card-title"><a href="{{ route('course.details', [$wishlist->course->id, $wishlist->course->course_name_slug]) }}">{{ $wishlist->course->course_name }}</a></h5>
                                            <p class="card-text"><a href="#">{{ $wishlist->course->instructor->name ?? 'Instructor' }}</a></p>
                                            <div class="rating-wrap d-flex align-items-center py-2">
                                                <div class="review-stars">
                                                    <span class="rating-number">4.4</span>
                                                    <span class="la la-star"></span>
                                                    <span class="la la-star"></span>
                                                    <span class="la la-star"></span>
                                                    <span class="la la-star"></span>
                                                    <span class="la la-star-o"></span>
                                                </div>
                                                <span class="rating-total pl-1">(20,230)</span>
                                            </div><!-- end rating-wrap -->
                                            <div class="d-flex justify-content-between align-items-center">
                                                @if($wishlist->course->discount_price)
                                                <p class="card-price text-black font-weight-bold">${{ $wishlist->course->discount_price }} <span class="before-price font-weight-medium">${{ $wishlist->course->selling_price }}</span></p>
                                                @else
                                                <p class="card-price text-black font-weight-bold">${{ $wishlist->course->selling_price }}</p>
                                                @endif
                                                <div class="icon-element icon-element-sm shadow-sm cursor-pointer" onclick="removeFromWishlist({{ $wishlist->id }})" title="Remove from Wishlist"><i class="la la-heart" style="color: red;"></i></div>
                                            </div>
                                        </div><!-- end card-body -->
                                    </div><!-- end card -->
                                </div><!-- end col-lg-4 -->
                                @empty
                                <div class="col-lg-12">
                                    <div class="card card-item text-center p-5">
                                        <i class="la la-heart-o" style="font-size: 80px; color: #ccc;"></i>
                                        <h4 class="mt-3">Your wishlist is empty</h4>
                                        <p class="text-muted">Start adding courses to your wishlist!</p>
                                        <a href="{{ route('frontend.home') }}" class="btn theme-btn mt-3">Browse Courses</a>
                                    </div>
                                </div>
                                @endforelse
                            </div><!-- end row -->
                        </div><!-- end my-course-cards -->
                    </div><!-- end my-course-body -->
                </div><!-- end tab-pane -->
                <div class="tab-pane fade" id="archived" role="tabpanel" aria-labelledby="archived-tab">
                    <div class="my-course-body">
                        <div class="my-course-info pb-40px">
                            <h3 class="fs-22 font-weight-semi-bold">My archives</h3>
                        </div><!-- end my-course-info -->
                        <div class="my-course-cards">
                            <div class="row">
                                <div class="col-lg-4 responsive-column-half">
                                    <div class="card card-item">
                                        <div class="card-image">
                                            <a href="lesson-details.html" class="d-block">
                                                <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img8.jpg" alt="Card image cap">
                                                <div class="play-button">
                                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                        <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                </div>
                                            </a>
                                            <div class="course-badge-labels course--badge-labels">
                                                <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                    <div class="dropdown">
                                                        <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="archiveMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="la la-ellipsis-v"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="archiveMenuLink">
                                                            <a href="javascript:void(0)" class="dropdown-item d-flex align-items-center justify-content-between">
                                                                <span>Unarchive</span>
                                                                <i class="la la-archive"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- end card-image -->
                                        <div class="card-body">
                                            <h5 class="card-title"><a href="lesson-details.html">The Complete Full-Stack JavaScript Course!</a></h5>
                                            <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                            <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                <p class="skillbar-title">Complete:</p>
                                                <div class="skillbar-box">
                                                    <div class="skillbar skillbar-skillbar-2" data-percent="70%">
                                                        <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                    </div><!-- End Skill Bar -->
                                                </div>
                                                <div class="skill-bar-percent">70%</div>
                                            </div><!-- end my-course-progress-bar-wrap -->
                                            <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                <div class="review-stars">
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                </div>
                                                <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                            </div><!-- end rating-wrap -->
                                        </div><!-- end card-body -->
                                    </div><!-- end card -->
                                </div><!-- end col-lg-4 -->
                                <div class="col-lg-4 responsive-column-half">
                                    <div class="card card-item">
                                        <div class="card-image">
                                            <a href="lesson-details.html" class="d-block">
                                                <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img9.jpg" alt="Card image cap">
                                                <div class="play-button">
                                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                        <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                </div>
                                            </a>
                                            <div class="course-badge-labels course--badge-labels">
                                                <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                    <div class="dropdown">
                                                        <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="archiveMenuLinkTwo" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="la la-ellipsis-v"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="archiveMenuLinkTwo">
                                                            <a href="javascript:void(0)" class="dropdown-item d-flex align-items-center justify-content-between">
                                                                <span>Unarchive</span>
                                                                <i class="la la-archive"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- end card-image -->
                                        <div class="card-body">
                                            <h5 class="card-title"><a href="lesson-details.html">Modern JavaScript From The Beginning</a></h5>
                                            <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                            <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                <p class="skillbar-title">Complete:</p>
                                                <div class="skillbar-box">
                                                    <div class="skillbar skillbar-skillbar-2" data-percent="0%">
                                                        <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                    </div><!-- End Skill Bar -->
                                                </div>
                                                <div class="skill-bar-percent">0%</div>
                                            </div><!-- end my-course-progress-bar-wrap -->
                                            <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                <div class="review-stars">
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                </div>
                                                <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                            </div><!-- end rating-wrap -->
                                        </div><!-- end card-body -->
                                    </div><!-- end card -->
                                </div><!-- end col-lg-4 -->
                                <div class="col-lg-4 responsive-column-half">
                                    <div class="card card-item">
                                        <div class="card-image">
                                            <a href="lesson-details.html" class="d-block">
                                                <img class="card-img-top lazy" src="images/img-loading.png" data-src="images/img10.jpg" alt="Card image cap">
                                                <div class="play-button">
                                                    <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" xml:space="preserve">
                                                                <style type="text/css">
                                                                    .st0{opacity:0.6; fill:#000000; border-radius: 100px;}
                                                                    .st1{fill:#FFFFFF;}
                                                                </style>
                                                        <g>
                                                                <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                                                </g>
                                                            </svg>
                                                </div>
                                            </a>
                                            <div class="course-badge-labels course--badge-labels">
                                                <div class="generic-action-wrap generic--action-wrap generic--action-wrap-2">
                                                    <div class="dropdown">
                                                        <a class="action-btn bg-white text-gray dropdown-btn" href="#" role="button" id="archiveMenuLinkThree" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="la la-ellipsis-v"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-wrap" aria-labelledby="archiveMenuLinkThree">
                                                            <a href="javascript:void(0)" class="dropdown-item d-flex align-items-center justify-content-between">
                                                                <span>Unarchive</span>
                                                                <i class="la la-archive"></i>
                                                            </a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div><!-- end card-image -->
                                        <div class="card-body">
                                            <h5 class="card-title"><a href="lesson-details.html">The Complete JavaScript Course 2020: Build Real Projects!</a></h5>
                                            <p class="card-text lh-22 pt-2"><a href="teacher-detail.html">Jose Portilla</a><span>, Software Engineer and Developer</span></p>
                                            <div class="my-course-progress-bar-wrap d-flex flex-wrap align-items-center mt-3 position-relative">
                                                <p class="skillbar-title">Complete:</p>
                                                <div class="skillbar-box">
                                                    <div class="skillbar skillbar-skillbar-2" data-percent="0%">
                                                        <div class="skillbar-bar skillbar--bar-2 bg-1"></div>
                                                    </div><!-- End Skill Bar -->
                                                </div>
                                                <div class="skill-bar-percent">0%</div>
                                            </div><!-- end my-course-progress-bar-wrap -->
                                            <div class="rating-wrap d-flex align-items-center justify-content-between pt-3">
                                                <div class="review-stars">
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                    <span class="la la-star-o"></span>
                                                </div>
                                                <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent" data-toggle="modal" data-target="#ratingModal">Leave a rating</a>
                                            </div><!-- end rating-wrap -->
                                        </div><!-- end card-body -->
                                    </div><!-- end card -->
                                </div><!-- end col-lg-4 -->
                            </div><!-- end row -->
                        </div><!-- end my-course-cards -->
                    </div><!-- end my-course-body -->
                </div><!-- end tab-pane -->
            </div><!-- end tab-content -->
        </div>
    </div><!-- end container -->
</section><!-- end my-courses-area -->
<!-- ================================
       START MY COURSES
================================= -->

<!--======================================
        START CTA AREA
======================================-->
<section class="cta-area py-5 bg-gray position-relative overflow-hidden">
    <span class="stroke-shape stroke-shape-1"></span>
    <span class="stroke-shape stroke-shape-2"></span>
    <span class="stroke-shape stroke-shape-3"></span>
    <span class="stroke-shape stroke-shape-4"></span>
    <span class="stroke-shape stroke-shape-5"></span>
    <span class="stroke-shape stroke-shape-6"></span>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="cta-content-wrap">
                    <h3 class="fs-20 font-weight-semi-bold lh-28">Top companies choose <a href="for-business.html" class="text-color hover-underline">Aduca for Business</a> to build in-demand career skills.</h3>
                </div>
            </div><!-- end col-lg-6 -->
            <div class="col-lg-6">
                <div class="client-logo-wrap text-right">
                    <a href="#" class="client-logo-item client--logo-item-2 pr-3"><img src="images/sponsor-img.png" alt="brand image"></a>
                    <a href="#" class="client-logo-item client--logo-item-2 pr-3"><img src="images/sponsor-img2.png" alt="brand image"></a>
                    <a href="#" class="client-logo-item client--logo-item-2 pr-3"><img src="images/sponsor-img3.png" alt="brand image"></a>
                </div><!-- end client-logo-wrap -->
            </div><!-- end col-lg-6 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end cta-area -->
<!--======================================
        END CTA AREA
======================================-->

@include('frontened.section.footer')

<!-- start scroll top -->
<div id="scroll-top">
    <i class="la la-arrow-up" title="Go top"></i>
</div>
<!-- end scroll top -->

<!-- Modal -->
<div class="modal fade modal-container" id="ratingModal" tabindex="-1" role="dialog" aria-labelledby="ratingModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-gray">
                <div class="pr-2">
                    <h5 class="modal-title fs-19 font-weight-semi-bold lh-24" id="ratingModalTitle">
                        How would you rate this course?
                    </h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-times"></span>
                </button>
            </div><!-- end modal-header -->
            <div class="modal-body text-center py-5">
                <div class="leave-rating mt-5">
                    <input type="radio" name='rate' id="star5"/>
                    <label for="star5" class="fs-45"></label>
                    <input type="radio" name='rate' id="star4"/>
                    <label for="star4" class="fs-45"></label>
                    <input type="radio" name='rate' id="star3"/>
                    <label for="star3" class="fs-45"></label>
                    <input type="radio" name='rate' id="star2"/>
                    <label for="star2" class="fs-45"></label>
                    <input type="radio" name='rate' id="star1"/>
                    <label for="star1" class="fs-45"></label>
                    <div class="rating-result-text fs-20 pb-4"></div>
                </div><!-- end leave-rating -->
            </div><!-- end modal-body -->
        </div><!-- end modal-content -->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->

<!-- Modal -->
<div class="modal fade modal-container" id="shareModal" tabindex="-1" role="dialog" aria-labelledby="shareModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-gray">
                <h5 class="modal-title fs-19 font-weight-semi-bold" id="shareModalTitle">Share this course</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-times"></span>
                </button>
            </div><!-- end modal-header -->
            <div class="modal-body">
                <div class="copy-to-clipboard">
                    <span class="success-message">Copied!</span>
                    <div class="input-group">
                        <input type="text" class="form-control form--control copy-input pl-3" value="https://www.aduca.com/share/101WxMB0oac1hVQQ==/">
                        <div class="input-group-append">
                            <button class="btn theme-btn theme-btn-sm copy-btn shadow-none"><i class="la la-copy mr-1"></i> Copy</button>
                        </div>
                    </div>
                </div><!-- end copy-to-clipboard -->
            </div><!-- end modal-body -->
            <div class="modal-footer justify-content-center border-top-gray">
                <ul class="social-icons social-icons-styled">
                    <li><a href="#" class="facebook-bg"><i class="la la-facebook"></i></a></li>
                    <li><a href="#" class="twitter-bg"><i class="la la-twitter"></i></a></li>
                    <li><a href="#" class="instagram-bg"><i class="la la-instagram"></i></a></li>
                </ul>
            </div><!-- end modal-footer -->
        </div><!-- end modal-content-->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->

<!-- Modal -->
<div class="modal fade modal-container" id="createNewCollectionModal" tabindex="-1" role="dialog" aria-labelledby="createNewCollectionModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-gray">
                <div class="pr-2">
                    <h5 class="modal-title fs-19 font-weight-semi-bold lh-24" id="createNewCollectionModalTitle">Create new collection</h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-times"></span>
                </button>
            </div><!-- end modal-header -->
            <div class="modal-body">
                <form action="#">
                    <div class="input-box">
                        <label class="label-text">Collection Title</label>
                        <div class="form-group">
                            <input class="form-control form--control pl-3" type="text" name="text" placeholder="Name your collection e.g. HTML skills">
                        </div>
                    </div>
                    <div class="input-box">
                        <label class="label-text">Description</label>
                        <div class="form-group">
                            <textarea class="form-control form--control pl-3" name="message" rows="5" placeholder="Why are you creating this collection? e.g. To start a new business, To get a new job, To become a web developer"></textarea>
                        </div>
                    </div>
                    <div class="btn-box text-right pt-2">
                        <button type="button" class="btn font-weight-medium mr-3" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn theme-btn theme-btn-sm lh-30">Create <i class="la la-arrow-right icon ml-1"></i></button>
                    </div>
                </form>
            </div><!-- end modal-body -->
        </div><!-- end modal-content -->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->

<!-- Modal -->
<div class="modal fade modal-container" id="editCollectionModal" tabindex="-1" role="dialog" aria-labelledby="editCollectionModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-gray">
                <div class="pr-2">
                    <h5 class="modal-title fs-19 font-weight-semi-bold lh-24" id="editCollectionModalTitle">Edit your collection</h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-times"></span>
                </button>
            </div><!-- end modal-header -->
            <div class="modal-body">
                <form action="#">
                    <div class="input-box">
                        <label class="label-text">Collection Title</label>
                        <div class="form-group">
                            <input class="form-control form--control pl-3" type="text" name="text" value="Javascript">
                        </div>
                    </div>
                    <div class="input-box">
                        <label class="label-text">Description</label>
                        <div class="form-group">
                            <textarea class="form-control form--control pl-3" name="message" rows="5">Leading the basics fundamentals</textarea>
                        </div>
                    </div>
                    <div class="btn-box text-right pt-2">
                        <button type="button" class="btn font-weight-medium mr-3" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn theme-btn theme-btn-sm lh-30">Save Changes <i class="la la-arrow-right icon ml-1"></i></button>
                    </div>
                </form>
            </div><!-- end modal-body -->
        </div><!-- end modal-content -->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->

<!-- Modal -->
<div class="modal fade modal-container" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="la la-exclamation-circle fs-60 text-warning"></span>
                <h4 class="modal-title fs-19 font-weight-semi-bold pt-2 pb-1" id="deleteModalTitle">Please Confirm</h4>
                <p>Are you sure you want to delete your collection? Your courses will still be available in "All Courses".</p>
                <div class="btn-box pt-4">
                    <button type="button" class="btn font-weight-medium mr-3" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn theme-btn theme-btn-sm lh-30">Ok, Delete</button>
                </div>
            </div><!-- end modal-body -->
        </div><!-- end modal-content -->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->


@include('frontened.pages.users.section.script')
</body>
</html>