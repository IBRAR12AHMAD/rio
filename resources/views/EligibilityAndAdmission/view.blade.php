@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Eligibility & Admission</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Eligibility & Admission
                        </li>
                    </ol>
                </div>
            </div>
        </div>
            <div class="card">
                <div class="card-header">
                    <h5>Eligibility & Admission Details</h5>
                </div>
                <div class="card-body">

                    <div class="mb-3">
                        <div class="alert alert-warning">
                            <strong>Note:</strong> The following information was submitted to the Registrar Office for HEC processing.
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Proof of Application Fee Payment:</label><br>
                        @if($feeProof)
                            @if($feeProof['isImage'])
                                <a href="{{ $feeProof['path'] }}" target="_blank">
                                    <img src="{{ $feeProof['path'] }}" alt="Fee Payment Proof" width="150" class="img-thumbnail" style="object-fit: cover; border-radius: 4px;">
                                </a>
                            @elseif($feeProof['isPDF'])
                                <a href="{{ $feeProof['path'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bx bx-file"></i> View PDF
                                </a>
                            @else
                                <a href="{{ $feeProof['path'] }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                    <i class="bx bx-download"></i> Download File
                                </a>
                            @endif
                        @else
                            <p class="text-muted">Not uploaded</p>
                        @endif
                    </div>
                    {{-- <div class="mb-3">
                        <label class="form-label fw-bold">Academic Documents:</label>

                        @if(count($academicDocuments) > 0)
                            @foreach($academicDocuments as $doc)
                                <div class="row align-items-center mb-3 p-2 border rounded shadow-sm" style="background-color: #f9f9f9;">
                                    <div class="col-md-6">
                                        <strong>{{ $doc['name'] }}</strong>
                                    </div>
                                    <div class="col-md-6 text-md-end text-start">
                                        @if($doc['isImage'])
                                            <a href="{{ $doc['path'] }}" target="_blank">
                                                <img src="{{ $doc['path'] }}" alt="{{ $doc['name'] }}" width="100" class="img-thumbnail" style="object-fit: cover; border-radius: 4px;">
                                            </a>
                                        @elseif($doc['isPDF'])
                                            <a href="{{ $doc['path'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                                <i class="bx bx-file"></i> View PDF
                                            </a>
                                        @else
                                            <a href="{{ $doc['path'] }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                                <i class="bx bx-download"></i> Download File
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p class="text-muted">No documents uploaded</p>
                        @endif
                    </div> --}}
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Departmental Approval Status:</label>
                            <div class="form-control">
                                {{ $admission->hod_approved ? 'Approved by HOD/Dean' : 'Not Approved' }}
                            </div>
                        </div>
                        @if($approvalLetter)
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Departmental Approval Letter:</label><br>
                            @if($approvalLetter['isImage'])
                                <a href="{{ $approvalLetter['path'] }}" target="_blank">
                                    <img src="{{ $approvalLetter['path'] }}" alt="Approval Letter" width="150" class="img-thumbnail" style="object-fit: cover; border-radius: 4px;">
                                </a>
                            @elseif($approvalLetter['isPDF'])
                                <a href="{{ $approvalLetter['path'] }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bx bx-file"></i> View PDF
                                </a>
                            @else
                                <a href="{{ $approvalLetter['path'] }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                    <i class="bx bx-download"></i> Download File
                                </a>
                            @endif
                        </div>
                        @endif
                    </div>
                    <div class="text-end">
                        <a class="btn btn-sm btn-secondary" href="{{ route('manageadmission') }}">
                            <i class="bx bxs-message-square-x"></i> Back
                        </a>
                    </div>
                </div>
            </div>
    </div>
</div>
@endsection
