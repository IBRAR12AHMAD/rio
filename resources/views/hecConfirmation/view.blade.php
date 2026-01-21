@extends('layouts.backend.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View HEC NOC Confirmation</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>HEC NOC Confirmation
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>HEC NOC Confirmation Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mt-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">HEC NOC Approval Status:</label>
                                <div class="form-control bg-light">
                                    {{ $confirmation->hec_noc_received ? 'Yes' : 'No' }}
                                </div>
                            </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Conditional Offer Letter (Optional):</label>
                                    @if ($confirmation->conditional_offer_riphah)
                                        @php
                                            $ext = pathinfo($confirmation->conditional_offer_riphah, PATHINFO_EXTENSION);
                                        @endphp

                                        @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                            <a href="{{ asset('public/uploads/Conditional Offer Letters/' . $confirmation->conditional_offer_riphah) }}" target="_blank">
                                                <img src="{{ asset('public/uploads/Conditional Offer Letters/' . $confirmation->conditional_offer_riphah) }}"
                                                    alt="Conditional Offer Letter"
                                                    width="60" height="60"
                                                    style="object-fit: cover; border-radius: 4px;" />
                                            </a>
                                        @elseif (strtolower($ext) === 'pdf')
                                            <a href="{{ asset('public/uploads/Conditional Offer Letters/' . $confirmation->conditional_offer_riphah) }}"
                                            target="_blank"
                                            class="btn btn-sm btn-outline-primary mt-1">
                                                <i class="bx bx-file"></i> View File
                                            </a>
                                        @endif
                                    @else
                                        <div class="form-control bg-light">Not Uploaded</div>
                                    @endif
                                </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">HEC NOC Document:</label><br>
                                @if ($confirmation->hec_noc_received && $confirmation->hec_noc_file)
                                    @php
                                        $ext = pathinfo($confirmation->hec_noc_file, PATHINFO_EXTENSION);
                                    @endphp
                                    @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                        <a href="{{ asset('public/uploads/HEC NOC Documents/' . $confirmation->hec_noc_file) }}" target="_blank">
                                            <img src="{{ asset('public/uploads/HEC NOC Documents/' . $confirmation->hec_noc_file) }}"
                                                alt="HEC NOC Document"
                                                width="60" height="60"
                                                style="object-fit: cover; border-radius: 4px;" />
                                        </a>
                                    @elseif (strtolower($ext) === 'pdf')
                                        <a href="{{ asset('public/uploads/HEC NOC Documents/' . $confirmation->hec_noc_file) }}"
                                        target="_blank"
                                        class="btn btn-sm btn-outline-primary mt-1">
                                            <i class="bx bx-file"></i> View File
                                        </a>
                                    @endif
                                @else
                                    <div class="form-control bg-light">Not Uploaded</div>
                                @endif
                            </div>
                        </div>


                        <div class="col-12 text-end mt-4">
                            <a href="{{ route('manageconfirmation') }}" class="btn btn-sm btn-secondary">
                                <i class="bx bxs-left-arrow"></i> Back
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
