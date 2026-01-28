@extends('backned.admin.master')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Partner', 'subtitle' => 'Edit Partner'])
    <!--end breadcrumb-->
    <div class="card">
        <div class="card-body">
            <h6 class="mb-0 text-uppercase">Edit Partner</h6>
            <hr/>
            <form action="{{ route('admin.partner.update', $partner->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Partner Name:</label>
                    <input type="text" name="name" class="form-control" value="{{ $partner->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Partner Image:</label>
                    <input type="file" name="image" class="form-control" id="image">
                </div>
                <div class="mb-3">
                    <img id="showImage" src="{{ asset($partner->image) }}" alt="Admin" style="width: 100px; height: 100px;">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary px-5">Update Partner</button>
                    <a href="{{ route('admin.partner.index') }}" class="btn btn-secondary px-5">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function(){
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src',e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });
</script>
@endsection
