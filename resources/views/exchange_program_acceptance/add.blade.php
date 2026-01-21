@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Exchange Program Acceptance</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Exchange Program Acceptance
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Exchange Program Acceptance</h5>
                    </div>
                    <div class="card-body">
                    <form method="POST" action="{{ route('storeexchangeprogram') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="alert alert-info border-start border-1 border-info fs-5" role="alert">
                                    <strong class="fw-bold">Note:</strong>
                                    You must have an official acceptance letter from the host university before applying for a visa.
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                   <label class="form-label">Has your home university nominated you? <span class="text-danger fw-bold">*</span></label>
                                    <div class="form-control">
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" id="nominatedYes" name="has_nominated" value="1"
                                                {{ old('has_nominated') == '1' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="nominatedYes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" id="nominatedNo" name="has_nominated" value="0"
                                                {{ old('has_nominated') == '0' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="nominatedNo">No</label>
                                        </div>
                                    </div>
                                    <span class="text-danger">{{ $errors->first('has_nominated') }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Acceptance Letter of Host University <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                    <input type="file" class="form-control" name="acceptance_letter_host">
                                    <span class="text-danger">{{ $errors->first('acceptance_letter_host') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row d-none" id="nominationField">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Student's Nomination Letter <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                    <input type="file" class="form-control" name="nomination_letter" accept=".pdf,.jpg,.jpeg,.png">
                                    <span class="text-danger">{{ $errors->first('nomination_letter') }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="row d-none" id="errorMessage">
                            <div class="col-md-12">
                                <div class="alert alert-danger shadow-sm" role="alert">
                                    <strong>Access Denied:</strong> You must be nominated by your home university to proceed with this application.
                                </div>
                            </div>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-sm btn-success d-none" id="submitBtn">
                                <i class='bx bx-check-circle'></i> Submit
                            </button>
                            <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('manageexchangeprogram') }}'">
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
        var yesOption = document.getElementById('nominatedYes');
        var noOption = document.getElementById('nominatedNo');
        var nominationField = document.getElementById('nominationField');
        var submitButton = document.getElementById('submitBtn');
        var errorBox = document.getElementById('errorMessage');
     
        function handleNominationChange() {
            if (yesOption.checked) {
                nominationField.classList.remove('d-none');
                submitButton.classList.remove('d-none');
                errorBox.classList.add('d-none');
            } else if (noOption.checked) {
                nominationField.classList.add('d-none');
                submitButton.classList.add('d-none');
                errorBox.classList.remove('d-none');
            }
        }
        yesOption.addEventListener('change', handleNominationChange);
        noOption.addEventListener('change', handleNominationChange);
        handleNominationChange();
    });
</script>
@endsection
