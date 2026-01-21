@extends('layouts.backend.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Inbound Program</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Inbound Program
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Inbound Program</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updateinboundprogram') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $program->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Program Name</label>
                                        <input type="text" class="form-control" name="name" value="{{ old('name', $program->name) }}" placeholder="Enter Inbound Program Name">
                                        <span class="text-danger">{{ $errors->first('name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Program Code</label>
                                        <input type="text" class="form-control" name="program_code" value="{{ old('program_code', $program->program_code) }}" placeholder="Enter Inbound Program Code">
                                        <span class="text-danger">{{ $errors->first('program_code') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <select name="university_id" class="form-control select2">
                                            <option selected disabled>- Select University -</option>
                                            @foreach ($university as $uni)
                                                <option value="{{ $uni->id }}" {{ $program->university_id == $uni->id ? 'selected' : '' }}>{{ $uni->name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <select name="department_id" class="form-control select2">
                                            <option selected disabled>- Select Department -</option>
                                            @foreach ($department as $dept)
                                                <option value="{{ $dept->id }}" {{ $program->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('department_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Define CGPA for this Program</label>
                                        <input type="text" class="form-control" name="program_criteria" value="{{ old('program_criteria', $program->program_criteria) }}" placeholder="Define CGPA For this program">
                                        <span class="text-danger">{{ $errors->first('program_criteria') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-control select2">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ $program->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ $program->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-12">
                                    <label for="description" class="form-label">Define Eligibility Criteria For This Program</label>
                                    <textarea name="define_eligibility_criteria" rows="5" class="form-control" placeholder="Define Eligibility Criteria">{{ old('define_eligibility_criteria', $program->define_eligibility_criteria) }}</textarea>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Update</button>
                                    <button type="button" class="btn btn-sm btn-secondary" 
                                        onclick="window.location='{{ route('manageinboundprogram') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
