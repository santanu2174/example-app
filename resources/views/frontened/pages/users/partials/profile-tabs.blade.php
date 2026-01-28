<style>
    .setting-body .form-group {
        position: relative;
    }

    .setting-body .form-control {
        border-radius: 8px !important;
        border: 1px solid #e2e8f0 !important;
        padding: 12px 15px 12px 45px !important;
        height: 50px !important;
        font-size: 15px !important;
        transition: all 0.3s ease !important;
        background-color: #fbfbfb !important;
        color: #334155 !important;
        width: 100%;
    }

    .setting-body .form-control:focus {
        border-color: #ec5252 !important;
        box-shadow: 0 4px 12px rgba(236, 82, 82, 0.1) !important;
        background-color: #fff !important;
        outline: none;
    }

    .setting-body .input-box .input-icon {
        position: absolute;
        top: 50%;
        left: 18px;
        transform: translateY(-50%);
        font-size: 20px;
        color: #94a3b8;
        pointer-events: none;
        transition: all 0.3s ease;
        z-index: 10;
    }

    .setting-body .form-control:focus + .input-icon {
        color: #ec5252;
    }

    .setting-body .label-text {
        font-size: 14px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 10px;
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .setting-body .input-box {
        margin-bottom: 25px;
    }

    /* Fixed styling for placeholder and readonly */
    .setting-body .form-control:read-only {
        background-color: #f1f5f9 !important;
        cursor: not-allowed;
        color: #64748b !important;
    }
</style>

<ul class="nav nav-tabs generic-tab pb-30px" id="myTab" role="tablist">
    <li class="nav-item">
        <a class="nav-link active" id="edit-profile-tab" data-toggle="tab" href="#edit-profile" role="tab" aria-controls="edit-profile" aria-selected="false">
            Edit Profile
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link" id="password-tab" data-toggle="tab" href="#password" role="tab" aria-controls="password" aria-selected="true">
            Password
        </a>
    </li>
</ul>
<div class="tab-content" id="myTabContent">
    <div class="tab-pane fade show active" id="edit-profile" role="tabpanel" aria-labelledby="edit-profile-tab">
        <div class="setting-body">
            <h3 class="fs-17 font-weight-semi-bold pb-4">Edit Profile</h3>
            <form method="post" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" class="row pt-40px">
                @csrf
                <div class="input-box col-lg-6">
                    <label class="label-text">Name</label>
                    <div class="form-group">
                        <input class="form-control" type="text" name="name" value="{{ $user->name }}">
                        <span class="la la-user input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-6">
                    <label class="label-text">First Name</label>
                    <div class="form-group">
                        <input class="form-control" type="text" name="First_name" value="{{ $user->First_name }}">
                        <span class="la la-user input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-6">
                    <label class="label-text">Last Name</label>
                    <div class="form-group">
                        <input class="form-control" type="text" name="Last_name" value="{{ $user->Last_name }}">
                        <span class="la la-user input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-6">
                    <label class="label-text">Email Address</label>
                    <div class="form-group">
                        <input class="form-control" type="email" name="email" value="{{ $user->email }}" readonly>
                        <span class="la la-envelope input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-6">
                    <label class="label-text">Phone Number</label>
                    <div class="form-group">
                        <input class="form-control" type="text" name="phone" value="{{ $user->phone }}">
                        <span class="la la-phone input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-12">
                    <label class="label-text">Bio</label>
                    <div class="form-group">
                        <textarea class="form-control user-text-editor" name="bio" rows="10">{{ $user->bio }}</textarea>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-12">
                    <label class="label-text">Profile Image</label>
                    <div class="form-group">
                        <div class="file-upload-wrap">
                            <input type="file" name="photo" class="multi file-upload-input" id="image">
                            <span class="file-upload-text"><i class="la la-cloud-upload mr-2"></i>Click or drag and drop image here</span>
                        </div><!-- file-upload-wrap -->
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-12 py-2">
                    <button class="btn theme-btn" type="submit">Save Changes</button>
                </div><!-- end input-box -->
            </form>
        </div><!-- end setting-body -->
    </div><!-- end tab-pane -->
    <div class="tab-pane fade" id="password" role="tabpanel" aria-labelledby="password-tab">
        <div class="setting-body">
            <h3 class="fs-17 font-weight-semi-bold pb-4">Change Password</h3>
            <form method="post" action="{{ route('user.password.update') }}" class="row">
                @csrf
                <div class="input-box col-lg-4">
                    <label class="label-text">Old Password</label>
                    <div class="form-group">
                        <input class="form-control" type="password" name="old_password" placeholder="Old Password">
                        <span class="la la-lock input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-4">
                    <label class="label-text">New Password</label>
                    <div class="form-group">
                        <input class="form-control" type="password" name="new_password" placeholder="New Password">
                        <span class="la la-lock input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-4">
                    <label class="label-text">Confirm New Password</label>
                    <div class="form-group">
                        <input class="form-control" type="password" name="new_password_confirmation" placeholder="Confirm New Password">
                        <span class="la la-lock input-icon"></span>
                    </div>
                </div><!-- end input-box -->
                <div class="input-box col-lg-12 py-2">
                    <button class="btn theme-btn" type="submit">Change Password</button>
                </div><!-- end input-box -->
            </form>
        </div><!-- end setting-body -->
    </div><!-- end tab-pane -->
</div><!-- end tab-content -->
