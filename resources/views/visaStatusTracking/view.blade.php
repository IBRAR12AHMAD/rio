@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Visa Status Tracking</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Visa Status Tracking
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Visa Status Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Date of Visa Submission</label>
                                <input type="text" class="form-control" value="{{ $visaStatus->visa_submission_date }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Visa Tracking Number</label>
                                <input type="text" class="form-control" value="{{ $visaStatus->visa_tracking_number ?? 'N/A' }}" readonly>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Selected Country</label>
                                <input type="text" class="form-control" value="{{ $visaStatus->CountryName->name ?? 'N/A' }}" readonly>
                            </div>
                            {{-- <div class="col-md-6">
                                <label class="form-label">Visa Portal Link</label>
                                <a href="{{ $visaStatus->country->visa_portal_link ?? '#' }}" target="_blank" class="form-control text-danger text-decoration-underline" style="display: inline-block;">
                                    {{ $visaStatus->country->visa_portal_link ?? 'No Link Available' }}
                                </a>
                            </div> --}}
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Expected Travel Date</label>
                                <input type="text" class="form-control" value="{{ $visaStatus->expected_travel_date }}" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Visa Received?</label>
                                <input type="text" class="form-control" value="{{ $visaStatus->visa_received ? 'Yes' : 'No' }}" readonly>
                            </div>
                        </div>

                        @if($visaStatus->visa_received)
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Received Visa Document</label><br>
                                <a href="{{ asset('public/uploads/Visa Received Document/' . $visaStatus->visa_received_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    View Document
                                </a>
                            </div>
                        </div>
                        @else
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="alert alert-danger">
                                    Visa not yet received. Please track your application using the official portal.
                                </div>
                            </div>
                        </div>
                        @endif

                        <div class="col-12 text-end">
                            <a href="{{ route('managevisastatus') }}" class="btn btn-sm btn-secondary">
                                <i class="bx bx-arrow-back"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
