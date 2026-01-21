@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">

        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Embassy NOC</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Embassy NOC
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Edit Embassy NOC</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('updatenoc') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $noc->id }}">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="alert alert-warning">
                                <strong>Note:</strong> Visa processing usually takes 2 weeks to 1 month. Start your visa application as soon as you get your Embassy NOC.
                                <br>
                                Helpful link: 
                                <a href="https://nadra.gov.pk/" target="_blank" class="text-danger text-decoration-underline fw-bold">
                                    Pakistani Student Visa Application – NADRA
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Upload Embassy NOC <span class="text-danger">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                            <input type="file" class="form-control" name="embassy_noc" accept=".pdf,.jpg,.jpeg,.png">
                            @if($noc->embassy_noc)
                                <small class="text-muted d-block mt-1">Current File: <a href="{{ asset('public/uploads/Embassy NOC Documents/' . $noc->embassy_noc) }}" target="_blank" class="text-danger text-decoration-underline fw-bold">View</a></small>
                            @endif
                            <span class="text-danger">{{ $errors->first('embassy_noc') }}</span>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Visa Application Confirmation / Visa Document <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                            <input type="file" class="form-control" name="embassy_visa_document" accept=".pdf,.jpg,.jpeg,.png">
                            @if($noc->embassy_visa_document)
                                <small class="text-muted d-block mt-1">Current File: <a href="{{ asset('public/uploads/Visa Application Confirmation or actual Visa document/' . $noc->embassy_visa_document) }}" target="_blank" class="text-danger text-decoration-underline fw-bold">View</a></small>
                            @endif
                            <span class="text-danger">{{ $errors->first('embassy_visa_document') }}</span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Have you applied for your Pakistan Student Visa? <span class="text-danger">*</span></label>
                            <div class="form-control">
                                <div class="form-check form-check-inline col-md-5">
                                    <input class="form-check-input" type="radio" name="embassy_visa_applied" id="visaYes" value="1" {{ $noc->embassy_visa_applied ? 'checked' : '' }}>
                                    <label class="form-check-label" for="visaYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline col-md-5">
                                    <input class="form-check-input" type="radio" name="embassy_visa_applied" id="visaNo" value="0" {{ !$noc->embassy_visa_applied ? 'checked' : '' }}>
                                    <label class="form-check-label" for="visaNo">No</label>
                                </div>
                            </div>
                            <span class="text-danger">{{ $errors->first('embassy_visa_applied') }}</span>
                        </div>
                    </div>
                    <div class="row mb-3 {{ $noc->embassy_visa_applied ? '' : 'd-none' }}" id="visaDocumentField">
                        <div class="col-md-6">
                            <label class="form-label">Upload Visa Document <span class="text-danger">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                            <input type="file" class="form-control" name="embassy_visa_document_required" accept=".pdf,.jpg,.jpeg,.png">
                            @if($noc->embassy_visa_document_required)
                                <small class="text-muted d-block mt-1">Current File: <a href="{{ asset('public/uploads/Embassy Visa Documents Required/' . $noc->embassy_visa_document_required) }}" target="_blank" class="text-danger text-decoration-underline fw-bold">View</a></small>
                            @endif
                            <span class="text-danger">{{ $errors->first('embassy_visa_document_required') }}</span>
                        </div>
                    </div>
                    <div class="row {{ !$noc->embassy_visa_applied ? '' : 'd-none' }}" id="errorMessage">
                        <div class="col-md-12">
                            <div class="alert alert-danger shadow-sm" role="alert">
                                <strong>Access Restricted: Visa Application Required</strong><br>
                                To proceed with this submission, you must first apply for your Pakistan Student Visa.
                                <br><br>
                                As per Riphah’s international student policy, visa application confirmation is essential for processing your academic entry into Pakistan.
                                <br><br>
                                Please begin your visa application at your earliest convenience.
                                <br>
                                <strong>Helpful Link:</strong>
                                <a href="https://nadra.gov.pk/" target="_blank" class="text-danger text-decoration-underline fw-bold">
                                    Pakistani Student Visa Application – NADRA
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-sm btn-success {{ $noc->embassy_visa_applied ? '' : 'd-none' }}" id="submitButton">
                            <i class="bx bx-check-circle"></i> Update
                        </button>
                        <a href="{{ route('managenoc') }}" class="btn btn-sm btn-secondary">
                            <i class="bx bxs-message-square-x"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const visaYes = document.getElementById('visaYes');
        const visaNo = document.getElementById('visaNo');
        const errorMessage = document.getElementById('errorMessage');
        const submitButton = document.getElementById('submitButton');
        const visaDocField = document.getElementById('visaDocumentField');

        function toggleForm() {
            if (visaYes.checked) {
                errorMessage.classList.add('d-none');
                visaDocField.classList.remove('d-none');
                submitButton.classList.remove('d-none');
            } else if (visaNo.checked) {
                errorMessage.classList.remove('d-none');
                visaDocField.classList.add('d-none');
                submitButton.classList.add('d-none');
            }
        }

        visaYes.addEventListener('change', toggleForm);
        visaNo.addEventListener('change', toggleForm);
    });
</script>
@endsection
