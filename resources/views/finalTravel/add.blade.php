@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Add Final Travel</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Final Travel
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Final Travel</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storetravel') }}" class="g-3 app-form" id="form-validation" enctype="multipart/form-data">
                            @csrf
                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <h5 class="mb-3">Pre-Departure Checklist</h5>

                                    @php
                                        $finalChecklist = old('finalChecklist', $exchangeProgram->finalChecklist ?? []);
                                        $items = [
                                            'passport' => 'Passport',
                                            'student_visa' => 'Student Visa',
                                            'acceptance_letter' => 'Letter of Acceptance',
                                            'health_insurance' => 'Health Insurance',
                                            'flight_ticket' => 'Flight Ticket',
                                            'quarantine_proof' => 'Quarantine/Vaccination Proof'
                                        ];
                                    @endphp

                                    @foreach ($items as $key => $label)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input finalChecklist-item" type="checkbox" name="finalChecklist[{{ $key }}]" id="{{ $key }}" value="1"
                                                {{ old("finalChecklist.$key", $finalChecklist[$key] ?? false) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="{{ $key }}">
                                                {{ $label }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="col-12 text-end">
                                <button type="submit" class="btn btn-sm btn-success d-none" id="submitBtn">
                                    <i class='bx bx-check-circle'></i> Submit
                                </button>
                                <button type="button" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('managetravel') }}'">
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
        const checkboxes = document.querySelectorAll('.finalChecklist-item');
        const submitBtn = document.getElementById('submitBtn');

        function checkAllSelected() {
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            submitBtn.classList.toggle('d-none', !allChecked);
        }

        checkboxes.forEach(cb => cb.addEventListener('change', checkAllSelected));
        checkAllSelected();
    });
</script>
@endsection
