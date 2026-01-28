<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>My Profile - Aduca</title>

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
                    <h3 class="fs-22 font-weight-semi-bold">My Profile</h3>
                </div>
                
                <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between mb-5">
                    <div class="media media-card align-items-center">
                        <div class="media-img media--img media-img-md rounded-full">
                            <img class="rounded-full" src="{{ $user->photo_url }}" alt="Student thumbnail image">
                        </div>
                        <div class="media-body">
                            <h2 class="section__title fs-30">Howdy, {{ $user->name }}</h2>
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
                </div><!-- end breadcrumb-content -->

                <div class="section-block mb-5"></div>
                
                <div class="profile-detail mb-5">
                    <ul class="generic-list-item generic-list-item-flash">
                        <li><span class="profile-name">Registration Date:</span><span class="profile-desc">{{ $user->created_at->format('D d M Y, h:i:s A') }}</span></li>
                        <li><span class="profile-name">Name:</span><span class="profile-desc">{{ $user->name }}</span></li>
                        <li><span class="profile-name">User Name:</span><span class="profile-desc">{{ $user->username }}</span></li>
                        <li><span class="profile-name">Email:</span><span class="profile-desc">{{ $user->email }}</span></li>
                        <li><span class="profile-name">Phone Number:</span><span class="profile-desc">{{ $user->phone }}</span></li>
                        <li>
                            <span class="profile-name">Bio:</span>
                            <span class="profile-desc">{{ $user->bio }}</span>
                        </li>
                    </ul>
                </div>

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