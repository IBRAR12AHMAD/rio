@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Visa Application</h4>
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
                        <h5>Visa Application</h5>
                    </div>
                    <div class="card-body">
                    <form method="POST" action="{{ route('storeapplication') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Destination Country <span class="text-danger fw-bold">*</span></label>
                                <select name="country" id="country" class="form-control select2">
                                    <option selected disabled>- selects the destination country -</option>
                                    @foreach ($fetchCountries as $country_data)
                                        <option value="{{ $country_data->id }}">{{ $country_data->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3 m-4" id="vfs-link" style="{{ old('country') ? '' : 'display: none;' }}">
                                    <a href="https://www.vfsglobal.com" target="_blank" class="text-danger text-decoration-underline">Visit VFS Global for visa process</a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Will you apply online or via embassy? <span class="text-danger fw-bold">*</span></label>
                                    <div class="form-control">
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="method_of_application" value="1">
                                            <label class="form-check-label">Online</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-6">
                                            <input class="form-check-input" type="radio" name="method_of_application" value="2">
                                            <label class="form-check-label">Via embassy/consulate</label>
                                        </div>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('method_of_application') }}</span>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Have you scheduled a visa interview? <span class="text-danger fw-bold">*</span></label>
                                    <div class="form-control">
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="visa_interview" value="1">
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="visa_interview" value="0">
                                            <label class="form-check-label">No</label>
                                        </div>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('visa_interview') }}</span>
                                    <div id="interview-required-error" class="text-danger mt-2" style="display:none;">
                                        The student is required to schedule and upload a visa interview document to proceed.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6" id="visa-file-upload" style="display: none;">
                                <label for="visa_file" class="form-label">Upload Visa Application Confirmation <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                <input class="form-control" type="file" name="visa_file" id="visa_file" accept=".pdf,.jpg,.jpeg,.png">
                                <span class="text-danger">{{ $errors->first('visa_file') }}</span>
                            </div>

                            <div class="col-md-6" id="interview-file-upload" style="display: none;">
                                <label for="visa_interview_file">Upload Document of Visa Interview <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                <input class="form-control" type="file" name="visa_interview_file" id="visa_interview_file" accept=".pdf,.jpg,.jpeg,.png">
                                <span class="text-danger">{{ $errors->first('visa_interview_file') }}</span>
                            </div>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-sm btn-success" id="submit-btn" style="display: none;">
                                <i class='bx bx-check-circle'></i> Submit
                            </button>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('manageapplication') }}'">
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
        $('#country').select2();
        $('#country').on('change', function () {
            $('#vfs-link').toggle(!!$(this).val());
        });

        // Visa application file upload visibility
        $('input[name="method_of_application"]').on('change', function () {
            $('#visa-file-upload').show();
        });
      
        $('input[name="visa_interview"]').on('change', function () {
            const selected = $(this).val();
            if (selected === '1') {
                $('#interview-file-upload').show();
                $('#submit-btn').show();
                $('#interview-required-error').hide();
            } else {
                $('#interview-file-upload').hide();
                $('#submit-btn').hide();
                $('#interview-required-error').show();
            }
        });
   
        $('#form-validation').on('submit', function (e) {
            const visaInterview = $('input[name="visa_interview"]:checked').val();
            const visaFile = $('#visa_file')[0].files[0];
            const interviewFile = $('#visa_interview_file')[0].files[0];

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
