@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Course</h4>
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
                        <h5>Create Course</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storecourse') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Course Name</label>
                                        <input type="text" class="form-control" name="course_name" placeholder="Enter Course Name" value="{{ old('course_name') }}" required>
                                        <span class="text-danger">{{ $errors->first('course_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Course Code</label>
                                    <input type="text" class="form-control" name="course_code" placeholder="Write Course Code" value="{{ old('course_code') }}">
                                    <span class="text-danger">{{ $errors->first('course_code') }}</span>
                                </div>
                            </div>
                        
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University</label>
                                        <select name="university_id" class="form-select form-control select2">
                                            <option selected disabled>- Select University -</option>
                                            @foreach ($universities as $university)
                                                <option value="{{ $university->id }}" {{ old('university_id') == $university->id ? 'selected' : '' }}>
                                                    {{ $university->university_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department</label>
                                        <select name="department_id" class="form-select form-control select2">
                                            <option selected disabled>- Select Department -</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('department_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Program</label>
                                        <select name="program_id" class="form-select form-control select2">
                                            <option selected disabled>- Select Program -</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select form-control">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ old('status') == "1" ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status') == "0" ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-sm btn-success"><i class="bx bx-check-circle"></i> Submit</button>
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
        $('.select2').select2({ allowClear: true });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $('select[name="university_id"]').on('change', function () {
            var universityId = $(this).val();
            if (universityId) {
                $.ajax({
                    url: "{{ route('loadDepartments') }}",
                    type: "POST",
                    data: { university_id: universityId },
                    success: function (data) {
                        var departmentDropdown = $('select[name="department_id"]');
                        departmentDropdown.html('<option selected disabled>- Select Department -</option>');
                        $.each(data, function (key, value) {
                            departmentDropdown.append(`<option value="${value.id}">${value.department_name}</option>`);
                        });
                        $('select[name="program_id"]').html('<option selected disabled>- Select Program -</option>');
                    }
                });
            }
        });
        $('select[name="department_id"]').on('change', function () {
            var departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: "{{ route('loadPrograms') }}",
                    type: "POST",
                    data: { department_id: departmentId },
                    success: function (data) {
                        var programDropdown = $('select[name="program_id"]');
                        programDropdown.html('<option selected disabled>- Select Program -</option>');
                        $.each(data, function (key, value) {
                            programDropdown.append(`<option value="${value.id}">${value.prog_name}</option>`);
                        });
                    }
                });
            }
        });
    });
</script>
@endsection
