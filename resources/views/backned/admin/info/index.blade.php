@extends('backned.admin.master')

@section('content')
<div class="page-content">

				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Info', 'subtitle' => 'All Info'])
				<!--end breadcrumb-->
				<div class="row">
					<div class="col-md-4">
						<div class="card">
							<div class="card-title mt-3" style="margin-left: 15px">
                                <h5>INFO BOX-1</h5>
                            </div>
                            <div class="card-body">
                                <form class="row g-3" method="post" action="{{route('admin.info.update',optional($first_info)->id ?? '1')}}">

                                @csrf 
                                @method('PUT')
                                    <div class="col-md-12">
                                        <label for="icon" class="form-label">Icon</label>
                                        <textarea name="icon" id="icon" class="form-control" placeholder="Enter the svg Icon only" rows="5"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="title" class="form-label">Title</label>
                                        <input name="title" id="title" class="form-control" placeholder="Enter the title"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="description" id="description" class="form-control" placeholder="Enter the description" rows="3"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                                </form>
                                
                            </div>
						</div>
					</div>

                    <div class="col-md-4">
						<div class="card">
							<div class="card-title mt-3" style="margin-left: 15px">
                                <h5>INFO BOX-2</h5>
                            </div>
                            <div class="card-body">
                                <form class="row g-3" method="post" action="{{route('admin.info.update',optional($second_info)->id ?? '2')}}">
                                    @csrf 
                                    @method('PUT')
                                    <div class="col-md-12">
                                        <label for="icon" class="form-label">Icon</label>
                                        <textarea name="icon" id="icon" class="form-control" placeholder="Enter the svg Icon only" rows="5"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="title" class="form-label">Title</label>
                                        <input name="title" id="title" class="form-control" placeholder="Enter the title"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="description" id="description" class="form-control" placeholder="Enter the description" rows="3"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">Submit</button>
                                </form>
                                
                            </div>
						</div>
					</div>

                    <div class="col-md-4">
						<div class="card">
							<div class="card-title mt-3" style="margin-left: 15px">
                                <h5>INFO BOX-3</h5>
                            </div>
                            <div class="card-body">
                                <form class="row g-3" method="post" action="{{route('admin.info.update',optional($third_info)->id ?? '3')}}">
                                    @csrf 
                                    @method('PUT')
                                    <div class="col-md-12">
                                        <label for="icon" class="form-label">Icon</label>
                                        <textarea name="icon" id="icon" class="form-control" placeholder="Enter the svg Icon only" rows="5"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="title" class="form-label">Title</label>
                                        <input name="title" id="title" class="form-control" placeholder="Enter the title"></textarea>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea name="description" id="description" class="form-control" placeholder="Enter the description" rows="3"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary w-100">Submit</button>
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