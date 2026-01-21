@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Organization Profile</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Profile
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
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Organization Profile</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('updateOrgLogo') }}" enctype="multipart/form-data" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-lg-12">                                                 
                                    <div class="mb-3">
                                        <label for="example-fileinput" class="form-label">Org Logo</label>
                                        <input type="file" class="form-control" id="example-fileinput" name="org_logo" required>
                                        <span class="text-danger">{{$errors->first('org_logo')}}</span>
                                    </div>
                                </div>                                         
                            </div>
                            <div class="row">
                                <div class="col-md-9"></div>
                                    <div class="col-md-3 d-flex justify-content-end">
                                        <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i>Submit</button>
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