@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Inbound Department</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Inbound department
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Inbound Department</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updateinbounddepartment') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $inbound_dept->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Inbound Department Name</label>
                                        <input type="text" class="form-control" name="name" value="{{ $inbound_dept->name }}" placeholder="Enter Inbound Department Name">
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Inbound Department Code</label>
                                        <input type="text" class="form-control" name="department_code" value="{{ $inbound_dept->department_code }}" placeholder="Enter Inbound Department Code">
                                        <span class="text-danger">{{ $errors->first('department_code') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <select name="university_id" class="form-control form-select select2">
                                            <option selected disabled>- Select Inbound University</option>
                                            @foreach ($fetchInboundUniversity as $fetch_uni)
                                                <option value="{{ $fetch_uni->id }}" {{ $fetch_uni->id == $inbound_dept->university_id ? 'selected' : '' }}>{{ $fetch_uni->name}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ $inbound_dept->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ $inbound_dept->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Update</button>
                                    <button type="button" class="btn btn-sm btn-secondary" 
                                        onclick="window.location='{{ route('manageinbounddepartment') }}'">
                                        <i class="bx bxs-message-square-x"></i> Cancel
                                    </button>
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