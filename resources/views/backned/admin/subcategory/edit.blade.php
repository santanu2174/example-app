@extends('backned.admin.master')

@section('content')
<div class="page-content">

				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Subcategory', 'subtitle' => 'Update Subcategory'])
				<!--end breadcrumb-->
				<div class="row">
					<div class="col-md-8">
						
						<div class="card">
							<div class="card-body p-4">

                            <div style="display: flex; align-items: center; justify-content: space-between;">
                         <h5 class="mb-4">Edit Subcategory</h5>
                         <a href="{{route('admin.subcategory.index')}}" class="btn btn-primary">Back</a>
                            </div>
							
								<form class="row g-3" method="post" action="{{route('admin.subcategory.update', $subcategory->id)}}">
                                 @csrf
                                 @method('PUT')
								 
                                <div class="col-md-6">
										<label for="name" class="form-label">Name</label>
										<input type="text" class="form-control" name="name" id="name" value="{{ $subcategory->name }}">
									</div>

									<div class="col-md-6">
										<label for="category_id" class="form-label">Category</label>
										<select name="category_id" id="category_id" class="form-control">
											<option value="">Select Category</option>
											@foreach($categories as $category)
											<option value="{{$category->id}}" {{ $category->id == $subcategory->category_id ? 'selected' : '' }}>{{$category->name}}</option>
											@endforeach
										</select>
									</div>


									<div class="col-md-6">
										<label for="sluh" class="form-label">Slug</label>
										<input type="text" class="form-control" name="slug" id="slug" value="{{ $subcategory->slug }}">
									</div>
									
									<div class="col-md-12">
										<div class="d-md-flex d-grid align-items-center gap-3">
											<button type="submit" class="btn btn-primary px-4">Save Changes</button>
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
