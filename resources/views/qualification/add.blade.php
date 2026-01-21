@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Qualification Equivalence</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Qualification Equivalence
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Qualification Equivalence</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storeequivalence') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="alert alert-warning" role="alert">
                                        <strong>Note:</strong> If you do not have equivalence yet, please apply first before proceeding to the next steps.
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Academic Level</label>
                                    <select id="academic_level" name="academic_level" class="form-select select2">
                                        <option selected disabled>- Select Academic Level -</option>
                                        <option value="undergraduate">Undergraduate</option>
                                        <option value="masters">Master’s</option>
                                        <option value="phd">PhD</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('academic_level') }}</span>
                                </div>
                                <div class="col-md-6 mb-3" id="certificate_link">
                                </div>
                            </div>
                            <div class="row" id="upload_section" style="display: none;">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" id="certificate_label">Upload Equivalence Certificate <span class="fw-bold text-danger">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                    <input type="file" class="form-control" name="equivalence_certificate" id="equivalence_certificate" accept=".pdf,.jpg,.jpeg,.png">
                                    <span class="text-danger">{{ $errors->first('equivalence_certificate') }}</span>
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-success btn-sm" id="submit_section" style="display: none;">
                                    <i class="bx bx-check-circle"></i> Submit
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('manageequivalence') }}'">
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
    document.addEventListener('DOMContentLoaded', function () {
        const academicLevel = document.getElementById('academic_level');
        const uploadSection = document.getElementById('upload_section');
        const submitSection = document.getElementById('submit_section');
        const certificateLink = document.getElementById('certificate_link');

        academicLevel.addEventListener('change', function () {
            const selectedValue = this.value;
            let linkHTML = '';

            if (selectedValue === 'undergraduate') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">IBCC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://ibcc.edu.pk/" target="_blank">https://ibcc.edu.pk/</a>
                    </p>
                `;
                uploadSection.style.display = 'block';
                submitSection.style.display = 'inline-block';
            } else if (selectedValue === 'masters' || selectedValue === 'phd') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">HEC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://eservices.hec.gov.pk" target="_blank">https://eservices.hec.gov.pk</a>
                    </p>
                `;
                uploadSection.style.display = 'block';
                submitSection.style.display = 'inline-block';
            } else {
                uploadSection.style.display = 'none';
                submitSection.style.display = 'none';
            }

            certificateLink.innerHTML = linkHTML;
        });
    });
</script> --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const academicLevel = $('#academic_level');
        const uploadSection = document.getElementById('upload_section');
        const submitSection = document.getElementById('submit_section');
        const certificateLink = document.getElementById('certificate_link');

        academicLevel.select2();

        academicLevel.on('change', function () {
            const selectedValue = this.value;
            let linkHTML = '';

            if (selectedValue === 'undergraduate') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">IBCC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://ibcc.edu.pk/" target="_blank">https://ibcc.edu.pk/</a>
                    </p>
                `;
                uploadSection.style.display = 'block';
                submitSection.style.display = 'inline-block';
            } else if (selectedValue === 'masters' || selectedValue === 'phd') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">HEC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://eservices.hec.gov.pk" target="_blank">https://eservices.hec.gov.pk</a>
                    </p>
                `;
                uploadSection.style.display = 'block';
                submitSection.style.display = 'inline-block';
            } else {
                uploadSection.style.display = 'none';
                submitSection.style.display = 'none';
            }

            certificateLink.innerHTML = linkHTML;
        });
    });
</script>

@endsection