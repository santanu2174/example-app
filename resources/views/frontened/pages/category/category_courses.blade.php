@extends('frontened.master')

@section('content')

<!-- ================================
    START BREADCRUMB AREA
================================= -->
<section class="breadcrumb-area section-padding img-bg-2">
    <div class="overlay"></div>
    <div class="container">
        <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between">
            <div class="section-heading">
                <h2 class="section__title text-white">{{ $category->name }} Courses</h2>
            </div>
            <ul class="generic-list-item generic-list-item-white generic-list-item-arrow d-flex flex-wrap align-items-center">
                <li><a href="{{ route('frontend.home') }}">Home</a></li>
                <li>{{ $category->name }}</li>
            </ul>
        </div><!-- end breadcrumb-content -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->
<!-- ================================
    END BREADCRUMB AREA
================================= -->

<!-- ================================
       START COURSE AREA
================================= -->
<section class="course-area section-padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="row">
                    @forelse($courses as $course)
                        <div class="col-lg-4 responsive-column-half">
                            <div class="card card-item card-preview" data-tooltip-content="#tooltip_content_{{ $course->id }}">
                                <div class="card-image">
                                    <a href="{{ route('course.details', [$course->id, $course->course_name_slug ?? \Str::slug($course->course_name)]) }}" class="d-block">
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
                                    <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">{{ $course->label ?? 'All Levels' }}</h6>
                                    <h5 class="card-title"><a href="{{ route('course.details', [$course->id, $course->course_name_slug ?? \Str::slug($course->course_name)]) }}">{{ $course->course_name }}</a></h5>
                                    <p class="card-text"><a href="#">{{ $course->instructor->name ?? 'Instructor' }}</a></p>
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
                                        <div class="d-flex align-items-center">
                                            <button class="btn theme-btn theme-btn-sm mr-2" onclick="addToCart({{ $course->id }})" title="Add to Cart">
                                                <i class="la la-shopping-cart mr-1"></i> Add to Cart
                                            </button>
                                            <div class="icon-element icon-element-sm shadow-sm cursor-pointer" onclick="addToWishlist({{ $course->id }})" title="Add to Wishlist"><i class="la la-heart-o wishlist-icon-{{ $course->id }}"></i></div>
                                        </div>
                                    </div>
                                </div><!-- end card-body -->
                            </div><!-- end card -->
                        </div><!-- end col-lg-4 -->
                    @empty
                        <div class="col-lg-12">
                            <h3 class="text-center">No Course Found in this Category</h3>
                        </div>
                    @endforelse
                </div><!-- end row -->
            </div><!-- end col-lg-12 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end course-area -->
<!-- ================================
       END COURSE AREA
================================= -->

@endsection
