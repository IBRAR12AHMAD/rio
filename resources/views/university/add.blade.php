@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!-- Breadcrumb -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Univrsity</h4>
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
                        <h5>Create University</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storeuniversity') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <input type="text" class="form-control" name="university_name" placeholder="Enter University Name" value="{{ old('university_name') }}" required>
                                        <span class="text-danger">{{ $errors->first('university_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Country</label>
                                        <select name="country" class="form-select form-control select2" value="{{ old('country') }}">
                                            <option disabled selected>- Select Country -</option>
                                            @foreach ($country as $cont)
                                                <option value="{{ $cont->id }}">{{ $cont->name}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('country') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">State/Province</label>
                                        <select name="state" class="form-select form-control select2" value="{{ old('state') }}">
                                            <option disabled selected>- Select State/Province -</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('state') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">City</label>
                                        <select name="city" class="form-select form-control select2" value="{{ old('city') }}">
                                            <option disabled selected>- Select City -</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('city') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status"  id="input7" class="form-select" value="{{ old('status') }}">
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
                                    <button type="submit" class="btn btn-success btn-sm"><i class='bx bx-check-circle'></i> Submit</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('manageuniversity') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
                            stateDropdown.append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            }
        });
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
</script>
@endsection
