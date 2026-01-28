<!DOCTYPE html>
<html lang="en">
<head>
    @include('frontened.section.link')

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

@include('frontened.section.header')

<!-- ================================
    START BREADCRUMB AREA
================================= -->
<section class="breadcrumb-area section-padding img-bg-2">
    <div class="overlay"></div>
    <div class="container">
        <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between">
            <div class="section-heading">
                <h2 class="section__title text-white">About Us</h2>
            </div>
            <ul class="generic-list-item generic-list-item-white generic-list-item-arrow d-flex flex-wrap align-items-center">
                <li><a href="{{ route('frontend.home') }}">Home</a></li>
                <li>Pages</li>
                <li>About Us</li>
            </ul>
        </div><!-- end breadcrumb-content -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->
<!-- ================================
    END BREADCRUMB AREA
================================= -->

<!-- ================================
       START ABOUT AREA
================================= -->
<section class="about-area section--padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="about-content pb-5">
                    <div class="section-heading">
                        <h5 class="ribbon ribbon-lg mb-2">Learn About Our Work Culture</h5>
                        <h2 class="section__title">
                            We Are Passionate About <br> Online Education
                        </h2>
                        <span class="section-divider"></span>
                        <p class="section__desc pt-4 lh-30">
                            We are committed to providing high-quality online education to learners worldwide. 
                            Our platform connects passionate instructors with eager students, creating a vibrant 
                            learning community where knowledge knows no boundaries.
                        </p>
                    </div><!-- end section-heading -->
                </div><!-- end about-content -->
            </div><!-- end col-lg-6 -->
            <div class="col-lg-6">
                <div class="generic-img-box">
                    <div class="img__item img__item-1">
                        <img src="{{ asset('frontened/images/img-loading.png') }}" data-src="{{ asset('frontened/images/img13.jpg') }}" alt="About image" class="lazy">
                    </div>
                    <div class="img__item img__item-2">
                        <img src="{{ asset('frontened/images/img-loading.png') }}" data-src="{{ asset('frontened/images/img14.jpg') }}" alt="About image" class="lazy">
                    </div>
                </div>
            </div><!-- end col-lg-6 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end about-area -->
<!-- ================================
       END ABOUT AREA
================================= -->

<!-- ================================
       START FUNFACT AREA
================================= -->
<section class="funfact-area section-padding text-center">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 responsive-column-half">
                <div class="counter-item">
                    <div class="counter__icon icon-element mb-3 mx-auto shadow-sm">
                        <i class="la la-users"></i>
                    </div>
                    <div class="counter__content">
                        <span class="counter" data-from="0" data-to="50000">50,000</span>+
                        <p class="counter__meta">Students Enrolled</p>
                    </div>
                </div><!-- end counter-item -->
            </div><!-- end col-lg-3 -->
            <div class="col-lg-3 responsive-column-half">
                <div class="counter-item">
                    <div class="counter__icon icon-element mb-3 mx-auto shadow-sm">
                        <i class="la la-book"></i>
                    </div>
                    <div class="counter__content">
                        <span class="counter" data-from="0" data-to="1000">1,000</span>+
                        <p class="counter__meta">Total Courses</p>
                    </div>
                </div><!-- end counter-item -->
            </div><!-- end col-lg-3 -->
            <div class="col-lg-3 responsive-column-half">
                <div class="counter-item">
                    <div class="counter__icon icon-element mb-3 mx-auto shadow-sm">
                        <i class="la la-chalkboard-teacher"></i>
                    </div>
                    <div class="counter__content">
                        <span class="counter" data-from="0" data-to="500">500</span>+
                        <p class="counter__meta">Expert Instructors</p>
                    </div>
                </div><!-- end counter-item -->
            </div><!-- end col-lg-3 -->
            <div class="col-lg-3 responsive-column-half">
                <div class="counter-item">
                    <div class="counter__icon icon-element mb-3 mx-auto shadow-sm">
                        <i class="la la-globe"></i>
                    </div>
                    <div class="counter__content">
                        <span class="counter" data-from="0" data-to="100">100</span>+
                        <p class="counter__meta">Countries Reached</p>
                    </div>
                </div><!-- end counter-item -->
            </div><!-- end col-lg-3 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end funfact-area -->
<!-- ================================
       END FUNFACT AREA
================================= -->

<!-- ================================
       START MISSION AREA
