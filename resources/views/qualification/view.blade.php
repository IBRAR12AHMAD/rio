@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Qualification Equivalence</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Qualification Equivalence
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Qualification Equivalence Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Academic Level</label>
                                <input type="text" class="form-control" value="{{ ($equivalence->academic_level) ?? 'N/A' }}" readonly>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Equivalence Certificate</label><br>
                                @if ($equivalence->equivalence_certificate)
                                    @php
                                        $ext = pathinfo($equivalence->equivalence_certificate, PATHINFO_EXTENSION);
                                        $filePath = asset('public/uploads/Qualification Equivalence Certificates/' . $equivalence->equivalence_certificate);
                                    @endphp

                                    @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png']))
                                        <a href="{{ $filePath }}" target="_blank">
                                            <img src="{{ $filePath }}" alt="Equivalence Certificate" width="100" height="100" class="rounded shadow-sm" />
                                        </a>
                                    @elseif (strtolower($ext) === 'pdf')
                                        <a href="{{ $filePath }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bx bx-file"></i> View PDF
                                        </a>
                                    @endif
                                @else
                                    <p class="form-control-plaintext text-muted">No certificate uploaded.</p>
                                @endif
                            </div>
                        </div>

                        <div class="text-end">
                            <a href="{{ route('manageequivalence') }}" class="btn btn-secondary btn-sm">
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
