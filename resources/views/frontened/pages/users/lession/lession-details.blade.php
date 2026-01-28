<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Aduca -  Education HTML Template</title>

    <!-- Google fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" sizes="16x16" href="{{ asset('frontened/images/favicon.png') }}">

    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('frontened/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/line-awesome.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/bootstrap-select.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/fancybox.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/animated-headline.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/plyr.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/jquery-te-1.4.0.css') }}">
    <link rel="stylesheet" href="{{ asset('frontened/css/style.css') }}">
    <!-- end inject -->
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

<!--======================================
        START HEADER AREA
    ======================================-->
<section class="header-menu-area">
    <div class="header-menu-content bg-dark">
        <div class="container-fluid">
            <div class="main-menu-content d-flex align-items-center">
                <div class="logo-box logo--box">
                    <div class="theme-picker d-flex align-items-center">
                        <button class="theme-picker-btn dark-mode-btn" title="Dark mode">
                            <svg class="svg-icon-color-white" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                            </svg>
                        </button>
                        <button class="theme-picker-btn light-mode-btn" title="Light mode">
                            <svg viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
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
                </div><!-- end logo-box -->
                <div class="course-dashboard-header-title pl-4">
                    <a href="{{ url('course/details/'.$course->id.'/'.$course->course_name_slug) }}" class="text-white fs-15">{{ $course->course_name }}</a>
                </div><!-- end course-dashboard-header-title -->
                <div class="menu-wrapper ml-auto">
                    <div class="theme-picker d-flex align-items-center mr-3">
                        <button class="theme-picker-btn dark-mode-btn" title="Dark mode">
                            <svg class="svg-icon-color-white" viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
                            </svg>
                        </button>
                        <button class="theme-picker-btn light-mode-btn" title="Light mode">
                            <svg viewBox="0 0 24 24" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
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
                    <div class="nav-right-button d-flex align-items-center">
                        <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent lh-26 text-white mr-2" data-toggle="modal" data-target="#ratingModal"><i class="la la-star mr-1"></i> leave a rating</a>
                        <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent lh-26 text-white mr-2" data-toggle="modal" data-target="#shareModal"><i class="la la-share mr-1"></i> share</a>
                        <div class="generic-action-wrap generic--action-wrap">
                            <div class="dropdown">
                                <a class="action-btn" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="la la-ellipsis-v"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLink">
                                    <a class="dropdown-item" href="#">Favorite this course</a>
                                    <a class="dropdown-item" href="#">Archive this course</a>
                                    <a class="dropdown-item" href="#">Gift this course</a>
                                </div>
                            </div>
                        </div>
                    </div><!-- end nav-right-button -->
                </div><!-- end menu-wrapper -->
            </div><!-- end row -->
        </div><!-- end container-fluid -->
    </div><!-- end header-menu-content -->
</section><!-- end header-menu-area -->
<!--======================================
        END HEADER AREA
======================================-->

<!--======================================
        START COURSE-DASHBOARD
