@extends('backned.admin.master')
@section('content')

<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Course', 'subtitle' => 'Course Details'])
    <!--end breadcrumb-->

    <div class="row">
        <div class="col-12 text-end mb-3">
             <a href="{{ route('admin.all.course') }}" class="btn btn-primary">Back</a>
        </div>
    </div>

    <div class="card radius-10">
        <div class="card-body">
            <div class="d-flex align-items-center">
                <img src="{{ asset($course->course_image) }}" class="rounded-circle p-1 border" width="90" height="90" alt="...">
                <div class="flex-grow-1 ms-3">
                    <h5 class="mt-0">{{ $course->course_name }}</h5>
                    <p class="mb-0">{{ $course->course_title }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr>
                                <td><strong>Course Name</strong></td>
                                <td>{{ $course->course_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Course Title</strong></td>
                                <td>{{ $course->course_title }}</td>
                            </tr>
                             <tr>
                                <td><strong>Category</strong></td>
                                <td>{{ $course['category']['name'] }}</td>
                            </tr>
                            <tr>
                                <td><strong>Subcategory</strong></td>
                                <td>{{ $course['subcategory']['name'] }}</td>
                            </tr>
                            <tr>
                                <td><strong>Instructor</strong></td>
                                <td>{{ $course['instructor']['name'] }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>
                                    @if($course->status == 1)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Selling Price</strong></td>
                                <td>${{ $course->selling_price }}</td>
                            </tr>
                            <tr>
                                <td><strong>Discount Price</strong></td>
                                <td>${{ $course->discount_price }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
             <div class="card">
                <div class="card-body">
                    <img src="{{ asset($course->course_image) }}" class="w-100 mb-3" alt="...">
                    
                    <div class="video-container text-center">
                        @if($course->video_url)
                        <video width="100%" height="300" controls>
                            <source src="{{ asset($course->video_url) }}" type="video/mp4">
                        </video>
                        @else
                        <img src="{{ asset($course->course_image) }}" class="w-100 mb-3" alt="...">
                        @endif
                    </div>

                     <table class="table table-striped table-bordered mt-3">
                         <tbody>
                            <tr>
                                <td><strong>Resources</strong></td>
                                <td>{{ $course->resources }}</td>
                            </tr>
                            <tr>
                                <td><strong>Certificate</strong></td>
                                <td>{{ $course->certificate }}</td>
                            </tr>
                         </tbody>
                     </table>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection
