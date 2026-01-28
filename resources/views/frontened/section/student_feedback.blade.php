
                    @php
                    $reviews = $course->reviews;
                    $totalReviews = count($reviews);
                    $averageRating = $totalReviews > 0 ? $reviews->avg('rating') : 0;

                    $starCounts = [
                        5 => $reviews->where('rating', 5)->count(),
                        4 => $reviews->where('rating', 4)->count(),
                        3 => $reviews->where('rating', 3)->count(),
                        2 => $reviews->where('rating', 2)->count(),
                        1 => $reviews->where('rating', 1)->count(),
                    ];
                    @endphp

                    <div class="course-overview-card pt-4">
                        <h3 class="fs-24 font-weight-semi-bold pb-40px">Student feedback</h3>
                        <div class="feedback-wrap">
                            <div class="media media-card align-items-center">
                                <div class="review-rating-summary">
                                    <span class="stats-average__count">{{ number_format($averageRating, 1) }}</span>
                                    <div class="rating-wrap pt-1">
                                        <div class="review-stars">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= round($averageRating))
                                                    <span class="la la-star"></span>
                                                @else
                                                    <span class="la la-star-o"></span>
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="rating-total d-block">({{ $totalReviews }})</span>
                                        <span>Course Rating</span>
                                    </div><!-- end rating-wrap -->
                                </div><!-- end review-rating-summary -->
                                <div class="media-body">
                                    @foreach(range(5, 1) as $star)
                                    @php
                                        $count = $starCounts[$star];
                                        $percent = $totalReviews > 0 ? ($count / $totalReviews) * 100 : 0;
                                    @endphp
                                    <div class="review-bars d-flex align-items-center mb-2">
                                        <div class="review-bars__text">{{ $star }} stars</div>
                                        <div class="review-bars__fill">
                                            <div class="skillbar-box">
                                                <div class="skillbar" data-percent="{{ round($percent) }}%">
                                                    <div class="skillbar-bar bg-3"></div>
                                                </div> <!-- End Skill Bar -->
                                            </div>
                                        </div><!-- end review-bars__fill -->
                                        <div class="review-bars__percent">{{ round($percent) }}%</div>
                                    </div><!-- end review-bars -->
                                    @endforeach
                                </div><!-- end media-body -->
                            </div>
                        </div><!-- end feedback-wrap -->
                    </div><!-- end course-overview-card -->
