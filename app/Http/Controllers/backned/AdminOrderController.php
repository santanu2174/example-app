<?php

namespace App\Http\Controllers\backned;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class AdminOrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['course', 'user', 'payment'])->latest()->get();
        return view('backned.admin.order.all_order', compact('orders'));
    }

    public function orderDetails($id){
        $order = Order::with(['course', 'user', 'payment'])->where('id',$id)->first();
        $orderItem = Order::where('id',$id)->orderBy('id','DESC')->get();

        return view('backned.admin.order.order_details',compact('order','orderItem'));
    }
}
