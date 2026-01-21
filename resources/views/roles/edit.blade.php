@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Role</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Role
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Role</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updaterole') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $role->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Name</label>
                                        <input id="name" type="text" onblur="creat_link(),menus('{{ url('/') }}')" class="form-control" name="name" value="{{ $role->name }}" placeholder="Enter Role Name">
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                </div>
                                <div class="col-xl-6">
                                    <label class="form-label">Slug</label>
                                    <input id="permalink" type="text" class="form-control" name="slug" value="{{ $role->guard_name }}">
                                </div>
                            </div>
                            <div class="row app-form mb-3">
                                <div class="col-xl-6">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status"  id="input7" class="form-select">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ $role->status == 1 ? 'selected' : '' }}>Active</option>
                                            <Option value="0" {{ $role->status == 0 ? 'selected' : '' }}>Inactive</Option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Update</button>
                                    <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('managerole') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
