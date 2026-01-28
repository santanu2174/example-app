<!DOCTYPE html>
<html lang="en">
<head>
    @include('frontened.section.link')
    <title>Dashboard - {{ $user->name }}</title>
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
                <div class="card card-item">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-4 pb-4 border-bottom border-gray">
                            <div class="d-flex align-items-center">
                                <div class="avatar-container mr-4">
                                    <img src="{{ $user->photo_url }}" alt="{{ $user->name }}" class="rounded-circle shadow-sm" style="width: 80px; height: 80px; object-fit: cover;">
                                </div>
                                <div>
                                    <h3 class="fs-24 font-weight-bold text-dark mb-1">{{ $user->name }}</h3>
                                    <div class="d-flex align-items-center">
                                        <span class="text-warning fs-16 font-weight-bold mr-2">4.4</span>
                                        <span class="mr-2 text-warning">
                                            <i class="la la-star"></i>
                                            <i class="la la-star"></i>
                                            <i class="la la-star"></i>
                                            <i class="la la-star"></i>
                                            <i class="la la-star-half-o"></i>
                                        </span>
                                        <span class="fs-14 text-gray">(20,230)</span>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <a href="#" class="btn theme-btn theme-btn-transparent font-weight-medium">
                                    <i class="la la-upload mr-1"></i> Upload a course
                                </a>
                            </div>
                        </div>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <strong>Success!</strong> {{ session('success') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <!-- Quick Stats -->
                        <div class="row mb-5">
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card card-item card-item-hover p-4 border border-gray shadow-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-element icon-element-lg shadow-sm flex-shrink-0 mr-3 text-white" style="background-color: #ec5252;">
                                            <i class="la la-mouse-pointer"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray fs-15 font-weight-medium mb-1">Enrolled Courses</p>
                                            <h3 class="card-title fs-20">{{ $enrolled_courses }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card card-item card-item-hover p-4 border border-gray shadow-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-element icon-element-lg shadow-sm flex-shrink-0 mr-3 text-white" style="background-color: #7234e4;">
                                            <i class="la la-clipboard"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray fs-15 font-weight-medium mb-1">Wishlist Courses</p>
                                            <h3 class="card-title fs-20">{{ $wishlist_courses }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 mb-4">
                                <div class="card card-item card-item-hover p-4 border border-gray shadow-none">
                                    <div class="d-flex align-items-center">
                                        <div class="icon-element icon-element-lg shadow-sm flex-shrink-0 mr-3 text-white" style="background-color: #f38f26;">
                                            <i class="la la-shopping-cart"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray fs-15 font-weight-medium mb-1">Total Purchase Amount</p>
                                            <h3 class="card-title fs-20">${{ $total_purchase }}</h3>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="section-block mb-4"></div>

                        <!-- Account Information -->
                        <h4 class="fs-20 mb-3">Account Information</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <ul class="generic-list-item">
                                    <li><strong>Full Name:</strong> {{ $user->name }}</li>
                                    <li><strong>Email:</strong> {{ $user->email }}</li>
                                    <li><strong>Login Method:</strong> 
                                        @if($user->google_id)
                                            <span class="badge badge-success">
                                                <i class="la la-google"></i> Google
                                            </span>
                                        @else
                                            <span class="badge badge-info">
                                                <i class="la la-envelope"></i> Email/Password
                                            </span>
                                        @endif
                                    </li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul class="generic-list-item">
                                    <li><strong>Role:</strong> 
                                        <span class="badge badge-primary">
                                            {{ ucfirst($user->role) }}
                                        </span>
                                    </li>
                                    <li><strong>Status:</strong> 
                                        @if($user->status == '1')
                                            <span class="badge badge-success">
                                                <i class="la la-check-circle"></i> Active
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                <i class="la la-times-circle"></i> Inactive
                                            </span>
                                        @endif
                                    </li>
                                    <li><strong>Member Since:</strong> 
                                        {{ $user->created_at->format('M d, Y') }}
                                    </li>
                                </ul>
                            </div>
                        </div>


                        <div class="section-block my-4"></div>



                        <!-- Action Buttons -->
                        <div class="btn-box d-flex flex-wrap align-items-center">
                            <a href="{{ route('frontened.logout') }}" class="btn theme-btn mr-2 mb-2">
                                <i class="la la-sign-out mr-1"></i> Logout
                            </a>
                            <a href="{{ route('frontend.home') }}" class="btn theme-btn theme-btn-white mb-2">
                                <i class="la la-home mr-1"></i> Back to Home
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ================================
    END DASHBOARD AREA
================================= -->

@include('frontened.section.footer')

<!-- start scroll top -->
<div id="scroll-top">
    <i class="la la-arrow-up" title="Go top"></i>
</div>
<!-- end scroll top -->

@include('frontened.section.script')
</body>
</html>