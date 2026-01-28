<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Earnings - Aduca</title>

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
                    <h3 class="fs-24 font-weight-semi-bold">Earnings</h3>
                </div>
                
                <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between mb-5">
                    <div class="media media-card align-items-center">
                        <div class="media-img media--img media-img-md rounded-full">
                            <img class="rounded-full" src="{{ (!empty($user->photo)) ? url('upload/user_images/'.$user->photo) : url('upload/no_image.jpg') }}" alt="Student thumbnail image">
                        </div>
                        <div class="media-body">
                            <h2 class="section__title fs-35">{{ $user->name }}</h2>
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
                            </div><!-- end rating-wrap -->
                        </div><!-- end media-body -->
                    </div><!-- end media -->
                    <div class="file-upload-wrap file-upload-wrap-2 file--upload-wrap">
                        <input type="file" name="files[]" class="multi file-upload-input">
                        <span class="file-upload-text"><i class="la la-upload mr-2"></i>Upload a course</span>
                    </div><!-- file-upload-wrap -->
                </div><!-- end breadcrumb-content -->
                
                <div class="section-block mb-5"></div>
                
                <div class="row">
                    <div class="col-lg-4 responsive-column-half">
                        <div class="card card-item dashboard-info-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-element flex-shrink-0 bg-1 text-white">
                                    <i class="la la-money"></i>
                                </div>
                                <div class="pl-4">
                                    <p class="card-text fs-18">My Balance</p>
                                    <h5 class="card-title pt-2 fs-26">120.20</h5>
                                </div>
                            </div><!-- end card-body -->
                        </div><!-- end card -->
                    </div><!-- end col-lg-4 -->
                    <div class="col-lg-4 responsive-column-half">
                        <div class="card card-item dashboard-info-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-element flex-shrink-0 bg-2 text-white">
                                    <i class="la la-file-text-o"></i>
                                </div>
                                <div class="pl-4">
                                    <p class="card-text fs-18">My Earning</p>
                                    <h5 class="card-title pt-2 fs-26">255.30</h5>
                                </div>
                            </div><!-- end card-body -->
                        </div><!-- end card -->
                    </div><!-- end col-lg-4 -->
                    <div class="col-lg-4 responsive-column-half">
                        <div class="card card-item dashboard-info-card">
                            <div class="card-body d-flex align-items-center">
                                <div class="icon-element flex-shrink-0 bg-3 text-white">
                                    <i class="la la-shopping-cart"></i>
                                </div>
                                <div class="pl-4">
                                    <p class="card-text fs-18">All time sales</p>
                                    <h5 class="card-title pt-2 fs-26">504.10</h5>
                                </div>
                            </div><!-- end card-body -->
                        </div><!-- end card -->
                    </div><!-- end col-lg-4 -->
                </div>

                 <div class="row">
                     <div class="col-lg-6 responsive-column-half">
                         <div class="card card-item">
                             <div class="card-body">
                                 <h3 class="fs-18 font-weight-semi-bold pb-4">Earning Chart for this month (July)</h3>
                                 <canvas id="bar-chart"></canvas>
                                 <ul class="chart-legend mt-40px text-center">
                                     <li>Earning Chart this month</li>
                                 </ul>
                             </div>
                         </div><!-- end card -->
                     </div><!-- end col-lg-6 -->
                 </div>

                <div class="row align-items-center dashboard-copyright-content pb-4">
                    <div class="col-lg-6">
                        <p class="copy-desc">&copy; 2021 Aduca. All Rights Reserved. by <a href="https://techydevs.com/">TechyDevs</a></p>
                    </div><!-- end col-lg-6 -->
                    <div class="col-lg-6">
                        <ul class="generic-list-item d-flex flex-wrap align-items-center fs-14 justify-content-end">
                            <li class="mr-3"><a href="terms-and-conditions.html">Terms & Conditions</a></li>
                            <li><a href="privacy-policy.html">Privacy Policy</a></li>
                        </ul>
                    </div><!-- end col-lg-6 -->
                </div><!-- end row -->
            </div><!-- end col-lg-10 -->
        </div><!-- end row -->
    </div><!-- end container-fluid -->
</section><!-- end dashboard-area -->

<div id="scroll-top">
    <i class="la la-arrow-up" title="Go top"></i>
</div>

@include('frontened.pages.users.section.script')
</body>
</html>