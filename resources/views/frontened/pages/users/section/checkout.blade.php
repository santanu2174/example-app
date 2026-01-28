<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <meta name="author" content="TechyDevs">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Checkout - Aduca</title>

    @include('frontened.pages.users.section.link')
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

@include('frontened.pages.users.header')

<!-- ================================
    START BREADCRUMB AREA
================================= -->
<section class="breadcrumb-area py-3 bg-white pattern-bg">
    <div class="container">
        <div class="breadcrumb-content">
            <div class="section-heading">
                <h2 class="section__title">Checkout</h2>
            </div>
        </div><!-- end breadcrumb-content -->
    </div><!-- end container -->
</section><!-- end breadcrumb-area -->
<!-- ================================
    END BREADCRUMB AREA
================================= -->

<!-- ================================
       START CHECKOUT AREA
================================= -->
<section class="checkout-area section--padding">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="card card-item">
                    <div class="card-body">
                        <h3 class="card-title fs-22 pb-3">Billing Details</h3>
                        <div class="divider"><span></span></div>
                                                <form method="post" action="{{ route('store.billing') }}" class="row">
                            @csrf
                            <div class="input-box col-lg-6">
                                <label class="label-text">First Name</label>
                                <div class="form-group">
                                    <input class="form-control form--control @error('first_name') is-invalid @enderror" type="text" name="first_name" value="{{ old('first_name', $billing->first_name ?? '') }}" placeholder="e.g. Alex">
                                    <span class="la la-user input-icon"></span>
                                    @error('first_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div><!-- end input-box -->
                            <div class="input-box col-lg-6">
                                <label class="label-text">Last Name</label>
                                <div class="form-group">
                                    <input class="form-control form--control @error('last_name') is-invalid @enderror" type="text" name="last_name" value="{{ old('last_name', $billing->last_name ?? '') }}" placeholder="e.g. Smith">
                                    <span class="la la-user input-icon"></span>
                                    @error('last_name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div><!-- end input-box -->
                            <div class="input-box col-lg-12">
                                <label class="label-text">Email Address</label>
                                <div class="form-group">
                                    <input class="form-control form--control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email', $billing->email ?? '') }}" placeholder="e.g. alexsmith@gmail.com">
                                    <span class="la la-envelope input-icon"></span>
                                    @error('email')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div><!-- end input-box -->
                            <div class="input-box col-lg-12">
                                <label class="label-text">Phone Number</label>
                                <div class="form-group">
                                    <input class="form-control form--control @error('phone') is-invalid @enderror" type="text" name="phone" value="{{ old('phone', $billing->phone ?? '') }}" placeholder="e.g. +123 456 7890">
                                    <span class="la la-phone input-icon"></span>
                                    @error('phone')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div><!-- end input-box -->
                            <div class="input-box col-lg-12">
                                <label class="label-text">Address</label>
                                <div class="form-group">
                                    <textarea class="form-control form--control @error('address') is-invalid @enderror" name="address" rows="2" placeholder="e.g. 12345 Little Place, Blvd.">{{ old('address', $billing->address ?? '') }}</textarea>
                                    <span class="la la-map-marker input-icon"></span>
                                    @error('address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div><!-- end input-box -->
                            <div class="btn-box col-lg-12">
                                <button type="submit" class="btn theme-btn">Save Billing Details</button>
                            </div>
                        </form>
                    </div><!-- end card-body -->
                </div><!-- end card -->
                <div class="card card-item">
                    <div class="card-body">
                        <h3 class="card-title fs-22 pb-3">Select Payment Method</h3>
                        <div class="divider"><span></span></div>
                        <div class="payment-option-wrap">
                            <div class="payment-tab">
                                <div class="payment-tab-toggle">
                                    <input checked="" id="stripe" name="payment_method" type="radio" value="stripe">
                                    <label for="stripe">Stripe</label>
                                </div>
                                <div class="payment-tab-content">
                                    <p class="fs-15 lh-24">Pay via Stripe with your credit or debit card.</p>
                                </div>
                            </div>
                            <div class="payment-tab">
                                <div class="payment-tab-toggle">
                                    <input id="razorpay" name="payment_method" type="radio" value="razorpay">
                                    <label for="razorpay">Razorpay</label>
                                </div>
                                <div class="payment-tab-content">
                                    <p class="fs-15 lh-24">Pay via Razorpay; you can pay with your credit card, net banking, or UPI.</p>
                                </div>
                            </div>
                        </div>
                    </div><!-- end card-body -->
                </div><!-- end card -->
            </div><!-- end col-lg-7 -->
            <div class="col-lg-5">
                <div class="card card-item">
                    <div class="card-body">
                        <h3 class="card-title fs-22 pb-3">Order Summary</h3>
                        <div class="divider"><span></span></div>
                        <div class="order-details-lists">
                            @php
                                $total = 0;
                                $totalOriginal = 0;
                            @endphp
                            @foreach($carts as $cart)
                            @php
                                $price = $cart->course->discount_price ?? $cart->course->selling_price;
                                $total += $price * $cart->quantity;
                                $totalOriginal += $cart->course->selling_price * $cart->quantity;
                            @endphp
                            <div class="media media-card border-bottom border-bottom-gray pb-3 mb-3">
                                <a href="{{ url('course/details/'.$cart->course->id.'/'.$cart->course->course_name_slug) }}" class="media-img">
                                    <img src="{{ asset($cart->course->course_image) }}" alt="Cart image">
                                </a>
                                <div class="media-body">
                                    <h5 class="fs-15 pb-2"><a href="{{ url('course/details/'.$cart->course->id.'/'.$cart->course->course_name_slug) }}">{{ $cart->course->course_name }}</a></h5>
                                    <p class="text-black font-weight-semi-bold lh-18">
                                        ${{ $price }} 
                                        @if($cart->course->discount_price)
                                        <span class="before-price fs-14">${{ $cart->course->selling_price }}</span>
                                        @endif
                                        <span class="font-weight-normal text-gray pl-1">x {{ $cart->quantity }}</span>
                                    </p>
                                </div>
                            </div><!-- end media -->
                            @endforeach
                            <ul class="generic-list-item">
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Subtotal:</span>
                                    <span>${{ $total }}</span>
                                </li>
                                @if(Session::has('coupon'))
                                @php
                                    $coupon = Session::get('coupon');
                                    $discount = 0;
                                    if($coupon) {
                                        foreach($carts as $cart) {
                                            if($cart->course->instructor_id == $coupon['instructor_id']) {
                                                $price = $cart->course->discount_price ?? $cart->course->selling_price;
                                                $discount += ($price * $cart->quantity * $coupon['coupon_discount']) / 100;
                                            }
                                        }
                                    }
                                    $totalAfterDiscount = $total - $discount;
                                @endphp
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Coupon Discount:</span>
                                    <span>-${{ number_format($discount, 2) }}</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                     <span class="text-black">Coupon Applied:</span>
                                     <span class="text-success">{{ Session::get('coupon')['coupon_name'] }} ({{ Session::get('coupon')['coupon_discount'] }}%)</span>
                                </li>
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Total:</span>
                                    <span>${{ number_format($totalAfterDiscount, 2) }}</span>
                                </li>
                                @else
                                <li class="d-flex align-items-center justify-content-between font-weight-semi-bold">
                                    <span class="text-black">Total:</span>
                                    <span>${{ $total }}</span>
                                </li>
                                @endif
                            </ul>
                            <div class="btn-box border-top border-top-gray pt-3">
                                <p class="fs-14 lh-22 mb-2">By completing your purchase you agree to these <a href="#" class="text-color hover-underline">Terms of Service.</a></p>
                                <form action="{{ route('payment.process') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="total" value="{{ $totalAfterDiscount ?? $total }}">
                                    <input type="hidden" name="payment_method" id="selected_payment_method" value="stripe">
                                    <button type="submit" class="btn theme-btn w-100">Proceed <i class="la la-arrow-right icon ml-1"></i></button>
                                </form>
                            </div>
                        </div><!-- end order-details-lists -->
                    </div><!-- end card-body -->
                </div><!-- end card -->
            </div><!-- end col-lg-5 -->
        </div><!-- end row -->
    </div><!-- end container -->
</section><!-- end checkout-area -->
<!-- ================================
       END CHECKOUT AREA
================================= -->

@include('frontened.section.footer')

@include('frontened.pages.users.section.script')
<script>
    $(document).ready(function(){
        $('input[type=radio][name=payment_method]').change(function() {
            var selectedPaymentMethod = $(this).val();
            $('#selected_payment_method').val(selectedPaymentMethod);
        });
    });
</script>
</body>
</html>