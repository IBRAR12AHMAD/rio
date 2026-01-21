@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Student Application</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Application
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Student Application</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatestudentapplication') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $studentApplication->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <select name="university_id" class="form-select form-control select2" id="university-select">
                                            <option selected disabled>- Select University -</option>
                                            @foreach ($universities as $university)
                                                <option value="{{ $university->id }}" {{ $university->id == $studentApplication->university_id ? 'selected' : '' }}>{{ $university->university_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <select name="department_id" class="form-select form-select select2" id="department-select">
                                            <option selected disabled>- Select Department -</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}" {{ $department->id == $studentApplication->department_id ? 'selected' : '' }}>{{ $department->department_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('department_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Program Name</label>
                                        <select name="program_id" class="form-select form-select select2" id="program-select">
                                            <option selected disabled>- Select Program -</option>
                                            @foreach ($programs as $program)
                                                <option value="{{ $program->id }}" {{ $program->id == $studentApplication->program_id ? 'selected' : '' }}>{{ $program->prog_name }}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success btn-sm" id="update-button">
                                        <i class='bx bx-check-circle'></i> Update
                                    </button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('managestudentapplication') }}'">
                                        <i class="bx bxs-message-square-x"></i> Cancel
                                    </button>
                                </div>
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
    $('select[name="university_id"]').on('change', function () {
        let universityId = $(this).val();
        if (universityId) {
            $.ajax({
                url: "{{ route('getDepartments') }}",
                type: "POST",
                data: {
                    university_id: universityId,
                    _token: "{{ csrf_token() }}",
                },
                success: function (data) {
                    let departmentDropdown = $('select[name="department_id"]');
                    departmentDropdown.empty();
                    departmentDropdown.append('<option selected>- Select Department -</option>');
                    $.each(data, function (key, dept) {
                        departmentDropdown.append('<option value="' + dept.id + '">' + dept.department_name + '</option>');
                    });
                }
            });
        } else {
            $('select[name="department_id"]').empty().append('<option selected>- Select Department -</option>');
        }
    });
    $('select[name="department_id"]').on('change', function () {
        let departmentId = $(this).val();
        if (departmentId) {
            $.ajax({
                url: "{{ route('getPrograms') }}",
                type: "POST",
                data: {
                    department_id: departmentId,
                    _token: "{{ csrf_token() }}",
                },
                success: function (data) {
                    let programDropdown = $('select[name="program_id"]');
                    programDropdown.empty();
                    programDropdown.append('<option selected>- Select Program -</option>');
                    $.each(data, function (key, program) {
                        programDropdown.append('<option value="' + program.id + '">' + program.prog_name + '</option>');
                    });
                }
            });
        } else {
            $('select[name="program_id"]').empty().append('<option selected>- Select Program -</option>');
        }
    });
});
$(document).ready(function () {
    const initialProgramId = $('#program-select').val();
    const updateButton = $('#update-button');
    const eligibilityMessage = $('#eligibility-message');
    if (initialProgramId) {
        updateButton.show();
    }
    $('#program-select').on('change', function () {
        const programId = $(this).val();
        if (programId) {
            $.ajax({
                url: "{{ route('validateCgpa') }}",
                type: "POST",
                data: {
                    id: programId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (response) {
                    if (response.eligible) {
                        Swal.fire({
                            icon: "success",
                            title: "Congratulations!",
                            text: "You are eligible for this program.",
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                updateButton.show();
                            }
                        });
                        eligibilityMessage.hide();
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Oops...",
                            text: response.message,
                            confirmButtonText: "OK"
                        }).then((result) => {
                            if (result.isConfirmed) {
                                updateButton.hide();
                                eligibilityMessage.html('<div class="alert alert-danger">' + response.message + '</div>').show();
                            }
                        });
                    }
                },
                error: function () {
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: "An error occurred while checking eligibility.",
                        confirmButtonText: "OK"
                    }).then((result) => {
                        if (result.isConfirmed) {
                            updateButton.hide();
                            eligibilityMessage.html('<div class="alert alert-danger">An error occurred while validating eligibility.</div>').show();
                        }
                    });
                }
            });
        } else {
            eligibilityMessage.hide();
            updateButton.hide();
        }
    });

    $('#program-select').on('change', function () {
        const newProgramId = $(this).val();
        if (newProgramId === initialProgramId) {
            updateButton.show();
        }
    });
});
</script>
@endsection
