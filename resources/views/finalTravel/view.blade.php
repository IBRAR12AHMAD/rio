@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Final Travel</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Final Travel
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Final Travel Checklist Details</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $checklist = json_decode($finalTravel->finalChecklist, true) ?? [];
                            $items = [
                                'passport' => 'Passport',
                                'student_visa' => 'Student Visa',
                                'acceptance_letter' => 'Letter of Acceptance',
                                'health_insurance' => 'Health Insurance',
                                'flight_ticket' => 'Flight Ticket',
                                'quarantine_proof' => 'Quarantine/Vaccination Proof'
                            ];
                        @endphp

                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="mb-3">Pre-Departure Checklist</h5>

                                @foreach ($items as $key => $label)
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" id="view_{{ $key }}" disabled
                                            {{ in_array($key, $checklist) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="view_{{ $key }}">
                                            {{ $label }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-12 text-end mt-4">
                            <a href="{{ route('managetravel') }}" class="btn btn-sm btn-secondary">
                                <i class="bx bxs-message-square-x"></i> Back
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
