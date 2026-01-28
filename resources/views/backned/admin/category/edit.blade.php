@extends('backned.admin.master')

@section('content')
<div class="page-content">

				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Category', 'subtitle' => 'Update Category'])
				<!--end breadcrumb-->
				<div class="row">
					<div class="col-md-8">
						
						<div class="card">
							<div class="card-body p-4">

                            <div style="display: flex; align-items: center; justify-content: space-between;">
                         <h5 class="mb-4">Edit Category</h5>
                         <a href="{{route('admin.category.index')}}" class="btn btn-primary">Back</a>
                            </div>
							
								<form class="row g-3" method="post" action="{{route('admin.category.update', $category->id)}}" enctype="multipart/form-data">
                                 @csrf
                                 @method('PUT')
                                <div class="col-md-6">
										<label for="name" class="form-label">Name</label>
										<input type="text" class="form-control" name="name" id="name" placeholder="Category Name" value="{{ $category->name }}">
									</div>
									<div class="col-md-6">
										<label for="sluh" class="form-label">Slug</label>
										<input type="text" class="form-control" name="slug" id="slug" placeholder="Create unique slug" value="{{ $category->slug }}">
									</div>
                                    <div class="col-md-6">
										<label for="image" class="form-label">Images</label>
										<input type="file" class="form-control" name="image" id="Photo">
									</div>

                                    <div class="col-md-6">
                                        <img src="{{ !empty($category->image) ? url($category->image) : url('upload/no_image.jpg')}}" id="photoPreview" width="60" height="60" style="margin-top:15px;">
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
<script src="{{asset('customjs/admin/category.js')}}"></script>
@endpush
