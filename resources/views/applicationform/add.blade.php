@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Student Profile Form</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Studet Profile
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div id="stepper1" class="bs-stepper">
            <div id="stepper2" class="bs-stepper">
            </div>
            <div class="card">
                <div class="card-body">
                    <div id="stepper3" class="bs-stepper gap-4 vertical">
                        <div class="bs-stepper-header" role="tablist">
                            <div class="step" data-target="#test-vl-1">
                              <div class="step-trigger" role="tab" id="stepper3trigger1" aria-controls="test-vl-1">
                                <div class="bs-stepper-circle"><i class='bx bx-user'></i></div>
                                <div class="">
                                    <h5 class="mb-0 steper-title">Personal Information</h5>
                                </div>
                              </div>
                            </div>
                            <div class="step" data-target="#test-vl-2">
                                <div class="step-trigger" role="tab" id="stepper3trigger2" aria-controls="test-vl-2">
                                  <div class="bs-stepper-circle"><i class='bx bx-file'></i></div>
                                  <div class="">
                                      <h5 class="mb-0 steper-title">Address Section</h5>
                                  </div>
                                </div>
                            </div>
                            <div class="step" data-target="#test-vl-3">
                                <div class="step-trigger" role="tab" id="stepper3trigger3" aria-controls="test-vl-3">
                                  <div class="bs-stepper-circle"><i class='bx bxs-contact'></i></div>
                                  <div class="">
                                      <h5 class="mb-0 steper-title">Contact Section</h5>
                                  </div>
                                </div>
                            </div>
                            <div class="step" data-target="#test-vl-4">
                                <div class="step-trigger" role="tab" id="stepper3trigger5" aria-controls="test-vl-4">
                                    <div class="bs-stepper-circle"><i class='bx bx-health'></i></div>
                                    <div class="">
                                        <h5 class="mb-0 steper-title">Health Information</h5>
                                    </div>
                                </div>
                            </div>
                            @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                <div class="step" data-target="#test-vl-5">
                                    <div class="step-trigger" role="tab" id="stepper3trigger6" aria-controls="test-vl-5">
                                        <div class="bs-stepper-circle"><i class='bx bx-dice-1'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Passport Information</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="step" data-target="#test-vl-6">
                                    <div class="step-trigger" role="tab" id="stepper3trigger10" aria-controls="test-vl-6">
                                        <div class="bs-stepper-circle"><i class='bx bxs-file-doc'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Documents Required</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="step" data-target="#test-vl-7">
                                    <div class="step-trigger" role="tab" id="stepper3trigger11" aria-controls="test-vl-7">
                                        <div class="bs-stepper-circle"><i class='bx bx-category'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Final Declaration</h5>
                                        </div>
                                    </div>
                                </div>
                            @endif
                            @if (Auth::user()->ExtStudentNo)
                                <div class="step" data-target="#test-vl-8">
                                    <div class="step-trigger" role="tab" id="stepper3trigger6" aria-controls="test-vl-8">
                                        <div class="bs-stepper-circle"><i class='bx bx-layer'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Academic Information</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="step" data-target="#test-vl-9">
                                    <div class="step-trigger" role="tab" id="stepper3trigger6" aria-controls="test-vl-9">
                                        <div class="bs-stepper-circle"><i class='bx bx-user-voice'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Language Proficiency</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="step" data-target="#test-vl-10">
                                    <div class="step-trigger" role="tab" id="stepper3trigger6" aria-controls="test-vl-10">
                                        <div class="bs-stepper-circle"><i class='bx bx-grid-alt'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Program Applying in Pakistan</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="step" data-target="#test-vl-6">
                                    <div class="step-trigger" role="tab" id="stepper3trigger10" aria-controls="test-vl-6">
                                        <div class="bs-stepper-circle"><i class='bx bxs-file-doc'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Documents Required</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="step" data-target="#test-vl-11">
                                    <div class="step-trigger" role="tab" id="stepper3trigger6" aria-controls="test-vl-11">
                                        <div class="bs-stepper-circle"><i class='bx bx-category'></i></div>
                                        <div class="">
                                            <h5 class="mb-0 steper-title">Final Declaration</h5>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="bs-stepper-content">
                            <div id="test-vl-1" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger1">
                                <h5 class="mb-4">Personal Information Section</h5>
                                <form id="step1-form" method="POST"  enctype="multipart/form-data" data-route="{{ route('storeStep1') }}">
                                    @csrf
                                    <div class="row g-3 mb-2">
                                        <div class="col-12 col-lg-6">
                                            <label for="FirstName" class="form-label d-flex align-items-center">
                                                Upload Picture
                                                    <small class="text-primary">(Allowed files: png, jpg, jpeg | Max: 2MB)</small>
                                                <a 
                                                    id="student_picture_link" 
                                                    href="{{ $application->student_picture ? asset('public/uploads/studentpicture/' . $application->student_picture) : '#' }}" 
                                                    target="_blank" 
                                                    style="{{ $application->student_picture ? '' : 'display: none;' }}">
                                                    <img 
                                                        id="student_picture_preview" 
                                                        src="{{ $application->student_picture ? asset('public/uploads/studentpicture/' . $application->student_picture) : '' }}" 
                                                        alt="Selected Picture" 
                                                        style="max-width: 50px; max-height: 50px;"/>
                                                </a>
                                            </label>
                                            <p class="text-secondary mb-2">The passport-size photograph should only have a white background. <span class="fw-bold text-danger">*</span></p>
                                            <input type="file" name="student_picture" class="form-control" id="student_picture_input" onchange="previewImage(event)">
                                            <div id="student_picture_error" class="text-danger" style="display: none;"></div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="student_name" class="form-label">Student Full Name <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="student_name" placeholder="Student Full Name"  
                                                value="{{ old('student_name', $application->student_name ?? Auth::user()->FullName ?? '') }}" readonly>
                                        </div>                                        
                                        @if (Auth::user()->StudentNo)
                                            <div class="col-12 col-lg-6">
                                                <label for="LastName" class="form-label">Father Name <span class="fw-bold text-danger">*</span></label>
                                                <input type="text" class="form-control" name="father_name" placeholder="Father Name" value="{{ old('father_name', $application->father_name ?? Auth::user()->MidName ?? '') }}" readonly>
                                            </div>
                                        @elseif(Auth::user()->satellite_student)
                                            <div class="col-12 col-lg-6">
                                                <label for="LastName" class="form-label">Father Name <span class="fw-bold text-danger">*</span></label>
                                                <input type="text" class="form-control" name="father_name" placeholder="Father Name" value="{{ old('father_name', $application->father_name ?? Auth::user()->MidName ?? '') }}">
                                            </div>
                                        @else
                                            <div class="col-12 col-lg-6">
                                                <label for="LastName" class="form-label">Father Name <span class="fw-bold text-danger">*</span></label>
                                                <input type="text" class="form-control" name="father_name" placeholder="Father Name" value="{{ old('father_name', $application->father_name ?? Auth::user()->MidName ?? '') }}">
                                            </div>
                                        @endif
                                        <div class="col-12 col-lg-6">
                                            <label for="FisrtName" class="form-label">Mother Name <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="mother_name" placeholder="Mother Name" value="{{ $application->mother_name ?? '' }}">
                                        </div>
                                        @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                            <div class="col-12 col-lg-6">
                                                <label for="parent_cnic" class="form-label">Parents CNIC <span class="fw-bold text-danger">*</span></label>
                                                <input type="text" class="form-control" id="parent_cnic" name="parent_cnic" placeholder="Enter 13-digit CNIC without dashes" maxlength="13"
                                                    value="{{ old('parent_cnic', $application->parent_cnic) }}">
                                                <small class="text-danger" id="cnic-error" style="display: none;">CNIC must be exactly 13 digits (no dashes, letters, or special characters).</small>
                                            </div>
                                        @endif
                                        <div class="col-12 col-lg-6">
                                            <label for="current_semester" class="form-label">Current Semester <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="current_semester" placeholder="Write your current semester" value="{{ old('current_semester', $application->current_semester) }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="total_credit_hours" class="form-label">Total Credit Hours <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="total_credit_hours" placeholder="Write total credit hours" value="{{ old('total_credit_hours', $application->total_credit_hours) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="latest_result" class="form-label">Latest Result <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="latest_result" placeholder="Write your latest result" value="{{ old('latest_result', $application->latest_result ?? Auth::user()->CGPA ?? '') }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label class="form-label">Nationality <span class="fw-bold text-danger">*</span></label>
                                            <select name="nationality" id="nationality" class="form-control form-selected select2">
                                                <option selected disabled>- Select Nationality -</option>
                                                    @foreach ($nationality as $country)
                                                        <option value="{{ $country->id }}" 
                                                            {{ old('nationality', $application->nationality) == $country->id ? 'selected' : '' }}>
                                                            {{ $country->name }}
                                                        </option>
                                                    @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('nationality') }}</span>
                                        </div>
                                        @if (Auth::user()->StudentNo)
                                        <div class="col-12 col-lg-6">
                                            <label for="gender" class="form-label">Gender <span class="fw-bold text-danger">*</span></label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="gender" value="male" id="gender_male"
                                                        {{ (isset($application->gender) && $application->gender == 'male') || (Auth::check() && Auth::user()->Gender == 1) ? 'checked' : '' }} 
                                                        onclick="return false;">
                                                    <label class="form-check-label" for="gender_male">
                                                        Male
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="gender" value="female" id="gender_female"
                                                        {{ (isset($application->gender) && $application->gender == 'female') || (Auth::check() && Auth::user()->Gender == 2) ? 'checked' : '' }} 
                                                        onclick="return false;">
                                                    <label class="form-check-label" for="gender_female">
                                                        Female
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @elseif(Auth::user()->satellite_student)
                                        <div class="col-12 col-lg-6">
                                            <label for="gender" class="form-label">Gender <span class="fw-bold text-danger">*</span></label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="gender" value="male" id="gender_male"
                                                        {{ (isset($application->gender) && $application->gender == 'male') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="gender_male">
                                                        Male
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="gender" value="female" id="gender_female"
                                                        {{ (isset($application->gender) && $application->gender == 'female') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="gender_female">
                                                        Female
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @else
                                        <div class="col-12 col-lg-6">
                                            <label for="gender" class="form-label">Gender <span class="fw-bold text-danger">*</span></label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="gender" value="male" id="gender_male"
                                                        {{ (isset($application->gender) && $application->gender == 'male') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="gender_male">
                                                        Male
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="gender" value="female" id="gender_female"
                                                        {{ (isset($application->gender) && $application->gender == 'female') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="gender_female">
                                                        Female
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                        <div class="col-12 col-lg-6">
                                            <label for="FisrtName" class="form-label">Place of Birth <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="place_of_birth" id="" placeholder="Place of birth"  value="{{ $application->place_of_birth }}">
                                        </div>
                                        @if (Auth::user()->StudentNo)
                                            <div class="col-12 col-lg-6">
                                                <label for="InputDate" class="form-label">Date of Birth <span class="fw-bold text-danger">*</span></label>
                                                <input type="date" class="form-control" name="dob" placeholder="Select a date" value="{{ old('dob', $application->dob ?? Auth::user()->BirthDate ?? '') }}"
                                                    max="{{ \Carbon\Carbon::yesterday()->toDateString() }}" readonly>
                                            </div>
                                        @elseif(Auth::user()->satellite_student)
                                            <div class="col-12 col-lg-6">
                                                <label for="InputDate" class="form-label">Date of Birth <span class="fw-bold text-danger">*</span></label>
                                                <input type="date" class="form-control" name="dob" placeholder="Select a date" value="{{ old('dob', $application->dob ?? Auth::user()->BirthDate ?? '') }}"
                                                    max="{{ \Carbon\Carbon::yesterday()->toDateString() }}">
                                            </div>
                                        @else
                                            <div class="col-12 col-lg-6">
                                                <label for="InputDate" class="form-label">Date of Birth <span class="fw-bold text-danger">*</span></label>
                                                <input type="date" class="form-control" name="dob" placeholder="Select a date" value="{{ old('dob', $application->dob ?? Auth::user()->BirthDate ?? '') }}"
                                                    max="{{ \Carbon\Carbon::yesterday()->toDateString() }}">
                                            </div>
                                        @endif
                                        <div class="col-12 col-lg-6 mb-3">
                                            <label for="disability_status" class="form-label">Disability Status <span class="fw-bold text-danger">*</span></label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="disability_status" value="Yes" id="disability_status_yes" 
                                                        {{ $application->disability_status == 'Yes' ? 'checked' : '' }} onclick="toggleDisabilityDetails()">
                                                    <label class="form-check-label" for="disability_status_yes">
                                                        Yes
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="disability_status" value="No" id="disability_status_no" 
                                                        {{ $application->disability_status == 'No' ? 'checked' : '' }} onclick="toggleDisabilityDetails()">
                                                    <label class="form-check-label" for="disability_status_no">
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3" id="disabilityDetails" style="display: none;">
                                            <div class="col-12 col-lg-12">
                                                <label for="disability_description" class="form-label">Disability Details</label>
                                                <textarea class="form-control" name="disability_description" id="disability_description" 
                                                    placeholder="Please provide details about your disability, including any specific accommodations you may require."
                                                    rows="5">{{ $application->disability_description ?? '' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-12 col-lg-6">
                                            <button type="submit" class="btn btn-primary px-4">Next<i class='bx bx-right-arrow-alt ms-2'></i></button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div id="test-vl-2" role="tabpanel" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger2">
                                <h5 class="mb-4">Home Address Section</h5>
                                <form id="step2-form" method="POST" data-route="{{ route('storeStep2') }}" enctype="multipart/form-data">
                                    <div class="row g-3">
                                        <div class="col-12 col-lg-6">
                                            <label for="country" class="form-label">Country <span class="fw-bold text-danger">*</span></label>
                                            <select name="country" id="country" class="form-control form-selected select2">
                                                <option selected disabled>- Select Country -</option>
                                                @foreach ($countries as $country)
                                                    <option value="{{ $country->id }}" 
                                                        {{ $application->country == $country->id ? 'selected' : '' }}>
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>                                    
                                        <div class="col-12 col-lg-6">
                                            <label for="state" class="form-label">State/Province <span class="fw-bold text-danger">*</span></label>
                                            <select name="state" id="state" class="form-control form-selected select2">
                                                <option selected disabled>- Select State/Province -</option>
                                                @foreach ($states as $state)
                                                    <option value="{{ $state->id }}" 
                                                        {{ $application->state == $state->id ? 'selected' : '' }}>
                                                        {{ $state->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="city" class="form-label">City <span class="fw-bold text-danger">*</span></label>
                                            <select name="city" id="city" class="form-control form-selected select2">
                                                <option selected disabled>- Select City -</option>
                                                    @foreach ($cities as $city)
                                                        <option value="{{ $city->id }}" 
                                                            {{ $application->city == $city->id ? 'selected' : '' }}>
                                                            {{ $city->city_name }}
                                                        </option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        @if (Auth::user()->StudentNo)
                                            <div class="col-12 col-lg-12">
                                                <label for="address" class="form-label">Complete Address <span class="fw-bold text-danger">*</span></label>
                                                <textarea name="address" class="form-control" id="address" rows="5" value="{{ old('address')}}" readonly>{{ $application->address ?? Auth::user()->address }}</textarea>
                                            </div>
                                        @elseif(Auth::user()->satellite_student)
                                            <div class="col-12 col-lg-12">
                                                <label for="address" class="form-label">Complete Address <span class="fw-bold text-danger">*</span></label>
                                                <textarea name="address" class="form-control" id="address" rows="5" value="{{ old('address')}}">{{ $application->address }} </textarea>
                                            </div>
                                        @else
                                            <div class="col-12 col-lg-12">
                                                <label for="address" class="form-label">Complete Address <span class="fw-bold text-danger">*</span></label>
                                                <textarea name="address" class="form-control" id="address" rows="5" value="{{ old('address')}}">{{ $application->address }} </textarea>
                                            </div>
                                        @endif
                                        <div class="col-12">
                                            <div class="d-flex align-items-center gap-3">
                                                <button type="button" class="btn btn-outline-secondary px-4" type="button"  onclick="goToPreviousStep()">
                                                    <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                </button>
                                                <button type="submit" class="btn btn-primary px-4">
                                                    Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div id="test-vl-3" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger3">
                                <h5 class="mb-4">Contact Information Section</h5>
                                <form id="step3-form" method="POST" data-route="{{ route('storeStep3') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-12 col-lg-6">
                                            <label for="UniversityEmail" class="form-label">University Email <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="university_email" id="university_email" placeholder="abc@gmail.com" value="{{ Auth::user()->email }}" oninput="validateEmails()" readonly>
                                            <div id="university_email_error" class="text-danger" style="display: none;"></div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="AlternativeEmail" class="form-label">Alternative Email <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="alternative_email" id="alternative_email" placeholder="abc@gmail.com" value="{{ old('alternative_email', $application->alternative_email) }}" oninput="validateEmails()">
                                            <div id="alternative_email_error" class="text-danger" style="display: none;"></div>
                                        </div>                                        
                                        <div class="col-12 col-lg-6">
                                            <label for="FixedPhone" class="form-label">Phone Number <span class="text-muted">(Fixed Phone)</span></label>
                                            <input type="text" class="form-control" name="fixed_phone" placeholder="+XX XXXXXXXXXX" value="{{ old('fixed_phone', $application->fixed_phone) }}">
                                            <span class="text-danger" id="fixed_phone_error"></span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="gsm_phone" class="form-label">Mobile Number <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" id="gsm_phone" name="gsm_phone" 
                                                   placeholder="Enter your mobile number" 
                                                   value="{{ old('gsm_phone', $application->gsm_phone) }}">
                                            <span class="text-danger" id="gsm_phone_error"></span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="gurdian_phone_number" class="form-label">Guardian’s phone number</label>
                                            <input type="text" class="form-control" name="gurdian_phone_number" placeholder="+XX XXXXXXXXXX" value="{{ old('gurdian_phone_number', $application->gurdian_phone_number) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="person_name" class="form-label">Emergency Contact Person Name <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="cont_person_name" value="{{ old('cont_person_name', $application->cont_person_name) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="relation_applicant" class="form-label">Relation to Applicant <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" name="relation_to_applicant" value="{{ old('relation_to_applicant', $application->relation_to_applicant) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="home_phone" class="form-label">Emergency Home Phone</label>
                                            <input type="text" class="form-control" name="home_phone" value="{{ old('home_phone', $application->home_phone) }}" placeholder="+XX XXXXXXXXXX">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="mobile_phone" class="form-label">Emergency Mobile Phone <span class="fw-bold text-danger">*</span></label>
                                            <input type="text" class="form-control" id="mobile_phone" name="mobile_phone" placeholder="+923000000000" value="{{ old('mobile_phone', $application->mobile_phone) }}">
                                            <span class="text-danger" id="mobile_phone_error"></span>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center gap-3">
                                                <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                    <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                </button>
                                                <button type="submit" class="btn btn-primary px-4">
                                                    Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>                            
                            <div id="test-vl-4" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger5">
                                <h5 class="mb-4">Health Information Section</h5>
                                <form id="step4-form" method="POST" data-route="{{ route('storeStep4') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="row g-3">
                                        <div class="col-12 col-lg-6">
                                            <label for="allergies" class="form-label">Allergies</label>
                                            <input type="text" class="form-control" name="allergies" placeholder="Text for explanation" value="{{ old('allergies', $application->allergies) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="chronic_diseases" class="form-label">Chronic Diseases</label>
                                            <input type="text" class="form-control" name="chronic_diseases" placeholder="Text for details" value="{{ old('chronic_diseases', $application->chronic_diseases) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="medications_use" class="form-label">Medications in Use</label>
                                            <input type="text" class="form-control" name="medications_use" value="{{ old('medications_use', $application->medications_use) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="vaccination_date" class="form-label">Other Vaccination Details</label>
                                            <textarea name="vaccination_date" id="" class="form-control" cols="30" rows="3">{{ old('vaccination_date', $application->vaccination_date) }}</textarea>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="visit_date" class="form-label">Latest Health Center/Hospital Visit Date</label>
                                            <input type="date" class="form-control datepicker" name="visit_date" id="visit_date" value="{{ old('visit_date', $application->visit_date) }}">
                                        </div>
                                        @if (Auth::user()->ExtStudentNo)
                                            <div class="col-12 col-lg-6">
                                                <label for="accommodation_in_pak" class="form-label">Do you require accommodation in Pakistan?</label>
                                                <div class="form-control">
                                                    <div class="form-check form-check-inline col-sm-5">
                                                        <input class="form-check-input" type="radio" name="accommodation_in_pak" value="yes" 
                                                            {{ old('accommodation_in_pak', $application->accommodation_in_pak) == 'yes' ? 'checked' : '' }} 
                                                            onclick="toggleAccommodationDetails()">
                                                        <label class="form-check-label">Yes</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-sm-5">
                                                        <input class="form-check-input" type="radio" name="accommodation_in_pak" value="no" 
                                                            {{ old('accommodation_in_pak', $application->accommodation_in_pak) == 'no' ? 'checked' : '' }} 
                                                            onclick="toggleAccommodationDetails()">
                                                        <label class="form-check-label">No</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-12 mt-2" id="accommodation_details" style="display: none;">
                                                <label for="accommodation_details_textarea" class="form-label">Please provide details:</label>
                                                <textarea class="form-control" id="accommodation_details_textarea" name="accommodation_details" rows="5">{{ old('accommodation_details', $application->accommodation_details ?? '') }}
                                                </textarea>
                                            </div>
                                        @endif
                                        <div class="col-12 col-lg-6">
                                            <label for="psychological_support" class="form-label">Professional Psychological Support</label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="psychological_support" value="yes" 
                                                        {{ old('psychological_support', $application->psychological_support) == 'yes' ? 'checked' : '' }} 
                                                        onclick="toggleTextarea()">
                                                    <label class="form-check-label"> Yes </label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="psychological_support" value="no" 
                                                        {{ old('psychological_support', $application->psychological_support) == 'no' ? 'checked' : '' }} 
                                                        onclick="toggleTextarea()">
                                                    <label class="form-check-label"> No </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-12 mt-2" id="psychological_details" style="display: none;">
                                            <label for="psychological_details_textarea" class="form-label">Please provide details:</label>
                                            <textarea class="form-control" id="psychological_details_textarea" name="psychological_details" rows="5">{{ old('psychological_details', $application->psychological_details) }}</textarea>
                                        </div>
                                        <div class="col-12 col-lg-12">
                                            <label for="if_medical_conditions_" class="form-label">If you have any medical conditions, please specify</label>
                                            <textarea name="if_medical_conditions" id="" class="form-control" rows="5">{{ old('if_medical_conditions', $application->if_medical_conditions) }}</textarea>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center gap-3">
                                                <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                    <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                </button>
                                                <button type="submit" class="btn btn-primary px-4">
                                                    Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </form>  
                            </div>
                            @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                <div id="test-vl-5" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger6">
                                    <h5 class="mb-4">Passport Information Section</h5>
                                    <form id="step5-form" method="POST" data-route="{{ route('storeStep5') }}" enctype="multipart/form-data">
                                        @csrf
                                        <input type="hidden" name="has_passport" id="hidden_has_passport" value="{{ old('has_passport', $application->has_passport) }}">
                                        <div class="row g-3 mb-3">
                                            <div class="col-12 col-lg-12">
                                                <label for="" class="form-label">Do you have a passport?</label>
                                                <div class="form-control">
                                                    <div class="form-check form-check-inline col-sm-12">
                                                        <input class="form-check-input" type="radio" name="has_passport" value="Yes" id="passport_yes">
                                                        <label class="form-check-label" for="passport_yes">Yes</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-sm-12">
                                                        <input class="form-check-input" type="radio" name="has_passport" value="No" id="passport_no">
                                                        <label class="form-check-label" for="passport_no">No</label>
                                                    </div>
                                                </div>
                                                <div id="has_passport_error" class="text-danger mt-1"></div>
                                            </div>
                                        </div>
                                        <div id="passportFields" style="display:none;">
                                            <div class="row g-3 mb-3">
                                                <div class="col-12 col-lg-6">
                                                    <label for="PassportNumber" class="form-label">Passport Number <span class="fw-bold text-danger">*</span></label>
                                                    <input type="text" name="passport_number" class="form-control" placeholder="Enter Your Passport Number" value="{{ old('passport_number', $application->passport_number) }}">
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="pas_isu_date" class="form-label">Passport Issuance Date <span class="fw-bold text-danger">*</span></label>
                                                    <input type="date" class="form-control datepicker" name="pas_isu_date" value="{{ old('pas_isu_date', $application->pas_isu_date) }}">
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="pas_exp_date" class="form-label">Passport Expiration Date <span class="fw-bold text-danger">*</span></label>
                                                    <input type="date" class="form-control datepicker" id="pas_exp_date" name="pas_exp_date" value="{{ old('pas_exp_date', $application->pas_exp_date) }}">
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="country_of_issuance" class="form-label">Country of Issuance <span class="fw-bold text-danger">*</span></label>
                                                    <select name="country_of_issuance" id="country_of_issuance" class="form-control form-selected select2">
                                                        <option selected disabled>- Select Country -</option>
                                                        @foreach ($country_of_issuance as $count_issue)
                                                            <option value="{{ $count_issue->id }}" {{ $application->country_of_issuance == $count_issue->id ? 'selected' : '' }}>
                                                                {{ $count_issue->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="province_issuance" class="form-label">State/Province of Issuance <span class="fw-bold text-danger">*</span></label>
                                                    <textarea class="form-control" name="province_issuance" id="province_issuance" rows="3">{{ old('province_issuance', $application->province_issuance) }}</textarea>
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="embassy_visa" class="form-label">Consulate/Embassy for Visa Application <span class="fw-bold text-danger">*</span></label>
                                                    <textarea class="form-control" name="embassy_visa" id="embassy_visa" rows="1">{{ old('embassy_visa', $application->embassy_visa) }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="passportReceiptField" style="display: none;">
                                            <div class="col-md-12 mb-3">
                                                <label for="passport_receipt" class="form-label col-12">Upload Passport Receipt <span class="fw-bold text-danger">*</span>
                                                    <small class="text-primary">(Allowed files: png, jpg, pdf | Max: 2MB)</small>
                                                </label>
                                                <input type="file" class="form-control" name="passport_receipt" id="passport_receipt">
                                                @if (!empty($application->passport_receipt))
                                                <div class="mt-2">
                                                    <a href="{{ asset('public/passportReceipt/' . $application->passport_receipt) }}" target="_blank" class="text-danger text_decoration_underline">
                                                        View File
                                                    </a>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="d-flex align-items-center gap-3">
                                                <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                    <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                </button>
                                                <button type="submit" class="btn btn-primary px-4">
                                                    Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div id="test-vl-6" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger10">
                                    <h5 class="mb-4">Document Upload Section</h5>
                                    <form id="step6-form" method="POST" data-route="{{ route('storeStep6') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-12 col-lg-6">
                                                <label for="cv" class="form-label">CV <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="cv">
                                                @if ($application->cv)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/cv/' . $application->cv) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="transcript" class="form-label">Transcript till the last semester you passed <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="transcript">
                                                @if ($application->transcript)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/transcript/' . $application->transcript) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="matric_mark_sheet" class="form-label">Matric Mark Sheet <span class="text-danger fw-bold">*</span>  (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="matric_mark_sheet">
                                                @if ($application->matric_mark_sheet)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_mark_sheet/' . $application->matric_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="matric_certificate" class="form-label">Matric Certificate <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="matric_certificate">
                                                @if ($application->matric_certificate)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_certificate/' . $application->matric_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="letter_intent" class="form-label">Intermediate Mark sheet <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="intermediate_mark_sheet">
                                                @if ($application->intermediate_mark_sheet)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_sheet/' . $application->intermediate_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="intermediate_mark_certificate" class="form-label">Intermediate Certificate <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="intermediate_mark_certificate">
                                                @if ($application->intermediate_mark_certificate)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_certificate/' . $application->intermediate_mark_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="transcript" class="form-label">Bachelor's DMC (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB) <span class="text-danger">only for MS students.</span></small>)</label>
                                                <input type="file" class="form-control" name="bs_dmc">
                                                @if ($application->bs_dmc)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/bs_dmc/' . $application->bs_dmc) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="transcript" class="form-label">Bachelor's Certificate (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB) <span class="text-danger">only for MS students.</span></small>)</label>
                                                <input type="file" class="form-control" name="bs_certificate">
                                                @if ($application->bs_certificate)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/bs_certificate/' . $application->bs_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="transcript" class="form-label">CNIC Front Side <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="cnic_front">
                                                @if ($application->cnic_front)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/cnic_front/' . $application->cnic_front) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="transcript" class="form-label">CNIC Back Side <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="cnic_back">
                                                @if ($application->cnic_back)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/cnic_back/' . $application->cnic_back) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="passport" class="form-label">Passport (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="passport">
                                                @if ($application->passport)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/passport/' . $application->passport) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="photocopy_visa" class="form-label">Photocopy of Visa (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="photocopy_visa">
                                                @if ($application->photocopy_visa)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/photocopy_visa/' . $application->photocopy_visa) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-12">
                                                <label for="photocopy_visa" class="form-label">Which attestations have you completed?</label>
                                                <textarea name="attestation_description" class="form-control" id="" rows="5">{{ $application->attestation_description }}</textarea>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center gap-3">
                                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                        <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-primary px-4">
                                                        Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div id="test-vl-7" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger11">
                                    <h5 class="mb-4">Final Declaration Section</h5>
                                    <form id="step7-form" method="POST" data-route="{{ route('storeStep7') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4">
                                            <div class="col-12">
                                                <div class="card border-0 shadow-sm">
                                                    <div class="card-body">
                                                        <label for="declaration" class="form-label fw-bold">Declaration</label>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" name="declaration" value="understand & submit" 
                                                                @if(old('declaration', $application->declaration ?? false) == 'understand & submit') checked @endif>
                                                            <label class="form-check-label ms-2" for="declaration">
                                                                I have read and understood the terms and conditions. I take responsibility for any delays or rejections caused by incomplete submissions.
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex justify-content-between">
                                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                        <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-primary px-4">
                                                        <i class='bx bx-check-circle ms-2'></i> Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                            @if (Auth::user()->ExtStudentNo)
                                <div id="test-vl-8" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger12">
                                    <h5 class="mb-4">Academic Information</h5>
                                    <form id="step8-form" method="POST" data-route="{{ route('storeStep8') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3 mb-3">
                                            <div class="col-12 col-lg-6">
                                                <label for="allergies" class="form-label">Program Applying For</label>
                                                <select name="program_applying_for" class="form-control select2">
                                                    <option selected disabled>- Select Program -</option>
                                                    @foreach ($getInboundPrograms as $get_program)
                                                        <option value="{{ $get_program->id }}" 
                                                            {{ (old('program_applying_for', $application->program_applying_for ?? $userProgramId) == $get_program->id) ? 'selected' : '' }}>
                                                            {{ $get_program->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="allergies" class="form-label">Previous Educational Qualification</label>
                                                <input type="text" class="form-control" name="previous_educational_qualification" placeholder="Write your previous educational qualification" value="{{ old('previous_educational_qualification', $application->previous_educational_qualification) }}">
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="last_institution_attended" class="form-label">Name of Last Institution Attended</label>
                                                <input type="text" class="form-control" name="last_institution_attended" placeholder="Write your last institution attended" value="{{ old('last_institution_attended', $application->last_institution_attended) }}">
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="country_of_last_lnstitution" class="form-label">Country of Last Institution</label>
                                                <input type="text" class="form-control" name="country_of_last_lnstitution" placeholder="Write your country of last lnstitution" value="{{ old('country_of_last_lnstitution', $application->country_of_last_lnstitution) }}">
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center gap-3">
                                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                        <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-primary px-4">
                                                        Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div id="test-vl-9" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger13">
                                    <h5 class="mb-4">Language Proficiency</h5>
                                    <form id="step9-form" method="POST" data-route="{{ route('storeStep9') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3 mb-3">
                                            <div class="col-12 col-lg-6">
                                                <label for="native_language" class="form-label">Native Language</label>
                                                <input type="text" class="form-control" name="native_language" placeholder="Write your native language" value="{{ old('native_language', $application->native_language) }}">
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="other_languages_spoken" class="form-label">Other Languages Spoken</label>
                                                <input type="text" class="form-control" name="other_languages_spoken" placeholder="Write your other languages spoken" value="{{ old('other_languages_spoken', $application->other_languages_spoken) }}">
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="english_proficiency_level" class="form-label">English Proficiency Level</label>
                                                    <select class="form-control select2" id="english_proficiency_level" name="english_proficiency_level" aria-label="Default select example">
                                                        <option disabled selected>- Select Proficiency Level -</option>
                                                        <option value="Beginner" {{ $application->english_proficiency_level == 'Beginner' ? 'selected' : '' }}>Beginner</option>
                                                        <option value="Intermediate" {{ $application->english_proficiency_level == 'Intermediate' ? 'selected' : '' }}>Intermediate</option>
                                                        <option value="Advanced" {{ $application->english_proficiency_level == 'Advanced' ? 'selected' : '' }}>Advanced</option>
                                                    </select>
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="language_proficiency_test" class="form-label">
                                                    Have you taken any language proficiency tests (IELTS, TOEFL, etc.)?
                                                </label>
                                                <div class="form-control">
                                                    <div class="form-check form-check-inline col-sm-5">
                                                        <input class="form-check-input" type="radio" name="language_proficiency_test" value="Yes" id="proficiency_test_yes" 
                                                            {{ $application->language_proficiency_test == 'Yes' ? 'checked' : '' }} onclick="toggleLanguageProficiencyTest()">
                                                        <label class="form-check-label" for="proficiency_test_yes">Yes</label>
                                                    </div>
                                                    <div class="form-check form-check-inline col-sm-5">
                                                        <input class="form-check-input" type="radio" name="language_proficiency_test" value="No" id="proficiency_test_no" 
                                                            {{ $application->language_proficiency_test == 'No' ? 'checked' : '' }} onclick="toggleLanguageProficiencyTest()">
                                                        <label class="form-check-label" for="proficiency_test_no">No</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-6" id="score_input_container" style="display: none;">
                                                <label for="language_test_score" class="form-label">If yes, Score:</label>
                                                <input type="text" class="form-control" name="language_test_score" id="language_test_score" 
                                                    value="{{ $application->language_test_score ?? '' }}" placeholder="Enter your score">
                                            </div>
                                            <div class="col-12 col-lg-6" id="language_proficiency_letter_container"  style="display: none;">
                                                <label for="language_proficiency_letter" class="form-label">Upload Language Proficiency Letter <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,jpg,jpeg,png | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="language_proficiency_letter" id="language_proficiency_letter">
                                                @if ($application->language_proficiency_letter)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/language-proficiency-letter/' . $application->language_proficiency_letter) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center gap-3">
                                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                        <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-primary px-4">
                                                        Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div id="test-vl-10" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger14">
                                    <h5 class="mb-4">Program Applying in Pakistan</h5>
                                    <form id="step10-form" method="POST" data-route="{{ route('storeStep10') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3 mb-3">
                                            <div class="col-12 col-lg-6">
                                                <label for="degree_level" class="form-label">Degree Level</label>
                                                <select name="degree_level" id="degree_level" class="form-control form-selected select2">
                                                    <option selected disabled>- Select Degree Level -</option>
                                                    <option value="bachelors" {{ $application->degree_level == 'bachelors' ? 'selected' : '' }}>Bachelor’s</option>
                                                    <option value="masters" {{ $application->degree_level == 'masters' ? 'selected' : '' }}>Master’s</option>
                                                    <option value="phd" {{ $application->degree_level == 'phd' ? 'selected' : '' }}>PHD</option>
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="desired_faculty" class="form-label">Desired Faculty/School</label>
                                                <select name="desired_faculty" class="form-control form-selected select2">
                                                    <option selected disabled>- Select Faculty -</option>
                                                    @foreach ($getInboundPrograms as $desired_faculity)
                                                        <option value="{{ $desired_faculity->id }}" 
                                                            {{ old('desired_faculty', $application->desired_faculty ?? $userProgramId) == $desired_faculity->id ? 'selected' : '' }}>
                                                            {{ $desired_faculity->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="preferred_campus" class="form-label">Preferred Campus (if applicable)</label>
                                                <select name="preferred_campus" class="form-control form-selected select2">
                                                    <option selected disabled>- Select Campus -</option>
                                                    @foreach ($campuses as $campus)
                                                        <option value="{{ $campus->id }}" 
                                                            {{ old('preferred_campus', $application->preferred_campus ?? '') == $campus->id ? 'selected' : '' }}>
                                                            {{ $campus->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center gap-3">
                                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                        <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-primary px-4">
                                                        Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div id="test-vl-6" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger10">
                                    <h5 class="mb-4">Document Upload Section</h5>
                                    <form id="step6-form" method="POST" data-route="{{ route('storeStep6') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3">
                                            <div class="col-12 col-lg-6">
                                                <label for="transcript" class="form-label">Transcript till the last semester you passed <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="transcript">
                                                @if ($application->transcript)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/transcript/' . $application->transcript) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="matric_mark_sheet" class="form-label">Matric Mark sheet or equivalent (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="matric_mark_sheet">
                                                @if ($application->matric_mark_sheet)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_mark_sheet/' . $application->matric_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="matric_certificate" class="form-label">Matric Certificate or equivalent (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="matric_certificate">
                                                @if ($application->matric_certificate)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_certificate/' . $application->matric_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="letter_intent" class="form-label">12th grade/High School Mark sheet or equivalent <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="intermediate_mark_sheet">
                                                @if ($application->intermediate_mark_sheet)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_sheet/' . $application->intermediate_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="intermediate_mark_certificate" class="form-label">12th grade/High School Certificate or equivalent <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="intermediate_mark_certificate">
                                                @if ($application->intermediate_mark_certificate)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_certificate/' . $application->intermediate_mark_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="passport" class="form-label">Scanned copy of a valid passport <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="passport">
                                                @if ($application->passport)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/passport/' . $application->passport) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="statement_of_purpose" class="form-label">Statement of Purpose (SOP) <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="statement_of_purpose">
                                                @if ($application->passport)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/statement_of_purpose/' . $application->statement_of_purpose) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="recommendation_letter" class="form-label">Recommendation Letter <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="recommendation_letter">
                                                @if ($application->passport)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/recommendation_letter/' . $application->recommendation_letter) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="financial_proof" class="form-label">Financial Proof/Bank Statements/Sponsorship Letters <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="financial_proof">
                                                @if ($application->passport)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/financial_proof/' . $application->financial_proof) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="health_insurance_document" class="form-label">Health & Insurance Documents <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="health_insurance_document">
                                                @if ($application->passport)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/health_insurance_document/' . $application->health_insurance_document) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label for="visa_Travel_document" class="form-label">Visa & Travel Documents (Post-Acceptance) (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                                <input type="file" class="form-control" name="visa_Travel_document">
                                                @if ($application->passport)
                                                    <small>Current: <a href="{{ asset('public/uploads/upload-document/visa_Travel_document/' . $application->visa_Travel_document) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                                @endif
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center gap-3">
                                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                        <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-primary px-4">
                                                        Next<i class='bx bx-right-arrow-alt ms-2'></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div id="test-vl-11" role="tabpane3" class="bs-stepper-pane content fade" aria-labelledby="stepper3trigger15">
                                    <h5 class="mb-4">Final Declaration Section</h5>
                                    <form id="step11-form" method="POST" data-route="{{ route('storeStep11') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-4">
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" name="declaration" value="understand & submit" 
                                                @if(old('declaration', $application->declaration ?? false) == 'understand & submit') checked @endif required>
                                                <label class="form-check-label" for="declaration_check">
                                                    I confirm that the information provided is accurate and complete.
                                                </label>
                                            </div>
                                            <p>
                                                I, <strong>
                                                    <input type="text" class="form-control border-0 border-bottom d-inline w-auto" name="declaration_student_name" value="{{ old('declaration_student_name', $application->declaration_student_name ?? Auth::user()->FullName ?? '') }}" readonly>
                                                </strong>, certify that the information provided above is accurate and complete. 
                                                I understand that any false information may result in the rejection of my application.
                                            </p>
                                            <div class="row">
                                                <div class="mb-3">
                                                    <label class="form-label">Signature</label>
                                                    <input type="text" class="form-control" name="declaration_student_signature" 
                                                        value="{{ old('declaration_student_signature', $application->declaration_student_signature ?? Auth::user()->FullName ?? '') }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Date</label>
                                                    <input type="text" class="form-control" name="declaration_date" id="declaration_date" readonly>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-flex align-items-center gap-3">
                                                    <button type="button" class="btn btn-outline-secondary px-4" onclick="goToPreviousStep()">
                                                        <i class='bx bx-left-arrow-alt me-2'></i>Previous
                                                    </button>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class='bx bx-check-circle ms-2'></i> Submit
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
    document.getElementById("declaration_date").value = new Date().toISOString().split('T')[0];
</script>
<script>
    function previewImage(event) {
        const fileInput = event.target;
        const preview = document.getElementById('student_picture_preview');
        const link = document.getElementById('student_picture_link');
        const errorElement = document.getElementById('student_picture_error');

        if (fileInput.files && fileInput.files[0]) {
            const file = fileInput.files[0];
            if (file.size > 2  1024  1024) { 
                errorElement.textContent = 'File size must not exceed 2MB.';
                errorElement.style.display = 'block';
                fileInput.value = '';
                preview.src = '';
                preview.style.display = 'none';
                link.style.display = 'none';
                return;
            }
            const validExtensions = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!validExtensions.includes(file.type)) {
                errorElement.textContent = 'Invalid file type. Allowed types are: jpeg, png, jpg.';
                errorElement.style.display = 'block';
                fileInput.value = ''; 
                preview.src = '';
                preview.style.display = 'none';
                link.style.display = 'none';
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                link.href = e.target.result;
                link.style.display = 'inline-block';
                errorElement.textContent = '';
                errorElement.style.display = 'none';
            };
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
            preview.style.display = 'none';
            link.style.display = 'none';
        }
    }
</script>
{{-- <script>
    function validatePhoneNumber(input, errorElementId) {
        const phoneNumber = input.value;
        const errorElement = document.getElementById(errorElementId);
        if (phoneNumber.length > 13) {
            input.value = phoneNumber.substring(0, 13);
            errorElement.textContent = '';
        } else if (phoneNumber.length < 13) {
            errorElement.textContent = 'Please write a correct phone number with exactly 13 digits starting with +92.';
            setTimeout(() => {
                errorElement.textContent = '';
            }, 10000);
        } else if (!phoneNumber.startsWith('+92')) {
            errorElement.textContent = 'Phone number must start with +92.';
            setTimeout(() => {
                errorElement.textContent = '';
            }, 10000);
        } else {
            errorElement.textContent = '';
        }
    }
    function validatePhoneNumberOnBlur(input, errorElementId) {
        const phoneNumber = input.value;
        const errorElement = document.getElementById(errorElementId);
        if (phoneNumber.length < 13 || !phoneNumber.startsWith('+92')) {
            errorElement.textContent = 'Incorrect phone number. Please ensure it starts with +92 and has exactly 13 digits.';
        } else {
            errorElement.textContent = '';
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        const phoneInputs = [
            { id: 'gsm_phone', errorId: 'gsm_phone_error' },
            { id: 'mobile_phone', errorId: 'mobile_phone_error' },
        ];

        phoneInputs.forEach(({ id, errorId }) => {
            const input = document.getElementById(id);
            if (input) {
                input.addEventListener('input', function () {
                    validatePhoneNumber(input, errorId);
                });
                input.addEventListener('blur', function () {
                    validatePhoneNumberOnBlur(input, errorId);
                });
            }
        });
    });
</script> --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const studentNationality = "{{ $studentNationality }}"; // Get nationality from backend
        const phoneInput = document.getElementById('gsm_phone');
        const errorElement = document.getElementById('gsm_phone_error');

        function validatePhoneNumber() {
            let phoneNumber = phoneInput.value;
            let digitCount = phoneNumber.replace(/\D/g, '').length; // Count only digits (excluding "+")
            console.log("Total digits entered:", digitCount); // Log total digits to console

            errorElement.textContent = '';

            if (studentNationality === 'Pakistan') {
                if (!phoneNumber.startsWith('+92')) {
                    errorElement.textContent = 'Pakistani numbers must start with +92.';
                } else if (digitCount !== 13) {
                    errorElement.textContent = 'Pakistani numbers must be exactly 13 digits.';
                }
            } 
            else if (studentNationality === 'China') {
                if (!phoneNumber.startsWith('+86')) {
                    errorElement.textContent = 'Chinese numbers must start with +86.';
                } else if (digitCount !== 13) {
                    errorElement.textContent = 'Chinese numbers must be exactly 13 digits.';
                }
            }
            else {
                if (!phoneNumber.startsWith('+')) {
                    errorElement.textContent = 'International numbers must start with +.';
                } else if (digitCount < 7 || digitCount > 15) {
                    errorElement.textContent = 'International numbers must be between 7 and 15 digits.';
                }
            }

            if (errorElement.textContent) {
                setTimeout(() => {
                    errorElement.textContent = '';
                }, 10000);
            }
        }

        phoneInput.addEventListener('input', function () {
            let value = phoneInput.value.replace(/[^0-9+]/g, ''); // Remove non-numeric characters except "+"

            if (!value.startsWith('+')) value = '+' + value; // Ensure the number starts with "+"
            if (value.length > 16) value = value.substring(0, 16); // Max length with "+"

            phoneInput.value = value;
            console.log("Total digits after formatting:", phoneInput.value.replace(/\D/g, '').length); // Log formatted total digits
        });

        phoneInput.addEventListener('blur', validatePhoneNumber);
    });
</script>
<script>
    $(document).ready(function () {
        const csrfToken = $('meta[name="csrf-token"]').attr('content');

        $('#country').on('change', function () {
            const countryId = $(this).val();
            if (countryId) {
                $.ajax({
                    url: "{{ route('fetchstate') }}",
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    data: { country_id: countryId },
                    success: function (states) {
                        $('#state').empty().append('<option selected disabled>- Select State/Province -</option>');
                        states.forEach(state => {
                            $('#state').append(`<option value="${state.id}">${state.name}</option>`);
                        });
                        $('#state').prop('disabled', false);
                        $('#city').empty().append('<option selected disabled>- Select City -</option>').prop('disabled', true);
                    }
                });
            }
        });
        $('#state').on('change', function () {
            const stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: "{{ route('fetchcity') }}",
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    data: { state_id: stateId },
                    success: function (cities) {
                        $('#city').empty().append('<option selected disabled>- Select City -</option>');
                        cities.forEach(city => {
                            $('#city').append(`<option value="${city.id}">${city.city_name}</option>`);
                        });
                        $('#city').prop('disabled', false);
                    }
                });
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('visit_date').setAttribute('max', today);
    });
</script>
<script>
    function validateEmails() {
        const universityEmail = document.getElementById('university_email');
        const alternativeEmail = document.getElementById('alternative_email');
        const universityEmailError = document.getElementById('university_email_error');
        const alternativeEmailError = document.getElementById('alternative_email_error');

        let hasError = false;
        universityEmailError.style.display = 'none';
        alternativeEmailError.style.display = 'none';
        if (universityEmail.value.trim() === '' || alternativeEmail.value.trim() === '') {
            return;
        }
        if (universityEmail.value.trim() === alternativeEmail.value.trim()) {
            universityEmailError.textContent = "University email and alternative email must be different.";
            universityEmailError.style.display = 'block';
            alternativeEmailError.textContent = "University email and alternative email must be different.";
            alternativeEmailError.style.display = 'block';
            hasError = true;
        }
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(universityEmail.value.trim())) {
            universityEmailError.textContent = "Enter a valid university email address.";
            universityEmailError.style.display = 'block';
            hasError = true;
        }
        if (!emailPattern.test(alternativeEmail.value.trim())) {
            alternativeEmailError.textContent = "Enter a valid alternative email address.";
            alternativeEmailError.style.display = 'block';
            hasError = true;
        }
        const submitButton = document.querySelector('button[type="submit"]');
        if (submitButton) {
            submitButton.disabled = hasError;
        }
    }
</script>
<script>
    document.querySelectorAll('input[type="file"]').forEach((input) => {
        input.addEventListener("change", function () {
            const maxFileSize = 5  1024  1024;
            const file = this.files[0];
            clearInputError(this);

            if (file && file.size > maxFileSize) {
                const errorMessage = document.createElement("div");
                errorMessage.classList.add("text-danger", "error-message");
                errorMessage.innerText = `The file "${file.name}" exceeds the maximum size of 5MB.`;
                this.classList.add("is-invalid");
                this.closest(".col-12").appendChild(errorMessage);
                this.value = "";
            } else {
                this.classList.remove("is-invalid");
            }
        });
    });
</script>
<script>
    function clearInputError(input) {
        const errorMessage = input.closest(".col-12").querySelector(".error-message");
        if (errorMessage) {
            errorMessage.remove();
        }
        input.classList.remove("is-invalid");
    }
</script>
<script>
    function toggleDisabilityDetails() {
        const yesOption = document.getElementById('disability_status_yes');
        const detailsSection = document.getElementById('disabilityDetails');

        if (yesOption.checked) {
            detailsSection.style.display = 'block';
        } else {
            detailsSection.style.display = 'none';
        }
    }
</script>
<script>
    document.addEventListener("DOMContentLoaded", toggleDisabilityDetails);

    document.addEventListener("DOMContentLoaded", function () {
        const cnicInput = document.getElementById("parent_cnic");
        const errorMessage = document.getElementById("cnic-error");

        cnicInput.addEventListener("input", function () {
            this.value = this.value.replace(/\D/g, '');
            if (this.value.length > 13) {
                this.value = this.value.slice(0, 13);
            }
            if (this.value.length === 13) {
                errorMessage.style.display = "none";
            } else {
                errorMessage.style.display = "block";
            }
        });
    });
    ////////////////////// Passport section //////////////////////
    document.addEventListener("DOMContentLoaded", function () {
        let passportYes = document.getElementById("passport_yes");
        let passportNo = document.getElementById("passport_no");
        let passportFields = document.getElementById("passportFields");
        let passportReceiptField = document.getElementById("passportReceiptField");
        let passportReceiptInput = document.querySelector("input[name='passport_receipt']");
        let hiddenPassport = document.getElementById("hidden_has_passport");
        let form = document.getElementById("step5-form");

        function toggleFields() {
            if (passportYes.checked) {
                passportFields.style.display = "block";
                passportReceiptField.style.display = "none";
                setRequired(true, false);
            } else if (passportNo.checked) {
                passportFields.style.display = "none";
                passportReceiptField.style.display = "block";
                setRequired(false, true);
            } else {
                passportFields.style.display = "none";
                passportReceiptField.style.display = "none";
                setRequired(false, false);
            }
        }

        function setRequired(passportRequired, receiptRequired) {
            document.querySelector("input[name='passport_number']").toggleAttribute("required", passportRequired);
            document.querySelector("input[name='pas_isu_date']").toggleAttribute("required", passportRequired);
            document.querySelector("input[name='pas_exp_date']").toggleAttribute("required", passportRequired);
            document.querySelector("select[name='country_of_issuance']").toggleAttribute("required", passportRequired);
            document.querySelector("textarea[name='province_issuance']").toggleAttribute("required", passportRequired);
            document.querySelector("textarea[name='embassy_visa']").toggleAttribute("required", passportRequired);

            if (!document.querySelector(".text-danger.text_decoration_underline")) {
                passportReceiptInput.toggleAttribute("required", receiptRequired);
            }
        }

        passportReceiptInput.addEventListener("change", function () {
            if (passportReceiptInput.files.length > 0) {
                passportReceiptInput.removeAttribute("required");
            } else {
                passportReceiptInput.setAttribute("required", "true");
            }
        });

        function setHiddenValue() {
            if (passportYes.checked) {
                hiddenPassport.value = "Yes";
            } else if (passportNo.checked) {
                hiddenPassport.value = "No";
            } else {
                hiddenPassport.value = "";
            }
        }

        form.addEventListener("submit", function (event) {
            if (!passportYes.checked && !passportNo.checked) {
                hiddenPassport.value = "";
            }
        });

        let storedValue = "{{ old('has_passport', $application->has_passport) }}";
        if (storedValue === "Yes") {
            passportYes.checked = true;
        } else if (storedValue === "No") {
            passportNo.checked = true;
        }

        toggleFields();
        passportYes.addEventListener("change", toggleFields);
        passportNo.addEventListener("change", toggleFields);
        passportYes.addEventListener("change", setHiddenValue);
        passportNo.addEventListener("change", setHiddenValue);
    });
    ////////////////////// disablity description //////////////////////
    function toggleDisabilityDetails() {
        const yesOption = document.getElementById('disability_status_yes');
        const detailsSection = document.getElementById('disabilityDetails');
        const descriptionField = document.getElementById('disability_description');
        if (yesOption.checked) {
            detailsSection.style.display = 'block';
            descriptionField.setAttribute('required', 'required');
        } else {
            detailsSection.style.display = 'none';
            descriptionField.removeAttribute('required');
        }
    }
    document.addEventListener("DOMContentLoaded", toggleDisabilityDetails);
    ////////////////////// Language Proficiency test //////////////////////
    function toggleLanguageProficiencyTest() {
        var yesOption = document.getElementById("proficiency_test_yes");
        var scoreInputContainer = document.getElementById("score_input_container");
        var fileUploadContainer = document.getElementById("language_proficiency_letter_container");

        if (yesOption.checked) {
            scoreInputContainer.style.display = "block";
            fileUploadContainer.style.display = "block";
        } else {
            scoreInputContainer.style.display = "none";
            fileUploadContainer.style.display = "none";
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        toggleLanguageProficiencyTest();
    });
    ////////////////////// medical condition input container //////////////////////
    function toggleMedicalConditionInput() {
        var yesOption = document.getElementById("medical_conditions_yes");
        var inputContainer = document.getElementById("medical_condition_input_container");

        if (yesOption.checked) {
            inputContainer.style.display = "block";
        } else {
            inputContainer.style.display = "none";
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        toggleMedicalConditionInput();
    });
    ////////////////////// psychological details //////////////////////
    function toggleTextarea() {
        const yesOption = document.querySelector('input[name="psychological_support"][value="yes"]');
        const noOption = document.querySelector('input[name="psychological_support"][value="no"]');
        const textareaDiv = document.getElementById('psychological_details');
        const textarea = document.getElementById('psychological_details_textarea');

        if (yesOption.checked) {
            textareaDiv.style.display = 'block';
            textarea.setAttribute('required', 'required');
        } else if (noOption.checked) {
            textareaDiv.style.display = 'none';
            textarea.removeAttribute('required');
            textarea.value = '';
        }
    }
    document.addEventListener('DOMContentLoaded', function () {
        toggleTextarea();
    });
    ////////////////////// accommodation details textarea //////////////////////
    function toggleAccommodationDetails() {
        let accommodationYes = document.querySelector('input[name="accommodation_in_pak"][value="yes"]').checked;
        let detailsDiv = document.getElementById("accommodation_details");
        
        if (accommodationYes) {
            detailsDiv.style.display = "block";
        } else {
            detailsDiv.style.display = "none";
            document.getElementById("accommodation_details_textarea").value = "";
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        toggleAccommodationDetails();
    });
</script>
@endsection
