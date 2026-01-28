@extends('backned.admin.master')

@section('content')

<div class="page-content">
				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Instructor', 'subtitle' => 'Active Instructors'])
				<!--end breadcrumb-->
				<div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 text-uppercase">Active Instructors</h6>
                </div>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>No</th>
										<th>Image</th>
										<th>Name</th>
										<th>Email</th>
										<th>Phone</th>
										<th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach($all_instructor as $key => $item)
									<tr>
										<td>{{ $key+1 }}</td>
										<td>
                                            @if($item->photo)
                                            <img src="{{ asset($item->photo) }}" alt="Instructor Image" width="50px" height="50px">
                                            @else
                                            <span>No Image Found</span>
                                            @endif
                                        </td>
										<td>{{ $item->name }}</td>
										<td>{{ $item->email }}</td>
										<td>{{ $item->phone }}</td>
										<td>
                                            @if($item->status == 1)
                                            <span class="badge bg-success px-3 py-2" style="font-weight: 200">Active</span>
                                            @else
                                            <span class="badge bg-danger px-3 py-2" style="font-weight: 200">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" style="cursor: pointer;" type="checkbox" role="switch" id="flexSwitchCheckDefault{{ $item->id }}"
                                                data-user-id="{{ $item->id }}"
                                                 {{ $item->status == 1 ? 'checked' : '' }}>
                                            </div>
                                        </td>
										<td>
                                            <a href="{{ route('admin.instructor.edit', $item->id) }}" class="btn btn-info px-5">Edit</a>
                                            <form action="{{ route('admin.instructor.destroy', $item->id) }}" method="POST" id="delete-form-{{$item->id}}" style="display:inline;">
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

@push('scripts')
<script>
    $(document).ready(function(){
        $('.form-check-input').change(function(){
            var status = $(this).prop('checked') == true ? 1 : 0;
            var user_id = $(this).data('user-id');
            
            $.ajax({
                type: "POST",
                dataType: "json",
                url: "{{ route('admin.instructor.status') }}",
                data: {'status': status, 'user_id': user_id, '_token': "{{ csrf_token() }}"},
                success: function(data){
                    // Reload to update the list (e.g. remove from active list if deactivated)
                    location.reload();
                },
                error: function(e){
                   console.log(e);
                }
            });
        });
    });
</script>
@endpush
