@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Signed University</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>signed-university
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit University Logo</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatesigneduniversity') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $universitylogo->id}}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <input type="text" class="form-control" name="university_name" value="{{ old('university_name', $universitylogo->university_name) }}" placeholder="Enter university name">
                                        <span class="text-danger">{{ $errors->first('university_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">University Logo</label>
                                    <input type="file" class="form-control" name="university_logo">
                                    <span class="text-danger">{{ $errors->first('university_logo') }}</span>
                                    @if($universitylogo->university_logo)
                                        <div class="mt-2">
                                            <img src="{{ asset('public/uploads/signeduniversitieslogo/' . $universitylogo->university_logo) }}" alt="University Logo" width="120">
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Status</label>
                                    <select name="status" class="form-select form-control">
                                        <option disabled>- Select Status -</option>
                                        <option value="1" {{ $universitylogo->status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $universitylogo->status == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('status') }}</span>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class="bx bx-check-circle"></i> Update</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('managesigneduniversity') }}'">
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
