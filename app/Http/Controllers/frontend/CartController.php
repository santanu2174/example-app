<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\Coupon;
use Illuminate\Support\Facades\Session;
use Razorpay\Api\Api;
use App\Models\Payment;
use App\Models\Order;
use App\Models\Notification;
use Illuminate\Support\Facades\Notification as FacadesNotification;
use App\Notifications\NewCourse;
use App\Notifications\CourseEnroll;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Webhook\Event;
use Stripe\Webhook\Webhook;

class CartController extends Controller
{
    public function ApplyCoupon(Request $request)
    {
        $coupon_name = $request->coupon_name;
        $coupon = Coupon::where('coupon_name', $coupon_name)->where('status', 1)->first();

        if ($coupon) {
            if ($coupon->validity < Carbon::now()->format('Y-m-d')) {
                return response()->json(['error' => 'Coupon Date Expired']);
            }
            
            // Check if cart has courses from this instructor
            $carts = Cart::with('course')->where('user_id', Auth::id())->get();
            $instructor_courses = $carts->filter(function($cart) use ($coupon) {
                return $cart->course && $cart->course->instructor_id == $coupon->instructor_id;
            });

            if ($instructor_courses->count() > 0) {
                Session::put('coupon', [
                    'coupon_name' => $coupon->coupon_name,
                    'coupon_discount' => $coupon->coupon_discount,
                    'discount_amount' => $coupon->coupon_discount, // Percentage or fixed amount? Assuming percentage for now based on typical implementation, or we can handle logic in view. Let's store just the object data.
                    'instructor_id' => $coupon->instructor_id
                ]);
                return response()->json(['success' => 'Coupon Applied Successfully']);
            } else {
                return response()->json(['error' => 'This coupon is not valid for any course in your cart']);
            }

        } else {
            return response()->json(['error' => 'Invalid Coupon']);
        }
    }
    
    public function AddToCart(Request $request, $course_id)
    {
        if (Auth::check()) {
            $exists = Cart::where('user_id', Auth::id())->where('course_id', $course_id)->first();

            if (!$exists) {
                Cart::insert([
                    'user_id' => Auth::id(),
                    'course_id' => $course_id,
                    'created_at' => Carbon::now(),
                ]);
                return response()->json(['success' => 'Course added to your cart successfully']);
            } else {
                return response()->json(['error' => 'This course is already in your cart']);
            }
        } else {
            return response()->json(['error' => 'Please login to your account first']);
        }
    }

    public function GetCartCourse()
    {
        $carts = Cart::with('course.instructor')->where('user_id', Auth::id())->latest()->get();
        $cartQty = Cart::where('user_id', Auth::id())->count();

        return response()->json([
            'carts' => $carts,
            'cartQty' => $cartQty,
        ]);
    }

    public function RemoveCoupon()
    {
        Session::forget('coupon');
        return redirect()->back()->with('success', 'Coupon Removed Successfully');
    }

    public function RemoveCartCourse($id)
    {
        Cart::where('user_id', Auth::id())->where('id', $id)->delete();
        return response()->json(['success' => 'Successfully course removed from cart']);
    }

    public function UpdateCartQuantity(Request $request)
    {
        $cart_id = $request->cart_id;
        $quantity = $request->quantity;

        Cart::where('id', $cart_id)->where('user_id', Auth::id())->update([
            'quantity' => $quantity
        ]);

        return response()->json(['success' => 'Cart quantity updated successfully']);
    }
    public function PaymentProcess(Request $request)
    {
        $data = $request->all(); // Still get payment method from request
        
        if(!isset($data['payment_method'])) {
             return redirect()->back()->with('error', 'Please select a payment method');
        }
        $payment_method = $data['payment_method'];

        // Recalculate Total
        $carts = Cart::with('course')->where('user_id', Auth::id())->get();
        $total = 0;
        foreach($carts as $cart) {
             $price = $cart->course->discount_price ?? $cart->course->selling_price;
             $total += $price * $cart->quantity;
        }

        if(Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $discount = 0;
            if($coupon) {
                foreach($carts as $cart) {
                     if($cart->course && $cart->course->instructor_id == $coupon['instructor_id']) {
                        $price = $cart->course->discount_price ?? $cart->course->selling_price;
                        $discount += ($price * $cart->quantity * $coupon['coupon_discount']) / 100;
                     }
                }
            }
            $total = $total - $discount;
        }
        
        $data['total'] = $total; // Store recalculated total in data

        if($payment_method == 'stripe') {
            Stripe::setApiKey(env('STRIPE_SECRET'));
            
            try {
                $token = PaymentIntent::create([
                    'amount' => $total * 100,
                    'currency' => 'usd',
                    'description' => 'Course Payment',
                    'metadata' => ['order_id' => '12345'],
                ]);

                $data = [
                    'client_secret' => $token->client_secret,
                    'total' => $total, // Stripe view often displays dollars
                    'stripe_key' => env('STRIPE_KEY'),
                ];

                return view('frontened.payment.stripe', compact('data'));
            } catch (\Exception $e) {
                return redirect()->back()->with('error', $e->getMessage());
            }

        } elseif($payment_method == 'razorpay') {
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $order = $api->order->create([
                'receipt'         => 'order_rcptid_11',
                'amount'          => intval($total * 100), // Ensure integer
                'currency'        => 'INR'
            ]);
            $data = [
                'order_id' => $order['id'],
                'total' => $total * 100, // Send as paise for Razorpay view
                 'name' => Auth::user()->name,
                 'email' => Auth::user()->email,
                 'phone' => Auth::user()->phone ?? '9999999999',
            ];
             return view('frontened.payment.razorpay', compact('data'));
        } else {
            return redirect()->back()->with('error', 'Please select a payment method');
        }
    }

