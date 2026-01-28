@extends('backned.admin.master')
@section('content')
<div class="page-content">
    @include('backned.section.bredcrumb', ['title' => 'Setting', 'subtitle' => 'Razorpay Setting'])
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-4">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <h5 class="mb-4">Razorpay Setting</h5>
                        <a href="{{route('admin.dashboard')}}" class="btn btn-primary">Back</a>
                    </div>
                    <hr>
                    <form class="row g-3" method="post" action="{{route('admin.razorpay.update')}}">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Razorpay Key (RAZORPAY_KEY)</label>
                            <input type="text" class="form-control" name="razorpay_key" value="{{ $settings['razorpay_key'] ?? '' }}" placeholder="rzp_test_...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Razorpay Secret (RAZORPAY_SECRET)</label>
                            <input type="text" class="form-control" name="razorpay_secret" value="{{ $settings['razorpay_secret'] ?? '' }}" placeholder="Your secret key">
                        </div>

                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4">Update Razorpay Setting</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
