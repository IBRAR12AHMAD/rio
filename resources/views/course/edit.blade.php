@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Course</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>course
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Course</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updatecourse') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <input type="hidden" name="id" value="{{ $course->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Course Name</label>
                                        <input type="text" class="form-control" name="course_name" value="{{ old('course_name', $course->course_name) }}" required>
                                        <span class="text-danger">{{ $errors->first('course_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Course Code</label>
                                    <input type="text" class="form-control" name="course_code" value="{{ old('course_code', $course->course_code) }}" required>
                                    <span class="text-danger">{{ $errors->first('course_code') }}</span>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University</label>
                                        <select name="university_id" id="university" class="form-select form-control select2">
                                            <option disabled>- Select University -</option>
                                            @foreach ($universities as $university)
                                                <option value="{{ $university->id }}" 
                                                    {{ old('university_id', $course->university_id) == $university->id ? 'selected' : '' }}>
                                                    {{ $university->university_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        
                                        <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Program Name</label>
                                        <select name="department_id" id="department" class="form-select form-control select2">
                                            <option disabled>- Select Department -</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}" 
                                                    {{ old('department_id', $course->department_id) == $department->id ? 'selected' : '' }}>
                                                    {{ $department->department_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        
                                        <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <select name="program_id" id="program" class="form-select form-control select2">
                                            <option disabled>- Select Program -</option>
                                            @foreach ($programs as $program)
                                                <option value="{{ $program->id }}" 
                                                    {{ old('program_id', $course->program_id) == $program->id ? 'selected' : '' }}>
                                                    {{ $program->prog_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        
                                        <span class="text-danger">{{ $errors->first('department_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select form-control">
                                            <option disabled>- Select Status -</option>
                                            <option value="1" {{ old('status', $course->status) == "1" ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', $course->status) == "0" ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class="bx bx-check-circle"></i> Update</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('managecourse') }}'">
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
        var selectedDepartment = "{{ $course->department_id }}";
        var selectedProgram = "{{ $course->program_id }}";

        $('#university').change(function () {
            var universityId = $(this).val();
            $('#department').html('<option selected disabled>- Select Department -</option>');
            $.ajax({
                url: "{{ route('editloadDepartments') }}",
                type: "POST",
                data: {
                    university_id: universityId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {
                    $('#department').html('<option selected disabled>- Select Department -</option>');
                    $.each(data, function (key, value) {
                        $('#department').append('<option value="' + value.id + '">' + value.department_name + '</option>');
                    });
                    if (selectedDepartment) {
                        $('#department').val(selectedDepartment).trigger('change');
                    }
                }
            });
        });

        $('#department').change(function () {
            var departmentId = $(this).val();
            $('#program').html('<option selected disabled>- Select Program -</option>');
            $.ajax({
                url: "{{ route('editloadPrograms') }}",
                type: "POST",
                data: {
                    department_id: departmentId,
                    _token: "{{ csrf_token() }}"
                },
                success: function (data) {
                    $('#program').html('<option selected disabled>- Select Program -</option>');
                    $.each(data, function (key, value) {
                        $('#program').append('<option value="' + value.id + '">' + value.prog_name + '</option>');
                    });
                    if (selectedProgram) {
                        $('#program').val(selectedProgram).trigger('change');
                    }
                }
            });
        });
        $('#university').trigger('change');
    });
</script>
@endsection