======================================-->
<section class="course-dashboard">
    <div class="course-dashboard-wrap">
        <div class="course-dashboard-container d-flex">
            <div class="course-dashboard-column">
                <div class="lecture-viewer-container">
                    <div class="lecture-video-item">
                        @if($currentLecture && $currentLecture->url)
                            @php
                                $videoUrl = $currentLecture->url;
                                $embedUrl = $videoUrl;
                                // Simple check to convert youtube watch to embed if needed, or extract ID
                                if(str_contains($videoUrl, 'youtube.com') || str_contains($videoUrl, 'youtu.be')) {
                                     $videoId = '';
                                     if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $videoUrl, $matches)) {
                                        $videoId = $matches[1];
                                     }
                                     if($videoId) {
                                        $embedUrl = "https://www.youtube.com/embed/" . $videoId;
                                     }
                                }
                            @endphp
                             <div class="plyr__video-embed" id="player">
                                <iframe
                                    src="{{ $embedUrl }}?origin=https://plyr.io&amp;iv_load_policy=3&amp;modestbranding=1&amp;playsinline=1&amp;showinfo=0&amp;rel=0&amp;enablejsapi=1"
                                    allowfullscreen
                                    allowtransparency
                                    allow="autoplay"
                                ></iframe>
                            </div>
                        @elseif($currentLecture && $currentLecture->video)
                            <video controls crossorigin playsinline id="player">
                                <source src="{{ asset($currentLecture->video) }}" type="video/mp4"/>
                            </video>
                        @endif
                    </div>
                    <div class="lecture-viewer-text-wrap">
                        <div class="lecture-viewer-text-content custom-scrollbar-styled">
                            <div class="lecture-viewer-text-body">
                                <h2 class="fs-24 font-weight-semi-bold pb-4">{{ $currentLecture->lecture_title ?? '' }}</h2>
                                <div class="lecture-viewer-content-detail">
                                    <div class="description">
                                        {!! $currentLecture->content ?? '' !!}
                                    </div>
                                    <div class="btn-box">
                                        <h3 class="fs-18 font-weight-semi-bold pb-3">Resources for this lecture</h3>
                                        <a href="#" class="btn theme-btn theme-btn-transparent"><i class="la la-file-zip-o mr-1"></i>Quick-start.zip</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- end lecture-viewer-container -->
                <div class="lecture-video-detail">
                    <div class="lecture-tab-body bg-gray p-4">
                        <ul class="nav nav-tabs generic-tab" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link" id="search-tab" data-toggle="tab" href="#search" role="tab" aria-controls="search" aria-selected="false">
                                    <i class="la la-search"></i>
                                </a>
                            </li>
                            <li class="nav-item mobile-menu-nav-item">
                                <a class="nav-link" id="course-content-tab" data-toggle="tab" href="#course-content" role="tab" aria-controls="course-content" aria-selected="false">
                                    Course Content
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" id="overview-tab" data-toggle="tab" href="#overview" role="tab" aria-controls="overview" aria-selected="true">
                                    Overview
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="question-and-ans-tab" data-toggle="tab" href="#question-and-ans" role="tab" aria-controls="question-and-ans" aria-selected="false">
                                    Question & Ans
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="announcements-tab" data-toggle="tab" href="#announcements" role="tab" aria-controls="announcements" aria-selected="false">
                                    Announcements
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="lecture-video-detail-body">
                        <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade" id="search" role="tabpanel" aria-labelledby="search-tab">
                                <div class="search-course-wrap pt-40px">
                                    <form action="#" class="pb-5">
                                        <div class="input-group">
                                            <input class="form-control form--control form--control-gray pl-3" type="text" name="search" placeholder="Search course content">
                                            <div class="input-group-append">
                                                <button class="btn theme-btn"><span class="la la-search"></span></button>
                                            </div>
                                        </div>
                                    </form>
                                    <div class="search-results-message text-center">
                                        <h3 class="fs-24 font-weight-semi-bold pb-1">Start a new search</h3>
                                        <p>To find captions, lectures or resources</p>
                                    </div>
                                </div><!-- end search-course-wrap -->
                            </div><!-- end tab-pane -->
                            <div class="tab-pane fade" id="course-content" role="tabpanel" aria-labelledby="course-content-tab">
                                <div class="mobile-course-menu pt-4">
                                    <div class="accordion generic-accordion generic--accordion" id="mobileCourseAccordionCourseExample">
                                        <div class="card">
                                            <div class="card-header" id="mobileCourseHeadingOne">
                                                <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#mobileCourseCollapseOne" aria-expanded="true" aria-controls="mobileCourseCollapseOne">
                                                    <i class="la la-angle-down"></i>
                                                    <i class="la la-angle-up"></i>
                                                    <span class="fs-15"> Section 1: Dive in and Discover After Effects</span>
                                                    <span class="course-duration">
                                                        <span>1/5</span>
                                                        <span>21min</span>
                                                    </span>
                                                </button>
                                            </div><!-- end card-header -->
                                            <div id="mobileCourseCollapseOne" class="collapse show" aria-labelledby="mobileCourseHeadingOne" data-parent="#mobileCourseAccordionCourseExample">
                                                <div class="card-body p-0">
                                                    <ul class="curriculum-sidebar-list">
                                                        <li class="course-item-link active">
                                                            <div class="course-item-content-wrap">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="mobileCourseCheckbox" required>
                                                                    <label class="custom-control-label custom--control-label" for="mobileCourseCheckbox"></label>
                                                                </div><!-- end custom-control -->
                                                                <div class="course-item-content">
                                                                    <h4 class="fs-15">1. Let's Have Fun - Seriously!</h4>
                                                                    <div class="courser-item-meta-wrap">
                                                                        <p class="course-item-meta"><i class="la la-play-circle"></i>2min</p>
                                                                    </div>
                                                                </div><!-- end course-item-content -->
                                                            </div><!-- end course-item-content-wrap -->
                                                        </li>
                                                        <li class="course-item-link">
                                                            <div class="course-item-content-wrap">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="mobileCourseCheckbox2" required>
                                                                    <label class="custom-control-label custom--control-label" for="mobileCourseCheckbox2"></label>
                                                                </div><!-- end custom-control -->
                                                                <div class="course-item-content">
                                                                    <h4 class="fs-15">2. A simple concept to get ahead</h4>
                                                                    <div class="courser-item-meta-wrap">
                                                                        <p class="course-item-meta"><i class="la la-play-circle"></i>2min</p>
                                                                    </div>
                                                                </div><!-- end course-item-content -->
                                                            </div><!-- end course-item-content-wrap -->
                                                        </li>
                                                        <li class="course-item-link active-resource">
                                                            <div class="course-item-content-wrap">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="mobileCourseCheckbox3" required>
                                                                    <label class="custom-control-label custom--control-label" for="mobileCourseCheckbox3"></label>
                                                                </div><!-- end custom-control -->
                                                                <div class="course-item-content">
                                                                    <h4 class="fs-15">3. Download your Footage for your Quick Start</h4>
                                                                    <div class="courser-item-meta-wrap">
                                                                        <p class="course-item-meta"><i class="la la-file"></i>2min</p>
                                                                        <div class="generic-action-wrap">
                                                                            <div class="dropdown">
                                                                                <a class="btn theme-btn theme-btn-sm theme-btn-transparent mt-1 fs-14 font-weight-medium" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                    <i class="la la-folder-open mr-1"></i> Resources<i class="la la-angle-down ml-1"></i>
                                                                                </a>
                                                                                <div class="dropdown-menu dropdown-menu-right">
                                                                                    <a class="dropdown-item" href="javascript:void(0)">
                                                                                        Section-Footage.zip
                                                                                    </a>
                                                                                </div>
                                                                            </div>
                                                                        </div><!-- end generic-action-wrap -->
                                                                    </div>
                                                                </div><!-- end course-item-content -->
                                                            </div><!-- end course-item-content-wrap -->
                                                        </li>
                                                        <li class="course-item-link">
                                                            <div class="course-item-content-wrap">
                                                                <div class="custom-control custom-checkbox">
                                                                    <input type="checkbox" class="custom-control-input" id="mobileCourseCheckbox4" required>
                                                                    <label class="custom-control-label custom--control-label" for="mobileCourseCheckbox4"></label>
                                                                </div><!-- end custom-control -->
                                                                <div class="course-item-content">
                                                                    <h4 class="fs-15">4. Jump in and Animate your Character</h4>
                                                                    <div class="courser-item-meta-wrap">
                                                                        <p class="course-item-meta"><i class="la la-play-circle"></i>2min</p>
                                                                    </div>
                                                                </div><!-- end course-item-content -->
                                                            </div><!-- end course-item-content-wrap -->
                                                        </li>
                                                    </ul>
                                                </div><!-- end card-body -->
                                            </div><!-- end collapse -->
                                        </div><!-- end card -->
                                    </div><!-- end accordion-->
                                </div><!-- end mobile-course-menu -->
                            </div><!-- end tab-pane -->
                            <div class="tab-pane fade show active" id="overview" role="tabpanel" aria-labelledby="overview-tab">
                                <div class="lecture-overview-wrap">
                                    <div class="lecture-overview-item">
                                        <h3 class="fs-24 font-weight-semi-bold pb-2">About this course</h3>
                                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Deleniti dicta eos iste maxime sapiente similique totam? Consequatur consequuntur excepturi in, magni necessitatibus nemo quae repellendus</p>
                                    </div><!-- end lecture-overview-item -->
                                </div><!-- end lecture-overview-wrap -->
                            </div><!-- end tab-pane -->
                            <div class="tab-pane fade" id="question-and-ans" role="tabpanel" aria-labelledby="question-and-ans-tab">
                                <div class="course-dashboard-question-content-wrap pt-40px">
                                    <div class="question-overview-result-wrap">
                                        <div class="lecture-overview-item">
                                            <div class="question-overview-result-header d-flex align-items-center justify-content-between">
                                                <h3 class="fs-24 font-weight-semi-bold">{{ count($questions) }} questions in this course</h3>
                                                <button class="btn theme-btn theme-btn-sm ask-new-question-btn">Ask a new question</button>
                                            </div>
                                        </div>
                                        <div class="section-block my-4"></div>
                                        <div class="question-overview-result-body">
                                            @if(count($questions) > 0)
                                            @foreach($questions as $question)
                                            <div class="question-list-item media media-card border-bottom border-bottom-gray py-4">
                                                <div class="media-img-wrap mr-4">
                                                    <img src="{{ $question->user->image ? asset($question->user->image) : asset('frontened/images/small-avatar-1.jpg') }}" alt="User image" class="img-fluid rounded-full avatar-md">
                                                </div>
                                                <div class="media-body">
                                                    <div class="d-flex align-items-center justify-content-between">
                                                        <h5 class="fs-16 font-weight-medium mb-1"><a href="#" class="question-meta-content" data-question-id="{{ $question->id }}">{{ $question->title }}</a></h5>
                                                        <span class="fs-14 text-gray">{{ $question->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <p class="fs-15 text-gray lh-24">{{ Str::limit($question->content, 150) }}</p>
                                                    <div class="question-meta-content d-flex align-items-center justify-content-between pt-2">
                                                        <div>
                                                            <span class="fs-14 text-gray mr-2"><a href="#" class="text-color-2">{{ $question->user->name }}</a></span>
                                                            <span class="fs-14 text-gray mr-2">Lecture: {{ $question->lecture_id ?? 'General' }}</span> 
                                                        </div>
                                                        <div>
                                                            <span class="fs-14 text-gray mr-2"><i class="la la-comment mr-1"></i>{{ $question->replies->count() }} responses</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div><!-- end question-list-item -->
                                            @endforeach
                                            @else
                                                <p>No questions yet. Be the first to ask!</p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="new-question-wrap">
                                        <button class="btn theme-btn theme-btn-sm back-to-question-btn"><i class="la la-arrow-left"></i> Back to all questions</button>
                                        <div class="new-question-body pt-4">
                                            <h3 class="fs-24 font-weight-semi-bold">Ask a new question</h3>
                                            <form method="POST" action="{{ route('save.question') }}" class="pt-4">
                                                @csrf
                                                <input type="hidden" name="course_id" value="{{ $course->id }}">
                                                <input type="hidden" name="lecture_id" value="{{ $currentLecture->id ?? '' }}">
                                                <div class="form-group">
                                                    <label class="label-text">Title</label>
                                                    <input class="form-control form--control pl-3" type="text" name="title" placeholder="Question title">
                                                </div>
                                                <div class="form-group">
                                                    <label class="label-text">Content</label>
                                                    <textarea class="form-control form--control pl-3" name="content" rows="4" placeholder="Description"></textarea>
                                                </div>
                                                <button class="btn theme-btn theme-btn-sm" type="submit">Submit Question</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="replay-question-wrap">
                                        <button class="btn theme-btn theme-btn-sm back-to-question-btn"><i class="la la-arrow-left"></i> Back to all questions</button>
                                        <div class="replay-question-body pt-4">
                                           <!-- Valid dynamic content will be loaded via JS or separate view, for now just placeholder structure -->
                                            <h3 class="fs-24 font-weight-semi-bold pb-4">Question Details</h3>
                                            @foreach($questions as $question)
                                            <div class="question-replay-item-wrap" id="question-reply-{{ $question->id }}" style="display:none;">
                                                <div class="media media-card border-bottom border-bottom-gray py-4">
                                                     <div class="media-img-wrap mr-4">
                                                        <img src="{{ $question->user->image ? asset($question->user->image) : asset('frontened/images/small-avatar-1.jpg') }}" alt="User image" class="img-fluid rounded-full avatar-md">
                                                    </div>
                                                    <div class="media-body">
                                                        <h5 class="fs-16 font-weight-medium mb-1">{{ $question->title }}</h5>
                                                        <p class="fs-15 text-gray lh-24">{{ $question->content }}</p>
                                                        <div class="question-meta-content d-flex align-items-center justify-content-between pt-2">
                                                            <span class="fs-14 text-gray mr-2"><a href="#" class="text-color-2">{{ $question->user->name }}</a> - {{ $question->created_at->diffForHumans() }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="section-block my-4"></div>
                                                <div class="reply-list">
                                                     @foreach($question->replies as $reply)
                                                        <div class="media media-card border-bottom border-bottom-gray py-3 ml-5">
                                                            <div class="media-img-wrap mr-4">
                                                                <img src="{{ $reply->user->image ? asset($reply->user->image) : asset('frontened/images/small-avatar-1.jpg') }}" alt="User image" class="img-fluid rounded-full avatar-sm">
                                                            </div>
                                                            <div class="media-body">
                                                                <p class="fs-15 text-gray lh-24">{{ $reply->content }}</p>
                                                                <span class="fs-14 text-gray">{{ $reply->user->name }} - {{ $reply->created_at->diffForHumans() }}</span>
                                                            </div>
                                                        </div>
                                                     @endforeach
                                                </div>
                                                <div class="question-reply-form pt-4">
                                                    <h3 class="fs-18 font-weight-semi-bold pb-2">Add a Reply</h3>
                                                    <form method="POST" action="{{ route('save.reply') }}">
                                                        @csrf
                                                        <input type="hidden" name="question_id" value="{{ $question->id }}">
                                                        <div class="form-group">
                                                            <textarea class="form-control form--control pl-3" name="content" rows="3" placeholder="Write your reply..."></textarea>
                                                        </div>
                                                        <button class="btn theme-btn theme-btn-sm" type="submit">Post Reply</button>
                                                    </form>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div><!-- end tab-pane -->
                            <div class="tab-pane fade" id="announcements" role="tabpanel" aria-labelledby="announcements-tab">
                                <div class="course-dashboard-announcement-content-wrap pt-40px">
                                    <p>No announcements yet.</p>
                                </div>
                            </div><!-- end tab-pane -->
                </div><!-- end lecture-video-detail -->
            </div><!-- end course-dashboard-column -->
            <div class="course-dashboard-sidebar-column">
                <button class="sidebar-open" type="button"><i class="la la-angle-left"></i> Course content</button>
                <div class="course-dashboard-sidebar-wrap custom-scrollbar-styled">
                    <div class="course-dashboard-side-heading d-flex align-items-center justify-content-between">
                        <h3 class="fs-18 font-weight-semi-bold">Course content</h3>
                        <button class="sidebar-close" type="button"><i class="la la-times"></i></button>
                    </div><!-- end course-dashboard-side-heading -->
                    <div class="course-dashboard-side-content">
                        <div class="accordion generic-accordion generic--accordion" id="accordionCourseExample">
                            @foreach($course->course_sections as $section)
                            <div class="card">
                                <div class="card-header" id="heading{{ $section->id }}">
                                    <button class="btn btn-link" type="button" data-toggle="collapse" data-target="#collapse{{ $section->id }}" aria-expanded="true" aria-controls="collapse{{ $section->id }}">
                                        <i class="la la-angle-down"></i>
                                        <i class="la la-angle-up"></i>
                                        <span class="fs-15"> {{ $section->section_title }}</span>
                                        <span class="course-duration">
                                            <span>{{ $section->lectures->count() }} lectures</span>
                                        </span>
                                    </button>
                                </div><!-- end card-header -->
                                <div id="collapse{{ $section->id }}" class="collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="heading{{ $section->id }}" data-parent="#accordionCourseExample">
                                    <div class="card-body p-0">
                                        <ul class="curriculum-sidebar-list">
                                            @foreach($section->lectures as $lecture)
                                            <li class="course-item-link {{ $currentLecture && $currentLecture->id == $lecture->id ? 'active' : '' }}">
                                                <div class="course-item-content-wrap">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox" class="custom-control-input" id="courseCheckbox{{ $lecture->id }}" disabled>
                                                        <label class="custom-control-label custom--control-label" for="courseCheckbox{{ $lecture->id }}"></label>
                                                    </div><!-- end custom-control -->
                                                    <div class="course-item-content">
                                                        <h4 class="fs-15">
                                                            <a href="{{ route('lesson.details', ['id' => $course->id, 'lecture_id' => $lecture->id]) }}" class="@if($currentLecture && $currentLecture->id == $lecture->id) text-primary @else text-black @endif">
                                                                {{ $lecture->lecture_title }}
                                                            </a>
                                                        </h4>
                                                    </div><!-- end course-item-content -->
                                                </div><!-- end course-item-content-wrap -->
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div><!-- end card-body -->
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- inject:js -->
<script src="{{ asset('frontened/js/jquery-3.4.1.min.js') }}"></script>
<script src="{{ asset('frontened/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('frontened/js/bootstrap-select.min.js') }}"></script>
<script src="{{ asset('frontened/js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('frontened/js/isotope.js') }}"></script>
<script src="{{ asset('frontened/js/waypoint.min.js') }}"></script>
<script src="{{ asset('frontened/js/jquery.counterup.min.js') }}"></script>
<script src="{{ asset('frontened/js/fancybox.js') }}"></script>
<script src="{{ asset('frontened/js/datedropper.min.js') }}"></script>
<script src="{{ asset('frontened/js/emojionearea.min.js') }}"></script>
<script src="{{ asset('frontened/js/tooltipster.bundle.min.js') }}"></script>
<script src="{{ asset('frontened/js/jquery.lazy.min.js') }}"></script>
<script src="{{ asset('frontened/js/plyr.js') }}"></script>
<script src="{{ asset('frontened/js/jquery-te-1.4.0.min.js') }}"></script>
<script src="{{ asset('frontened/js/main.js') }}"></script>
<script>
    var player = new Plyr('#player');

    // Q&A Logic
    $(document).ready(function() {
        // Show "Ask Question" form
        $('.ask-new-question-btn').on('click', function() {
            $('.question-overview-result-wrap').hide();
            $('.new-question-wrap').show();
            $('.replay-question-wrap').hide();
        });

        // Back to list
        $('.back-to-question-btn').on('click', function() {
            $('.new-question-wrap').hide();
            $('.replay-question-wrap').hide();
            $('.question-overview-result-wrap').show();
            $('.question-replay-item-wrap').hide(); // Hide all specific question details
        });

        // View Question Details / Replies
        $('.question-meta-content').on('click', function(e) {
            e.preventDefault();
            var questionId = $(this).data('question-id');
            
            $('.question-overview-result-wrap').hide();
            $('.new-question-wrap').hide();
            $('.replay-question-wrap').show();
            
            // Show specific question details
            $('.question-replay-item-wrap').hide();
            $('#question-reply-' + questionId).show();
        });
    });
</script>
<!-- end inject -->
</body>
</html>