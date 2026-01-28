@foreach($categories as $category)
    @foreach($category->courses as $course)
    <div class="tooltip_templates" style="display: none;">
        <div id="tooltip_content_{{ $course->id }}">
            <div class="card card-item">
                <div class="card-body">
                    <p class="card-text pb-2">By <a href="teacher-detail.html">{{ $course->instructor->name ?? 'Instructor' }}</a></p>
                    <h5 class="card-title pb-1"><a href="course-details.html">{{ $course->course_name }}</a></h5>
                    <div class="d-flex align-items-center pb-1">
                        @if($course->bestseller == 'yes')
                        <h6 class="ribbon fs-14 mr-2">Bestseller</h6>
                        @endif
                        <p class="text-success fs-14 font-weight-medium">Updated<span class="font-weight-bold pl-1">{{ $course->updated_at->format('F Y') }}</span></p>
                    </div>
                    <ul class="generic-list-item generic-list-item-bullet generic-list-item--bullet d-flex align-items-center fs-14">
                        <li>{{ $course->duration ?? '20 total hours' }}</li>
                        <li>{{ $course->label ?? 'All Levels' }}</li>
                    </ul>
                    <p class="card-text pt-1 fs-14 lh-22">{{ $course->course_title }}</p>
                    @if($course->course_goals)
                    <ul class="generic-list-item fs-14 py-3">
                        @foreach(explode(',', $course->course_goals) as $goal)
                        <li><i class="la la-check mr-1 text-black"></i> {{ $goal }}</li>
                        @endforeach
                    </ul>
                    @endif
                    <div class="d-flex justify-content-between align-items-center">
                        <button type="button" class="btn theme-btn flex-grow-1 mr-3" onclick="addToCart({{ $course->id }})"><i class="la la-shopping-cart mr-1 fs-18"></i> Add to Cart</button>
                        <div class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Add to Wishlist" onclick="addToWishlist({{ $course->id }})"><i class="la la-heart-o wishlist-icon-{{ $course->id }}"></i></div>
                    </div>
                </div>
            </div><!-- end card -->
        </div>
    </div>
    @endforeach
@endforeach