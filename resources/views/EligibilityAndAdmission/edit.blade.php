@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Eligibility & Admission</h4>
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
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header"><h5>Edit Eligibility & Admission</h5></div>
                    <div class="card-body">
                        {{-- <div class="alert alert-warning">
                            <strong>Note:</strong> After submission, Riphah International Office will send your academic details to the Registrar Office. The Registrar will contact HEC for admission approval. You will be informed once your NOC is ready.
                        </div> --}}

                        <form method="POST" action="{{ route('updateadmission') }}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{ $admission->id }}">
                            <div class="mb-3">
                                <label class="form-label">Upload Proof of Application Fee Payment <span class="fw-bold text-danger">*</span></label>
                                <input type="file" class="form-control" name="fee_payment_proof" accept=".pdf,.jpg,.jpeg,.png">
                                <small>Current file:
                                    @if($admission->fee_payment_proof)
                                        <a href="{{ asset('public/uploads/Fee payment proof/' . $admission->fee_payment_proof) }}" target="_blank" class="text-danger fw-bold text-decoration-underline">View File</a>
                                    @else
                                        Not uploaded
                                    @endif
                                </small>
                                <span class="text-danger">{{ $errors->first('fee_payment_proof') }}</span>
                            </div>
                            {{-- <div class="mb-3">
                                <label class="form-label">Upload Academic Documents (Transcripts, Certificates, etc.) <span class="fw-bold text-danger">*</span></label>
                                <div id="academic_documents_wrapper">
                                    @foreach($academicDocumentNames as $index => $docName)
                                        <div class="row academic-document-row mb-2">
                                            <div class="col-md-6">
                                                <input type="text" name="academic_document_names[]" class="form-control" placeholder="Degree Name" value="{{ old('academic_document_names.' . $index, $docName) }}">
                                            </div>
                                            <div class="col-md-5">
                                                <input type="file" name="academic_documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                                <small>Current file:
                                                    @if(isset($academicDocuments[$index]))
                                                        <a href="{{ asset('public/uploads/Eligibility & Admission(ademic_documents)/' . $academicDocuments[$index]) }}" target="_blank" class="text-danger fw-bold text-decoration-underline">View File</a>
                                                    @else
                                                        Not uploaded
                                                    @endif
                                                </small>
                                            </div>
                                            <div class="col-md-1 text-end">
                                                <button type="button" class="btn btn-danger remove-document-btn"><i class="bx bx-minus"></i></button>
                                            </div>
                                        </div>
                                    @endforeach
                                    <div class="row academic-document-row mb-2">
                                        <div class="col-md-6">
                                            <input type="text" name="academic_document_names[]" class="form-control" placeholder="Degree Name (e.g., MS IT)">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="file" name="academic_documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                                        </div>
                                        <div class="col-md-1 text-end">
                                            <button type="button" class="btn btn-success add-document-btn"><i class="bx bx-plus"></i></button>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-danger">{{ $errors->first('academic_document_names') }}</span>
                                <span class="text-danger">{{ $errors->first('academic_documents') }}</span>
                            </div> --}}
                            <div class="mb-3">
                                <label class="form-label">Has your department HOD/Dean approved your documents? <span class="text-danger fw-bold">*</span></label>
                                <div class="form-control">
                                    <div class="form-check form-check-inline col-sm-5">
                                        <input class="form-check-input" type="radio" id="hod_yes" name="hod_approved" value="1" {{ old('hod_approved', $admission->hod_approved) == '1' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="hod_yes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline col-sm-5">
                                        <input class="form-check-input" type="radio" id="hod_no" name="hod_approved" value="0" {{ old('hod_approved', $admission->hod_approved) == '0' ? 'checked' : '' }}>
                                        <label class="form-check-label" for="hod_no">No</label>
                                    </div>
                                </div>
                                <span class="text-danger">{{ $errors->first('hod_approved') }}</span>
                                <div class="col-md-12" id="approval_warning" style="{{ old('hod_approved', $admission->hod_approved ?? '') == '0' ? 'display:block;' : 'display:none;' }}">
                                    <div class="alert alert-danger mt-3" role="alert">
                                        <strong>Action Required:</strong> Departmental approval is mandatory before submission.
                                        Please contact your HOD/Dean to review and approve your documents.
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3" id="approval_letter_section" style="{{ old('hod_approved', $admission->hod_approved) == '1' ? 'display:block;' : 'display:none;' }}">
                                <label class="form-label">Upload Departmental Approval Letter <span class="fw-bold text-danger">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                <input type="file" class="form-control" name="approval_letter" accept=".pdf,.jpg,.jpeg,.png">
                                <small>Current file:
                                    @if($admission->approval_letter)
                                        <a href="{{ asset('public/uploads/HOD-Dean approval letters/' . $admission->approval_letter) }}" target="_blank" class="text-danger fw-bold text-decoration-underline">View File</a>
                                    @else
                                        Not uploaded
                                    @endif
                                </small>
                                <span class="text-danger">{{ $errors->first('approval_letter') }}</span>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-success btn-sm" id="submit_section" style="{{ old('hod_approved', $admission->hod_approved) == '1' ? 'display:inline-block;' : 'display:none;' }}">
                                    <i class="bx bx-check-circle"></i> Update
                                </button>
                                <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('manageadmission') }}'">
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
        const hodYes = document.getElementById('hod_yes');
        const hodNo = document.getElementById('hod_no');
        const approvalSection = document.getElementById('approval_letter_section');
        const approvalWarning = document.getElementById('approval_warning');
        const submitSection = document.getElementById('submit_section');

        function toggleApprovalSection() {
            if (hodYes.checked) {
                approvalSection.style.display = 'block';
                approvalWarning.style.display = 'none';
                if (submitSection) submitSection.style.display = 'inline-block';
            } else if (hodNo.checked) {
                approvalSection.style.display = 'none';
                approvalWarning.style.display = 'block';
                if (submitSection) submitSection.style.display = 'none';
            }
        }
        toggleApprovalSection();

        if (hodYes && hodNo) {
            hodYes.addEventListener('change', toggleApprovalSection);
            hodNo.addEventListener('change', toggleApprovalSection);
        }

        // const wrapper = document.getElementById('academic_documents_wrapper');
        // wrapper.addEventListener('click', function (e) {
        //     if (e.target.closest('.add-document-btn')) {
        //         const newRow = document.createElement('div');
        //         newRow.classList.add('row', 'academic-document-row', 'mb-2');
        //         newRow.innerHTML = `
        //             <div class="col-md-6">
        //                 <input type="text" name="academic_document_names[]" class="form-control" placeholder="Degree Name (e.g., MS IT)">
        //             </div>
        //             <div class="col-md-5">
        //                 <input type="file" name="academic_documents[]" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
        //             </div>
        //             <div class="col-md-1 text-end">
        //                 <button type="button" class="btn btn-danger remove-document-btn"><i class="bx bx-minus"></i></button>
        //             </div>
        //         `;
        //         wrapper.appendChild(newRow);
        //     }

        //     if (e.target.closest('.remove-document-btn')) {
        //         const row = e.target.closest('.academic-document-row');
        //         row.remove();
        //     }
        // });
    });
</script>
@endsection
