<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Edit Profile - Aduca</title>

    @include('frontened.pages.users.section.link')
    <!-- end inject -->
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
                    <h3 class="fs-22 font-weight-semi-bold">Settings</h3>
                </div>

                <div class="breadcrumb-content d-flex flex-wrap align-items-center justify-content-between mb-5">
                    <div class="media media-card align-items-center">
                        <div class="media-img media--img media-img-md rounded-full">
                            <img class="rounded-full" src="{{ $user->photo_url }}" alt="Student thumbnail image" id="showImage">
                        </div>
                        <div class="media-body">
                            <h2 class="section__title fs-30">{{ $user->name }}</h2>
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
                
                @include('frontened.pages.users.partials.profile-tabs')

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

<!-- start scroll top -->
<div id="scroll-top">
    <i class="la la-arrow-up" title="Go top"></i>
</div>
<!-- end scroll top -->

<!-- Modal -->
<div class="modal fade modal-container" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-body text-center">
                <span class="la la-exclamation-circle fs-60 text-warning"></span>
                <h4 class="modal-title fs-19 font-weight-semi-bold pt-2 pb-1" id="deleteModalTitle">Your account will be deleted permanently!</h4>
                <p>Are you sure you want to delete your account?</p>
                <div class="btn-box pt-4">
                    <button type="button" class="btn font-weight-medium mr-3" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn theme-btn theme-btn-sm lh-30">Ok, Delete</button>
                </div>
            </div><!-- end modal-body -->
        </div><!-- end modal-content -->
    </div><!-- end modal-dialog -->
</div><!-- end modal -->


@include('frontened.pages.users.section.script')

<script type="text/javascript">
    $(document).ready(function(){
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });
</script>
</body>
</html>