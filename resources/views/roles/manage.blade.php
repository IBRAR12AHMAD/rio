@extends('layouts.backend.app')
@section('content')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Roles</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Roles
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        @if (Session::has('success'))
            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                <div class="d-flex align-items-center">
                    <div class="font-22 text-white"><i class='bx bxs-check-circle'></i>
                    </div>
                    <div class="ms-3">
                        <div class="text-white">{{ session('success') }}</div>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="card">
            <div class="card-body">
                <div class="row d-flex">
                    <div class="col-md-9">
                        <h5>All Records</h5>
                    </div>
                    <div class="col-md-3">
                        <a href="{{ route('addrole') }}" class="btn btn-sm btn-primary float-end"><i class="bx bxs-plus-square"></i> Add Role</a>
                    </div>
                </div>
                <hr/>
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                                @foreach ($roles as $val)
                                    <tr>
                                        <td>{{ $val->id }}</td>
                                        <td>
                                            <div class="products">
                                                <div>
                                                    <span>{{ $val->name }}</span>
                                                </div>    
                                            </div>
                                        </td>
                                        <td>
                                            <div class="products">
                                                <div>
                                                    <span>{{ $val->guard_name }}</span>
                                                </div>    
                                            </div>
                                        </td>
                                        <td>
                                            @if ($val->status == 1)
                                                <div class="badge bg-success">Active</div>
                                            @else
                                                <div class="badge bg-danger">Inactive</div>
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-info mx-1" style="color: #fff;"
                                                href="javascript:void(0);" onclick="openPermissionModel('{{ route('rolehaspermission') }}', '{{ $val->id }}')">
                                                <i class="bx bx-show"></i>
                                            </a>
                                            <a class="btn btn-warning mx-1" style="color: #fff;" href="{{ route('editrole', $val->id) }}">
                                                <i class='bx bx-edit'></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach    
                        </tbody>
                        <tfoot>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="manage_permission" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Permissions</h5>
                <button type="button" class="btn-close fs-5 border-0 bg-none text-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive mt-3">
                    <table class="table table-striped custom-table">
                        <input type="hidden" name="id" value="" id="role_id">
                        <thead>
                            <tr>
                                <th>Module Permission</th>
                                <th class="text-center">All</th>
                                <th class="text-center">Read</th>
                                <th class="text-center">Write</th>
                                <th class="text-center">Edit</th>
                                <th class="text-center">Delete</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="permissiontable">
                            <!-- Dynamic Content Here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>   
    $('#manage_permission').on('hidden.bs.modal', function () {
    	location.reload();
    })    
</script>
@endsection