@extends('layouts.backend.app')

@section('content')
<div class="page-wrapper">
    <div class="page-content">

        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Travel Planning</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></i></a></span>Travel Planning
                        </li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Travel Planning Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Expected Travel Date to Pakistan:</label>
                        <div class="form-control-plaintext">
                            {{ \Carbon\Carbon::parse($travel_data->expected_travel_date)->format('d-M-Y') }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Arriving Before September:</label>
                        <div class="form-control-plaintext">
                            {{ $travel_data->arriving_before_september ? 'Yes' : 'No' }}
                        </div>
                    </div>
                </div>

                @if($travel_data->arriving_before_september)
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Flight Booking:</label>
                            @if($travel_data->flight_booking)
                                <div>
                                    <a href="{{ asset('public/uploads/Flight Bookings/' . $travel_data->flight_booking) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bx bx-download"></i> View File
                                    </a>
                                </div>
                            @else
                                <p class="text-muted">No flight booking uploaded.</p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="alert alert-danger">
                                <strong>Submission Restricted:</strong> As per our academic policy, all international students must plan to arrive in Pakistan before <strong>September</strong> to begin their academic activities on time.
                                <br><br>
                                Please contact the International Admissions Office for further guidance.
                            </div>
                        </div>
                    </div>
                @endif
                <div class="col-12 text-end mt-3">
                    <a href="{{ route('manageplanning') }}" class="btn btn-sm btn-secondary">
                        <i class="bx bx-arrow-back"></i> Back
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
