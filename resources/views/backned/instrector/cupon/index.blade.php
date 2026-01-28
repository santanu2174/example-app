@extends('backned.instrector.master')

@section('content')

<div class="page-content">
				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Coupon', 'subtitle' => 'All Coupons'])
				<!--end breadcrumb-->
				<div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 text-uppercase">All Coupons</h6>
                    <a href="{{ route('instructor.coupon.create') }}" class="btn btn-primary">Add Coupon</a>
                </div>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>No</th>
										<th>Coupon Name</th>
										<th>Discount (%)</th>
										<th>Validity</th>
                                        <th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach($coupons as $key => $item)
									<tr>
										<td>{{ $key+1 }}</td>
										<td>{{ $item->coupon_name }}</td>
										<td>{{ $item->coupon_discount }}%</td>
                                        <td>{{ \Carbon\Carbon::parse($item->validity)->format('D, d F Y') }}</td>
                                        <td>
                                            @if($item->validity >= \Carbon\Carbon::now()->format('Y-m-d'))
                                                <span class="badge bg-success">Valid</span>
                                            @else
                                                <span class="badge bg-danger">Invalid</span>
                                            @endif
                                        </td>
										<td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('instructor.coupon.edit', $item->id) }}" class="btn btn-info" title="Edit"><i class='bx bxs-edit'></i></a>
                                                <form action="{{ route('instructor.coupon.destroy', $item->id) }}" method="POST" id="delete-form-{{$item->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger delete-btn" data-id="{{$item->id}}" title="Delete"><i class='bx bxs-trash'></i></button>
                                                </form>
                                            </div>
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
