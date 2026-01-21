@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Department</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Department
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Department</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatedepartment', $department->id) }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $department->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <input type="text" name="department_name" class="form-control" 
                                            value="{{ old('department_name', $department->department_name) }}" placeholder="Enter Department Name" required>
                                        <span class="text-danger">{{ $errors->first('department_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <select name="university_id" id="" class="form-control form-select select2">
                                            <option selected disabled>- Select University -</option>
                                            @foreach ($universities as $university)
                                                <option value="{{ $university->id }}" 
                                                    {{ $university->id == $department->university_id ? 'selected' : '' }}>
                                                    {{ $university->university_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Code</label>
                                        <input type="text" name="department_code" class="form-control" 
                                            value="{{ old('department_code', $department->department_code) }}" placeholder="Enter Department Code">
                                        <span class="text-danger">{{ $errors->first('department_code') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-control w-100 form-select" name="status">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ $department->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ $department->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success btn-sm"><i class="bx bx-check-circle"></i> Update</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('managedepartment') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
