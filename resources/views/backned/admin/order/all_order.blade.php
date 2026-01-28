@extends('backned.admin.master')
@section('content')

<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Order', 'subtitle' => 'All Orders'])
    <!--end breadcrumb-->

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sl</th>
                            <th>Date</th>
                            <th>Invoice</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                        <tbody>
                        @foreach($orders as $key => $item)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $item->created_at->format('d M Y') }}</td>
                            <td>{{ $item->payment->transaction_id }}</td>
                            <td>${{ $item->payment->amount }}</td>
                            <td>{{ $item->payment->payment_type }}</td>
                            <td>
                                @if($item->payment->status == 'succes')
                                <span class="badge bg-success">Success</span>
                                @elseif($item->payment->status == 'pending')
                                <span class="badge bg-danger">Pending</span>
                                @else
                                <span class="badge bg-secondary">{{ $item->payment->status }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.order.details', $item->id) }}" class="btn btn-info" title="Details"><i class="lni lni-eye"></i></a>
                                <a href="" class="btn btn-danger" id="delete" title="delete"><i class="lni lni-trash"></i></a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection
