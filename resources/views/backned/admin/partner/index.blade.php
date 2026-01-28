@extends('backned.admin.master')
@section('content')
<div class="page-content">
    <!--breadcrumb-->
    @include('backned.section.bredcrumb', ['title' => 'Partner', 'subtitle' => 'All Partner'])
    <!--end breadcrumb-->
    <div class="d-flex align-items-center justify-content-between">
        <h6 class="mb-0 text-uppercase">All Partners List</h6>
        <a href="{{ route('admin.partner.create') }}" class="btn btn-primary">Add Partner</a>
    </div>
    <hr/>
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Name</th>
                            <th>Image</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($partners as $key => $item)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td>
                                <img src="{{ asset($item->image) }}" width="100px" height="50px" alt="partner image" style="object-fit: contain;">
                            </td>
                            <td>
                                <a href="{{ route('admin.partner.edit', $item->id) }}" class="btn btn-info px-3"><i class="bx bx-edit"></i></a>
                                <form action="{{ route('admin.partner.destroy', $item->id) }}" method="POST" id="delete-form-{{$item->id}}" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger px-3 delete-btn" data-id="{{$item->id}}"><i class="bx bx-trash"></i></button>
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

<script>
    $(document).on('click', '.delete-btn', function(){
        var id = $(this).data('id');
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + id).submit();
            }
        })
    });
</script>
@endsection
