@extends('backned.admin.master')
@section('content')

<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Order', 'subtitle' => 'Order Details'])
    <!--end breadcrumb-->
    <div class="row row-cols-1 row-cols-md-1 row-cols-lg-2 row-cols-xl-2">
        <div class="col">
            <div class="card">
               <div class="card-header"><h4>Shipping Details</h4></div> 
               <hr>
               <div class="card-body">
                 <table class="table" style="background:#F4F6FA;font-weight: 600;">
                    <tr>
                        <th>Shipping Name:</th>
                        <th>{{ $order->payment->name }}</th>
                    </tr>
                    <tr>
                        <th>Shipping Phone:</th>
                        <th>{{ $order->payment->phone }}</th>
                    </tr>
                    <tr>
                        <th>Shipping Email:</th>
                        <th>{{ $order->payment->email }}</th>
                    </tr>
                    <tr>
                        <th>Order Date:</th>
                        <th>{{ $order->created_at->format('d M Y') }}</th>
                    </tr>
                    
                 </table>
               </div>
            </div>
        </div>
        <div class="col">
            <div class="card">
               <div class="card-header"><h4>Order Details
                <span class="text-danger">Invoice : {{ $order->payment->transaction_id }}</span></h4>
                </div> 
               <hr>
               <div class="card-body">
                <table class="table" style="background:#F4F6FA;font-weight: 600;">
                    <tr>
                        <th> Name:</th>
                        <th>{{ $order->user->name }}</th>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <th>{{ $order->user->phone }}</th>
                    </tr>
                    <tr>
                        <th>Payment Type:</th>
                        <th>{{ $order->payment->payment_type }}</th>
                    </tr>
                    <tr>
                        <th>Trans Id:</th>
                        <th>{{ $order->payment->transaction_id }}</th>
                    </tr>
                    <tr>
                        <th>Order Amount:</th>
                        <th>${{ $order->payment->amount }}</th>
                    </tr>
                    <tr>
                        <th>Order Status:</th>
                        <th> <span class="badge bg-success" style="font-size: 15px;">{{ $order->payment->status }}</span> </th>
                    </tr>
                    
                 </table>
               </div>
            </div>
        </div>
    </div>
    <div class="row row-cols-1 row-cols-md-1 row-cols-lg-2 row-cols-xl-1">
        <div class="col">
            <div class="card">
                <div class="table-responsive">
                    <table class="table" style="font-weight: 600;" >
                        <tbody>
                            <tr>
                                <td class="col-md-1">
                                    <label>Images</label>
                                </td>
                                <td class="col-md-2">
                                    <label>Course Name</label>
                                </td>
                                <td class="col-md-2">
                                    <label>Vendor Name</label>
                                </td>
                                <td class="col-md-2">
                                    <label>Category</label>
                                </td>
                                <td class="col-md-2">
                                    <label>Price</label>
                                </td>
                            </tr>
                            @foreach($orderItem as $item)
                            <tr>
                                <td class="col-md-1">
                                    <label><img src="{{ asset($item->course->course_image) }}" style="width:50px; height:50px;"></label>
                                </td>
                                <td class="col-md-2">
                                    <label>{{ $item->course->course_name }}</label>
                                </td>
                                <td class="col-md-2">
                                    <label>
                                        @if($item->course->instructor_id)
                                        {{ $item->course->instructor->name }}
                                        @else
                                        Admin
                                        @endif
                                    </label>
                                </td>
                                <td class="col-md-2">
                                    <label>{{ $item->course->category->name }}</label>
                                </td>
                                <td class="col-md-2">
                                    <label>${{ $item->price }}</label>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
