@extends('backned.admin.master')
@section('content')
<div class="page-content">
    @include('backned.section.bredcrumb', ['title' => 'Setting', 'subtitle' => 'SMTP Setting'])
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body p-4">
                    <div style="display: flex; align-items: center; justify-content: space-between;">
                        <h5 class="mb-4">SMTP Setting</h5>
                        <a href="{{route('admin.dashboard')}}" class="btn btn-primary">Back</a>
                    </div>
                    <hr>
                    <form class="row g-3" method="post" action="{{route('admin.smtp.update')}}">
                        @csrf
                        <div class="col-md-6">
                            <label class="form-label">Mailer</label>
                            <input type="text" class="form-control" name="mailer" value="{{ $settings['mailer'] ?? '' }}" placeholder="smtp">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Host</label>
                            <input type="text" class="form-control" name="host" value="{{ $settings['host'] ?? '' }}" placeholder="smtp.gmail.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Port</label>
                            <input type="text" class="form-control" name="port" value="{{ $settings['port'] ?? '' }}" placeholder="587">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" name="username" value="{{ $settings['username'] ?? '' }}" placeholder="user@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="text" class="form-control" name="password" value="{{ $settings['password'] ?? '' }}">
                        </div>
                         <div class="col-md-6">
                            <label class="form-label">Encryption</label>
                            <input type="text" class="form-control" name="encryption" value="{{ $settings['encryption'] ?? '' }}" placeholder="tls">
                        </div>
                         <div class="col-md-6">
                            <label class="form-label">From Address</label>
                            <input type="text" class="form-control" name="from_address" value="{{ $settings['from_address'] ?? '' }}" placeholder="no-reply@example.com">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">API Key</label>
                            <input type="text" class="form-control" name="api_key" value="{{ $settings['api_key'] ?? '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Secret Key</label>
                            <input type="text" class="form-control" name="secret_key" value="{{ $settings['secret_key'] ?? '' }}">
                        </div>

                        <div class="col-md-12">
                            <div class="d-md-flex d-grid align-items-center gap-3">
                                <button type="submit" class="btn btn-primary px-4">Update SMTP Setting</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
