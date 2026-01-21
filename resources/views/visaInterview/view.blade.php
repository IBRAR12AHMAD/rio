@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Visa Interview Preparation</h4>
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
                        <h5>Visa Interview Preparation Details</h5>
                    </div>
                    <div class="card-body">

                        @php
                            $checklist = is_array($visaInterviewPreparation->checklist)
                                ? $visaInterviewPreparation->checklist
                                : json_decode($visaInterviewPreparation->checklist, true);
                        @endphp

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label d-block mb-2">Checklist Confirmation:</label>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" disabled {{ in_array('prepared_explanation', $checklist ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label">I am prepared to explain my exchange program.</label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" disabled {{ in_array('financial_proof', $checklist ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label">I can show proof of financial support.</label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" disabled {{ in_array('return_confirm', $checklist ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label">I can confirm I’ll return after the program ends.</label>
                                </div>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" disabled {{ in_array('reviewed_tips', $checklist ?? []) ? 'checked' : '' }}>
                                    <label class="form-check-label">I have reviewed interview tips.</label>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Visa Interview Appointment Confirmation (Optional)</label>
                                @if ($visaInterviewPreparation->interview_optional_upload)
                                    @php
                                        $ext = pathinfo($visaInterviewPreparation->interview_optional_upload, PATHINFO_EXTENSION);
                                        $path = asset('public/uploads/Visa Interview Optional/' . $visaInterviewPreparation->interview_optional_upload);
                                    @endphp

                                    @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                        <div>
                                            <a href="{{ $path }}" target="_blank">
                                                <img src="{{ $path }}" alt="Interview Upload" width="120" style="object-fit: cover; border-radius: 6px;" />
                                            </a>
                                        </div>
                                    @elseif (strtolower($ext) === 'pdf')
                                        <div>
                                            <a href="{{ $path }}" target="_blank" class="btn btn-outline-primary">
                                                <i class="bx bx-file"></i> View PDF
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-muted">Unsupported file format</span>
                                    @endif
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 text-end">
                            <a href="{{ route('manageinterview') }}" class="btn btn-sm btn-secondary">
                                <i class="bx bx-arrow-back"></i> Back
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
