<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>My Courses - Aduca</title>

    @include('frontened.pages.users.section.link')
</head>
<body>


<!-- ================================
    START DASHBOARD AREA
================================= -->
<section class="dashboard-area section--padding pt-0">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-2 col-md-3">
                @include('frontened.pages.users.sidebar')
            </div>
            <div class="col-lg-10 col-md-9">
                @include('frontened.pages.users.header')
                
                <div class="dashboard-heading mb-5">
                    <h3 class="fs-22 font-weight-semi-bold">My Courses</h3>
                </div>
                
                <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between mb-5">
                    <div class="media media-card align-items-center">
                        <div class="media-img media--img media-img-md rounded-full">
                            <img class="rounded-full" src="{{ (!empty($user->photo)) ? url('upload/user_images/'.$user->photo) : url('upload/no_image.jpg') }}" alt="Student thumbnail image">
                        </div>
                        <div class="media-body">
                        <h2 class="section__title fs-35">Howdy, {{ $user->name }}</h2>
                        <div class="rating-wrap d-flex align-items-center pt-2">
                            <div class="review-stars">
                                <span class="rating-number">4.4</span>
                                <span class="la la-star"></span>
                                <span class="la la-star"></span>
                                <span class="la la-star"></span>
                                <span class="la la-star"></span>
                                <span class="la la-star-o"></span>
                            </div>
                            <span class="rating-total pl-1">(20,230)</span>
                        </div>
                    </div>
                </div>
                <div class="file-upload-wrap">
                    <a href="#" class="btn theme-btn theme-btn-sm theme-btn-transparent"><i class="la la-upload mr-2"></i> Upload a course</a>
                </div>
            </div><!-- end breadcrumb-content -->

            <div class="section-block mb-5"></div>
            <div class="row">
               <div class="col-lg-12">
                    <h3 class="fs-24 font-weight-semi-bold">My Courses</h3>
                   </div>
                </div>
                
                <div class="card card-item card-item-list-layout">
                    <div class="card-image">
                        <a href="course-details.html" class="d-block">
                            <img class="card-img-top" src="{{ asset('frontened/images/img8.jpg') }}" alt="Card image cap">
                        </a>
                        <div class="course-badge-labels">
                            <div class="course-badge">Bestseller</div>
                            <div class="course-badge blue">-39%</div>
                        </div>
                    </div><!-- end card-image -->
                    <div class="card-body">
                        <h6 class="ribbon ribbon-blue-bg fs-14 mb-3">All Levels</h6>
                        <h5 class="card-title"><a href="course-details.html">The Business Intelligence Analyst Course 2021</a></h5>
                        <p class="card-text"><a href="teacher-detail.html">Jose Portilla</a></p>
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
                        <ul class="card-duration d-flex align-items-center fs-15 pb-2">
                            <li class="mr-2">
                                <span class="text-black">Status:</span>
                                <span class="badge badge-success text-white">Published</span>
                            </li>
                            <li class="mr-2">
                                <span class="text-black">Duration:</span>
                                <span>3 hours 20 min</span>
                            </li>
                            <li class="mr-2">
                                <span class="text-black">Students:</span>
                                <span>30,405</span>
                            </li>
                        </ul>
                        <div class="d-flex justify-content-between align-items-center">
                            <p class="card-price text-black font-weight-bold">129.99</p>
                            <div class="icon-element-group">
                                <a href="#" class="icon-element icon-element-sm shadow-sm cursor-pointer" title="View"><i class="la la-eye"></i></a>
                                <a href="#" class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Edit"><i class="la la-edit"></i></a>
                                <a href="#" class="icon-element icon-element-sm shadow-sm cursor-pointer" title="Delete"><i class="la la-trash"></i></a>
                            </div>
                        </div>
                    </div><!-- end card-body -->
                </div><!-- end card -->
                
                @include('frontened.section.footer')
            </div>
        </div>
    </div>
</section>
<!-- ================================
    END DASHBOARD AREA
================================= -->

@include('frontened.pages.users.section.script')
</body>
</html>