    public function RazorpaySuccess(Request $request)
    {
        // Recalculate Total
        $carts = Cart::with('course')->where('user_id', Auth::id())->get();
        $total = 0;
        foreach($carts as $cart) {
             $price = $cart->course->discount_price ?? $cart->course->selling_price;
             $total += $price * $cart->quantity;
        }

        if(Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $discount = 0;
            if($coupon) {
                foreach($carts as $cart) {
                     if($cart->course && $cart->course->instructor_id == $coupon['instructor_id']) {
                        $price = $cart->course->discount_price ?? $cart->course->selling_price;
                        $discount += ($price * $cart->quantity * $coupon['coupon_discount']) / 100;
                     }
                }
            }
            $total = $total - $discount;
        }

        // Store Payment
        $payment_id = Payment::insertGetId([
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
            'status' => 'success',
            'amount' => $total,
            'payment_type' => 'Razorpay',
            'transaction_id' => $request->razorpay_payment_id,
            'currency' => 'INR',
            'user_id' => Auth::id(),
            'created_at' => Carbon::now(),
        ]);

        // Store Orders
        foreach($carts as $cart) {
            Order::insert([
                'payment_id' => $payment_id,
                'user_id' => Auth::id(),
                'course_id' => $cart->course_id,
                'instructor_id' => $cart->course->instructor_id,
                'price' => $cart->course->discount_price ?? $cart->course->selling_price,
                'created_at' => Carbon::now(),
            ]);
            
            $course = Course::where('id', $cart->course_id)->first();
            Notification::send(auth()->user(), new CourseEnroll($course->course_name));
        }

        // Clear Cart & Coupon
        Cart::where('user_id', Auth::id())->delete();
        Session::forget('coupon');

        return redirect()->route('frontened.course.enroll')->with('success', 'Payment Successful! Course Enrolled.');
    }

    public function StripeSuccess(Request $request)
    {
        // Recalculate Total
        $carts = Cart::with('course')->where('user_id', Auth::id())->get();
        $total = 0;
        foreach($carts as $cart) {
             $price = $cart->course->discount_price ?? $cart->course->selling_price;
             $total += $price * $cart->quantity;
        }

        if(Session::has('coupon')) {
            $coupon = Session::get('coupon');
            $discount = 0;
            if($coupon) {
                foreach($carts as $cart) {
                     if($cart->course && $cart->course->instructor_id == $coupon['instructor_id']) {
                        $price = $cart->course->discount_price ?? $cart->course->selling_price;
                        $discount += ($price * $cart->quantity * $coupon['coupon_discount']) / 100;
                     }
                }
            }
            $total = $total - $discount;
        }

        // Store Payment
        $payment_id = Payment::insertGetId([
            'name' => Auth::user()->name,
            'email' => Auth::user()->email,
            'phone' => Auth::user()->phone,
            'status' => 'success',
            'amount' => $total,
            'payment_type' => 'Stripe',
            'transaction_id' => $request->payment_intent,
            'currency' => 'USD',
            'user_id' => Auth::id(),
            'created_at' => Carbon::now(),
        ]);

        // Store Orders
        foreach($carts as $cart) {
            Order::insert([
                'payment_id' => $payment_id,
                'user_id' => Auth::id(),
                'course_id' => $cart->course_id,
                'instructor_id' => $cart->course->instructor_id,
                'price' => $cart->course->discount_price ?? $cart->course->selling_price,
                'created_at' => Carbon::now(),
            ]);
            
            $course = Course::where('id', $cart->course_id)->first();
            Notification::send(auth()->user(), new CourseEnroll($course->course_name));
        }

        // Clear Cart & Coupon
        Cart::where('user_id', Auth::id())->delete();
        Session::forget('coupon');

        return redirect()->route('frontened.course.enroll')->with('success', 'Stripe Payment Successful! Course Enrolled.');
    }
}
