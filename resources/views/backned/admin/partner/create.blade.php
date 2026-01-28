@extends('backned.admin.master')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Partner', 'subtitle' => 'Add Partner'])
    <!--end breadcrumb-->
    <div class="card">
        <div class="card-body">
            <h6 class="mb-0 text-uppercase">Add Partner</h6>
            <hr/>
            <form action="{{ route('admin.partner.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Partner Name:</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter Partner Name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Partner Image:</label>
                    <input type="file" name="image" class="form-control" id="image" required>
                </div>
                <div class="mb-3">
                    <img id="showImage" src="{{ url('upload/no_image.jpg') }}" alt="Admin" style="width: 100px; height: 100px;">
                </div>
                <div class="mb-3">
                    <button type="submit" class="btn btn-primary px-5">Save Partner</button>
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
