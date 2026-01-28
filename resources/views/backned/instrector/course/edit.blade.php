@extends('backned.instrector.master')

@section('content')
<div class="page-content">

				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Course', 'subtitle' => 'Edit Course'])
				<!--end breadcrumb-->
				<div class="row">
					<div class="col-md-8">
						
						<div class="card">
							<div class="card-body p-4">

                            <div style="display: flex; align-items: center; justify-content: space-between;">
                         <h5 class="mb-4">Edit Course</h5>
                         <a href="{{route('instructor.course.index')}}" class="btn btn-primary">Back</a>
                            </div>
							
								<form class="row g-3" method="post" action="{{route('instructor.course.update', $course->id)}}" enctype="multipart/form-data">
                                 @csrf
                                 @method('PUT')
                                      <div class="col-md-6">
											<label for="name" class="form-label">Course Name</label>
											<input type="text" class="form-control" name="course_name" id="course_name" placeholder="Enter the Course Name" value="{{ $course->course_name }}" required>
										</div>
										<div class="col-md-6">
											<label for="sluh" class="form-label">Slug</label>
											<input type="text" class="form-control" name="course_name_slug" id="slug" placeholder="Create unique slug" value="{{ $course->course_name_slug }}" required>
										</div>

                                        <div class="col-md-6">
											<label for="Course_title" class="form-label">Course Title</label>
											<input type="text" class="form-control" name="course_title" id="course_title" placeholder="Enter the Course Title" value="{{ $course->course_title }}" required>
										</div>

                                        <div class="col-md-6">
											<label for="category_id" class="form-label">Choose Category</label>
											<select name="category_id" id="category" class="form-select" data-placeholder="Select Category" required>
												<option value="" disabled selected>Select Category</option>
												@foreach($all_categories as $item)
												<option value="{{ $item->id }}" {{ $item->id == $course->category_id ? 'selected' : '' }}>{{ $item->name }}</option>
												@endforeach
											</select>
										</div>

                                        <div class="col-md-6">
											<label for="subcategory_id" class="form-label">Choose Sub Category</label>
											<select name="subcategory_id" id="sub_category" class="form-select" data-placeholder="Select Sub Category">
												<option value="" disabled>Select Sub Category</option>
												@foreach($subcategories as $sub)
                                                <option value="{{ $sub->id }}" {{ $sub->id == $course->subcategory_id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                                @endforeach
											</select>
										</div>

										 <div class="col-md-6">
											<label for="image" class="form-label">Image</label>
											<input type="file" class="form-control" name="image" id="Photo" accept="image/*">
											<div style="margin-top: 10px;">
												<img id="photoPreview" src="{{ asset($course->course_image) }}" class="img-fluid" style="margin-top: 10px; width: 100px; height: 100px;">
											</div>
										</div>

										<div class="col-md-6">
											<label for="resources" class="form-label">Resources</label>
											<input type="text" class="form-control" name="resources" id="resources" placeholder="Enter the Resources" value="{{ $course->resources }}" required>
										</div>
										


										<div class="col-md-12">
											<label for="description" class="form-label">Description</label>
											<textarea name="description" id="description" class="form-control" placeholder="Enter the Description">{{ $course->description }}</textarea>
										</div>

										<div class="col-md-6">
											<label for="video_url" class="form-label">Youtube Video URL</label>
											<input type="url" class="form-control editor" name="video_url" id="video_url" placeholder="Enter the Youtube Video URL" value="{{ $course->video_url }}" required>
										    <iframe id="videoPreview" src="" class="img-fluid" style="margin-top: 10px; display: none; width: 100%; height: 400px;" frameborder="0" allowfullscreen></iframe>
										</div>

										<div class="col-md-6">
											<label for="label" class="form-label">Course Label</label>
											<select class="form-select" name="label" id="label" data-placeholder="choose one thing">
												<option selected disabled>select</option>
												<option value="beginer" {{ $course->label == 'beginer' ? 'selected' : '' }}>Beginer</option>
												<option value="medium" {{ $course->label == 'medium' ? 'selected' : '' }}>Medium</option>
												<option value="advance" {{ $course->label == 'advance' ? 'selected' : '' }}>Advance</option>
											</select>
										</div>

										<div class="col-md-12">
											<label for="certificate" class="form-label" >Certificate</label>
											<select class="form-select" name="certificate" id="certificate" data-placeholder="choose one thing">
												<option selected disabled>select</option>
												<option value="yes" {{ $course->certificate == 'yes' ? 'selected' : '' }}>Yes</option>
												<option value="no" {{ $course->certificate == 'no' ? 'selected' : '' }}>No</option>
											</select>
										</div>

										<div class="col-md-6">
											<label for="selling_price" class="form-label">Selling Price</label>
											<input type="number" class="form-control" name="selling_price" id="selling_price" placeholder="Enter the Selling Price" value="{{ $course->selling_price }}">
										</div>

										<div class="col-md-6">
											<label for="discount_price" class="form-label">Discount Price</label>
											<input type="number" class="form-control" name="discount_price" id="discount_price" placeholder="Enter the Discount Price" value="{{ $course->discount_price }}">
										</div>

										<div class="col-md-12">
											<label for="prerequisites" class="form-label">Course Prerequisites</label>
											<textarea name="prerequisites" id="prerequisites" class="form-control" placeholder="Enter the Prerequisites">{{ $course->prerequisites }}</textarea>
										</div>

										<div class="col-md-12">
											<label for="course_goal" class="form-label">Course Goal</label>
											<div id="goalContainer">
                                                @if(isset($course->course_goals))
                                                @php
                                                    $goals = explode(',', $course->course_goals);
                                                @endphp
                                                @foreach($goals as $index => $goal)
												<div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
													<input type="text" class="form-control" name="course_goal[]" placeholder="Enter the Course Goal" value="{{ $goal }}">
                                                    @if($index == 0)
													<button type="button" id="addGoalInput" class="btn btn-primary">+</button>
                                                    @else
                                                    <button type="button" class="btn btn-danger removeGoal">-</button>
                                                    @endif
												</div>
                                                @endforeach
                                                @else
                                                <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 10px;">
													<input type="text" class="form-control" name="course_goal[]" placeholder="Enter the Course Goal">
													<button type="button" id="addGoalInput" class="btn btn-primary">+</button>
												</div>
                                                @endif
											</div>
										</div>

									<div class="d-flex align-items-center gap-2">

										<div class="form-check form-check-success">
											<input type="hidden" name="bestseller" value="no">
											<input type="checkbox" class="form-check-input" id="flexCheckSuccess" style="cursor: pointer;" {{ $course->bestseller == 'yes' ? 'checked' : '' }}>
											<label for="flexCheckSuccess" class="form-check-label">Bestseller</label>
										</div>

										<div class="form-check form-check-danger">
											<input type="hidden" name="featured" value="no">
											<input type="checkbox" class="form-check-input" id="flexCheckDanger" style="cursor: pointer;" {{ $course->featured == 'yes' ? 'checked' : '' }}>
											<label for="flexCheckDanger" class="form-check-label">Featured</label>
										</div>

										<div class="form-check form-check-warning">
											<input type="hidden" name="highestrated" value="no">
											<input type="checkbox" class="form-check-input" id="flexCheckwarning" style="cursor: pointer;" {{ $course->highestrated == 'yes' ? 'checked' : '' }}>
											<label for="flexCheckwarning" class="form-check-label">Highest Rated</label>
										</div>
											
									</div>

									
									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4 w-100">Update Course</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
				<!--end row-->
			</div>
            @endsection

@push('scripts')
<script>
    $(document).ready(function(){
        $('#Photo').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#photoPreview').attr('src',e.target.result).show();
            }
            reader.readAsDataURL(e.target.files['0']);
        });

        // Youtube Video Preview
        $('#video_url').on('input', function() {
            var url = $(this).val();
            var videoId = extractVideoID(url);
            if (videoId) {
                var embedUrl = "https://www.youtube.com/embed/" + videoId;
                $('#videoPreview').attr('src', embedUrl).show().css('width', '100%'); 
            } else {
                $('#videoPreview').hide();
            }
        });

        function extractVideoID(url) {
            var regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
            var match = url.match(regExp);
            return (match && match[2].length == 11) ? match[2] : null;
        }

        // Trigger preview on load if value exists
        var existingUrl = $('#video_url').val();
        if(existingUrl) {
             var videoId = extractVideoID(existingUrl);
             if (videoId) {
                var embedUrl = "https://www.youtube.com/embed/" + videoId;
                $('#videoPreview').attr('src', embedUrl).show().css('width', '100%'); 
            }
        }

        new FroalaEditor('#description');
    });
</script>
<script>
	document.addEventListener('DOMContentLoaded', function() {
	document.querySelectorAll('.form-check-input').forEach(function(checkbox) {
		checkbox.addEventListener('change', function() {
			let hiddenInput = this.previousElementSibling;
			hiddenInput.value = this.checked ? 'yes' : 'no';
		});
        // Initial state set
        let hiddenInput = checkbox.previousElementSibling;
        hiddenInput.value = checkbox.checked ? 'yes' : 'no';
	})	
	})
</script>
@endpush

@push('scripts')
<script src="{{asset('customjs/instructor/course.js')}}"></script>
@endpush
