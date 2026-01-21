@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Qualification Equivalence</h4>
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
                        <h5>Edit Qualification Equivalence</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updateequivalence') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{$equivalence->id}}">
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <div class="alert alert-warning" role="alert">
                                        <strong>Note:</strong> You can update academic level or upload a new certificate if needed.
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Select Academic Level</label>
                                    <select id="academic_level" name="academic_level" class="form-select select2">
                                        <option disabled>- Select Academic Level -</option>
                                        <option value="undergraduate" {{ $equivalence->academic_level == 'undergraduate' ? 'selected' : '' }}>Undergraduate</option>
                                        <option value="masters" {{ $equivalence->academic_level == 'masters' ? 'selected' : '' }}>Master’s</option>
                                        <option value="phd" {{ $equivalence->academic_level == 'phd' ? 'selected' : '' }}>PhD</option>
                                    </select>
                                    <span class="text-danger">{{ $errors->first('academic_level') }}</span>
                                </div>
                                <div class="col-md-6 mb-3" id="certificate_link">
                                    @if ($equivalence->academic_level === 'undergraduate')
                                        <label>Visit <strong class="text-danger">IBCC</strong> for equivalence</label>
                                        <p class="form-control text-decoration-underline text-danger">
                                            <a href="https://ibcc.edu.pk/" target="_blank">https://ibcc.edu.pk/</a>
                                        </p>
                                    @elseif(in_array($equivalence->academic_level, ['masters', 'phd']))
                                        <label>Visit <strong class="text-danger">HEC</strong> for equivalence</label>
                                        <p class="form-control text-decoration-underline text-danger">
                                            <a href="https://eservices.hec.gov.pk" target="_blank">https://eservices.hec.gov.pk</a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Upload New Certificate <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                    <input type="file" class="form-control" name="equivalence_certificate" accept=".pdf,.jpg,.jpeg,.png">
                                    <span class="text-danger">{{ $errors->first('equivalence_certificate') }}</span>
                                    @if ($equivalence->equivalence_certificate)
                                        <p class="mt-2">Current File: 
                                            <a href="{{ asset('public/uploads/Qualification Equivalence Certificates/' . $equivalence->equivalence_certificate) }}" target="_blank" class="text-danger text-decoration-underline">
                                                view file
                                            </a>
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="bx bx-check-circle"></i> Update
                                </button>
                                <a href="{{ route('manageequivalence') }}" class="btn btn-secondary btn-sm">
                                    <i class="bx bxs-message-square-x"></i> Cancel
                                </a>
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
        const academicLevel = $('#academic_level');
        const certificateLink = $('#certificate_link');

        academicLevel.select2();

        function updateLink(value) {
            let linkHTML = '';
            if (value === 'undergraduate') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">IBCC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://ibcc.edu.pk/" target="_blank">https://ibcc.edu.pk/</a>
                    </p>
                `;
            } else if (value === 'masters' || value === 'phd') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">HEC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://eservices.hec.gov.pk" target="_blank">https://eservices.hec.gov.pk</a>
                    </p>
                `;
            }
            certificateLink.html(linkHTML);
        }

        updateLink(academicLevel.val());

        academicLevel.on('change', function () {
            updateLink($(this).val());
        });
    });
</script>
@endsection

{{-- @section('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const academicLevel = document.getElementById('academic_level');
        const certificateLink = document.getElementById('certificate_link');
        function updateLink(value) {
            let linkHTML = '';
            if (value === 'undergraduate') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">IBCC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://ibcc.edu.pk/" target="_blank">https://ibcc.edu.pk/</a>
                    </p>
                `;
            } else if (value === 'masters' || value === 'phd') {
                linkHTML = `
                    <label>Please visit the <strong class="text-danger">HEC</strong> official website to apply for equivalence</label>
                    <p class="form-control text-decoration-underline text-danger">
                        <a href="https://eservices.hec.gov.pk" target="_blank">https://eservices.hec.gov.pk</a>
                    </p>
                `;
            }
            certificateLink.innerHTML = linkHTML;
        }
        updateLink(academicLevel.value);
        academicLevel.addEventListener('change', function () {
            updateLink(this.value);
        });
    });
</script>
@endsection --}}
