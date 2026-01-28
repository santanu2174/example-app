@extends('backned.instrector.master')

@section('content')

<div class="page-content">
				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Course', 'subtitle' => 'All Courses'])
				<!--end breadcrumb-->
				<div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 text-uppercase">All Courses</h6>
                    <a href="{{ route('instructor.course.create') }}" class="btn btn-primary">Add Course</a>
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
										<th>Course Name</th>
										<th>Category</th>
                                        <th>Subcategory</th>
                                        <th>selling Price</th>
                                        <th>Discount Price</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach($all_courses as $key => $item)
									<tr>
										<td>{{ $key+1 }}</td>
										<td>
                                            @if($item->course_image)
                                                <img src="{{ asset($item->course_image) }}" alt="Course Image" width="100" height="100">
                                            @else
                                                <span>No Image Found</span>
                                            @endif
                                        </td>
										<td>{{ $item->course_name }}</td>
										<td>
                                            {{ $item->category->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $item->subcategory->name ?? 'N/A' }}
                                        </td>
                                        <td>
                                            {{ $item->selling_price }}
                                        </td>
                                        <td>
                                            {{ $item->discount_price }}
                                        </td>   
										<td>
                                            <div class="d-flex gap-2">
                                                <a href="{{ route('instructor.course.edit', $item->id) }}" class="btn btn-info" title="Edit"><i class='bx bxs-edit'></i></a>
                                                <form action="{{ route('instructor.course.destroy', $item->id) }}" method="POST" id="delete-form-{{$item->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="button" class="btn btn-danger delete-btn" data-id="{{$item->id}}" title="Delete"><i class='bx bxs-trash'></i></button>
                                                </form>
                                                <a href="{{ route('instructor.course.show', $item->id) }}" class="btn btn-success" title="View"><i class='bx bx-show'></i></a>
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
@endsection