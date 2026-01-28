@extends('backned.admin.master')

@section('content')

<div class="page-content">
				<!--breadcrumb-->
				@include('backned.section.bredcrumb', ['title' => 'Subscriber', 'subtitle' => 'All Subscribers'])
				<!--end breadcrumb-->
				<div class="d-flex align-items-center justify-content-between">
                    <h6 class="mb-0 text-uppercase">All Subscribers</h6>
                </div>
				<hr/>
				<div class="card">
					<div class="card-body">
						<div class="table-responsive">
							<table id="example" class="table table-striped table-bordered" style="width:100%">
								<thead>
									<tr>
										<th>No</th>
										<th>Email</th>
										<th>Subscribed At</th>
                                        <th>Status</th>
										<th>Action</th>
									</tr>
								</thead>
								<tbody>
                                    @foreach($subscribers as $key => $item)
									<tr>
										<td>{{ $key+1 }}</td>
										<td>{{ $item->email }}</td>
										<td>{{ $item->created_at->diffForHumans() }}</td>
                                        <td>
                                            <span class="badge rounded-pill bg-{{ $item->status == 'Active' ? 'success' : 'danger' }}">{{ $item->status }}</span>
                                        </td>
										<td>
                                            <form action="{{ route('admin.subscriber.destroy', $item->id) }}" method="POST" id="delete-form-{{$item->id}}" style="display:inline;">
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
