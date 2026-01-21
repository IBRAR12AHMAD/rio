@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Program</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Program
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Program</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updateprogram') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{  $program->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Program Name</label>
                                        <input type="text" class="form-control" name="prog_name" value="{{ old('prog_name', $program->prog_name) }}" placeholder="Enter Program Name">
                                        <span class="text-danger">{{ $errors->first('prog_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">University</label>
                                    <select name="university_id" class="form-select form-control select2">
                                        <option selected disabled>- Select University -</option>
                                        @foreach ($universities as $university)
                                            <option value="{{ $university->id }}" {{ $program->university_id == $university->id ? 'selected' : '' }}>
                                                {{ $university->university_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    
                                    <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Program Code</label>
                                    <input type="text" class="form-control" name="prog_code" value="{{ old('prog_code', $program->prog_code) }}" placeholder="Write Program Code">
                                    <span class="text-danger">{{ $errors->first('prog_code') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <select name="dept_id" class="form-select form-control select2">
                                            <option selected disabled>- Select Department -</option>
                                            @foreach ($department as $dept)
                                                <option value="{{ $dept->id }}" {{ $program->dept_id == $dept->id ? 'selected' : '' }}>{{ $dept->department_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('dept_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Define CGPA for this program<small class="text-danger fst-italic ms-1">(e.g., define CGPA)</small></label>
                                    <input type="text" class="form-control" name="cgpa" value="{{ old('cgpa', $program->cgpa) }}" placeholder="Define CGPA">
                                    <span class="text-danger">{{ $errors->first('cgpa') }}</span>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select form-control">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ $program->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ $program->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-3">
                                    <div class="col-sm-12">
                                        <label for="" class="form-label">Define Eligibility Criteria For This Program</label>
                                        <textarea name="define_eligibility_criteria" rows="3" class="form-control">{{ $program->define_eligibility_criteria }}</textarea>
                                        <span class="text-danger">{{ $errors->first('define_eligibility_criteria') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success btn-sm"><i class="bx bx-check-circle"></i> Update</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('manageprogram') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
