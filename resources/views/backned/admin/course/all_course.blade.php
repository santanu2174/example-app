@extends('backned.admin.master')
@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<style>
    .form-check-input:checked {
        background-color: #198754;
        border-color: #198754;
    }
</style>

<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Course', 'subtitle' => 'All Courses'])
    <!--end breadcrumb-->

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>Sl</th>
                            <th>Image</th>
                            <th>Course Name</th>
                            <th>Category</th>
                            <th>Instructor</th>
                            <th>Action</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $key => $item)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td> <img src="{{ asset($item->course_image) }}" alt="" style="width: 70px; height:40px;"> </td>
                            <td>{{ $item->course_name }}</td>
                            <td>{{ $item['category']['name'] }}</td>
                            <td>{{ $item['instructor']['name'] }}</td>
                            <td>
                                <a href="{{ route('admin.course.details', $item->id) }}" class="btn btn-info" title="Details"><i class="lni lni-eye"></i> </a>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input status-toggle" type="checkbox" role="switch" id="flexSwitchCheckChecked" data-id="{{ $item->id }}" {{ $item->status == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="flexSwitchCheckChecked">{{ $item->status == 1 ? 'Active' : 'Inactive' }}</label>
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

<script>
    $(document).ready(function(){
        $('.status-toggle').on('change', function(){
            var courseId = $(this).data('id');
            var isChecked = $(this).is(':checked') ? 1 : 0;

            $.ajax({
                url: "{{ route('admin.update.course.status') }}",
                method: "POST",
                data: {
                    id: courseId,
                    is_checked: isChecked,
                    _token: "{{ csrf_token() }}"
                },
                success: function(response){
                    toastr.success(response.message);
                },
                error: function(xhr, status, error){
                    toastr.error('Something went wrong!');
                }
            });
        });
    });
</script>

@endsection
