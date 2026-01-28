@extends('frontened.master')
@section('content')
<section class="breadcrumb-area pt-50px pb-50px bg-white pattern-bg">
    <div class="container">
        <div class="col-lg-8 mr-auto">
            <div class="breadcrumb-content">
                <ul class="generic-list-item generic-list-item-arrow d-flex flex-wrap align-items-center">
                    <li><a href="{{ route('frontend.home') }}">Home</a></li>
                    <li><a href="#">{{ $course->category->name }}</a></li>
                    <li><a href="#">{{ $course->subcategory->name }}</a></li>
                </ul>
                <div class="section-heading">
                    <h2 class="section__title">{{ $course->course_name }}</h2>
                    <p class="section__desc pt-2 lh-30">{{ $course->course_title }}</p>
                </div><!-- end section-heading -->
                <div class="d-flex flex-wrap align-items-center pt-3">
                    <h6 class="ribbon ribbon-lg mr-2 bg-3 text-white">Bestseller</h6>
                    <div class="rating-wrap d-flex flex-wrap align-items-center">
                        @php
                            $reviews = $course->reviews;
                            $ratingCount = $reviews->count();
                            $averageRating = $ratingCount > 0 ? $reviews->avg('rating') : 0;
                        @endphp
                        <div class="review-stars">
                            <span class="rating-number">{{ number_format($averageRating, 1) }}</span>
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= round($averageRating))
                                    <span class="la la-star"></span>
                                @else
                                    <span class="la la-star-o"></span>
                                @endif
                            @endfor
                        </div>
                        <span class="rating-total pl-1">({{ number_format($ratingCount) }} ratings)</span>
                    </div>
                </div><!-- end d-flex -->
                <p class="pt-2 pb-1">Created by <a href="teacher-detail.html" class="text-color hover-underline">{{ $course->instructor->name }}</a></p>
                <div class="d-flex flex-wrap align-items-center">
                    <p class="pr-3 d-flex align-items-center">
                        <svg class="svg-icon-color-gray mr-1" width="16px" viewBox="0 0 24 24"><path d="M23 12l-2.44-2.78.34-3.68-3.61-.82-1.89-3.18L12 3 8.6 1.54 6.71 4.72l-3.61.81.34 3.68L1 12l2.44 2.78-.34 3.69 3.61.82 1.89 3.18L12 21l3.4 1.46 1.89-3.18 3.61-.82-.34-3.68L23 12zm-10 5h-2v-2h2v2zm0-4h-2V7h2v6z"></path></svg>
                        Last updated {{ $course->updated_at->format('d M, Y') }}
                    </p>
                    <p class="pr-3 d-flex align-items-center">
                        <svg class="svg-icon-color-gray mr-1" width="16px" viewBox="0 0 24 24"><path d="M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zm6.93 6h-2.95a15.65 15.65 0 00-1.38-3.56A8.03 8.03 0 0118.92 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14C4.1 13.36 4 12.69 4 12s.1-1.36.26-2h3.38c-.08.66-.14 1.32-.14 2s.06 1.34.14 2H4.26zm.82 2h2.95c.32 1.25.78 2.45 1.38 3.56A7.987 7.987 0 015.08 16zm2.95-8H5.08a7.987 7.987 0 014.33-3.56A15.65 15.65 0 008.03 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66c-.09-.66-.16-1.32-.16-2s.07-1.35.16-2h4.68c.09.65.16 1.32.16 2s-.07 1.34-.16 2zm.25 5.56c.6-1.11 1.06-2.31 1.38-3.56h2.95a8.03 8.03 0 01-4.33 3.56zM16.36 14c.08-.66.14-1.32.14-2s-.06-1.34-.14-2h3.38c.16.64.26 1.31.26 2s-.1 1.36-.26 2h-3.38z"></path></svg>
                        English
                    </p>
                </div><!-- end d-flex -->
                <div class="bread-btn-box pt-3">
                    <button class="btn theme-btn theme-btn-sm theme-btn-transparent lh-28 mr-2 mb-2">
                        <i class="la la-heart-o mr-1"></i>
                        <span class="swapping-btn" data-text-swap="Wishlisted" data-text-original="Wishlist">Wishlist</span>
                    </button>
                    <button class="btn theme-btn theme-btn-sm theme-btn-transparent lh-28 mr-2 mb-2" data-toggle="modal" data-target="#shareModal">
                        <i class="la la-share mr-1"></i>Share
                    </button>
                    <button class="btn theme-btn theme-btn-sm theme-btn-transparent lh-28 mb-2" data-toggle="modal" data-target="#reportModal">
                        <i class="la la-flag mr-1"></i>Report abuse
                    </button>
                </div>
            </div><!-- end breadcrumb-content -->
        </div><!-- end col-lg-8 -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->
