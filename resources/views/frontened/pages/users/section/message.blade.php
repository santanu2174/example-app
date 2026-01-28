<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Message - Aduca</title>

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
                    <h3 class="fs-24 font-weight-semi-bold">Message</h3>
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
                            </div>
                        </div>
                    </div>
                </div><!-- end breadcrumb-content -->
                
                <div class="dashboard-message-wrapper d-flex my-4">
                    <div class="message-sidebar">
                        <form action="#" class="p-4">
                            <div class="form-group mb-0">
                                <input class="form-control form--control form--control-gray pl-3" type="text" placeholder="Search...">
                                <button type="submit" class="search-icon"><i class="la la-search"></i></button>
                            </div>
                        </form>
                        <div class="message-inbox-item border-bottom border-bottom-gray">
                            <div class="notification-body scrolled-box scrolled--box custom-scrollbar-styled">
                                <a href="#" class="media media-card align-items-center message-active">
                                    <div class="avatar-sm flex-shrink-0 mr-2 position-relative">
                                        <img class="rounded-full img-fluid" src="{{ asset('frontened/images/small-avatar-1.jpg') }}" alt="Avatar image">
                                        <span class="dot-status bg-success position-absolute bottom-0 right-0"></span>
                                    </div>
                                    <div class="media-body overflow-hidden">
                                        <h5 class="fs-14">Daniel Hardman</h5>
                                        <p class="text-truncate lh-18 pt-1 text-gray fs-13">How the hell am I supposed to get a jury to believe you when I am not even sure that I do</p>
                                        <span class="fs-12 d-block lh-18 pt-1 text-gray">5 min ago</span>
                                    </div>
                                </a>
                                <a href="#" class="media media-card align-items-center">
                                    <div class="avatar-sm flex-shrink-0 mr-2 position-relative">
                                        <img class="rounded-full img-fluid" src="{{ asset('frontened/images/small-avatar-1.jpg') }}" alt="Avatar image">
                                        <span class="dot-status position-absolute bottom-0 right-0"></span>
                                    </div>
                                    <div class="media-body overflow-hidden">
                                        <h5 class="fs-14">Daniel Hardman <span class="badge badge-success p-1 ml-2">2</span></h5>
                                        <p class="text-truncate lh-18 pt-1 text-gray fs-13">How the hell am I supposed to get a jury to believe you when I am not even sure that I do</p>
                                        <span class="fs-12 d-block lh-18 pt-1 text-gray">5 min ago</span>
                                    </div>
                                </a>
                                <!-- More items can be added dynamically -->
                            </div>
                        </div><!-- end message-inbox-item -->
                    </div><!-- message-sidebar -->
                    <div class="message-content flex-grow-1">
                        <div class="message-header bg-gray d-flex align-items-center justify-content-between p-4 border-bottom border-bottom-gray">
                            <div class="media media-card align-items-center">
                                <div class="avatar-sm flex-shrink-0 mr-2">
                                    <img class="rounded-full img-fluid" src="{{ asset('frontened/images/small-avatar-1.jpg') }}" alt="Avatar image">
                                </div>
                                <div class="media-body overflow-hidden">
                                    <h5 class="fs-14">Daniel Hardman</h5>
                                    <span class="fs-12 d-block lh-18 pt-1 text-success">Online</span>
                                </div>
                            </div>
                            <div class="icon-element icon-element-sm shadow-sm cursor-pointer" data-toggle="tooltip" data-placement="top" title="Clear chart">
                                <i class="la la-trash"></i>
                            </div>
                        </div><!-- message-header -->
                        <div class="conversation-wrap">
                            <div class="conversation-box custom-scrollbar-styled">
                                <div class="message-time text-center mb-3">
                                    <span class="ribbon">30 Jan, 2020</span>
                                </div>
                                <div class="conversation-item message-sent mb-3">
                                    <div class="media media-card align-items-center">
                                        <div class="avatar-sm flex-shrink-0 mr-4">
                                            <img class="rounded-full img-fluid" src="{{ asset('frontened/images/small-avatar-1.jpg') }}" alt="Avatar image">
                                        </div>
                                        <div class="media-body d-flex align-items-center">
                                            <div class="generic-action-wrap generic--action-wrap-3">
                                                <div class="dropdown">
                                                    <a class="action-btn" href="#" role="button" id="dropdownMenuLinkFour" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="la la-ellipsis-v"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLinkFour">
                                                        <a class="dropdown-item" href="#">Copy</a>
                                                        <a class="dropdown-item" href="#">Cut</a>
                                                        <a class="dropdown-item" href="#">Edit</a>
                                                        <a class="dropdown-item" href="#">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="message-body">
                                                <h5 class="fs-13"> How the hell am I supposed to get a jury to believe you when I am not even sure that I do? 😒</h5>
                                                <span class="fs-12 d-block lh-18 pt-1">11:44 AM <i class="la la-check ml-1"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- conversation-item -->
                                <div class="conversation-item message-reply mb-3">
                                    <div class="media media-card align-items-center">
                                        <div class="avatar-sm flex-shrink-0 mr-4">
                                            <img class="rounded-full img-fluid" src="{{ asset('frontened/images/small-avatar-1.jpg') }}" alt="Avatar image">
                                        </div>
                                        <div class="media-body d-flex align-items-center">
                                            <div class="generic-action-wrap generic--action-wrap-3">
                                                <div class="dropdown">
                                                    <a class="action-btn" href="#" role="button" id="dropdownMenuLinkFive" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="la la-ellipsis-v"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuLinkFive">
                                                        <a class="dropdown-item" href="#">Copy</a>
                                                        <a class="dropdown-item" href="#">Cut</a>
                                                        <a class="dropdown-item" href="#">Edit</a>
                                                        <a class="dropdown-item" href="#">Delete</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="message-body">
                                                <h5 class="fs-13">When you're backed against the wall, break the god damn thing down.</h5>
                                                <span class="fs-12 d-block lh-18 pt-1">11:44 AM <i class="la la-check ml-1"></i></span>
                                            </div>
                                        </div>
                                    </div>
                                </div><!-- conversation-item -->
                            </div><!-- conversation-box -->
                        </div><!-- conversation-wrap -->
                        <div class="message-reply-body d-flex align-items-center pt-2 px-4 border-top border-top-gray">
                            <form action="#" class="flex-grow-1">
                                <textarea class="emoji-picker" placeholder="Your message" rows="3"></textarea>
                            </form>
                            <div class="file-upload-wrap file--upload-wrap file-upload-wrap-3">
                                <input type="file" name="files[]" class="multi file-upload-input lh-18" multiple>
                                <span class="file-upload-text"><i class="la la-paperclip"></i></span>
                            </div><!-- file-upload-wrap -->
                            <button type="button" class="message-send icon-element icon-element-xs bg-1 text-white ml-2 border-0">
                                <i class="la la-paper-plane"></i>
                            </button>
                        </div>
                    </div><!-- message-content -->
                </div><!-- dashboard-message-wrapper -->
                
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