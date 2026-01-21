@extends('layouts.backend.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">

        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Embassy NOC Details</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-file"></i></a></span>Embassy NOC
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h5>Embassy NOC</h5>
            </div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-bold">Embassy NOC Document:</label><br>
                    @if($records->embassy_noc)
                        @php
                            $nocPath = asset('public/uploads/Embassy NOC Documents/' . $records->embassy_noc);
                            $nocExt = pathinfo($records->embassy_noc, PATHINFO_EXTENSION);
                            $isImage = in_array(strtolower($nocExt), ['jpg','jpeg','png','gif']);
                            $isPDF = strtolower($nocExt) === 'pdf';
                        @endphp

                        @if($isImage)
                            <a href="{{ $nocPath }}" target="_blank">
                                <img src="{{ $nocPath }}" alt="Embassy NOC" width="150" class="img-thumbnail" style="object-fit: cover; border-radius: 4px;">
                            </a>
                        @elseif($isPDF)
                            <a href="{{ $nocPath }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bx bx-file"></i> View PDF
                            </a>
                        @else
                            <a href="{{ $nocPath }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="bx bx-download"></i> Download File
                            </a>
                        @endif
                    @else
                        <p class="text-muted">Not uploaded</p>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Visa Application Confirmation / Visa Document:</label><br>
                    @if($records->embassy_visa_document)
                        @php
                            $visaDocPath = asset('public/uploads/Visa Application Confirmation or actual Visa document/' . $records->embassy_visa_document);
                            $visaDocExt = pathinfo($records->embassy_visa_document, PATHINFO_EXTENSION);
                            $visaIsImage = in_array(strtolower($visaDocExt), ['jpg','jpeg','png','gif']);
                            $visaIsPDF = strtolower($visaDocExt) === 'pdf';
                        @endphp

                        @if($visaIsImage)
                            <a href="{{ $visaDocPath }}" target="_blank">
                                <img src="{{ $visaDocPath }}" alt="Visa Document" width="150" class="img-thumbnail" style="object-fit: cover; border-radius: 4px;">
                            </a>
                        @elseif($visaIsPDF)
                            <a href="{{ $visaDocPath }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bx bx-file"></i> View PDF
                            </a>
                        @else
                            <a href="{{ $visaDocPath }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="bx bx-download"></i> Download File
                            </a>
                        @endif
                    @else
                        <p class="text-muted">Not provided</p>
                    @endif
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Have you applied for your Pakistan Student Visa? <span class="text-danger">*</span></label>
                        <div class="form-control">
                            <div class="form-check form-check-inline col-md-5">
                                <input class="form-check-input" type="radio" name="embassy_visa_applied" id="visaYes" value="1"
                                    {{ $records->embassy_visa_applied == 1 ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="visaYes">Yes</label>
                            </div>
                            <div class="form-check form-check-inline col-md-5">
                                <input class="form-check-input" type="radio" name="embassy_visa_applied" id="visaNo" value="0"
                                    {{ $records->embassy_visa_applied == 0 ? 'checked' : '' }} disabled>
                                <label class="form-check-label" for="visaNo">No</label>
                            </div>
                        </div>
                    </div>
                </div>


                @if($records->embassy_visa_applied && $records->embassy_visa_document_required)
                    <div class="mb-3">
                        <label class="form-label fw-bold">Uploaded Visa Document:</label><br>
                        @php
                            $visaDocReqPath = asset('public/uploads/Embassy Visa Documents Required/' . $records->embassy_visa_document_required);
                            $visaDocReqExt = pathinfo($records->embassy_visa_document_required, PATHINFO_EXTENSION);
                            $visaReqIsImage = in_array(strtolower($visaDocReqExt), ['jpg','jpeg','png','gif']);
                            $visaReqIsPDF = strtolower($visaDocReqExt) === 'pdf';
                        @endphp

                        @if($visaReqIsImage)
                            <a href="{{ $visaDocReqPath }}" target="_blank">
                                <img src="{{ $visaDocReqPath }}" alt="Visa Document Required" width="150" class="img-thumbnail" style="object-fit: cover; border-radius: 4px;">
                            </a>
                        @elseif($visaReqIsPDF)
                            <a href="{{ $visaDocReqPath }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="bx bx-file"></i> View PDF
                            </a>
                        @else
                            <a href="{{ $visaDocReqPath }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="bx bx-download"></i> Download File
                            </a>
                        @endif
                    </div>
                @endif

                <div class="text-end">
                    <a href="{{ route('managenoc') }}" class="btn btn-sm btn-secondary">
                        <i class="bx bx-arrow-back"></i> Back
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
