@extends('backned.admin.master')
@section('content')
<div class="page-content">
    @include('backned.section.bredcrumb', ['title' => 'Setting', 'subtitle' => 'Stripe Setting'])
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-4">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <h5 class="mb-4">Stripe Setting</h5>
                        <a href="{{route('admin.dashboard')}}" class="btn btn-primary">Back</a>
                    </div>
                    <hr>
                    <form class="row g-3" method="post" action="{{route('admin.stripe.update')}}">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Stripe Key (STRIPE_KEY)</label>
                            <input type="text" class="form-control" name="stripe_key" value="{{ $settings['stripe_key'] ?? '' }}" placeholder="pk_test_...">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Stripe Secret (STRIPE_SECRET)</label>
                            <input type="text" class="form-control" name="stripe_secret" value="{{ $settings['stripe_secret'] ?? '' }}" placeholder="sk_test_...">
                        </div>

                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4">Update Stripe Setting</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
