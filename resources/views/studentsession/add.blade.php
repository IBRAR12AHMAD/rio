@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Student Badge</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Badge
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Create Student Badge</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storestudentsession') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">                                                 
                                    <div class="mb-3">
                                        <label class="form-label">Student Badge</label>
                                        <input type="text" class="form-control" name="student_badge" value="{{ old('student_badge') }}"
                                        autofocus placeholder="Enter Student Badge" required>
                                        <span class="text-danger">{{$errors->first('student_badge')}}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select class="form-select" name="status" value="{{ old('status') }}">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Submit</button>
                                    <button type="button" class="btn btn-sm btn-secondary" 
                                        onclick="window.location='{{ route('managestudentsession') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
