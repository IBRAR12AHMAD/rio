@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Country</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2">
                                <a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a>
                            </span>Country
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Country</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatecountry') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $country->id }}">
                            <div class="row">
                                <div class="col-md-6">                                                 
                                    <div class="mb-3">
                                        <label class="form-label">Country Name</label>
                                        <input type="text" class="form-control" name="name" value="{{$country->name}}"
                                        autofocus placeholder="Enter Country Name" required>
                                        <span class="text-danger">{{$errors->first('country_name')}}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">                                                 
                                    <div class="mb-3">
                                        <label class="form-label">Country Short Name</label>
                                        <input type="text" class="form-control" name="shortname"  value="{{$country->shortname}}"
                                        autofocus placeholder="Enter Country Short Name" required>
                                        <span class="text-danger">{{$errors->first('shortname')}}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select">
                                            <option disabled>- Select Status -</option>
                                            <option value="1" {{ $country->status == 1 ? 'selected' : '' }}>
                                                Active
                                            </option>
                                            <Option value="0" {{ $country->status == 0 ? 'selected' : '' }}>
                                                Inactive
                                            </Option>
                                        </select>
                                    </div>
                                </div> 
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Update</button>
                                    <button type="button" class="btn btn-sm btn-secondary" 
                                        onclick="window.location='{{ route('managecountry') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
