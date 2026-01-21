@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">

        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Travel Planning</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="#" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li><span class="mx-2"><a href="#"><i class="bx bx-home-alt"></i></a></span>Travel Planning</li>
                    </ol>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5>Edit Travel Planning</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('updateplanning') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $Edittravel_data->id }}">
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="alert alert-warning">
                                <strong>Guidance Note:</strong> International students must arrive by <strong class="text-danger">September</strong>. Please aim to complete your visa process by <strong class="text-danger">June or July</strong>.
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Expected Travel Date to Pakistan <span class="text-danger">*</span> <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                            <input type="date" class="form-control" name="expected_travel_date" value="{{ $Edittravel_data->expected_travel_date }}">
                            <span class="text-danger">{{ $errors->first('expected_travel_date') }}</span>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Do you plan to arrive before September? <span class="text-danger">*</span></label>
                            <div class="form-control">
                                <div class="form-check form-check-inline col-md-5">
                                    <input class="form-check-input" type="radio" name="arriving_before_september" id="beforeSeptemberYes" value="1" {{ $Edittravel_data->arriving_before_september ? 'checked' : '' }}>
                                    <label class="form-check-label" for="beforeSeptemberYes">Yes</label>
                                </div>
                                <div class="form-check form-check-inline col-md-5">
                                    <input class="form-check-input" type="radio" name="arriving_before_september" id="beforeSeptemberNo" value="0" {{ !$Edittravel_data->arriving_before_september ? 'checked' : '' }}>
                                    <label class="form-check-label" for="beforeSeptemberNo">No</label>
                                </div>
                            </div>
                            <span class="text-danger">{{ $errors->first('arriving_before_september') }}</span>
                        </div>
                    </div>

                    <div class="row mb-3 {{ $Edittravel_data->arriving_before_september ? '' : 'd-none' }}" id="flightBookingField">
                        <div class="col-md-6">
                            <label class="form-label">Upload Flight Booking (Optional) <small class="text-danger fw-bold">(Allowed files: jpg, jpeg, png, pdf)</small></label>
                            <input type="file" class="form-control" name="flight_booking" accept=".pdf,.jpg,.jpeg,.png">
                            @if($Edittravel_data->flight_booking)
                                <div class="mt-2">
                                    <label class="form-label fw-bold">Current File:</label><br>
                                    @php
                                        $path = asset('public/uploads/Flight Bookings/' . $Edittravel_data->flight_booking);
                                        $ext = pathinfo($Edittravel_data->flight_booking, PATHINFO_EXTENSION);
                                    @endphp
                                    @if(in_array(strtolower($ext), ['jpg','jpeg','png','gif']))
                                        <a href="{{ $path }}" target="_blank"><img src="{{ $path }}" width="150" class="img-thumbnail" style="object-fit:cover; border-radius:4px;"></a>
                                    @elseif(strtolower($ext) === 'pdf')
                                        <a href="{{ $path }}" target="_blank" class="btn btn-outline-primary btn-sm"><i class="bx bx-file"></i> View PDF</a>
                                    @else
                                        <a href="{{ $path }}" target="_blank" class="btn btn-outline-secondary btn-sm"><i class="bx bx-download"></i> Download File</a>
                                    @endif
                                </div>
                            @endif
                            <span class="text-danger">{{ $errors->first('flight_booking') }}</span>
                        </div>
                    </div>

                    <div class="row mb-3 {{ !$Edittravel_data->arriving_before_september ? '' : 'd-none' }}" id="arrivalError">
                        <div class="col-md-12">
                            <div class="alert alert-danger">
                                <strong>Submission Restricted:</strong><br>As per our academic policy, all international students must plan to arrive in Pakistan before <strong>September</strong> to begin their academic activities on time.
                                <br><br>
                                If you are unable to arrive before September, please contact the International Admissions Office for guidance before proceeding further.
                                <br><br>
                                You may revisit this form once your travel arrangements are confirmed accordingly.
                            </div>
                        </div>
                    </div>

                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-sm btn-success" id="submitButton">
                            <i class="bx bx-check-circle"></i> Update
                        </button>
                        <a href="{{ route('manageplanning') }}" class="btn btn-sm btn-secondary">
                            <i class="bx bx-x"></i> Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection

@section('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const yesRadio = document.getElementById('beforeSeptemberYes');
        const noRadio = document.getElementById('beforeSeptemberNo');
        const flightBookingField = document.getElementById('flightBookingField');
        const errorAlert = document.getElementById('arrivalError');
        const submitBtn = document.getElementById('submitButton');

        function toggleFields() {
            if (yesRadio.checked) {
                submitBtn.classList.remove('d-none');
                flightBookingField.classList.remove('d-none');
                errorAlert.classList.add('d-none');
            } else {
                flightBookingField.classList.add('d-none');
                submitBtn.classList.add('d-none');
                errorAlert.classList.remove('d-none');
            }
        }

        yesRadio.addEventListener('change', toggleFields);
        noRadio.addEventListener('change', toggleFields);

        toggleFields();
    });
</script>
@endsection
