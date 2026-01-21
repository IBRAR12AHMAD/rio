@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Application Profile Form</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Application Form
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Edit Application Profile Form</h5>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <form action="{{ route('updatepplicationform')}}" method="post" enctype="multipart/form-data" id="form-validation">
                                @csrf
                                <input type="hidden" name="id" value="{{ $application->id }}">
                                <div class="row g-3">
                                    <div class="row mt-3">
                                        <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                            <h5 class="mb-2 pt-2" style="padding-left: 15px;">Personal Information Section</h5>
                                        </div>
                                    </div>
                                    <div class="row g-3 mb-3">
                                        <div class="col-12 col-lg-6">
                                            <label for="FirstName" class="form-label d-flex align-items-center gap-2">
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
                                            <p class="text-secondary mb-2">The passport-size photograph should only have a white background.</p>
                                            <input type="file" name="student_picture" class="form-control" id="student_picture_input" onchange="previewImage(event)">
                                            <div id="student_picture_error" class="text-danger" style="display: none;"></div>
                                        </div>                           
                                        <div class="col-12 col-lg-6">
                                            <label for="FisrtName" class="form-label">Student Full Name</label>
                                            <input type="text" class="form-control" name="student_name" placeholder="Student Full Name"  value="{{ $application->student_name ?? '' }}" readonly required>
                                            <span class="text-danger">{{ $errors->first('student_name') }}</span>
                                        </div>
                                        @if (Auth::user()->StudentNo)
                                            <div class="col-12 col-lg-6">
                                                <label for="LastName" class="form-label">Father Name</label>
                                                <input type="text" class="form-control" name="father_name" placeholder="Father Name" value="{{ $application->father_name ?? '' }}" readonly required>
                                                <span class="text-danger">{{ $errors->first('father_name') }}</span>
                                            </div>
                                        @elseif(Auth::user()->satellite_student)
                                            <div class="col-12 col-lg-6">
                                                <label for="LastName" class="form-label">Father Name</label>
                                                <input type="text" class="form-control" name="father_name" placeholder="Father Name" value="{{ $application->father_name ?? '' }}" required>
                                                <span class="text-danger">{{ $errors->first('father_name') }}</span>
                                            </div>
                                        @else
                                            <div class="col-12 col-lg-6">
                                                <label for="LastName" class="form-label">Father Name</label>
                                                <input type="text" class="form-control" name="father_name" placeholder="Father Name" value="{{ $application->father_name ?? '' }}" required>
                                                <span class="text-danger">{{ $errors->first('father_name') }}</span>
                                            </div>
                                        @endif
                                        <div class="col-12 col-lg-6">
                                            <label for="FisrtName" class="form-label">Mother Name</label>
                                            <input type="text" class="form-control" name="mother_name" placeholder="Mother Name" value="{{ $application->mother_name ?? '' }}" required>
                                            <span class="text-danger">{{ $errors->first('mother_name') }}</span>
                                        </div>
                                        @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                            <div class="col-12 col-lg-6">
                                                <label for="parent_cnic" class="form-label">Parents CNIC</label>
                                                <input type="text" class="form-control" id="parent_cnic" name="parent_cnic" placeholder="Enter 13-digit CNIC without dashes" maxlength="13"
                                                    value="{{ old('parent_cnic', $application->parent_cnic) }}">
                                                <small class="text-danger" id="cnic-error" style="display: none;">CNIC must be exactly 13 digits (no dashes, letters, or special characters).</small>
                                            </div>
                                        @endif
                                        <div class="col-12 col-lg-6">
                                            <label for="current_semester" class="form-label">Current Semester</label>
                                            <input type="text" class="form-control" name="current_semester" placeholder="Write your current semester" value="{{ old('current_semester', $application->current_semester) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="total_credit_hours" class="form-label">Total Credit Hours</label>
                                            <input type="text" class="form-control" name="total_credit_hours" placeholder="Write total credit hours" value="{{ old('total_credit_hours', $application->total_credit_hours) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="latest_result" class="form-label">Latest Result</label>
                                            <input type="text" class="form-control" name="latest_result" placeholder="Write your latest result" value="{{ old('latest_result', $application->latest_result) }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="" class="form-label">Nationality</label>
                                            <select name="nationality" id="nationality" class="form-control form-selected select2" required>
                                                <option selected disabled>- Select Nationality -</option>
                                                    @foreach ($nationality as $country)
                                                        <option value="{{ $country->id }}" 
                                                            {{ $application->nationality == $country->id ? 'selected' : '' }}>
                                                            {{ $country->name }}
                                                        </option>
                                                    @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="gender" class="form-label">Gender</label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" id="gender_male" name="gender" value="male" 
                                                        {{ old('gender', $application->gender) == 'male' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="gender_male">Male</label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" id="gender_female" name="gender" value="female" 
                                                        {{ old('gender', $application->gender) == 'female' ? 'checked' : '' }} required>
                                                    <label class="form-check-label" for="gender_female">Female</label>
                                                </div>
                                            </div>
                                            <span class="text-danger">{{ $errors->first('gender') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="FisrtName" class="form-label">Place of Birth</label>
                                            <input type="text" class="form-control" name="place_of_birth" id="" placeholder="place ofbirth"  value="{{ $application->mother_name ?? '' }}" required>
                                            <span class="text-danger">{{ $errors->first('place_of_birth') }}</span>
                                        </div>
                                        @if (Auth::user()->StudentNo)
                                            <div class="col-12 col-lg-6">
                                                <label for="InputDate" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" name="dob" placeholder="Select a date"  value="{{ $application->dob ?? '' }}" 
                                                    max="{{ \Carbon\Carbon::yesterday()->toDateString() }}" readonly required>
                                                    <span class="text-danger">{{ $errors->first('dob') }}</span>
                                            </div>
                                        @elseif(Auth::user()->satellite_student)
                                            <div class="col-12 col-lg-6">
                                                <label for="InputDate" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" name="dob" placeholder="Select a date"  value="{{ $application->dob ?? '' }}" 
                                                    max="{{ \Carbon\Carbon::yesterday()->toDateString() }}" required>
                                                    <span class="text-danger">{{ $errors->first('dob') }}</span>
                                            </div>
                                        @else
                                            <div class="col-12 col-lg-6">
                                                <label for="InputDate" class="form-label">Date of Birth</label>
                                                <input type="date" class="form-control" name="dob" placeholder="Select a date"  value="{{ $application->dob ?? '' }}" 
                                                    max="{{ \Carbon\Carbon::yesterday()->toDateString() }}" required>
                                                    <span class="text-danger">{{ $errors->first('dob') }}</span>
                                            </div>
                                        @endif
                                        <div class="col-12 col-lg-6">
                                            <label for="disability_status" class="form-label">Disability Status <span class="fw-bold text-danger">*</span></label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="disability_status" value="Yes" id="disability_status_yes"
                                                        {{ $application->disability_status == 'Yes' ? 'checked' : '' }} onclick="toggleDisabilityDetails()" required>
                                                    <label class="form-check-label" for="disability_status_yes">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="disability_status" value="No" id="disability_status_no"
                                                        {{ $application->disability_status == 'No' ? 'checked' : '' }} onclick="toggleDisabilityDetails()" required>
                                                    <label class="form-check-label" for="disability_status_no">No</label>
                                                </div>
                                                <span class="text-danger">{{ $errors->first('disability_status') }}</span>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-12 mt-3" id="disabilityDetails" style="display: none;">
                                            <label for="disability_description" class="form-label">Disability Details</label>
                                            <textarea class="form-control" name="disability_description" id="disability_description"
                                                placeholder="Please provide details about your disability, including any specific accommodations you may require."
                                                rows="5">{{ $application->disability_description ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="row mt-5">
                                        <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                            <h5 class="mb-2 pt-2" style="padding-left: 15px;">Home Address Section</h5>
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="country" class="form-label">Country</label>
                                        <select name="country" id="country" class="form-control form-selected select2" required>
                                            <option selected disabled>- Select Country -</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}" 
                                                    {{ old('country', $application->country) == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="state" class="form-label">State/Province</label>
                                        <select name="state" id="state" class="form-control form-selected select2" required>
                                            <option selected disabled>- Select State/Province -</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}" 
                                                    {{ old('state', $application->state) == $state->id ? 'selected' : '' }}>
                                                    {{ $state->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="city" class="form-label">City</label>
                                        <select name="city" id="city" class="form-control form-selected select2" required>
                                            <option selected disabled>- Select City -</option>
                                            @foreach ($cities as $city)
                                                <option value="{{ $city->id }}" 
                                                    {{ old('city', $application->city) == $city->id ? 'selected' : '' }}>
                                                    {{ $city->city_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                        <div class="col-12 col-lg-12">
                                            <label for="address" class="form-label">Complete Address</label>
                                            <textarea name="address" class="form-control" id="address" rows="5" value="{{ old('address')}}" readonly required>{{ $application->address }}</textarea>
                                        </div>
                                    @else
                                        <div class="col-12 col-lg-12">
                                            <label for="address" class="form-label">Complete Address</label>
                                            <textarea name="address" class="form-control" id="address" rows="5" value="{{ old('address')}}" required>{{ $application->address }}</textarea>
                                        </div>
                                    @endif
                                </div>
                                <div class="row g-3">
                                    <div class="row mt-5">
                                        <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                            <h5 class="mb-2 pt-2" style="padding-left: 15px;">Contact Information Section</h5>
                                            <input type="hidden" id="user_nationality" value="{{ $checkNationality }}">
                                        </div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="UniversityEmail" class="form-label">University Email</label>
                                        <input type="text" class="form-control" id="university_email" name="university_email" placeholder="abc@gmail.com" value="{{ old('university_email', $application->university_email) }}" oninput="validateEmails()" required>
                                        <div id="university_email_error" class="text-danger" style="display: none;"></div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="AlternativeEmail" class="form-label">Alternative Email</label>
                                        <input type="text" class="form-control" id="alternative_email" name="alternative_email" placeholder="abc@gmail.com" value="{{ old('alternative_email', $application->alternative_email) }}" oninput="validateEmails()" required>
                                        <div id="alternative_email_error" class="text-danger" style="display: none;"></div>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="FixedPhone" class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" id="fixed_phone" name="fixed_phone" placeholder="Write your Fixed Phone" value="{{ old('fixed_phone', $application->fixed_phone) }}">
                                        <span class="text-danger" id="fixed_phone_error"></span>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="gsm_phone" class="form-label">Mobile Number</label>
                                        <input type="text" class="form-control" id="gsm_phone" name="gsm_phone" placeholder="+XXXXXXXXXXX" value="{{ old('gsm_phone', $application->gsm_phone) }}" required>
                                        <span class="text-danger" id="gsm_phone_error"></span>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="gurdian_phone_number" class="form-label">Guardian’s phone number</label>
                                        <input type="text" class="form-control" name="gurdian_phone_number" placeholder="+XXXXXXXXXXX" value="{{ old('gurdian_phone_number', $application->gurdian_phone_number) }}">
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="person_name" class="form-label">Emergency Contact Person Name</label>
                                        <input type="text" class="form-control" name="cont_person_name" value="{{ old('cont_person_name', $application->cont_person_name) }}" required>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="relation_applicant" class="form-label">Relation to Applicant</label>
                                        <input type="text" class="form-control" name="relation_to_applicant" value="{{ old('relation_to_applicant', $application->relation_to_applicant) }}" required>
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="home_phone" class="form-label">Emergency Home Phone</label>
                                        <input type="text" class="form-control" name="home_phone" value="{{ old('home_phone', $application->home_phone) }}">
                                    </div>
                                    <div class="col-12 col-lg-6">
                                        <label for="mobile_phone" class="form-label">Emergency Mobile Phone</label>
                                        <input type="text" class="form-control" id="mobile_phone" name="mobile_phone" placeholder="+XXXXXXXXXXX" value="{{ old('mobile_phone', $application->mobile_phone) }}">
                                        <span class="text-danger" id="mobile_phone_error"></span>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="row mt-5">
                                        <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                            <h5 class="mb-2 pt-2" style="padding-left: 15px;">Health Information Section</h5>
                                        </div>
                                    </div>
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
                                        <label for="vaccination_date" class="form-label">Other Vaccinations Details</label>
                                        <textarea name="vaccination_date" id="vaccination_date" class="form-control" cols="30" rows="3">{{ old('vaccination_date', $application->vaccination_date) }}</textarea>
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
                                            <textarea class="form-control" id="accommodation_details_textarea" name="accommodation_details" rows="5">{{ old('accommodation_details', $application->accommodation_details ?? '') }}</textarea>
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
                                </div>
                                @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Passport Information Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="" class="form-label">Do you have a passport?</label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="has_passport" value="Yes" id="passport_yes"
                                                        {{ old('has_passport', $application->has_passport) == 'Yes' ? 'checked' : '' }} onclick="togglePassportFields()">
                                                    <label class="form-check-label" for="passport_yes">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="has_passport" value="No" id="passport_no"
                                                        {{ old('has_passport', $application->has_passport) == 'No' ? 'checked' : '' }} onclick="togglePassportFields()">
                                                    <label class="form-check-label" for="passport_no">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <h4 id="noSelectionMessage">Please select whether you have a passport</h4>
                                        <div id="passportDetails" style="display: none;">
                                            <div class="row mb-3">
                                                <div class="col-12 col-lg-6">
                                                    <label for="PassportNumber" class="form-label">Passport Number</label>
                                                    <input type="text" name="passport_number" class="form-control" placeholder="Enter Your Passport Number"
                                                        value="{{ old('passport_number', $application->passport_number) }}">
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="pas_isu_date" class="form-label">Passport Issuance Date</label>
                                                    <input type="date" class="form-control datepicker" name="pas_isu_date"
                                                        value="{{ old('pas_isu_date', $application->pas_isu_date) }}">
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-12 col-lg-6">
                                                    <label for="pas_exp_date" class="form-label">Passport Expiration Date</label>
                                                    <input type="date" class="form-control datepicker" id="pas_exp_date" name="pas_exp_date"
                                                        value="{{ old('pas_exp_date', $application->pas_exp_date) }}">
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="country_of_issuance" class="form-label">Country of Issuance</label>
                                                    <select name="country_of_issuance" id="country_of_issuance" class="form-control form-selected select2">
                                                        <option selected disabled>- Select Country -</option>
                                                        @foreach ($country_of_issuance as $country)
                                                            <option value="{{ $country->id }}"
                                                                {{ old('country_of_issuance', $application->country_of_issuance) == $country->id ? 'selected' : '' }}>
                                                                {{ $country->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-12 col-lg-6">
                                                    <label for="province_issuance" class="form-label">State/Province of Issuance</label>
                                                    <textarea class="form-control" name="province_issuance" id="province_issuance" rows="3">{{ old('province_issuance', $application->province_issuance) }}</textarea>
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label for="embassy_visa" class="form-label">Consulate/Embassy for Visa Application</label>
                                                    <textarea class="form-control" name="embassy_visa" id="embassy_visa" rows="1">{{ old('embassy_visa', $application->embassy_visa) }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="passportReceiptField" style="display: none;">
                                            <div class="col-md-12">
                                                <label for="passport_receipt" class="form-label col-12">Upload Passport Receipt</label>
                                                <input type="file" class="form-control" name="passport_receipt" id="passport_receipt">
                                                @if (!empty($application->passport_receipt))
                                                    <small>Previously Uploaded File:
                                                        <a href="{{ asset('public/passportReceipt/' . $application->passport_receipt) }}" target="_blank" class="text-danger text-decoration-underline">View File</a>
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Document Upload Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="cv" class="form-label">CV (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="cv" value="{{ $application->cv }}">
                                            @if ($application->cv)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/cv/' . $application->cv) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('cv') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Transcript (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="transcript">
                                            @if ($application->transcript)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/transcript/' . $application->transcript) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('transcript') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_mark_sheet" class="form-label">Matric Mark sheet (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="matric_mark_sheet">
                                            @if ($application->matric_mark_sheet)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_mark_sheet/' . $application->matric_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('matric_mark_sheet') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_certificate" class="form-label">Matric Certificate (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="matric_certificate">
                                            @if ($application->matric_certificate)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_certificate/' . $application->matric_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('matric_certificate') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="letter_intent" class="form-label">Intermediate Mark sheet (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="intermediate_mark_sheet">
                                            @if ($application->intermediate_mark_sheet)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_sheet/' . $application->intermediate_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('intermediate_mark_sheet') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_certificate" class="form-label">Intermediate Certificate (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="intermediate_mark_certificate">
                                            @if ($application->intermediate_mark_certificate)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_certificate/' . $application->intermediate_mark_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('intermediate_mark_certificate') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Bachelor's DMC (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="bs_dmc">
                                            @if ($application->bs_dmc)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/bs_dmc/' . $application->bs_dmc) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('bs_dmc') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Bachelor's Certificate (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="bs_certificate">
                                            @if ($application->bs_certificate)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/bs_certificate/' . $application->bs_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('bs_certificate') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Cnic Front (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="cnic_front">
                                            @if ($application->cnic_front)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/cnic_front/' . $application->cnic_front) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('cnic_front') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Cnic Back (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="cnic_back">
                                            @if ($application->cnic_back)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/cnic_back/' . $application->cnic_back) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('cnic_back') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="passport" class="form-label">Passport (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="passport">
                                            @if ($application->passport)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/passport/' . $application->passport) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('passport') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="photocopy_visa" class="form-label">Photocopy of Visa (<small class="text-primary">Allowed files (pdf,doc,docx)</small>)</label>
                                            <input type="file" class="form-control" name="photocopy_visa">
                                            @if ($application->photocopy_visa)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/photocopy_visa/' . $application->photocopy_visa) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('photocopy_visa') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-12">
                                            <label for="photocopy_visa" class="form-label">Which attestations have you completed?</label>
                                            <textarea name="attestation_description" class="form-control" id="" rows="5">{{ $application->attestation_description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Final Declaration Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 mt-4">
                                            <label class="form-label fw-bold">Declaration</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="declaration" value="understand & submit" required>
                                                <p class="text-muted ms-2">
                                                    I have read and understood the terms and conditions. I take responsibility for any delays or rejections caused by incomplete submissions.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (Auth::user()->ExtStudentNo)
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Academic Information</h5>
                                            </div>
                                        </div>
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
                                            <input type="text" class="form-control" name="previous_educational_qualification" placeholder="Write your previous educational qualification" value="{{ old('previous_educational_qualification', $application->previous_educational_qualification) }}" required>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="last_institution_attended" class="form-label">Name of Last Institution Attended</label>
                                            <input type="text" class="form-control" name="last_institution_attended" placeholder="Write your last institution attended" value="{{ old('last_institution_attended', $application->last_institution_attended) }}" required>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="country_of_last_lnstitution" class="form-label">Country of Last Institution</label>
                                            <input type="text" class="form-control" name="country_of_last_lnstitution" placeholder="Write your country of last lnstitution" value="{{ old('country_of_last_lnstitution', $application->country_of_last_lnstitution) }}" required>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Language Proficiency</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="native_language" class="form-label">Native Language</label>
                                            <input type="text" class="form-control" name="native_language" placeholder="Write your native language" value="{{ old('native_language', $application->native_language) }}" required>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="other_languages_spoken" class="form-label">Other Languages Spoken</label>
                                            <input type="text" class="form-control" name="other_languages_spoken" placeholder="Write your other languages spoken" value="{{ old('other_languages_spoken', $application->other_languages_spoken) }}">
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="english_proficiency_level" class="form-label">English Proficiency Level</label>
                                                <select class="form-select" id="english_proficiency_level" name="english_proficiency_level" aria-label="Default select example" required>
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
                                                        {{ $application->language_proficiency_test == 'Yes' ? 'checked' : '' }} onclick="toggleLanguageProficiencyTest()" required>
                                                    <label class="form-check-label" for="proficiency_test_yes">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="language_proficiency_test" value="No" id="proficiency_test_no" 
                                                        {{ $application->language_proficiency_test == 'No' ? 'checked' : '' }} onclick="toggleLanguageProficiencyTest()" required>
                                                    <label class="form-check-label" for="proficiency_test_no">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6" id="score_input_container" style="display: none;">
                                            <label for="language_test_score" class="form-label">If yes, Score:</label>
                                            <input type="text" class="form-control" name="language_test_score" id="language_test_score" 
                                                value="{{ $application->language_test_score ?? '' }}" placeholder="Enter your score">
                                        </div>
                                        <div class="col-12 col-lg-6" id="language_proficiency_letter_container" style="display: none;">
                                            <label for="language_proficiency_letter" class="form-label">Upload Language Proficiency Letter</label>
                                            <input type="file" class="form-control" name="language_proficiency_letter" value="{{$application->language_proficiency_letter ?? '' }}" id="language_proficiency_letter">
                                            @if ($application->language_proficiency_letter)
                                                <small>Current: <a href="{{ asset('public/uploads/language_proficiency_letter/' . $application->language_proficiency_letter) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Program Applying in Pakistan</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="degree_level" class="form-label">Degree Level</label>
                                            <select name="degree_level" id="degree_level" class="form-control select2" required>
                                                <option selected disabled>- Select Degree Level -</option>
                                                <option value="bachelors" {{ $application->degree_level == 'bachelors' ? 'selected' : '' }}>Bachelor’s</option>
                                                <option value="masters" {{ $application->degree_level == 'masters' ? 'selected' : '' }}>Master’s</option>
                                                <option value="phd" {{ $application->degree_level == 'phd' ? 'selected' : '' }}>PHD</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="desired_faculty" class="form-label">Desired Faculty/School</label>
                                            <select name="desired_faculty" class="form-control select2">
                                                <option selected disabled>- Select Faculty -</option>
                                                @foreach ($getInboundPrograms as $desired_faculity)
                                                    <option value="{{ $desired_faculity->id }}" 
                                                        {{ old('desired_faculity', $application->desired_faculty ?? $userProgramId) == $desired_faculity->id ? 'selected' : '' }}>
                                                        {{ $desired_faculity->name }}
                                                    </option>
                                                @endforeach
                                            </select>  
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="preferred_campus" class="form-label">Preferred Campus (if applicable)</label>
                                            <input type="text" class="form-control" name="preferred_campus" placeholder="Write your preferred campus" value="{{ old('preferred_campus', $application->preferred_campus) }}" required>
                                        </div>                                                                                     
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Document Upload Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Transcript till the last semester you passed  (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="transcript">
                                            @if ($application->transcript)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/transcript/' . $application->transcript) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('transcript') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_mark_sheet" class="form-label">Matric Mark sheet or equivalent  (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="matric_mark_sheet">
                                            @if ($application->matric_mark_sheet)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_mark_sheet/' . $application->matric_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('matric_mark_sheet') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_certificate" class="form-label">Matric Certificate or equivalent  (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="matric_certificate">
                                            @if ($application->matric_certificate)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/matric_certificate/' . $application->matric_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('matric_certificate') }}</span>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="letter_intent" class="form-label">12th grade/High School Mark sheet or equivalent <span class="text-danger fw-bold">*</span>  (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="intermediate_mark_sheet">
                                            @if ($application->intermediate_mark_sheet)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_sheet/' . $application->intermediate_mark_sheet) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('intermediate_mark_sheet') }}</span>
                                        </div>
                                    
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_certificate" class="form-label">12th grade/High School Certificate or equivalent <span class="text-danger fw-bold">*</span>  (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="intermediate_mark_certificate">
                                            @if ($application->intermediate_mark_certificate)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/intermediate_mark_certificate/' . $application->intermediate_mark_certificate) }}" target="_blank" class="text-danger text-decoration-underline">View File</a></small>
                                            @endif
                                            <span class="text-danger">{{ $errors->first('intermediate_mark_certificate') }}</span>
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
                                            @if ($application->statement_of_purpose)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/statement_of_purpose/' . $application->statement_of_purpose) }}" class="text-danger text-decoration-underline" target="_blank">View File</a></small>
                                            @endif
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="recommendation_letter" class="form-label">Recommendation Letter <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="recommendation_letter">
                                            @if ($application->recommendation_letter)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/recommendation_letter/' . $application->recommendation_letter) }}" class="text-danger text-decoration-underline" target="_blank">View File</a></small>
                                            @endif
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="financial_proof" class="form-label">Financial Proof/Bank Statements/Sponsorship Letters <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="financial_proof">
                                            @if ($application->financial_proof)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/financial_proof/' . $application->financial_proof) }}" class="text-danger text-decoration-underline" target="_blank">View File</a></small>
                                            @endif
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="health_insurance_document" class="form-label">Health & Insurance Documents <span class="text-danger fw-bold">*</span> (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" name="health_insurance_document">
                                            @if ($application->health_insurance_document)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/health_insurance_document/' . $application->health_insurance_document) }}" class="text-danger text-decoration-underline" target="_blank">View File</a></small>
                                            @endif
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="visa_Travel_document" class="form-label">Visa & Travel Documents (Post-Acceptance) (<small class="text-primary">Allowed files (pdf,doc,docx | Max: 5MB)</small>)</label>
                                            <input type="file" class="form-control" class="text-danger text-decoration-underline" name="visa_Travel_document">
                                            @if ($application->visa_Travel_document)
                                                <small>Current: <a href="{{ asset('public/uploads/upload-document/visa_Travel_document/' . $application->visa_Travel_document) }}" class="text-danger text-decoration-underline" target="_blank">View File</a></small>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Final Declaration Section</h5>
                                            </div>
                                        </div>
                                        <div class="mt-4">
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" name="declaration" value="understand & submit" 
                                                {{ old('declaration', $application->declaration ?? '') === 'understand & submit' && !$application ? 'checked' : '' }} required>
                                                <p class="text-muted">
                                                    I confirm that the information provided is accurate and complete.
                                                </p>
                                            </div>
                                            <p class="text-muted">
                                                I, <strong>
                                                    <input type="text" class="form-control border-0 border-bottom d-inline w-auto" name="declaration_student_name" 
                                                        value="{{ old('declaration_student_name', $application->declaration_student_name ?? Auth::user()->FullName ?? '') }}" readonly>
                                                </strong>, certify that the information provided above is accurate and complete. 
                                                I understand that any false information may result in the rejection of my application.
                                            </p>
                                        </div>
                                        <div class="row">
                                            <div class="col-12 col-lg-6">
                                                <label class="form-label">Signature</label>
                                                <input type="text" class="form-control" name="declaration_student_signature" 
                                                    value="{{ old('declaration_student_signature', $application->declaration_student_signature ?? Auth::user()->FullName ?? '') }}" readonly>
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <label class="form-label">Date</label>
                                                <input type="date" class="form-control" name="declaration_date" id="declaration_date" 
                                                    value="{{ old('declaration_date', $application->declaration_date ?? '') }}" readonly>
                                                <input type="hidden" name="declaration_date_hidden" id="declaration_date_hidden">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if ($hiddenApplicationsectionEdit)
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Student Application Section</h5>
                                            </div>
                                        </div>
                                        @if ($studentApplication)
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">University Name</label>
                                                    <select name="university_id" class="form-select form-control select2" id="university-select">
                                                        <option selected disabled>- Select University -</option>
                                                        @foreach ($universities as $university)
                                                            <option value="{{ $university->id }}" {{ old('university_id', $studentApplication->university_id ?? '') == $university->id ? 'selected' : '' }}>
                                                                {{ $university->university_name ?? $university->name }}
                                                            </option>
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
                                                            <option value="{{ $department->id }}" {{ old('department_id', $studentApplication->department_id ?? '') == $department->id ? 'selected' : '' }}>
                                                                {{ $department->department_name ?? $department->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <span class="text-danger">{{ $errors->first('department_id') }}</span>
                                                </div>
                                            </div>
                                            <input type="hidden" id="selectedCourseIds" value="{{ json_encode($selectedCourseIds) }}">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Program Name</label>
                                                        <select name="program_id" id="programSelect" class="form-control select2">
                                                            <option selected disabled>- Select Program -</option>
                                                            @foreach ($programs as $program)
                                                                <option value="{{ $program->id }}" {{ old('program_id', $studentApplication->program_id ?? '') == $program->id ? 'selected' : '' }}>
                                                                    {{ $program->prog_name ?? $program->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mb-3">
                                                    <div class="col-md-12">
                                                        <label for="define_eligibility_criteria" class="form-label" style="display: none;" id="criteria-label">Eligibility Criteria For This Program</label>
                                                        <textarea name="define_eligibility_criteria" rows="5" class="form-control" readonly style="display: none;" id="criteria-textarea">{{ $eligibilityCriteria }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3" id="course-selection-section" style="display: none;">
                                                <div class="col-md-5">
                                                    <label class="form-label fw-bold">Available Courses</label>
                                                    <div class="border border-primary shadow-sm p-2 rounded" style="height: 200px; overflow-y: auto;">
                                                        <input type="text" id="courseSearch" class="form-control mb-2" placeholder="Search for a course..." onkeyup="filterCourses('courseSearch', 'courseList')">
                                                        <select id="courseList" class="form-select border-0" multiple style="height: 140px; overflow-y: auto;"></select>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 d-flex flex-column justify-content-center align-items-center">
                                                    <button type="button" id="addSelection" class="btn btn-success btn-sm mb-2 mt-3 px-3 py-2">
                                                        <i class="bx bx-chevron-right"></i>
                                                    </button>
                                                    <button type="button" id="removeSelected" class="btn btn-warning btn-sm mb-2 px-3 py-2">
                                                        <i class="bx bx-trash"></i>
                                                    </button>
                                                    <button type="button" id="clearAll" class="btn btn-danger btn-sm px-3 py-2">
                                                        <i class="bx bx-trash-alt"></i>
                                                    </button>
                                                </div>
                                                @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                                    <div class="col-md-5">
                                                        <label class="form-label fw-bold">Selected Courses</label>
                                                        <div class="border border-danger shadow-sm p-2 rounded" style="height: 200px; overflow-y: auto;">
                                                            <input type="text" id="selectedCourseSearch" class="form-control mb-2" placeholder="Search for a selected course..." onkeyup="filterCourses('selectedCourseSearch', 'selectedCourses')">
                                                            <select id="selectedCourses" name="course_id[]" class="form-select border-0 @error('course_id') is-invalid @enderror" multiple style="height: 140px; overflow-y: auto;">
                                                                @foreach ($selectedCourses as $course)
                                                                    <option value="{{ $course->id }}" selected>{{ $course->course_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        @error('course_id')
                                                            <span id="courseError" class="text-danger">{{ $message }}</span>
                                                        @enderror
                                                        <span id="courseError" class="text-danger" style="display: none;"></span>
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                                <p>No student application found for this profile.</p>
                                        @endif
                                    </div>
                                @endif
                                <div class="row g-3">
                                    <div class="row mt-5">
                                        <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                            <h5 class="mb-2 pt-2" style="padding-left: 15px;">Update Remarks Section</h5>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label for="declaration" class="form-label fw-bold">Remarks</label>
                                        <textarea name="rejection_remarks"  id="summernote" class="form-control" rows="5" required></textarea>
                                    </div>
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-12">
                                        <div class="gap-3 float-end mt-3">
                                            <button type="submit" id="saveChangesBtn" class="btn btn-success"><i class='bx bx-check-circle'></i> Save Changes</button>
                                            <button class="btn btn-success d-none" id="loadingBtn" type="button" disabled>
                                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                                    Update application...
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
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
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.querySelector("form");
        const saveBtn = document.getElementById("saveChangesBtn");
        const loadingBtn = document.getElementById("loadingBtn");

        form.addEventListener("submit", function () {
            saveBtn.classList.add("d-none");
            loadingBtn.classList.remove("d-none");
        });
    });
</script>
<script>
    $(document).ready(function () {
        const csrfToken = $('input[name="_token"]').val();
        $('#country').on('change', function () {
            const countryId = $(this).val();
            if (countryId) {
                $.ajax({
                    url: '{{ route("fetchstateonedit") }}',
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
                    },
                    error: function (xhr, status, error) {
                        console.error("Error fetching states:", error);
                    }
                });
            }
        });
        $('#state').on('change', function () {
            const stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: '{{ route("fetchcityonedit") }}',
                    type: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken },
                    data: { state_id: stateId },
                    success: function (cities) {
                        $('#city').empty().append('<option selected disabled>- Select City -</option>');
                        cities.forEach(city => {
                            $('#city').append(`<option value="${city.id}">${city.city_name}</option>`);
                        });
                        $('#city').prop('disabled', false);
                    },
                    error: function (xhr, status, error) {
                        console.error("Error fetching cities:", error);
                    }
                });
            }
        });
    });
  

    $(document).ready(function () {
        let userType = "{{ Auth::user()->StudentNo || Auth::user()->satellite_student ? 'student' : (Auth::user()->ExtStudentNo ? 'ext_student' : '') }}";
        let selectedCourseIds = JSON.parse($('#selectedCourseIds').val() || '[]');

        function filterCourses(searchId, listId) {
            let searchValue = document.getElementById(searchId).value.toLowerCase();
            let options = document.getElementById(listId).options;

            for (let i = 0; i < options.length; i++) {
                let courseText = options[i].text.toLowerCase();
                options[i].style.display = courseText.includes(searchValue) ? "" : "none";
            }
        }

        function fetchDepartments(universityId) {
            if (universityId) {
                $.ajax({
                    url: "{{ route('getDepartments') }}",
                    type: "POST",
                    data: { university_id: universityId, _token: "{{ csrf_token() }}" },
                    success: function (data) {
                        let departmentDropdown = $('select[name="department_id"]');
                        departmentDropdown.empty().append('<option selected disabled>- Select Department -</option>');
                        $.each(data, function (key, dept) {
                            let departmentName = userType === 'student' ? dept.department_name : dept.name;
                            departmentDropdown.append('<option value="' + dept.id + '">' + departmentName + '</option>');
                        });
                    }
                });
            } else {
                $('select[name="department_id"]').empty().append('<option selected disabled>- Select Department -</option>');
            }
        }

        function fetchPrograms(departmentId) {
            if (departmentId) {
                $.ajax({
                    url: "{{ route('getPrograms') }}",
                    type: "POST",
                    data: { department_id: departmentId, _token: "{{ csrf_token() }}" },
                    success: function (data) {
                        let programDropdown = $('select[name="program_id"]');
                        programDropdown.empty().append('<option selected disabled>- Select Program -</option>');
                        $.each(data, function (key, program) {
                            let programName = userType === 'student' ? program.prog_name : program.name;
                            programDropdown.append('<option value="' + program.id + '">' + programName + '</option>');
                        });
                    }
                });
            } else {
                $('select[name="program_id"]').empty().append('<option selected disabled>- Select Program -</option>');
            }
        }

        function fetchCourses(programId) {
            if (programId) {
                $.ajax({
                    url: "{{ route('getcourses') }}",
                    type: "POST",
                    data: { program_id: programId, _token: "{{ csrf_token() }}" },
                    success: function (data) {
                        let courseList = $('#courseList');
                        let selectedCourses = $('#selectedCourses');

                        courseList.empty();
                        selectedCourses.empty();

                        if (data.length > 0) {
                            $.each(data, function (key, course) {
                                courseList.append(`<option value="${course.id}">${course.course_name}</option>`);
                                if (selectedCourseIds.includes(course.id.toString())) {
                                    selectedCourses.append(`<option value="${course.id}" selected>${course.course_name}</option>`);
                                }
                            });

                            $('#course-selection-section').show();
                        } else {
                            courseList.append('<option value="">No courses available</option>');
                            $('#course-selection-section').hide();
                        }
                    }
                });
            } else {
                $('#courseList, #selectedCourses').empty();
                $('#course-selection-section').hide();
            }
        }

        function validateEligibility(programId) {
            if (programId) {
                $.ajax({
                    url: "{{ route('validateCgpa') }}",
                    type: "POST",
                    data: { id: programId, _token: "{{ csrf_token() }}" },
                    success: function (response) {
                        if (response.eligible) {
                            Swal.fire({
                                icon: "success",
                                title: "Congratulations!",
                                text: "You are eligible for this program.",
                                confirmButtonText: "OK"
                            }).then(() => {
                                $('#criteria-textarea').show().val(response.criteria || 'No eligibility criteria defined.');
                                $('#criteria-label').show();
                                $('.btn-success').show();
                                fetchCourses(programId);
                            });
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: response.message + (response.required_cgpa ? ` Required CGPA: ${response.required_cgpa}` : ''),
                                confirmButtonText: "OK"
                            });

                            $('#criteria-textarea').show().val(response.criteria || 'No eligibility criteria defined.');
                            $('#criteria-label').show();
                            $('.btn-success').hide();
                            $('#course-selection-section').hide();
                            $('#courseList, #selectedCourses').empty();
                        }
                    }
                });
            }
        }

        $('select[name="university_id"]').on('change', function () {
            fetchDepartments($(this).val());
        });

        $('select[name="department_id"]').on('change', function () {
            fetchPrograms($(this).val());
        });

        $('select[name="program_id"]').on('change', function () {
            let programId = $(this).val();
            validateEligibility(programId);
        });

        fetchCourses($('select[name="program_id"]').val(), selectedCourseIds);

        $('#addSelection').on('click', function () {
            $('#courseList option:selected').each(function () {
                let courseId = $(this).val();
                let courseText = $(this).text();
                let selectedCourses = $('#selectedCourses');

                if (!selectedCourses.find(`option[value="${courseId}"]`).length) {
                    selectedCourses.append(`<option value="${courseId}" selected>${courseText}</option>`);
                    selectedCourseIds.push(courseId);
                } else {
                    Swal.fire({
                        icon: "warning",
                        title: "Duplicate Course",
                        text: "You have already selected this course.",
                        confirmButtonText: "OK"
                    });
                }
            });

            $('#selectedCourseIds').val(JSON.stringify(selectedCourseIds));
        });

        $('#clearAll').on('click', function () {
            $('#selectedCourses').empty();
            selectedCourseIds = [];
            $('#selectedCourseIds').val(JSON.stringify(selectedCourseIds));
        });

        $('#removeSelected').on('click', function () {
            $('#selectedCourses option:selected').each(function () {
                let courseId = $(this).val();
                $(this).remove();
                selectedCourseIds = selectedCourseIds.filter(id => id !== courseId);
            });
            $('#selectedCourseIds').val(JSON.stringify(selectedCourseIds));
        });

        $(window).on('load', function () {
            if (selectedCourseIds.length > 0) {
                $('#course-selection-section').show();
                $('#criteria-textarea').show();
                $('#criteria-label').show();
            }
        });
    });
</script>
<script>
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
</script>
@endsection