@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Univrsity Credentials</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>University
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Create University Credentials</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" class="g-3 app-form" id="form-validation">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <select name="universty_name" class="form-select form-control select2">
                                            <option disabled selected>- Select country -</option>
                                            @foreach ($uniName as $cont)
                                                <option value="{{ $cont->id }}">{{ $cont->university_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department</label>
                                        <select name="department_id" class="form-select form-control select2">
                                            <option disabled selected>- Select country -</option>
                                            {{-- @foreach ($country as $cont)
                                                <option value="{{ $cont->id }}">{{ $cont->country_name}}</option>
                                            @endforeach --}}
                                        </select>
                                        <span class="text-danger">{{ $errors->first('country') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Programs</label>
                                        <select name="program_id" id="" class="form-control form-select select2">
                                            <option value="">-select program-</option>
                                        </select>
                                        {{-- <select name="state" class="form-select form-control select2">
                                            <option disabled selected>- Select state/Province -</option>
                                        </select> --}}
                                        <span class="text-danger">{{ $errors->first('state') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Course</label>
                                        <select name="course_id" id="" class="form-control form-select select2">
                                        <option value="">-select couser-</option>
                                            {{-- <select name="city" class="form-select form-control select2">
                                                <option disabled selected>- Select city -</option>
                                            </select> --}}
                                        </select>
                                        <span class="text-danger">{{ $errors->first('city') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status"  id="input7" class="form-select">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('status') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary btn-sm"><i class="bx bx-right"></i>Submit</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('manageuniversity') }}'"><i class="bx bx-cencle"></i>Cancel</button>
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
{{-- <script>
    $(document).ready(function () {
        // Fetch states when a country is selected
        $('select[name="country"]').on('change', function () {
            let countryId = $(this).val();
            if (countryId) {
                $.ajax({
                    url: "{{ route('getStates') }}",
                    type: "POST",
                    data: {
                        country_id: countryId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        let stateDropdown = $('select[name="state"]');
                        stateDropdown.empty();
                        stateDropdown.append('<option selected>- Select State -</option>');
                        $.each(data, function (key, value) {
                            stateDropdown.append('<option value="' + value.id + '">' + value.state_name + '</option>');
                        });
                    }
                });
            }
        });

        // Fetch cities when a state is selected
        $('select[name="state"]').on('change', function () {
            let stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: "{{ route('getCities') }}",
                    type: "POST",
                    data: {
                        state_id: stateId,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        let cityDropdown = $('select[name="city"]');
                        cityDropdown.empty();
                        cityDropdown.append('<option selected>- Select City -</option>');
                        $.each(data, function (key, value) {
                            cityDropdown.append('<option value="' + value.id + '">' + value.city_name + '</option>');
                        });
                    }
                });
            }
        });
    });
</script> --}}

@endsection
