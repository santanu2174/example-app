@extends('backned.admin.master')

@section('content')

<div class="page-content">
				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Subcategory', 'subtitle' => 'All Subcategories'])
				<!--end breadcrumb-->
				<div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 text-uppercase">All Subcategories</h6>
                    <a href="{{ route('admin.subcategory.create') }}" class="btn btn-primary">Add Subcategory</a>
                </div>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>No</th>
										<th>Name</th>
										<th>Slug</th>
										<th>Category</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    
                                    @foreach($subcategories as $key => $item)
									<tr>
										<td>{{ $key+1 }}</td>
										<td>{{ $item->name }}</td>
										<td>{{ $item->slug }}</td>
										<td>{{ $item->category->name }}</td>
										<td>
                                            <a href="{{ route('admin.subcategory.edit', $item->id) }}" class="btn btn-info px-5">Edit</a>
                                            <form action="{{ route('admin.subcategory.destroy', $item->id) }}" method="POST" id="delete-form-{{$item->id}}" style="display:inline;">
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