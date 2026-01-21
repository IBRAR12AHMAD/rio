@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Visa Status Tracking</h4>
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
                        <h5>Visa Status Tracking</h5>
                    </div>
                    <div class="card-body">
                         <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="alert alert-warning">
                                    Visa processing may take a few weeks. Use the official portal to track your application status.
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('storemanagevisastatus') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                            @csrf
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="visa_submission_date" class="form-label">Date of Visa Submission <span class="text-danger fw-bold">*</span></label>
                                    <input type="date" class="form-control" name="visa_submission_date" id="visa_submission_date">
                                    <span class="text-danger">{{ $errors->first('visa_submission_date') }}</span>
                                </div>

                                <div class="col-md-6">
                                    <label for="visa_tracking_number" class="form-label">Visa Tracking Number (Optional)</label>
                                    <input type="text" class="form-control" name="visa_tracking_number" id="visa_tracking_number" placeholder="Enter tracking number">
                                    <span class="text-danger">{{ $errors->first('visa_tracking_number') }}</span>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    @if($selectedCountry && $selectedCountry->countryRelation)
                                        <label for="visa_tracking_number" class="form-label text-capitalize">selected country</label>
                                        <input type="hidden" name="country_id" value="{{ $selectedCountry->country }}">
                                        <input type="text" class="form-control" value="{{ $selectedCountry->countryRelation->name }}" readonly>
                                    @else
                                        <input type="text" class="form-control" value="No country found" readonly>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Visa Portal Link</label>
                                    <a href="{{ $link }}" target="_blank" class="form-control text-danger text-decoration-underline" style="display: inline-block;">
                                        {{ $link }}
                                    </a>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <label for="expected_travel_date" class="form-label">Expected Travel Date <span class="text-danger fw-bold">*</span></label>
                                    <input type="date" class="form-control" name="expected_travel_date" id="expected_travel_date">
                                    <span class="text-danger">{{ $errors->first('expected_travel_date') }}</span>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Have you received your visa yet? <span class="text-danger fw-bold">*</span></label>
                                        <div class="form-control">
                                            <div class="form-check form-check-inline col-sm-5">
                                                <input class="form-check-input" type="radio" name="visa_received" value="1">
                                                <label class="form-check-label">Yes</label>
                                            </div>
                                            <div class="form-check form-check-inline col-sm-5">
                                                <input class="form-check-input" type="radio" name="visa_received" value="0">
                                                <label class="form-check-label">No</label>
                                            </div>
                                        </div>
                                        <span class="text-danger">{{ $errors->first('visa_received') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div id="interview-required-error" class="alert alert-danger mt-2" style="display:none;">
                                        You have not received your visa yet. Please track your application using the official portal and upload the visa document once issued.
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3" id="visa-upload-section" style="display: none;">
                                <div class="col-md-6">
                                    <label for="visa_received_file">Upload received visa document <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                    <input type="file" name="visa_received_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                      <span class="text-danger">{{ $errors->first('visa_received_file') }}</span>
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-success" id="submit-btn" style="display: none;">
                                    <i class='bx bx-check-circle'></i> Submit
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('managevisastatus') }}'">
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
    document.addEventListener('DOMContentLoaded', function () {
        const yesRadio = document.querySelector('input[name="visa_received"][value="1"]');
        const noRadio = document.querySelector('input[name="visa_received"][value="0"]');
        const submitBtn = document.getElementById('submit-btn');
        const uploadSection = document.getElementById('visa-upload-section');
        const errorDiv = document.getElementById('interview-required-error');

        function handleVisaResponse() {
            if (yesRadio.checked) {
                submitBtn.style.display = 'inline-block';
                uploadSection.style.display = 'flex';
                errorDiv.style.display = 'none';
            } else if (noRadio.checked) {
                submitBtn.style.display = 'none';
                uploadSection.style.display = 'none';
                errorDiv.style.display = 'block';
            }
        }
        yesRadio.addEventListener('change', handleVisaResponse);
        noRadio.addEventListener('change', handleVisaResponse);
        handleVisaResponse();
    });
</script>


@endsection
