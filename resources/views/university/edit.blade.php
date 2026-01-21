@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Univrsity</h4>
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
                        <h5>Edit University</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('updateuniversity') }}" class="g-3 app-form">
                            @csrf
                            <input type="hidden" name="id" value="{{ $university->id }}">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">University Name</label>
                                        <input type="text" class="form-control" name="university_name" value="{{ $university->university_name }}" placeholder="Enter university name">
                                        <span class="text-danger">{{ $errors->first('university_name') }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Country</label>
                                        <select name="country" id="country" class="form-control form-select select2">
                                           @foreach ($countries as $country_data)
                                               <option value="{{ $country_data->id }}" {{ $university->country ==  $country_data->id ? 'selected' : '' }}>{{ $country_data->name }}</option>
                                           @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">State/Province</label>
                                        <select name="state" id="state" class="form-control form-select select2">
                                            <option value="{{ $university->state }}" selected>{{ $university->state ==  $university->id ? 'selected' : '' }}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">City</label>
                                        <select name="city" id="city" class="form-control form-select select2">
                                            <option value="{{ $university->city }}" selected>{{ $university->city ==  $university->id ? 'selected' : '' }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="select_primary">
                                        <label class="form-label">Status</label>
                                        <select name="status" id="input7" class="form-select">
                                            <option selected disabled>- Select Status -</option>
                                            <option value="1" {{ $university->status == 1 ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ $university->status == 0 ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success btn-sm"><i class='bx bx-check-circle'></i> Update</button>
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
    $(document).ready(function() {
        let selectedCountry = "{{ $university->country }}";
        let selectedState = "{{ $university->state }}";
        let selectedCity = "{{ $university->city }}";

        function fetchDropdownData(url, data, dropdown, selectedId = null, keyName) {
            $.ajax({
                url: url,
                type: "POST",
                data: { ...data, _token: "{{ csrf_token() }}" },
                success: function(response) {
                    dropdown.html('<option value="">Select State</option>');
                    if (response[keyName] && response[keyName].length > 0) {
                        $.each(response[keyName], function(key, item) {
                            dropdown.append(`<option value="${item.id}" ${item.id == selectedId ? 'selected' : ''}>${item.name || item.city_name}</option>`);
                        });
                    }
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data:", error);
                }
            });
        }
        if (selectedCountry && selectedState) {
            fetchDropdownData("{{ route('fetchstatesonedit') }}", { country_id: selectedCountry }, $('#state'), selectedState, "states");
            fetchDropdownData("{{ route('fetchcitiesonedit') }}", { state_id: selectedState }, $('#city'), selectedCity, "cities");
        }
        $('#country').change(function() {
            fetchDropdownData("{{ route('fetchstatesonedit') }}", { country_id: $(this).val() }, $('#state'), null, "states");
            $('#city').html('<option value="">Select City</option>');
        });
        $('#state').change(function() {
            fetchDropdownData("{{ route('fetchcitiesonedit') }}", { state_id: $(this).val() }, $('#city'), null, "cities");
        });
    });
</script>

@endsection
