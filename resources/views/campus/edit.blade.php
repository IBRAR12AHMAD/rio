@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Campus</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Campus
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Campus</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatecampus') }}" class="g-3 app-form">
                            @csrf
                            <input type="hidden" name="id" value="{{ $campus->id}}">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="campus" class="form-label text-capitalize">Campus Name</label>
                                    <input type="text" name="name" class="form-control" value="{{ $campus->name }}" placeholder="Write campus name">
                                    <span class="text-danger">{{ $errors->first('name') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="city" class="form-label text-capitalize">City Name</label>
                                    <select name="city" class="form-select select2">
                                        <option selected disabled>- Select City -</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}" {{ $campus->city == $city->id ? 'selected' : '' }}>
                                                {{ $city->city_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <span class="text-danger">{{ $errors->first('city') }}</span>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="campus_code" class="form-label text-capitalize">Campus Code</label>
                                    <input type="text" class="form-control" name="campus_code" value="{{ $campus->campus_code }}" placeholder="Write campus code">
                                    <span class="text-danger">{{ $errors->first('campus_code') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <label for="status" class="form-label text-capitalize">Status</label>
                                    <select name="status" class="form-select select2">
                                        <option value="1" {{ $campus->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $campus->status == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('status') }}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 text-end">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="bx bx-check-circle"></i> Update
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('managecampus') }}'">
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

@section('script')
@endsection