<!-- ================================
    END BREADCRUMB AREA
================================= -->

<!--======================================
        START COURSE DETAILS AREA
======================================-->
<section class="course-details-area pb-20px">
    <div class="container">
        <div class="row">
           <div class="col-lg-8 pb-5">
               <div class="course-details-content-wrap pt-90px">
                   <div class="course-overview-card bg-gray p-4 rounded">
                       <h3 class="fs-24 font-weight-semi-bold pb-3">What you'll learn?</h3>
                       <ul class="generic-list-item overview-list-item">
                            @foreach(explode(',', $course->course_goals) as $goal)
                            <li><i class="la la-check mr-1 text-black"></i> {{ $goal }}</li>
                            @endforeach
                        </ul>
                   </div><!-- end course-overview-card -->
                   <div class="course-overview-card bg-gray p-4 rounded">
                       <h3 class="fs-16 font-weight-semi-bold">Curated for the <a href="for-business.html" class="text-color hover-underline">Aduca for Business</a> collection</h3>
                   </div><!-- end course-overview-card -->
                   <div class="course-overview-card">
                       <h3 class="fs-24 font-weight-semi-bold pb-3">Requirements</h3>
                       <ul class="generic-list-item generic-list-item-bullet fs-15">
                           <li>{{ $course->prerequisites }}</li>
                       </ul>
                   </div><!-- end course-overview-card -->
                    <div class="course-overview-card border border-gray p-4 rounded">
                       <h3 class="fs-20 font-weight-semi-bold">Top companies trust Aduca</h3>
                       <p class="fs-15 pb-1">Get your team access to Aduca's top 5,000+ courses</p>
                        <div class="pb-3">
                            <img width="85" class="mr-3" src="images/sponsor-img.png" alt="company logo">
                            <img width="80" class="mr-3" src="images/sponsor-img2.png" alt="company logo">
                            <img width="80" class="mr-3" src="images/sponsor-img3.png" alt="company logo">
                            <img width="70" class="mr-3" src="images/sponsor-img4.png" alt="company logo">
                        </div>
                        <a href="for-business.html" class="btn theme-btn theme-btn-sm">Try Aduca for Business</a>
                   </div><!-- end course-overview-card -->
                   <div class="course-overview-card">
                       <h3 class="fs-24 font-weight-semi-bold pb-3">Description</h3>
                       {!! $course->description !!}
                   </div><!-- end course-overview-card -->
                   <div class="course-overview-card">
                       <div class="curriculum-header d-flex align-items-center justify-content-between pb-4">
                           <h3 class="fs-24 font-weight-semi-bold">Course content</h3>
                            @php
                                $totalMinutes = 0;
                                $totalLectures = 0;
                                foreach($course->course_sections as $section) {
                                    foreach($section->lectures as $lecture) {
                                        $totalLectures++;
                                        if($lecture->duration) {
                                            $parts = explode(':', $lecture->duration);
                                            if(count($parts) == 2) {
                                                $totalMinutes += intval($parts[0]) + (intval($parts[1]) / 60);
                                            } elseif(count($parts) == 3) {
                                                $totalMinutes += (intval($parts[0]) * 60) + intval($parts[1]) + (intval($parts[2]) / 60);
                                            }
                                        }
                                    }
                                }
                                $totalHours = floor($totalMinutes / 60);
                                $remainingMinutes = round($totalMinutes % 60);
                                $formattedDuration = $totalHours > 0 ? $totalHours . 'h ' . $remainingMinutes . 'm' : $remainingMinutes . 'm';
                            @endphp
                           <div class="curriculum-duration fs-15">
    <span class="curriculum-total__text mr-2"><strong class="text-black font-weight-semi-bold">Total:</strong> {{ $totalLectures }} lectures</span>
    <span class="curriculum-total__hours"><strong class="text-black font-weight-semi-bold">Total hours:</strong> {{ $formattedDuration }}</span>
