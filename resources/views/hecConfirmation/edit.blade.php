@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit HEC NOC Confirmation</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Edit HEC NOC Confirmation
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Confirmation</h5>
                    </div>
                    <div class="card-body">
                    <form method="POST" action="{{ route('updateconfirmation') }}" class="g-3 app-form" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $confirmation->id }}">
                        <div class="row mt-2">
                            <div class="col-md-12">
                                {{-- <div class="alert alert-warning" role="alert">
                                    <strong>Note:</strong> You will need both the Offer Letter and HEC NOC to get clearance from your country’s Pakistan Embassy.
                                </div> --}}
                                <div class="alert alert-danger" role="alert">
                                    <strong>Important Notice for Foreign Students Applying for NOC (HEC Pakistan)</strong><br><br>

                                    <strong>📢 E-Office Implementation:</strong><br>
                                    The Higher Education Commission (HEC) of Pakistan has transitioned to an E-office system. All NOC-related documents must be submitted <strong>in scanned PDF format via email</strong> only.<br><br>

                                    <strong>📧 Email Submission:</strong><br>
                                    Send your scanned documents to: <a href="mailto:nocforeign@hec.gov.pk">nocforeign@hec.gov.pk</a><br>
                                    <strong>Note:</strong> Do <u>not</u> send hard copies. Hard copies will not be accepted or processed and may result in unnecessary delays.<br><br>

                                    <strong>🏫 University Routing Requirement:</strong><br>
                                    NOC applications must be routed through your degree-awarding university.<br>
                                    <em>For detailed instructions, please refer to the official HEC guidelines on NOC for foreign students.</em><br><br>

                                    <strong>For Students of Affiliated Colleges/Institutes:</strong><br>
                                    All documents must be submitted through the official email address of your degree-awarding university or institute.<br>
                                    Ensure the submission includes:
                                    <ul>
                                        <li>A covering letter from the university.</li>
                                        <li>A verified student information sheet.</li>
                                    </ul>
                                    <strong>Important:</strong> Submissions directly from students or affiliated colleges will not be entertained by HEC.<br><br>

                                    <strong>For Visa-Related NOCs (MS/M.Phil./PhD Programs):</strong><br>
                                    You must already possess a valid NOC issued by HEC for the specific program or discipline before applying to the university/institute.<br><br>

                                    <strong>📤 After Receiving Your NOC:</strong><br>
                                    Once the NOC is issued by HEC, please upload it using the <strong>‘Upload NOC’</strong> option provided below on this platform.
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-md-6">
                                <label class="form-label">Have you received your HEC NOC approval? <span class="text-danger fw-bold">*</span></label>
                                <div class="form-control">
                                    <div class="form-check form-check-inline col-sm-5">
                                        <input class="form-check-input" type="radio" id="hecNocYes" name="hec_noc_received" value="1"
                                            {{ $confirmation->hec_noc_received == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="hecNocYes">Yes</label>
                                    </div>
                                    <div class="form-check form-check-inline col-sm-5">
                                        <input class="form-check-input" type="radio" id="hecNocNo" name="hec_noc_received" value="0"
                                            {{ $confirmation->hec_noc_received == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label" for="hecNocNo">No</label>
                                    </div>
                                </div>
                                <span class="text-danger">{{ $errors->first('hec_noc_received') }}</span>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Conditional Offer Letter from Riphah (Optional) <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                <input type="file" class="form-control" name="conditional_offer_riphah" accept=".pdf,.jpg,.jpeg,.png">
                                @if ($confirmation->conditional_offer_riphah)
                                    @php $ext = pathinfo($confirmation->conditional_offer_riphah, PATHINFO_EXTENSION); @endphp
                                    <div class="mt-2">
                                        @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                            <a href="{{ asset('public/uploads/Conditional Offer Letters/' . $confirmation->conditional_offer_riphah) }}" target="_blank">
                                                <img src="{{ asset('public/uploads/Conditional Offer Letters/' . $confirmation->conditional_offer_riphah) }}"
                                                     width="60" height="60" style="object-fit: cover; border-radius: 4px;">
                                            </a>
                                        @elseif(strtolower($ext) === 'pdf')
                                            <a href="{{ asset('public/uploads/Conditional Offer Letters/' . $confirmation->conditional_offer_riphah) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-file"></i> View File
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                <span class="text-danger">{{ $errors->first('conditional_offer_riphah') }}</span>
                            </div>
                        </div>

                        <div class="row mt-3" id="hecNocUploadField" style="{{ $confirmation->hec_noc_received ? '' : 'display:none;' }}">
                            <div class="col-md-6">
                                <label class="form-label">Upload a copy of your HEC NOC <span class="text-danger fw-bold">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                                <input type="file" class="form-control" name="hec_noc_file" accept=".pdf,.jpg,.jpeg,.png">
                                @if ($confirmation->hec_noc_file)
                                    @php $ext = pathinfo($confirmation->hec_noc_file, PATHINFO_EXTENSION); @endphp
                                    <div class="mt-2">
                                        @if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                            <a href="{{ asset('public/uploads/HEC NOC Documents/' . $confirmation->hec_noc_file) }}" target="_blank">
                                                <img src="{{ asset('public/uploads/HEC NOC Documents/' . $confirmation->hec_noc_file) }}"
                                                     width="60" height="60" style="object-fit: cover; border-radius: 4px;">
                                            </a>
                                        @elseif(strtolower($ext) === 'pdf')
                                            <a href="{{ asset('public/uploads/HEC NOC Documents/' . $confirmation->hec_noc_file) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bx bx-file"></i> View File
                                            </a>
                                        @endif
                                    </div>
                                @endif
                                <span class="text-danger">{{ $errors->first('hec_noc_file') }}</span>
                            </div>
                        </div>

                        <div class="row mt-3" id="hecNocErrorBox" style="{{ $confirmation->hec_noc_received ? 'display:none;' : '' }}">
                            <div class="col-md-12">
                                <div class="alert alert-danger shadow-sm">
                                    <strong>Important:</strong> To proceed with this application, approval from HEC (NOC) is mandatory.
                                </div>
                            </div>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <button type="submit" class="btn btn-sm btn-success" id="submitBtn">
                                <i class='bx bx-check-circle'></i> Update
                            </button>
                            <a href="{{ route('manageconfirmation') }}" class="btn btn-sm btn-secondary">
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
    document.addEventListener('DOMContentLoaded', function () {
        const hecYes = document.getElementById('hecNocYes');
        const hecNo = document.getElementById('hecNocNo');
        const hecNocField = document.getElementById('hecNocUploadField');
        const errorBox = document.getElementById('hecNocErrorBox');
        const submitBtn = document.getElementById('submitBtn');

        function handleHecChange() {
            if (hecYes.checked) {
                hecNocField.style.display = '';
                errorBox.style.display = 'none';
                submitBtn.classList.remove('d-none');
            } else if (hecNo.checked) {
                hecNocField.style.display = 'none';
                errorBox.style.display = '';
                submitBtn.classList.add('d-none');
            }
        }

        hecYes.addEventListener('change', handleHecChange);
        hecNo.addEventListener('change', handleHecChange);
        handleHecChange();
    });
</script>

@endsection
