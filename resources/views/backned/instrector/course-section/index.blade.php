@extends('backned.instrector.master')

@section('content')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Course', 'subtitle' => 'Sections'])
    <!--end breadcrumb-->

    <div class="row">
        <div class="col-12 col-lg-12">
            <div class="d-flex align-items-center justify-content-between">
                <h6 class="mb-0 text-uppercase">All Content Sections</h6>
                <a href="{{ route('instructor.course.index') }}" class="btn btn-danger">Back</a>
            </div>
            <hr />

            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <img src="{{ asset($course->course_image) }}" class="rounded-circle p-1 border" alt="course-image" width="90" height="90">
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mt-0">{{ $course->course_name }}</h5>
                            <p class="mb-0">{{ $course->course_title }}</p>
                        </div>
                        <div>
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSectionModal">Add Section</button>
                        </div>
                    </div>
                </div>
            </div>

            @foreach($course_wise_lecture as $data)
            <div class="card radius-10">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class='bx bx-plus-circle fs-4' style="cursor:pointer" data-bs-toggle="collapse" data-bs-target="#demo{{ $data->id }}" aria-expanded="false" aria-controls="demo{{ $data->id }}"></i>
                            <div class="ms-3">
                                <h6 class="mt-0 mb-0">{{ $data->section_title }}</h6>
                            </div>
                        </div>

                        <!-- buttons -->
                        <div class="d-flex align-items-center gap-2">
                            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addLectureModal{{ $data->id }}">
                                <i class='bx bx-plus'></i>
                            </button>
                            <form action="{{ route('instructor.course-section.destroy', $data->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class='bx bxs-trash'></i>
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Collapsible Lecture List -->
                    <div id="demo{{ $data->id }}" class="collapse show mt-3">
                        @foreach($data->lectures as $lecture)
                        <div class="d-flex align-items-center justify-content-between py-2 ps-5 border-top">
                            <div class="d-flex align-items-center gap-2">
                                <i class='bx bx-play-circle'></i>
                                <span>{{ $lecture->lecture_title }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#editLectureModal{{ $lecture->id }}">
                                    <i class='bx bxs-edit'></i>
                                </button>
                                <form action="{{ route('instructor.delete-lecture', $lecture->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class='bx bxs-trash'></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <!-- Edit Lecture Modal -->
                        @include('backned.instrector.course-section.modal.lecture-edit-modal')

                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Add Lecture Modal for this section -->
            <!-- Add Lecture Modal for this section -->
            @include('backned.instrector.course-section.modal.lecture-create-modal')
            @endforeach

        </div>
    </div>
</div>

@include('backned.instrector.course-section.modal.section-create-modal')

@endsection