@extends('backned.admin.master')

@section('content')

<div class="page-content">
				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Slider', 'subtitle' => 'All Sliders'])
				<!--end breadcrumb-->
				<div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 text-uppercase">All Sliders</h6>
                    <a href="{{ route('admin.slider.create') }}" class="btn btn-primary">Add Slider</a>
                </div>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>No</th>
										<th>Thumbnail</th>
										<th>Slider Intro</th>
										<th>Slider Description</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>

                                    @foreach($sliders as $key => $item)
									<tr>
										<td>{{ $key+1 }}</td>
										<td>
                                            <img src="{{ !empty($item->slider_image) ? url($item->slider_image) : url('upload/no_image.jpg')}}" width="50px" height="50px" alt="slider image">
                                        </td>
										<td>{{ $item->slider_title }}</td>
										<td>{{ $item->short_description }}</td>
										<td>
                                            <a href="{{ route('admin.slider.edit', $item->id) }}" class="btn btn-info px-5">Edit</a>
                                            <form action="{{ route('admin.slider.destroy', $item->id) }}" method="POST" id="delete-form-{{$item->id}}" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" class="btn btn-danger px-5 delete-btn" data-id="{{$item->id}}">Delete</button>
                                            </form>
                                        </td>
									</tr>
                                    @endforeach
								</tbody>
								
							</table>
						</div>
					</div>
				</div>
				
			</div>
@endsection