@extends('layouts.backend.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
               <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Visa Application</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Visa Application
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Submitted Visa Application</h5>
                    </div>
                    <div class="card-body">

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Destination Country:</label>
                                <div class="form-control">{{ $countries[$visaApplication->country] ?? 'N/A' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label ">Method of Application:</label>
                                <div class="form-control">
                                    {{ $visaApplication->method_of_application == 1 ? 'Online' : 'Via embassy/consulate' }}
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Visa Application Document:</label>
                                <div class="form-control">
                                    @if ($visaApplication->visa_file)
                                        <a href="{{ asset('public/uploads/Visa Application Document/' . $visaApplication->visa_file) }}" target="_blank">
                                            View Visa Application File
                                        </a>
                                    @else
                                        <span class="text-muted">Not Uploaded</span>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Visa Interview Scheduled:</label>
                                <div class="form-control">
                                    {{ $visaApplication->visa_interview == 1 ? 'Yes' : 'No' }}
                                </div>
                            </div>
                        </div>

                        @if ($visaApplication->visa_interview == 1)
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Visa Interview File:</label>
                                <div class="form-control">
                                    @if ($visaApplication->visa_interview_file)
                                        <a href="{{ asset('public/uploads/Visa Interview Document/' . $visaApplication->visa_interview_file) }}" target="_blank">
                                            View Visa Interview File
                                        </a>
                                    @else
                                        <span class="text-muted">Not Uploaded</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-12 text-end mt-3">
                            <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('manageapplication') }}'">
                                <i class="bx bx-arrow-back"></i> Back
                            </button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