================================= -->
<section class="about-area section-padding bg-gray">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center">
                    <h5 class="ribbon ribbon-lg mb-2">Our Mission & Vision</h5>
                    <h2 class="section__title">What We Stand For</h2>
                    <span class="section-divider mx-auto"></span>
                </div><!-- end section-heading -->
            </div><!-- end col-lg-12 -->
        </div><!-- end row -->
        <div class="row pt-60px">
            <div class="col-lg-4 responsive-column-half">
                <div class="info-box before-none">
                    <div class="icon-element mx-auto shadow-sm mb-4">
                        <i class="la la-bullseye"></i>
                    </div>
                    <h3 class="info__title mb-2">Our Mission</h3>
                    <p class="info__desc">
                        To democratize education by making high-quality learning accessible to everyone, 
                        everywhere, regardless of their background or location.
                    </p>
                </div><!-- end info-box -->
            </div><!-- end col-lg-4 -->
            <div class="col-lg-4 responsive-column-half">
                <div class="info-box before-none">
                    <div class="icon-element mx-auto shadow-sm mb-4">
                        <i class="la la-eye"></i>
                    </div>
                    <h3 class="info__title mb-2">Our Vision</h3>
                    <p class="info__desc">
                        To become the world's leading online learning platform, empowering millions of 
                        learners to achieve their goals and transform their lives through education.
                    </p>
                </div><!-- end info-box -->
            </div><!-- end col-lg-4 -->
            <div class="col-lg-4 responsive-column-half">
                <div class="info-box before-none">
                    <div class="icon-element mx-auto shadow-sm mb-4">
                        <i class="la la-heart"></i>
                    </div>
                    <h3 class="info__title mb-2">Our Values</h3>
                    <p class="info__desc">
                        Excellence, innovation, integrity, and inclusivity guide everything we do. 
                        We believe in the power of education to change lives and communities.
                    </p>
                </div><!-- end info-box -->
            </div><!-- end col-lg-4 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end about-area -->
<!-- ================================
       END MISSION AREA
================================= -->

<!-- ================================
       START TEAM AREA
================================= -->
<section class="team-area section--padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading text-center">
                    <h5 class="ribbon ribbon-lg mb-2">Meet Our Team</h5>
                    <h2 class="section__title">Our Expert Team Members</h2>
                    <span class="section-divider mx-auto"></span>
                    <p class="section__desc pt-4">
                        Our dedicated team of professionals works tirelessly to bring you the best learning experience.
                    </p>
                </div><!-- end section-heading -->
            </div><!-- end col-lg-12 -->
        </div><!-- end row -->
        <div class="row pt-60px">
            <div class="col-lg-3 responsive-column-half">
                <div class="card card-item">
                    <div class="card-image">
                        <img src="{{ asset('frontened/images/team1.jpg') }}" alt="Team member" class="card-img-top">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title pb-2">John Doe</h5>
                        <p class="card-text fs-14 lh-22 pb-2">CEO & Founder</p>
                        <div class="social-icons social-icons-styled">
                            <a href="#" class="facebook-bg"><i class="la la-facebook"></i></a>
                            <a href="#" class="twitter-bg"><i class="la la-twitter"></i></a>
                            <a href="#" class="linkedin-bg"><i class="la la-linkedin"></i></a>
                        </div>
                    </div>
                </div><!-- end card -->
            </div><!-- end col-lg-3 -->
            <div class="col-lg-3 responsive-column-half">
                <div class="card card-item">
                    <div class="card-image">
                        <img src="{{ asset('frontened/images/team2.jpg') }}" alt="Team member" class="card-img-top">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title pb-2">Jane Smith</h5>
                        <p class="card-text fs-14 lh-22 pb-2">Chief Technology Officer</p>
                        <div class="social-icons social-icons-styled">
                            <a href="#" class="facebook-bg"><i class="la la-facebook"></i></a>
                            <a href="#" class="twitter-bg"><i class="la la-twitter"></i></a>
                            <a href="#" class="linkedin-bg"><i class="la la-linkedin"></i></a>
                        </div>
                    </div>
                </div><!-- end card -->
            </div><!-- end col-lg-3 -->
            <div class="col-lg-3 responsive-column-half">
                <div class="card card-item">
                    <div class="card-image">
                        <img src="{{ asset('frontened/images/team3.jpg') }}" alt="Team member" class="card-img-top">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title pb-2">Mike Johnson</h5>
                        <p class="card-text fs-14 lh-22 pb-2">Head of Education</p>
                        <div class="social-icons social-icons-styled">
                            <a href="#" class="facebook-bg"><i class="la la-facebook"></i></a>
                            <a href="#" class="twitter-bg"><i class="la la-twitter"></i></a>
                            <a href="#" class="linkedin-bg"><i class="la la-linkedin"></i></a>
                        </div>
                    </div>
                </div><!-- end card -->
            </div><!-- end col-lg-3 -->
            <div class="col-lg-3 responsive-column-half">
                <div class="card card-item">
                    <div class="card-image">
                        <img src="{{ asset('frontened/images/team4.jpg') }}" alt="Team member" class="card-img-top">
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title pb-2">Sarah Williams</h5>
                        <p class="card-text fs-14 lh-22 pb-2">Marketing Director</p>
                        <div class="social-icons social-icons-styled">
                            <a href="#" class="facebook-bg"><i class="la la-facebook"></i></a>
                            <a href="#" class="twitter-bg"><i class="la la-twitter"></i></a>
                            <a href="#" class="linkedin-bg"><i class="la la-linkedin"></i></a>
                        </div>
                    </div>
                </div><!-- end card -->
            </div><!-- end col-lg-3 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end team-area -->
<!-- ================================
       END TEAM AREA
================================= -->

@include('frontened.section.footer')

<!-- start scroll top -->
<div id="scroll-top">
    <i class="la la-arrow-up" title="Go top"></i>
</div>
<!-- end scroll top -->

<!-- template js files -->
@include('frontened.section.script')
</body>
</html>
