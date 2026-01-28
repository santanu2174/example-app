<!DOCTYPE html>
<html lang="en">
<head>
    @include('frontened.section.link')
    <title>Notifications - {{ Auth::user()->name }}</title>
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
                   <h3 class="fs-24 font-weight-semi-bold">All Notifications</h3>
                   <span class="fs-15 text-gray mt-2">{{ count($notifications) }} Notifications</span>
               </div>

                <div class="review-wrap">
                    @forelse($notifications as $notification)
                    <div class="media media-card border-bottom border-bottom-gray pb-4 mb-4">
                        <div class="media-img mr-4 rounded-full">
                            <div class="icon-element icon-element-sm bg-1 text-white shadow-sm">
                                <i class="la la-bell"></i>
                            </div>
                        </div>
                        <div class="media-body">
                            <h5 class="fs-15 font-weight-semi-bold">{{ $notification->data['message'] }}</h5>
                            <span class="fs-13 text-gray d-block">{{ $notification->created_at->format('d M Y, h:i A') }} ({{ $notification->created_at->diffForHumans() }})</span>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-5">
                        <div class="icon-element icon-element-lg bg-light text-color shadow-sm mb-3 mx-auto">
                            <i class="la la-bell-o"></i>
                        </div>
                        <h4 class="fs-20 font-weight-bold">No Notifications Found</h4>
                        <p class="fs-15 text-gray mt-2">You don't have any notifications yet.</p>
                    </div>
                    @endforelse
                </div>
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
