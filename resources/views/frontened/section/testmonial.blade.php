<section class="testimonial-area section-padding">
    <div class="container">
        <div class="section-heading text-center">
            <h5 class="ribbon ribbon-lg mb-2">Testimonials</h5>
            <h2 class="section__title">Student's Feedback</h2>
            <span class="section-divider"></span>
        </div><!-- end section-heading -->
    </div><!-- end container -->
    <div class="container-fluid">
        <div class="testimonial-carousel owl-action-styled">
            @php
                $reviews = \App\Models\CourseReview::with(['user', 'course'])
                    ->where('status', '1')
                    ->latest()
                    ->limit(10)
                    ->get();
            @endphp
            
            @forelse($reviews as $review)
            <div class="card card-item">
                <div class="card-body">
                    <div class="media media-card align-items-center pb-3">
                        <div class="media-img avatar-md">
                            @if($review->user && $review->user->photo)
                                <img src="{{ asset($review->user->photo) }}" alt="{{ $review->user->name }}" class="rounded-full">
                            @else
                                <img src="{{ asset('frontened/images/small-avatar-1.jpg') }}" alt="Student avatar" class="rounded-full">
                            @endif
                        </div>
                        <div class="media-body">
                            <h5>{{ $review->user->name ?? 'Anonymous' }}</h5>
                            <div class="d-flex align-items-center pt-1">
                                <span class="lh-18 pr-2">Student</span>
                                <div class="review-stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $review->rating)
                                            <span class="la la-star"></span>
                                        @else
                                            <span class="la la-star-o"></span>
                                        @endif
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div><!-- end media -->
                    <p class="card-text">
                        {{ $review->comment }}
                    </p>
                    @if($review->course)
                        <div class="pt-2">
                            <small class="text-muted">
                                <i class="la la-book mr-1"></i>
                                <strong>Course:</strong> {{ \Str::limit($review->course->course_name, 50) }}
                            </small>
                        </div>
                    @endif
                </div><!-- end card-body -->
            </div><!-- end card -->
            @empty
            <!-- Fallback static testimonials if no reviews exist -->
            <div class="card card-item">
                <div class="card-body">
                    <div class="media media-card align-items-center pb-3">
                        <div class="media-img avatar-md">
                            <img src="{{ asset('frontened/images/small-avatar-1.jpg') }}" alt="Testimonial avatar" class="rounded-full">
                        </div>
                        <div class="media-body">
                            <h5>Kevin Martin</h5>
                            <div class="d-flex align-items-center pt-1">
                                <span class="lh-18 pr-2">Student</span>
                                <div class="review-stars">
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                </div>
                            </div>
                        </div>
                    </div><!-- end media -->
                    <p class="card-text">
                        My children and I LOVE this platform! The courses are fantastic and the
                        instructors are so fun and knowledgeable.
                        I only wish we found it sooner.
                    </p>
                </div><!-- end card-body -->
            </div><!-- end card -->
            <div class="card card-item">
                <div class="card-body">
                    <div class="media media-card align-items-center pb-3">
                        <div class="media-img avatar-md">
                            <img src="{{ asset('frontened/images/small-avatar-2.jpg') }}" alt="Testimonial avatar" class="rounded-full">
                        </div>
                        <div class="media-body">
                            <h5>Oliver Beddows</h5>
                            <div class="d-flex align-items-center pt-1">
                                <span class="lh-18 pr-2">Student</span>
                                <div class="review-stars">
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                </div>
                            </div>
                        </div>
                    </div><!-- end media -->
                    <p class="card-text">
                        No matter what you want to learn, you'll find an
                        amazing selection of courses here.
                        The instructors are so knowledgable while
                        being fun and interesting.
                    </p>
                </div><!-- end card-body -->
            </div><!-- end card -->
            <div class="card card-item">
                <div class="card-body">
                    <div class="media media-card align-items-center pb-3">
                        <div class="media-img avatar-md">
                            <img src="{{ asset('frontened/images/small-avatar-3.jpg') }}" alt="Testimonial avatar" class="rounded-full">
                        </div>
                        <div class="media-body">
                            <h5>Jackob Hallac</h5>
                            <div class="d-flex align-items-center pt-1">
                                <span class="lh-18 pr-2">Student</span>
                                <div class="review-stars">
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                    <span class="la la-star"></span>
                                </div>
                            </div>
                        </div>
                    </div><!-- end media -->
                    <p class="card-text">
                        I really recommend this site to all my friends and anyone who's willing to
                        learn real skills. This platform gives
                        you the opportunity to learn from experts at a convenient time.
                    </p>
                </div><!-- end card-body -->
            </div><!-- end card -->
            @endforelse
        </div><!-- end testimonial-carousel -->
    </div><!-- container-fluid -->
</section>