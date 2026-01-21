@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Visa Interview Preparation</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Visa Interview Preparation
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Visa Interview Preparation</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storeinterview') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                                    <div class="col-md-12">
                                        <label class="form-label d-block mb-2">Please confirm the following before proceeding:</label>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="checklist[]" value="prepared_explanation" id="check1" required>
                                            <label class="form-check-label" for="check1">I am prepared to explain my exchange program.</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="checklist[]" value="financial_proof" id="check2" required>
                                            <label class="form-check-label" for="check2">I can show proof of financial support.</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="checklist[]" value="return_confirm" id="check3" required>
                                            <label class="form-check-label" for="check3">I can confirm I’ll return after the program ends.</label>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="checklist[]" value="reviewed_tips" id="check4" required>
                                            <label class="form-check-label" for="check4">I have reviewed interview tips.</label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="interview_optional_upload" class="form-label">Visa Interview Appointment Confirmation (Optional) <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                        <input type="file" class="form-control" name="interview_optional_upload" id="interview_optional_upload" accept=".pdf,.jpg,.jpeg,.png">
                                        <span class="text-danger">{{ $errors->first('interview_optional_upload') }}</span>
                                    </div>
                                </div>


                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-success" id="submit-btn" style="display: none;">
                                    <i class='bx bx-check-circle'></i> Submit
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('manageinterview') }}'">
                                    <i class="bx bxs-message-square-x"></i> Cancel
                                </button>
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
<script>
$(document).ready(function () {

    function checkChecklistStatus() {
        const allChecked = $('input[name="checklist[]"]').length === $('input[name="checklist[]"]:checked').length;
        if (allChecked) {
            $('#submit-btn').show();
        } else {
            $('#submit-btn').hide();
        }
    }
    $('input[name="checklist[]"]').on('change', function () {
        checkChecklistStatus();
    });

    checkChecklistStatus();

    $('#form-validation').on('submit', function (e) {
        const visaInterview = $('input[name="visa_interview"]:checked').val();
        const visaFile = $('#visa_file')[0] ? $('#visa_file')[0].files[0] : null;
        const interviewFile = $('#visa_interview_file')[0] ? $('#visa_interview_file')[0].files[0] : null;

        if (visaInterview === '1') {
            if (!visaFile || !interviewFile) {
                e.preventDefault();
                alert("Please upload both required files.");
            }
        }
    });
});


</script>

@endsection