</div>
                       </div>
                       <div class="curriculum-content">
                           <div id="accordion" class="generic-accordion">
    @foreach($course->course_sections as $key => $section)
    <div class="card">
        <div class="card-header" id="headingOne{{ $section->id }}">
            <button class="btn btn-link d-flex align-items-center justify-content-between" data-toggle="collapse" data-target="#collapseOne{{ $section->id }}" aria-expanded="true" aria-controls="collapseOne{{ $section->id }}">
                <i class="la la-plus"></i>
                <i class="la la-minus"></i>
                {{ $section->section_title }}
                <span class="fs-15 text-gray font-weight-medium">{{ count($section->lectures) }} lectures</span>
            </button>
        </div><!-- end card-header -->
        <div id="collapseOne{{ $section->id }}" class="collapse {{ $loop->first ? 'show' : '' }}" aria-labelledby="headingOne{{ $section->id }}" data-parent="#accordion">
            <div class="card-body">
                <ul class="generic-list-item">
                    @foreach($section->lectures as $lecture)
                    <li>
                        <a href="#" onclick="openPreviewModal(this)" class="d-flex align-items-center justify-content-between text-color" data-toggle="modal" data-target="#previewModal" data-video-url="{{ asset($lecture->url) }}" data-lecture-title="{{ $lecture->lecture_title }}">
                            <span>
                                <i class="la la-play-circle mr-1"></i>
                                {{ $lecture->lecture_title }}
                                <span class="ribbon ml-2 fs-13">Preview</span>
                            </span>
                            <span>{{ $lecture->duration ?? '' }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div><!-- end card-body -->
        </div><!-- end collapse -->
    </div><!-- end card -->
    @endforeach
</div><!-- end generic-accordion -->
                       </div><!-- end curriculum-content -->
                   </div><!-- end course-overview-card -->

                   <div class="course-overview-card pt-4">
                       <h3 class="fs-24 font-weight-semi-bold pb-4">About the instructor</h3>
                       <div class="instructor-wrap">
                           <div class="media media-card">
                               <div class="instructor-img">
                                   <a href="teacher-detail.html" class="media-img d-block">
                                       <img class="lazy" src="{{ asset('frontened/images/img-loading.png') }}" data-src="{{ (!empty($course->instructor->photo)) ? asset($course->instructor->photo) : asset('upload/no_image.jpg') }}" alt="Avatar image">
                                   </a>
                                   <ul class="generic-list-item pt-3">
                                       <li><i class="la la-star mr-2 text-color-3"></i> 4.6 Instructor Rating</li>
                                       <li><i class="la la-user mr-2 text-color-3"></i> 45,786 Students</li>
                                       <li><i class="la la-comment-o mr-2 text-color-3"></i> 2,533 Reviews</li>
                                       <li><i class="la la-play-circle-o mr-2 text-color-3"></i> 24 Courses</li>
                                       <li><a href="teacher-detail.html">View all Courses</a></li>
                                   </ul>
                               </div><!-- end instructor-img -->
                               <div class="media-body">
                                   <h5><a href="teacher-detail.html">{{ $course->instructor->name }}</a></h5>
                                  <div class="description">
                                    {!! $course->instructor->bio !!}
                                  </div>
                               </div>
                           </div>
                       </div><!-- end instructor-wrap -->
                   </div><!-- end course-overview-card -->

                   @include('frontened.section.student_feedback')

                   <div class="course-overview-card pt-4">
                       <h3 class="fs-24 font-weight-semi-bold pb-4">Reviews</h3>
                       <div class="review-wrap">
                           @if(count($course->reviews) > 0)
                                @foreach($course->reviews as $review)
                                <div class="media media-card border-bottom border-bottom-gray pb-4 mb-4">
                                    <div class="media-img mr-4 rounded-full">
                                        <img class="rounded-full lazy" src="{{ ($review->user && !empty($review->user->photo)) ? url('upload/user_images/'.$review->user->photo) : url('upload/no_image.jpg') }}" alt="User image">
                                    </div>
                                    <div class="media-body">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between pb-1">
                                            <h5>{{ $review->user ? $review->user->name : 'Deleted User' }}</h5>
                                            <div class="review-stars">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $review->rating)
                                                        <span class="la la-star"></span>
                                                    @else
                                                        <span class="la la-star-o"></span>
                                                    @endif
                                                @endfor
                                            </div>
                                        </div>
                                        <span class="d-block lh-18 pb-2">{{ $review->created_at->diffForHumans() }}</span>
                                        <p class="pb-2">{{ $review->comment }}</p>
                                    </div>
                                </div><!-- end media -->
                                @endforeach
                            @else
                                <p class="pb-2">No reviews yet.</p>
                            @endif
                       </div><!-- end review-wrap -->
                   </div><!-- end course-overview-card -->
                   <div class="course-overview-card pt-4">
                       <h3 class="fs-24 font-weight-semi-bold pb-4">Add a Review</h3>
                       <div class="leave-rating-wrap pb-4">
                           @auth
                           <form method="post" action="{{ route('store.course.review') }}" class="row">
                               @csrf
                               <input type="hidden" name="course_id" value="{{ $course->id }}">

                               <div class="col-lg-12">
                                   <div class="leave-rating-wrap pb-4">
                                       <div class="leave-rating leave--rating">
                                           <input type="radio" name='rate' id="star5" value="5"/>
                                           <label for="star5"></label>
                                           <input type="radio" name='rate' id="star4" value="4"/>
                                           <label for="star4"></label>
                                           <input type="radio" name='rate' id="star3" value="3"/>
                                           <label for="star3"></label>
                                           <input type="radio" name='rate' id="star2" value="2"/>
                                           <label for="star2"></label>
                                           <input type="radio" name='rate' id="star1" value="1"/>
                                           <label for="star1"></label>
                                       </div><!-- end leave-rating -->
                                   </div>
                                   @error('rate')
                                       <span class="text-danger">{{ $message }}</span>
                                   @enderror
                               </div>

                               <div class="input-box col-lg-6">
                                   <label class="label-text">Name</label>
                                   <div class="form-group">
                                       <input class="form-control form--control" type="text" name="name" placeholder="Name" value="{{ Auth::user()->name }}" readonly>
                                       <span class="la la-user input-icon"></span>
                                   </div>
                               </div>
                               <div class="input-box col-lg-6">
                                   <label class="label-text">Email</label>
                                   <div class="form-group">
                                       <input class="form-control form--control" type="email" name="email" placeholder="Email" value="{{ Auth::user()->email }}" readonly>
                                       <span class="la la-envelope input-icon"></span>
                                   </div>
                               </div>

                               <div class="input-box col-lg-12">
                                   <label class="label-text">Message</label>
                                   <div class="form-group">
                                       <textarea class="form-control form--control pl-3" name="message" placeholder="Write Message" rows="5"></textarea>
                                   </div>
                                   @error('message')
                                       <span class="text-danger">{{ $message }}</span>
                                   @enderror
                               </div><!-- end input-box -->
                               <div class="btn-box col-lg-12">
                                   <button class="btn theme-btn" type="submit">Submit Review</button>
                               </div><!-- end btn-box -->
                           </form>
                           @else
                           <p class="fs-15">You need to <a href="{{ route('login') }}" class="text-color hover-underline">login</a> to leave a review.</p>
                           @endauth
                       </div>
                   </div><!-- end course-overview-card -->
               </div><!-- end course-details-content-wrap -->
           </div><!-- end col-lg-8 -->
            <div class="col-lg-4">
                <div class="sidebar sidebar-negative">
                    <div class="card card-item">
                        <div class="card-body">
                            <div class="preview-course-video">
                                <a href="javascript:void(0)" onclick="openPreviewModal(this)" data-video-url="{{ $course->video_url }}" data-lecture-title="{{ $course->course_name }}" data-toggle="modal" data-target="#previewModal">
                                    <img src="images/img-loading.png" data-src="{{ asset($course->course_image) }}" alt="course-img" class="w-100 rounded lazy">
                                    <div class="preview-course-video-content">
                                        <div class="overlay"></div>
                                        <div class="play-button">
                                            <svg version="1.1" xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" viewBox="-307.4 338.8 91.8 91.8" style=" enable-background:new -307.4 338.8 91.8 91.8;" xml:space="preserve">
                                              <style type="text/css">
                                                  .st0{fill:#ffffff; border-radius: 100px;}
                                                  .st1{fill:#000000;}
                                              </style>
                                                <g>
                                                 <circle class="st0" cx="-261.5" cy="384.7" r="45.9"></circle><path class="st1" d="M-272.9,363.2l35.8,20.7c0.7,0.4,0.7,1.3,0,1.7l-35.8,20.7c-0.7,0.4-1.5-0.1-1.5-0.9V364C-274.4,363.3-273.5,362.8-272.9,363.2z"></path>
                                             </g>
                                         </svg>
                                        </div>
                                        <p class="fs-15 font-weight-bold text-white pt-3">Preview this course</p>
                                    </div>
                                </a>
                            </div><!-- end preview-course-video -->
                            <div class="preview-course-feature-content pt-40px">
                                <p class="d-flex align-items-center pb-2">
                                    <span class="fs-35 font-weight-semi-bold text-black">${{ $course->discount_price }}</span>
                                    <span class="before-price mx-1">${{ $course->selling_price }}</span>
                                    <span class="price-discount">{{ round((($course->selling_price - $course->discount_price)/$course->selling_price)*100) }}% off</span>
                                </p>
                                <p class="preview-price-discount-text pb-35px">
                                    <span class="text-color-3">4 days</span> left at this price!
                                </p>
                                <div class="buy-course-btn-box">
                                    <button type="button" class="btn theme-btn w-100 mb-2" onclick="addToCart({{ $course->id }})"><i class="la la-shopping-cart fs-18 mr-1"></i> Add to cart</button>
                                    <button type="button" class="btn theme-btn w-100 theme-btn-white mb-2" onclick="buyCourse({{ $course->id }})"><i class="la la-shopping-bag mr-1"></i> Buy this course</button>
                                </div>
                                <p class="fs-14 text-center pb-4">30-Day Money-Back Guarantee</p>

                            </div><!-- end preview-course-content -->
                        </div>
                    </div><!-- end card -->
                    <div class="card card-item">
                        <div class="card-body">
                            <h3 class="card-title fs-18 pb-2">Course Features</h3>
                            <div class="divider"><span></span></div>
                            <ul class="generic-list-item generic-list-item-flash">
                                <li class="d-flex align-items-center justify-content-between"><span><i class="la la-clock mr-2 text-color"></i>Duration</span> {{ $course->duration ?? '0 hours' }}</li>
                                <li class="d-flex align-items-center justify-content-between"><span><i class="la la-play-circle-o mr-2 text-color"></i>Lectures</span> {{ $totalLectures }}</li>
                                <li class="d-flex align-items-center justify-content-between"><span><i class="la la-file-text-o mr-2 text-color"></i>Resources</span> {{ $course->resources ?? '0' }}</li>
                                <li class="d-flex align-items-center justify-content-between"><span><i class="la la-lightbulb mr-2 text-color"></i>Skill level</span> {{ $course->label }}</li>
                                <li class="d-flex align-items-center justify-content-between"><span><i class="la la-certificate mr-2 text-color"></i>Certificate</span> {{ $course->certificate == 'Yes' ? 'Yes' : 'No' }}</li>
                            </ul>
                        </div>
                    </div><!-- end card -->

                </div><!-- end sidebar -->
            </div><!-- end col-lg-4 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end course-details-area -->
<!-- End Course Details Area -->

<section class="related-course-area bg-gray pt-60px pb-60px">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center">
                    <h5 class="ribbon ribbon-lg mb-2">Related Courses</h5>
                    <h2 class="section__title">Similar Courses You May Like</h2>
                    <span class="section-divider"></span>
                </div><!-- end section-heading -->
            </div><!-- end col-lg-12 -->
        </div><!-- end row -->
        <div class="row pt-40px">
            <div class="col-lg-12">
                <div class="course-carousel owl-action-styled">
                    @if(count($relatedCourses) > 0)
                    @foreach($relatedCourses as $course)
                    <div class="card card-item card-preview" data-tooltip-content="#tooltip_content_{{ $course->id }}">
                        <div class="card-image">
                            <a href="{{ route('course.details', [$course->id, $course->course_name_slug]) }}" class="d-block">
                                <img class="card-img-top lazy" src="{{ asset('frontened/images/img-loading.png') }}" data-src="{{ asset($course->course_image) }}" alt="Card image cap">
                            </a>
                            <div class="course-badge-labels">
                                @if($course->bestseller == 'yes')
                                <div class="course-badge">Bestseller</div>
                                @endif
                                @if($course->discount_price)
                                <div class="course-badge blue">-{{ round((($course->selling_price - $course->discount_price)/$course->selling_price)*100) }}%</div>
                                @endif
                                @if($course->label)
                                <div class="course-badge red">{{ $course->label }}</div>
                                @endif
                            </div>
                        </div><!-- end card-image -->
                        <div class="card-body">
                            <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{ $course->label }}</h6>
                            <h5 class="card-title"><a href="{{ route('course.details', [$course->id, $course->course_name_slug]) }}">{{ $course->course_name }}</a></h5>
                            <p class="card-text"><a href="teacher-detail.html">{{ $course->instructor->name }}</a></p>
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
                                @if($course->discount_price)
                                    <p class="card-price text-black font-weight-bold">${{ $course->discount_price }} <span class="before-price font-weight-medium">${{ $course->selling_price }}</span></p>
                                @else
                                    <p class="card-price text-black font-weight-bold">${{ $course->selling_price }}</p>
                                @endif
                                <div class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Add to Wishlist"><i class="la la-heart-o"></i></div>
                            </div>
                        </div><!-- end card-body -->
                    </div><!-- end card -->
                    @endforeach
                    @else
                        <div class="col-lg-12">
                            <p class="text-center">No similar courses found</p>
                        </div>
                    @endif
                </div><!-- end course-carousel -->
            </div><!-- end col-lg-12 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end related-course-area -->

<div class="section-block"></div>

<script>
    // Initialize Owl Carousel for Related Courses
    $(document).ready(function(){
        $('.course-carousel').owlCarousel({
            loop: false,
            margin: 30,
            nav: true,
            dots: false,
            items: 3,
            navText: ["<i class='la la-angle-left'></i>", "<i class='la la-angle-right'></i>"],
            responsive:{
                0:{
                    items: 1
                },
                600:{
                    items: 2
                },
                992:{
                    items: 3
                }
            }
        });
    });
</script>

<!--======================================
        END COURSE DETAILS AREA
======================================-->



<div class="section-block"></div>

<!-- ================================
         END FOOTER AREA
================================= -->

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
<div class="modal fade modal-container" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-gray">
                <div class="pr-2">
                    <p class="pb-2 font-weight-semi-bold">Course Preview</p>
                    <h5 class="modal-title fs-19 font-weight-semi-bold lh-24" id="previewModalTitle">{{ $course->course_name }}</h5>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-times"></span>
                </button>
            </div><!-- end modal-header -->
            <div class="modal-body">
                <div id="videoContainer">
                    <video controls crossorigin playsinline poster="{{ asset($course->course_image) }}" id="player" style="width: 100%; display: none;">
                        <source src="{{ asset($course->video_url) }}" type="video/mp4"/>
                    </video>
                    <iframe id="youtubePlayer" style="width: 100%; height: 400px; display: none;" frameborder="0" allowfullscreen></iframe>
                </div>
            </div><!-- end modal-body -->
        </div><!-- end modal-content -->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->

<!-- Modal -->
<div class="modal fade modal-container" id="reportModal" tabindex="-1" role="dialog" aria-labelledby="reportModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header border-bottom-gray">
                <div class="pr-2">
                    <h5 class="modal-title fs-19 font-weight-semi-bold lh-24" id="reportModalTitle">Report Abuse</h5>
                    <p class="pt-1 fs-14 lh-24">Flagged content is reviewed by Aduca staff to determine whether it violates Terms of Service or Community Guidelines. If you have a question or technical issue, please contact our
                        <a href="contact.html" class="text-color hover-underline">Support team here</a>.</p>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true" class="la la-times"></span>
                </button>
            </div><!-- end modal-header -->
            <div class="modal-body">
                <form method="post">
                    <div class="input-box">
                        <label class="label-text">Select Report Type</label>
                        <div class="form-group">
                            <div class="select-container w-auto">
                                <select class="select-container-select">
                                    <option value>-- Select One --</option>
                                    <option value="1">Inappropriate Course Content</option>
                                    <option value="2">Inappropriate Behavior</option>
                                    <option value="3">Aduca Policy Violation</option>
                                    <option value="4">Spammy Content</option>
                                    <option value="5">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="input-box">
                        <label class="label-text">Write Message</label>
                        <div class="form-group">
                            <textarea class="form-control form--control pl-3" name="message" placeholder="Provide additional details here..." rows="5"></textarea>
                        </div>
                    </div>
                    <div class="btn-box text-right pt-2">
                        <button type="button" class="btn font-weight-medium mr-3" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn theme-btn theme-btn-sm lh-30">Submit <i class="la la-arrow-right icon ml-1"></i></button>
                    </div>
                </form>
            </div><!-- end modal-body -->
        </div><!-- end modal-content -->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->



<script>
    // Function to check if URL is YouTube
    function isYouTubeUrl(url) {
        return url.includes('youtube.com') || url.includes('youtu.be');
    }
    
    // Function to convert YouTube URL to embed URL
    function getYouTubeEmbedUrl(url) {
        var videoId = '';
        
        // Handle youtube.com/watch?v=VIDEO_ID
        if (url.includes('youtube.com/watch')) {
            var urlParams = new URLSearchParams(new URL(url).search);
            videoId = urlParams.get('v');
        }
        // Handle youtu.be/VIDEO_ID
        else if (url.includes('youtu.be/')) {
            videoId = url.split('youtu.be/')[1].split('?')[0];
        }
        // Handle youtube.com/embed/VIDEO_ID
        else if (url.includes('youtube.com/embed/')) {
            return url;
        }
        
        return videoId ? 'https://www.youtube.com/embed/' + videoId : url;
    }
    
    function openPreviewModal(element) {
        var videoUrl = element.getAttribute('data-video-url');
        var lectureTitle = element.getAttribute('data-lecture-title');
        
        var modal = document.getElementById('previewModal');
        var videoPlayer = document.getElementById('player');
        var youtubePlayer = document.getElementById('youtubePlayer');
        var modalTitle = modal.querySelector('.modal-title');
        
        // Update Modal Title
        if(lectureTitle) {
            modalTitle.innerText = lectureTitle;
        }

        // Check if it's a YouTube URL
        if(videoUrl && isYouTubeUrl(videoUrl)) {
            // Hide video player, show iframe
            videoPlayer.style.display = 'none';
            youtubePlayer.style.display = 'block';
            
            // Set YouTube embed URL
            youtubePlayer.src = getYouTubeEmbedUrl(videoUrl);
        } else if(videoUrl) {
            // Hide iframe, show video player
            youtubePlayer.style.display = 'none';
            videoPlayer.style.display = 'block';
            
            // Set video source
            videoPlayer.src = videoUrl;
            videoPlayer.load();
            videoPlayer.play();
        }
    }
    
    // Reset video when modal is closed
    $('#previewModal').on('hidden.bs.modal', function () {
        var videoPlayer = document.getElementById('player');
        var youtubePlayer = document.getElementById('youtubePlayer');
        
        // Pause and reset video player
        videoPlayer.pause();
        videoPlayer.currentTime = 0;
        
        // Clear YouTube iframe
        youtubePlayer.src = '';
    });

    // Auto-load first lecture video on page load
    $(document).ready(function() {
        var firstLecture = document.querySelector('[data-video-url]');
        if(firstLecture) {
            var firstVideoUrl = firstLecture.getAttribute('data-video-url');
            var firstLectureTitle = firstLecture.getAttribute('data-lecture-title');
            
            var videoPlayer = document.getElementById('player');
            var youtubePlayer = document.getElementById('youtubePlayer');
            var modalTitle = document.querySelector('#previewModalTitle');
            
            if(firstVideoUrl) {
                if(isYouTubeUrl(firstVideoUrl)) {
                    youtubePlayer.src = getYouTubeEmbedUrl(firstVideoUrl);
                    youtubePlayer.style.display = 'block';
                    videoPlayer.style.display = 'none';
                } else {
                    videoPlayer.src = firstVideoUrl;
                    videoPlayer.load();
                    videoPlayer.style.display = 'block';
                    youtubePlayer.style.display = 'none';
                }
            }
            
            if(firstLectureTitle && modalTitle) {
                modalTitle.innerText = firstLectureTitle;
            }
        }
    });
</script>

@endsection