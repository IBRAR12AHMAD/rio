@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Visa Application</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Visa Application
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Visa Application</h5>
                    </div>
                    <div class="card-body">
                    <form method="POST" action="{{ route('updateapplication', $visaApplication->id) }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $visaApplication->id }}">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="country">Destination Country <span class="text-danger fw-bold">*</span></label>
                                <select name="country" id="country" class="form-control select2">
                                    <option disabled>- selects the destination country -</option>
                                    @foreach ($fetchCountries as $country_data)
                                        <option value="{{ $country_data->id }}" {{ $visaApplication->country == $country_data->id ? 'selected' : '' }}>
                                            {{ $country_data->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <span class="text-danger">{{ $errors->first('country') }}</span>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3 m-4" id="vfs-link" style="{{ $visaApplication->country ? '' : 'display: none;' }}">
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
                                            <input class="form-check-input" type="radio" name="method_of_application" value="1" {{ $visaApplication->method_of_application == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label">Online</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="method_of_application" value="2" {{ $visaApplication->method_of_application == 2 ? 'checked' : '' }}>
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
                                            <input class="form-check-input" type="radio" name="visa_interview" value="1" {{ $visaApplication->visa_interview == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="visa_interview" value="0" {{ $visaApplication->visa_interview == 0 ? 'checked' : '' }}>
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
                            <div class="col-md-6" id="visa-file-upload" style="{{ $visaApplication->method_of_application ? '' : 'display: none;' }}">
                                <label for="visa_file" class="form-label">Upload Visa Application Confirmation <span class="fw-bold text-danger">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                <input class="form-control" type="file" name="visa_file" id="visa_file" accept=".pdf,.jpg,.jpeg,.png">
                                @if ($visaApplication->visa_file)
                                    <div class="mt-2"><a href="{{ asset('public/uploads/Visa Application Document/' . $visaApplication->visa_file) }}" target="_blank">View Existing File</a></div>
                                @endif
                                <span class="text-danger">{{ $errors->first('visa_file') }}</span>
                            </div>

                            <div class="col-md-6" id="interview-file-upload" style="{{ $visaApplication->visa_interview == 1 ? '' : 'display: none;' }}">
                                <label for="visa_interview_file">Upload Document of Visa Interview <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                <input class="form-control" type="file" name="visa_interview_file" id="visa_interview_file" accept=".pdf,.jpg,.jpeg,.png">
                                @if ($visaApplication->visa_interview_file)
                                    <div class="mt-2"><a href="{{ asset('public/uploads/Visa Interview Document/' . $visaApplication->visa_interview_file) }}" target="_blank">View Existing File</a></div>
                                @endif
                                <span class="text-danger">{{ $errors->first('visa_interview_file') }}</span>
                            </div>
                        </div>

                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-sm btn-success" id="submit-btn">
                                <i class='bx bx-check-circle'></i> Update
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
{{-- <script>
    $(document).ready(function () {
        $('#country').select2();
        $('#country').on('change', function () {
            $('#vfs-link').toggle(!!$(this).val());
        });

        const methodVal = $('input[name="method_of_application"]:checked').val();
        if (methodVal) $('#visa-file-upload').show();

        const interviewVal = $('input[name="visa_interview"]:checked').val();
        if (interviewVal === '1') {
            $('#interview-file-upload').show();
            $('#submit-btn').show();
        }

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
                if (!visaFile && !interviewFile) {
                    e.preventDefault();
                    alert("Please upload both required files or leave as-is.");
                }
            }
        });
    });
</script> --}}

<script>
    $(document).ready(function () {
        $('#country').select2();
        $('#country').on('change', function () {
            $('#vfs-link').toggle(!!$(this).val());
        });

        const methodVal = $('input[name="method_of_application"]:checked').val();
        if (methodVal) $('#visa-file-upload').show();

        const interviewVal = $('input[name="visa_interview"]:checked').val();
        if (interviewVal === '1') {
            $('#interview-file-upload').show();
            $('#interview-required-error').hide();
        }

        $('input[name="method_of_application"]').on('change', function () {
            $('#visa-file-upload').show();
        });

        $('input[name="visa_interview"]').on('change', function () {
            const selected = $(this).val();
            if (selected === '1') {
                $('#interview-file-upload').show();
                $('#interview-required-error').hide();
            } else {
                $('#interview-file-upload').hide();
                $('#interview-required-error').show();
            }
        });

        $('#form-validation').on('submit', function (e) {
            const visaInterview = $('input[name="visa_interview"]:checked').val();
            const visaFile = $('#visa_file')[0].files[0];
            const interviewFile = $('#visa_interview_file')[0].files[0];

            const hasVisaFile = $('#has_existing_visa_file').val() === '1';
            const hasInterviewFile = $('#has_existing_interview_file').val() === '1';

            if (!visaFile && !hasVisaFile) {
                alert("Visa application confirmation is required.");
                e.preventDefault();
                return;
            }

            if (visaInterview === '1' && !interviewFile && !hasInterviewFile) {
                alert("Interview document is required since you selected 'Yes'.");
                e.preventDefault();
                return;
            }
        });
    });
</script>
@endsection
