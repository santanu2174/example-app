@extends('backned.admin.master')
@section('content')
<div class="page-content">
    @include('backned.section.bredcrumb', ['title' => 'Setting', 'subtitle' => 'Google Setting'])
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-4">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                         <h5 class="mb-4">Google Setting</h5>
                        <a href="{{route('admin.dashboard')}}" class="btn btn-primary">Back</a>
                    </div>
                    <hr>
                    <form class="row g-3" method="post" action="{{route('admin.google.update')}}">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Google Client ID (GOOGLE_CLIENT_ID)</label>
                            <input type="text" class="form-control" name="google_client_id" value="{{ $settings['google_client_id'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Google Client Secret (GOOGLE_CLIENT_SECRET)</label>
                            <input type="text" class="form-control" name="google_client_secret" value="{{ $settings['google_client_secret'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Google Redirect (GOOGLE_REDIRECT_URI)</label>
                            <input type="text" class="form-control" name="google_redirect" value="{{ $settings['google_redirect'] ?? '' }}">
                        </div>

                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4">Update Google Setting</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
