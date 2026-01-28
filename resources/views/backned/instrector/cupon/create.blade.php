@extends('backned.instrector.master')

@section('content')
<div class="page-content">

				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Coupon', 'subtitle' => 'Add Coupon'])
				<!--end breadcrumb-->
				<div class="row">
					<div class="col-md-12">
						
						<div class="card">
							<div class="card-body p-4">

                            <div style="display: flex; align-items: center; justify-content: space-between;">
                         <h5 class="mb-4">Add Coupon</h5>
                         <a href="{{route('instructor.coupon.index')}}" class="btn btn-primary">Back</a>
                            </div>
							
								<form class="row g-3" method="post" action="{{route('instructor.coupon.store')}}">
                                 @csrf
                                      <div class="col-md-6">
											<label for="coupon_name" class="form-label">Coupon Name</label>
											<input type="text" class="form-control" name="coupon_name" id="coupon_name" placeholder="Enter Coupon Name" value="{{old('coupon_name')}}" required>
										</div>
										<div class="col-md-6">
											<label for="coupon_discount" class="form-label">Coupon Discount (%)</label>
											<input type="number" class="form-control" name="coupon_discount" id="coupon_discount" placeholder="Enter Coupon Discount" value="{{old('coupon_discount')}}" required min="0" max="100">
										</div>

                                        <div class="col-md-6">
											<label for="validity" class="form-label">Coupon Validity Date</label>
											<input type="date" class="form-control" name="validity" id="validity" value="{{old('validity')}}" min="{{ \Carbon\Carbon::now()->format('Y-m-d') }}" required>
										</div>

									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save Coupon</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
			</div>
            @endsection
