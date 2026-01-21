@extends('layouts.backend.app')
@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="row mb-3">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Create User</h4>
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                            </li>
                            <li>
                                <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Register
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <div class="card">
                        <div class="card-header px-4 py-3">
                            <h5 class="mb-0">Create User</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('storeuser') }}" class="g-3 app-form" id="form-validation">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Emloyee Name <span class="text-danger fw-bold">*</span></label>
                                            <input type="text" name="name" class="form-control"
                                                onblur="creat_link(),menus('{{ url('/') }}')" id="form_validation"
                                                placeholder="Employee Full Name" value="{{ old('name') }}">
                                            <p id="form_validation_Error" class="text-danger" style="display: none;"></p>
                                            <span class="text-danger">{{ $errors->first('name') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Employee Id <span class="text-danger fw-bold">*</span></label>
                                            <input type="text" name="employee_id" value="{{ old('employee_id') }}"
                                                id="employee_id" oninput="validateEmployeeId()" class="form-control"
                                                placeholder="Enter Employee id">
                                            <p id="employee_id_error" class="text-danger" style="display: none;">Only numeric values are allowed.</p>
                                            <span class="text-danger">{{ $errors->first('employee_id') }}</span>
                                        </div>
                                    </div>                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Employee Designation</label>
                                            <input type="text" name="designation" class="form-control"
                                                placeholder="Enter designation" value="{{ old('designation') }}">
                                            <span class="text-danger">{{ $errors->first('designation') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Email <span class="text-danger fw-bold">*</span></label>
                                            <input type="email" name="email" class="form-control" id="email"
                                                placeholder="Email@xyz.com" value="{{ old('email') }}" oninput="validateEmail()">
                                            <p id="email_error" class="text-danger" style="display: none;">invalid email</p>
                                            <span class="text-danger">{{ $errors->first('email') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">Password <span class="text-danger fw-bold">*</span></label>
                                        <div class="input-group" id="show_hide_password">
                                            <input type="password" name="password" class="form-control border-end-0" value="{{ old('password') }}" id="password" placeholder="Enter Password" required>
                                            <a href="javascript:;" class="input-group-text bg-transparent">
                                                <i class='bx bx-hide'></i>
                                            </a>
                                        </div>
                                        <small id="passwordError" class="text-danger" style="display: none;">
                                            Password must be at least 8 characters long, include 1 uppercase letter, 1 number, and 1 special character.
                                        </small>
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger fw-bold">*</span></label>
                                        <div class="input-group" id="show_hide_password_confirmation">
                                            <input type="password" name="password_confirmation" class="form-control border-end-0" value="{{ old('password_confirmation') }}" id="password_confirmation" placeholder="Confirm Password" required>
                                            <a href="javascript:;" class="input-group-text bg-transparent">
                                                <i class='bx bx-hide'></i>
                                            </a>
                                        </div>
                                        <small id="confirmPasswordError" class="text-danger" style="display: none;">
                                            Passwords do not match.
                                        </small>
                                        <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">SU/FU Head Name</label>
                                            <input type="text" name="su_head" class="form-control" id="form_validation"
                                                placeholder="Enter your current SU/FU Head" value="{{ old('su_head') }}">
                                                <span class="text-danger">{{ $errors->first('su_head') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Roles <span class="text-danger fw-bold">*</span></label>
                                            <select name="role_id" class="form-select form-control select2">
                                                <option selected disabled>- Select Role -</option>
                                                @foreach ($roles as $role)
                                                    <option value="{{ $role->id }}"{{ old('role_id') == $role->id ? 'selected' : '' }}>
                                                        {{ $role->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('role_id') }}</span>
                                        </div>
                                    </div>
                                    
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Department <span class="text-danger fw-bold">*</span></label>
                                            <select name="dep_id" id="department" class="form-select form-control select2">
                                                <option selected disabled>- Select Department -</option>
                                                @foreach ($departments as $department)
                                                    <option value="{{ $department->id }}" {{ old('dep_id') == $department->id ? 'selected' : '' }}>
                                                        {{ $department->department_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('dep_id') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Program <span class="text-danger fw-bold">*</span></label>
                                        <select name="program_id" id="program" class="form-select form-control select2">
                                            <option selected disabled>- Select Program -</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                    </div>
                                </div>                                
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Phone Number <span class="text-danger fw-bold">*</span></label>
                                            <input type="text" name="phone_number" class="form-control" id="phone_number"
                                                placeholder="+923000000000" value="{{ old('phone_number') }}">
                                            <p class="text-danger" id="phone_error"></p>
                                            <span class="text-danger">{{ $errors->first('phone_number') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Strategic Unit</label>
                                            <input type="text" name="strategic_unit" class="form-control"
                                                placeholder="Enter strategic unit" value="{{ old('strategic_unit') }}">
                                                <span class="text-danger">{{ $errors->first('strategic_unit') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Functionally Reports To</label>
                                            <input type="text" name="functionally_reports_to" id="functionally_reports_to"
                                                class="form-control" placeholder="Enter your functionally reports to" value="{{ old('functionally_reports_to') }}">
                                            <p id="functionally_reports_to_error" class="text-danger" style="display:none;">
                                                Please write only numbers.
                                            </p>
                                            <span class="text-danger">{{ $errors->first('functionally_reports_to') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Functional Head Name</label>
                                            <input type="text" name="functional_head_name" class="form-control"
                                                placeholder="functional head name" value="{{ old('functional_head_name') }}">
                                                <span class="text-danger">{{ $errors->first('functional_head_name') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Administratively Reports To</label>
                                            <input type="text" name="administratively_reports_to"
                                                id="administratively_reports_to" class="form-control"
                                                placeholder="Administratively Reports To"
                                                value="{{ old('administratively_reports_to') }}">
                                            <p id="administratively_reports_to_error" class="text-danger" style="display:none;">
                                                Please write only numbers.
                                            </p>
                                            <span class="text-danger">{{ $errors->first('administratively_reports_to') }}</span> 
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Admin head name</label>
                                            <input type="text" name="admin_head_name" class="form-control"
                                                placeholder="admin head name" value="{{ old('admin_head_name') }}">
                                            <span class="text-danger">{{ $errors->first('admin_head_name') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xl-6">
                                        <div class="select_primary">
                                            <label class="form-label">Status</label>
                                            <select class="form-select" name="status">
                                                <option value="" selected disabled>- Select Status -</option>
                                                <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                                <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                            <span class="text-danger">{{ $errors->first('status') }}</span>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Gender</label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" id="male" name="Gender" value="1" 
                                                        {{ old('Gender') == '1' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="male">Male</label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio"  id="female" name="Gender" value="2" 
                                                        {{ old('Gender') == '2' ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="female">Female</label>
                                                </div>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('Gender') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row align-items-center mb-3">
                                    <div class="col-md-12">
                                        <label class="form-label d-block fw-bold">Do you want to select this user for approval?</label>
                                        <div class="form-check form-switch">
                                            <label class="form-check-label text-danger text-muted" for="approvalCheckbox">
                                                Yes! Please click this checkbox
                                            </label>
                                            <input type="checkbox" name="profile_user" value="1" class="form-check-input" id="approvalCheckbox">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label">Address</label>
                                            <textarea type="text" name="address" class="form-control" placeholder="Enter Address" rows="3">{{ old('address') }}</textarea>
                                            <span class="text-danger">{{ $errors->first('address') }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="text-end">
                                        <button type="submit" class="btn btn-sm btn-success"><i class='bx bx-check-circle'></i> Submit</button>
                                        <button type="reset" class="btn btn-sm btn-secondary" onclick="window.location='{{ route('users.manage') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
        var oldProgramId = "{{ old('program_id') }}";

        $('#department').on('change', function () {
            var departmentId = $(this).val();
            if (departmentId) {
                $.ajax({
                    url: "{{ route('getprogramsbydepartment') }}",
                    type: "POST",
                    data: {
                        department_id: departmentId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        $('#program').empty();
                        $('#program').append('<option selected disabled>- Select Program -</option>');
                        $.each(data, function (key, value) {
                            $('#program').append('<option value="' + value.id + '"' + (value.id == oldProgramId ? ' selected' : '') + '>' + value.prog_name + '</option>');
                        });
                    }
                });
            } else {
                $('#program').empty();
                $('#program').append('<option selected disabled>- Select Program -</option>');
            }
        });

        if ("{{ old('dep_id') }}") {
            $('#department').trigger('change');
        }
    });
</script>
@endsection
