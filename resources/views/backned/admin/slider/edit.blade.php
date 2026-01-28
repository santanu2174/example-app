@extends('backned.admin.master')

@section('content')
<div class="page-content">

				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Slider', 'subtitle' => 'Edit Slider'])
				<!--end breadcrumb-->
				<div class="row">
					<div class="col-md-8">
						
						<div class="card">
							<div class="card-body p-4">

                            <div style="display: flex; align-items: center; justify-content: space-between;">
                         <h5 class="mb-4">Edit Slider</h5>
                         <a href="{{route('admin.slider.index')}}" class="btn btn-primary">Back</a>
                            </div>
							
								<form class="row g-3" method="post" action="{{route('admin.slider.update', $slider->id)}}" enctype="multipart/form-data">
                                 @csrf
                                 @method('PUT')
                                <div class="col-md-12">
										<label for="title" class="form-label">Slider Title</label>
										<input type="text" class="form-control" name="title" id="title" placeholder="Slider Title" value="{{old('title', $slider->slider_title)}}">
									</div>
									<div class="col-md-12">
										<label for="short_description" class="form-label">Short Description</label>
										<textarea name="short_description" id="short_description">{{old('short_description', $slider->short_description)}}</textarea>
									</div>

                                    <div class="col-md-12">
										<label for="video_url" class="form-label">Video url</label>
										<input type="text" class="form-control" name="video_url" id="video_url" placeholder="Video url" value="{{old('video_url', $slider->video_url)}}">
									</div>

                                    <div class="col-md-12">
                                        <iframe src="" id="videoPreview" style="margin-top:15px; display:none; width:50%; height:400px" frameborder="0" allowfullscreen></iframe>

                                    </div>


                                    <div class="col-md-12">
										<label for="image" class="form-label">Background Images</label>
										<input type="file" class="form-control" name="image" id="Photo">
									</div>

                                    <div class="col-md-12">
                                        <img src="{{ !empty($slider->slider_image) ? url($slider->slider_image) : url('upload/no_image.jpg')}}" id="photoPreview" width="60" height="60" style="margin-top:15px;">


                                    </div>
									
									
									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Update</button>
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

@section('script')
<script>
    $(document).ready(function(){
        $('#Photo').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#photoPreview').attr('src',e.target.result).show();
            }
            reader.readAsDataURL(e.target.files['0']);
        });
    });
</script>
@endsection

@push('scripts')
<script>
        const videoUrl = document.getElementById('video_url').value;
        const videoPreview = document.getElementById('videoPreview');

        if(videoUrl){
            const videoId = extractYoutubeID(videoUrl);
            if(videoId){
                videoPreview.src = `https://www.youtube.com/embed/${videoId}`;
                videoPreview.style.display = 'block';
            }
        }


    document.getElementById('video_url').addEventListener('input', function() {
        const videoUrl = this.value;
        const videoPreview = document.getElementById('videoPreview');

        if(videoUrl){
            const videoId = extractYoutubeID(videoUrl);
            if(videoId){
                videoPreview.src = `https://www.youtube.com/embed/${videoId}`;
                videoPreview.style.display = 'block';
            }else{
                alert('Invalid Youtube URL');
                videoPreview.style.display = 'none';
                videoPreview.src = '';
            }
        }
        
    });

    //function to extract Youtube video ID from URL
    function extractYoutubeID(url){
        const regExp = /(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
        const match = url.match(regExp);
        return match ? match[1] : null;
    }
</script>
@endpush
