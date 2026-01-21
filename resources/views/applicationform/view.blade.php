@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">View Student Profile Form</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>Student Profile
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>View Student Profile Form</h5>
                    </div>
                    <div class="card-body">
                        <div class="container">
                            <div class="row g-3">
                                <div class="row mt-3">
                                    <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                        <h5 class="mb-2 pt-2" style="padding-left: 15px;">Personal Information Section</h5>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="student_picture" class="form-label">Upload Picture</label>
                                    <div class="text-center">
                                        @if(isset($application->student_picture))
                                            <a href="{{ asset('public/uploads/studentpicture/' . $application->student_picture) }}" target="_blank">
                                                <img src="{{ asset('public/uploads/studentpicture/' . $application->student_picture) }}" 
                                                    alt="Student Picture" 
                                                    style="width: 50px; height: 50px; object-fit: cover;" />
                                            </a>
                                        @else
                                            <span>No Image Available</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="student_name" class="form-label">Student Full Name</label>
                                    <input type="text" class="form-control" name="student_name" value="{{ $application->student_name ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="father_name" class="form-label">Father Name</label>
                                    <input type="text" class="form-control" name="father_name" value="{{ $application->father_name ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="mother_name" class="form-label">Mother Name</label>
                                    <input type="text" class="form-control" name="mother_name" value="{{ $application->mother_name ?? 'N/A' }}" readonly>
                                </div>
                                @if (Auth::check())
                                    @if (Auth::user()->StudentNo || (in_array(Auth::user()->role_id,[11, 12, 13, 14, 15, 16]) && $applicationCreator && $applicationCreator->StudentNo && !$applicationCreator->ExtStudentNo))
                                        <div class="col-12 col-lg-6">
                                            <label for="parent_cnic" class="form-label">Parents CNIC</label>
                                            <input type="text" class="form-control" id="parent_cnic" name="parent_cnic" value="{{ $application->parent_cnic ?? 'N/A' }}" readonly>
                                        </div>
                                    @elseif(Auth::user()->satellite_student || (in_array(Auth::user()->role_id,[11, 12, 13, 14, 15, 16]) && $applicationCreator && $applicationCreator->satellite_student && !$applicationCreator->ExtStudentNo))
                                        <div class="col-12 col-lg-6">
                                            <label for="parent_cnic" class="form-label">Parents CNIC</label>
                                            <input type="text" class="form-control" id="parent_cnic" name="parent_cnic" value="{{ $application->parent_cnic ?? 'N/A' }}" readonly>
                                        </div>
                                    @endif
                                @endif
                                <div class="col-12 col-lg-6">
                                    <label for="current_semester" class="form-label">Current Semester</label>
                                    <input type="text" class="form-control" name="current_semester" value="{{ $application->current_semester ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="total_credit_hours" class="form-label">Total Credit Hours</label>
                                    <input type="text" class="form-control" name="total_credit_hours" value="{{ $application->total_credit_hours ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="latest_result" class="form-label">Latest Result</label>
                                    <input type="text" class="form-control" name="latest_result" value="{{ $application->latest_result ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="nationality" class="form-label">Nationality</label>
                                    <input type="text" class="form-control" name="nationality" value="{{ $application->nationName->name ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="gender" class="form-label">Gender</label>
                                    <div class="form-control">
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="gender" 
                                                value="male" 
                                                {{ old('gender', $application->gender ?? '') == 'male' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="gender">Male</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="gender" 
                                                value="male" 
                                                {{ old('gender', $application->gender ?? '') == 'female' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="gender">Female</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="dob" class="form-label">Date of Birth</label>
                                    <input type="text" class="form-control" name="dob" value="{{ \Carbon\Carbon::parse($application->dob)->format('d-m-Y') ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="place_of_birth" class="form-label">Place of Birth</label>
                                    <input type="text" class="form-control" name="place_of_birth" value="{{ $application->place_of_birth ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="disability_status" class="form-label">Disability Status</label>
                                    <div class="form-control">
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="disability_status" 
                                                value="Yes" 
                                                {{ old('disability_status', $application->disability_status ?? '') == 'Yes' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="disability_status_yes">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="disability_status" 
                                                value="No" 
                                                {{ old('disability_status', $application->disability_status ?? '') == 'No' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label" for="disability_status_no">No</label>
                                        </div>
                                    </div>
                                </div>
                                @if($application->disability_status == 'Yes')
                                    <div class="col-12 col-lg-12 mt-3">
                                        <label for="disability_description" class="form-label">Disability Details</label>
                                        <textarea class="form-control" name="disability_description" id="disability_description"
                                            placeholder="Please provide details about your disability, including any specific accommodations you may require."
                                            rows="5" readonly>{{ $application->disability_description ?? '' }}</textarea>
                                    </div>
                                @endif
                            </div>
                            <div class="row g-3">
                                <div class="row mt-5">
                                    <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                        <h5 class="mb-2 pt-2" style="padding-left: 15px;">Home Address Section</h5>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="country" class="form-label">Country</label>
                                    <input type="text" class="form-control" value="{{ $application->countryName->name ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="state" class="form-label">State/Provinces</label>
                                    <input type="text" class="form-control" value="{{ $application->stateName->name ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="city" class="form-label">City</label>
                                    <input type="text" class="form-control" value="{{ $application->cityName->city_name ?? 'N/A' }}" readonly>
                                </div>
                                <div class="col-12 col-lg-12">
                                    <label for="address" class="form-label">Complete Address</label>
                                    <textarea name="address" class="form-control" id="address" rows="3" readonly>{{ $application->address }}</textarea>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="row mt-5">
                                    <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                        <h5 class="mb-2 pt-2" style="padding-left: 15px;">Contact Information Section</h5>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="UniversityEmail" class="form-label">University Email</label>
                                    <input type="text" class="form-control" name="university_email" value="{{ $application->university_email }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="AlternativeEmail" class="form-label">Alternative Email</label>
                                    <input type="text" class="form-control" name="alternative_email"  value="{{ $application->alternative_email }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="FixedPhone" class="form-label">Phone Number</label>
                                    <input type="text" class="form-control" name="fixed_phone"  value="{{ $application->fixed_phone }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="gsm_phone" class="form-label">Mobile Number</label>
                                    <input type="text" class="form-control" name="gsm_phone"  value="{{ $application->gsm_phone }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="gurdian_phone_number" class="form-label">Guardian’s phone number</label>
                                    <input type="text" class="form-control" name="gurdian_phone_number" value="{{ $application->gurdian_phone_number }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="person_name" class="form-label">Emergency Contact Person Name</label>
                                    <input type="text" class="form-control" name="cont_person_name" value="{{ $application->cont_person_name }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="relation_applicant" class="form-label">Relation to Applicant</label>
                                    <input type="text" class="form-control" name="relation_to_applicant" value="{{ $application->relation_to_applicant }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="home_phone" class="form-label">Emergency Home Phone</label>
                                    <input type="text" class="form-control" name="home_phone" value="{{ $application->home_phone }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="mobile_phone" class="form-label">Emergency Mobile Phone</label>
                                    <input type="text" class="form-control" name="mobile_phone" value="{{ $application->mobile_phone }}" readonly>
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
                                    <input type="text" class="form-control" name="allergies" value="{{ $application->allergies }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="chronic_diseases" class="form-label">Chronic Diseases</label>
                                    <input type="text" class="form-control" name="chronic_diseases" value="{{ $application->chronic_diseases }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="medications_use" class="form-label">Medications in Use</label>
                                    <input type="text" class="form-control" name="medications_use" value="{{ $application->medications_use }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="vaccination_date" class="form-label">Other Vaccinations Details</label>
                                    <textarea name="vaccination_date" id="vaccination_date" class="form-control" cols="30" rows="3" readonly>{{ old('vaccination_date', $application->vaccination_date) }}</textarea>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="visit_date" class="form-label">Latest Health Center/Hospital Visit Date</label>
                                    <input type="date" class="form-control datepicker" name="visit_date" value="{{ $application->visit_date }}" readonly>
                                </div>
                                <div class="col-12 col-lg-6">
                                    <label for="psychological_support" class="form-label">Professional Psychological Support</label>
                                    <div class="form-control">
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="psychological_support" value="yes"
                                                {{ $application->psychological_support == 'yes' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check form-check-inline col-sm-5">
                                            <input class="form-check-input" type="radio" name="psychological_support" value="no"
                                                {{ $application->psychological_support == 'no' ? 'checked' : '' }} disabled>
                                            <label class="form-check-label">No</label>
                                        </div>
                                    </div>
                                </div>
                                @if ($application->psychological_support === 'yes')
                                    <div class="col-12 col-lg-12 mt-3">
                                        <label for="psychological_details_textarea" class="form-label">Psychological Support Details:</label>
                                        <textarea class="form-control" id="psychological_details_textarea" name="psychological_details" rows="5" readonly>{{ $application->psychological_details ?? ''}}
                                        </textarea>
                                    </div>
                                @endif
                                @if (Auth::check())
                                    @if (Auth::user()->ExtStudentNo || (in_array(Auth::user()->role_id, [11, 12, 13, 14, 15, 16]) && $applicationCreator && $applicationCreator->ExtStudentNo && !$applicationCreator->StudentNo))
                                        <div class="col-12 col-lg-6">
                                            <label for="accommodation_in_pak" class="form-label">Do you require accommodation in Pakistan?</label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="accommodation_in_pak" value="yes" {{ old('accommodation_in_pak', $application->accommodation_in_pak) == 'yes' ? 'checked' : '' }} disabled>
                                                    <label class="form-check-label">
                                                        Yes
                                                    </label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="accommodation_in_pak" value="no" {{ old('accommodation_in_pak', $application->accommodation_in_pak) == 'no' ? 'checked' : '' }} disabled>
                                                    <label class="form-check-label">
                                                        No
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($application->accommodation_in_pak == 'yes')
                                            <div class="col-12 col-lg-12 mt-2" id="accommodation_details">
                                                <label for="accommodation_details_textarea" class="form-label">Please provide details:</label>
                                                <textarea class="form-control" id="accommodation_details_textarea" name="accommodation_details" rows="5" readonly>{{ old('accommodation_details', $application->accommodation_details ?? '') }}</textarea>
                                            </div>
                                        @endif
                                    @endif
                                @endif
                                <div class="col-12 col-lg-12">
                                    <label for="if_medical_conditions_" class="form-label">If you have any medical conditions, please specify</label>
                                    <textarea name="if_medical_conditions" id="" class="form-control" rows="5" readonly>{{ $application->if_medical_conditions }}</textarea>
                                </div>
                            </div>
                            @if (Auth::check())
                                @if (Auth::user()->ExtStudentNo || (in_array(Auth::user()->role_id, [11, 12, 13, 14, 15, 16, 17, 1]) && $applicationCreator && $applicationCreator->ExtStudentNo && !$applicationCreator->StudentNo))
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Academic Information</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="allergies" class="form-label">Program Applying For</label>
                                            <input type="text" class="form-control" name="program_applying_for" value="{{ $application->ProgramName->name ?? '' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="allergies" class="form-label">Previous Educational Qualification</label>
                                            <input type="text" class="form-control" name="previous_educational_qualification" value="{{ $application->previous_educational_qualification }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="last_institution_attended" class="form-label">Name of Last Institution Attended</label>
                                            <input type="text" class="form-control" name="last_institution_attended"  value="{{  $application->last_institution_attended }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="country_of_last_lnstitution" class="form-label">Country of Last Institution</label>
                                            <input type="text" class="form-control" name="country_of_last_lnstitution" value="{{ $application->country_of_last_lnstitution }}" readonly>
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
                                            <input type="text" class="form-control" name="native_language"  value="{{ $application->native_language }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="other_languages_spoken" class="form-label">Other Languages Spoken</label>
                                            <input type="text" class="form-control" name="other_languages_spoken" value="{{ $application->other_languages_spoken }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="english_proficiency_level" class="form-label">English Proficiency Level</label>
                                            <input type="text" class="form-control" name="other_languages_spoken" value="{{ $application->english_proficiency_level }}" readonly>
    
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="language_proficiency_test" class="form-label">
                                                Have you taken any language proficiency tests (IELTS, TOEFL, etc.)?
                                            </label>
                                            <div class="form-control">
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="language_proficiency_test" value="Yes" id="proficiency_test_yes" 
                                                        {{ $application->language_proficiency_test == 'Yes' ? 'checked' : '' }} disabled>
                                                    <label class="form-check-label" for="proficiency_test_yes">Yes</label>
                                                </div>
                                                <div class="form-check form-check-inline col-sm-5">
                                                    <input class="form-check-input" type="radio" name="language_proficiency_test" value="No" id="proficiency_test_no" 
                                                        {{ $application->language_proficiency_test == 'No' ? 'checked' : '' }} disabled>
                                                    <label class="form-check-label" for="proficiency_test_no">No</label>
                                                </div>
                                            </div>
                                        </div>
                                        @if ($application->language_proficiency_test == 'Yes')
                                            <div class="col-12 col-lg-6" id="score_input_container">
                                                <label for="language_test_score" class="form-label">Language Proficiency Test Score:</label>
                                                <input type="text" class="form-control" name="language_test_score" id="language_test_score" 
                                                    value="{{ $application->language_test_score ?? '' }}" readonly>
                                            </div>
                                            <div class="col-12 col-lg-12">
                                                <label for="language_proficiency_letter" class="form-label">Language Proficiency Letter</label>
                                                <div class="form-control">
                                                    @if(isset($application->language_proficiency_letter))
                                                        <a class="text-success" href="{{ asset('public/uploads/upload-document/transcript/' . $application->language_proficiency_letter) }}" target="_blank">View Uploaded language proficiency letter</a>
                                                    @else
                                                        <span>No file uploaded</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Program Applying in Pakistan</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="degree_level" class="form-label">Degree Level</label>
                                            <input type="text" name="degree_level" class="form-control" value="{{ $application->degree_level }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="desired_faculty" class="form-label">Desired Faculty/School</label>
                                            <input type="text" class="form-control" name="desired_faculty" value="{{ $application->ProgramName->name ?? '' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="preferred_campus" class="form-label">Preferred Campus (if applicable)</label>
                                            <input type="text" class="form-control" name="preferred_campus" value="{{ $application->CampusName->name ?? '' }}" readonly>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Document Upload Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Transcript till the last semester you passed.</label>
                                            <div class="form-control">
                                                @if(isset($application->transcript))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/transcript/' . $application->transcript) }}" target="_blank">View Uploaded Transcript</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_certificate" class="form-label">Matric Certificate  or equivalent </label>
                                            <div class="form-control">
                                                @if(isset($application->matric_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/matric_certificate/' . $application->matric_certificate) }}" target="_blank">View Uploaded Matric Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_mark_sheet" class="form-label">Matric Marks Sheet or equivalent</label>
                                            <div class="form-control">
                                                @if(isset($application->matric_mark_sheet))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/matric_mark_sheet/' . $application->matric_mark_sheet) }}" target="_blank">View Uploaded Matric Marks Sheet</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_certificate" class="form-label">12th grade/High School Marks Certificate or equivalent</label>
                                            <div class="form-control">
                                                @if(isset($application->intermediate_mark_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/intermediate_mark_certificate/' . $application->intermediate_mark_certificate) }}" target="_blank">View Uploaded 12th grade/High School Marks Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_sheet" class="form-label">12th grade/High School Marks Sheet or equivalent</label>
                                            <div class="form-control">
                                                @if(isset($application->intermediate_mark_sheet))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/intermediate_mark_sheet/' . $application->intermediate_mark_sheet) }}" target="_blank">View Uploaded 12th grade/High School Marks Sheet</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="passport" class="form-label">Scanned copy of a valid passport</label>
                                            <div class="form-control">
                                                @if(isset($application->passport))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/passport/' . $application->passport) }}" target="_blank">View Uploaded Passport</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="statement_of_purpose" class="form-label">Statement of Purpose (SOP)</label>
                                            <div class="form-control">
                                                @if(isset($application->statement_of_purpose))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/statement_of_purpose/' . $application->statement_of_purpose) }}" target="_blank">View Uploaded statement_of_purpose</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="recommendation_letter" class="form-label">Recommendation Letter</label>
                                            <div class="form-control">
                                                @if(isset($application->recommendation_letter))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/recommendation_letter/' . $application->recommendation_letter) }}" target="_blank">View Uploaded recommendation_letter</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="financial_proof" class="form-label">Financial Proof/Bank Statements/Sponsorship Letters </label>
                                            <div class="form-control">
                                                @if(isset($application->financial_proof))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/financial_proof/' . $application->financial_proof) }}" target="_blank">View Uploaded financial proof</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="health_insurance_document" class="form-label">Health & Insurance Documents</label>
                                            <div class="form-control">
                                                @if(isset($application->health_insurance_document))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/health_insurance_document/' . $application->health_insurance_document) }}" target="_blank">View Uploaded health_insurance_document</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="passport" class="form-label">Visa & Travel Documents (Post-Acceptance)</label>
                                            <div class="form-control">
                                                @if(isset($application->visa_Travel_document))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/visa_Travel_document/' . $application->visa_Travel_document) }}" target="_blank">View Uploaded visa_Travel_document</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Final Declaration Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="declaration" class="form-label fw-bold">Declaration</label>
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" type="checkbox" name="declaration" 
                                                    value="understand & submit" 
                                                    {{ old('declaration', $application->declaration ?? '') == 'understand & submit' ? 'checked' : '' }} disabled>
                                                <label class="form-check-label ms-2" for="declaration">
                                                    I have read and understood the terms and conditions. I take responsibility for any delays or rejections caused by incomplete submissions.
                                                </label>
                                            </div>
                                            <p>
                                                I, <strong>
                                                    <input type="text" class="form-control border-0 border-bottom d-inline w-auto" 
                                                        name="declaration_student_name" 
                                                        value="{{ $application->student_name ?? '' }}" readonly style="border: none; border-bottom: 1px solid black;">
                                                </strong>, certify that the information provided above is accurate and complete. 
                                                I understand that any false information may result in the rejection of my application.
                                            </p>
                                            <div class="row mb-3">
                                                <div class="col-12 col-lg-6">
                                                    <label class="form-label fw-bold">Signature</label>
                                                    <input type="text" class="form-control" name="declaration_student_signature" 
                                                        value="{{ $application->declaration_student_signature ?? '' }}" readonly>
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    <label class="form-label fw-bold">Date</label>
                                                    <input type="text" class="form-control" name="declaration_date" value="{{ $application->declaration_date ?? '' }}" id="declaration_date" readonly>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                @if (Auth::user()->StudentNo || (in_array(Auth::user()->role_id,[1, 11, 12, 13, 14, 15, 16, 17]) && $applicationCreator && $applicationCreator->StudentNo && !$applicationCreator->ExtStudentNo))
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Passport Information Section</h5>
                                            </div>
                                        </div>
                                        @if ($application->has_passport !== null)
                                            <div class="row g-3 mb-3">
                                                <div class="col-12 col-lg-6">
                                                    <label for="" class="form-label">Do you have a passport?</label>
                                                    <div class="form-control">
                                                        <div class="form-check form-check-inline col-sm-5">
                                                            <input class="form-check-input" type="radio" name="has_passport" value="Yes" 
                                                                {{ $application->has_passport == 'Yes' ? 'checked' : '' }} disabled>
                                                            <label class="form-check-label" for="passport_yes">Yes</label>
                                                        </div>
                                                        <div class="form-check form-check-inline col-sm-5">
                                                            <input class="form-check-input" type="radio" name="has_passport" value="No" 
                                                                {{ $application->has_passport == 'No' ? 'checked' : '' }} disabled>
                                                            <label class="form-check-label" for="passport_no">No</label>
                                                        </div>
                                                    </div> 
                                                </div>
                                    
                                                @if ($application->has_passport == 'No')
                                                    <div id="passportReceiptField">
                                                        <div class="col-md-6">
                                                            <label for="passport_receipt" class="form-label col-6">Upload Passport Receipt</label>
                                                            <div class="form-control">
                                                                @if(isset($application->passport_receipt))
                                                                    <a class="text-success" href="{{ asset('public/passportReceipt/' . $application->passport_receipt) }}" target="_blank">View Uploaded passport receipt</a>
                                                                @else
                                                                    <span>No file uploaded</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-12 col-lg-6">
                                                        <label for="passport_number" class="form-label">Passport Number</label>
                                                        <input type="text" class="form-control" name="passport_number" value="{{ $application->passport_number ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="pas_isu_date" class="form-label">Passport Issuance Date</label>
                                                        <input type="date" class="form-control datepicker" id="pas_isu_date" name="pas_isu_date" value="{{ $application->pas_isu_date ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="pas_exp_date" class="form-label">Passport Expiration Date</label>
                                                        <input type="date" class="form-control datepicker" id="pas_exp_date" name="pas_exp_date" value="{{ $application->pas_exp_date ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="country_of_issuance" class="form-label">Country of Issuance</label>
                                                        <input type="text" class="form-control" id="country_of_issuance" name="country_of_issuance" value="{{ $application->countryIssuance->name ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="province_issuance" class="form-label">State/Province of Issuance</label>
                                                        <textarea class="form-control" name="province_issuance" id="province_issuance" rows="3" readonly>{{ $application->province_issuance ?? 'N/A' }}</textarea>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="embassy_visa" class="form-label">Consulate/Embassy for Visa Application</label>
                                                        <textarea class="form-control" name="embassy_visa" id="embassy_visa" rows="1" readonly>{{ $application->embassy_visa ?? 'N/A' }}</textarea>
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <h5 class="text-center text-muted">You did not provide passport information at the time of submitting the application.</h5>
                                        @endif
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Document Upload Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="cv" class="form-label">CV</label>
                                            <div class="form-control">
                                                @if(isset($application->cv))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/cv/' . $application->cv) }}" target="_blank">View Uploaded CV</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Transcript</label>
                                            <div class="form-control">
                                                @if(isset($application->transcript))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/transcript/' . $application->transcript) }}" target="_blank">View Uploaded Transcript</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_certificate" class="form-label">Matric Certificate</label>
                                            <div class="form-control">
                                                @if(isset($application->matric_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/matric_certificate/' . $application->matric_certificate) }}" target="_blank">View Uploaded Matric Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_mark_sheet" class="form-label">Matric Marks Sheet</label>
                                            <div class="form-control">
                                                @if(isset($application->matric_mark_sheet))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/matric_mark_sheet/' . $application->matric_mark_sheet) }}" target="_blank">View Uploaded Matric Marks Sheet</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_certificate" class="form-label">FA/FSC/ICS Marks Certificate</label>
                                            <div class="form-control">
                                                @if(isset($application->intermediate_mark_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/intermediate_mark_certificate/' . $application->intermediate_mark_certificate) }}" target="_blank">View Uploaded FA/FSC/ICS Marks Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_sheet" class="form-label">FA/FSC/ICS Marks Sheet</label>
                                            <div class="form-control">
                                                @if(isset($application->intermediate_mark_sheet))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/intermediate_mark_sheet/' . $application->intermediate_mark_sheet) }}" target="_blank">View Uploaded FA/FSC/ICS Marks Sheet</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="bs_dmc" class="form-label">Bachelor's DMC</label>
                                            <div class="form-control">
                                                @if(isset($application->bs_dmc))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/bs_dmc/' . $application->bs_dmc) }}" target="_blank">View Uploaded BS DMC</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="bs_certificate" class="form-label">Bachelor's Certificate</label>
                                            <div class="form-control">
                                                @if(isset($application->bs_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/bs_certificate/' . $application->bs_certificate) }}" target="_blank">View Uploaded BS Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="cnic_front" class="form-label">CNIC Front Side</label>
                                            <div class="form-control">
                                                @if(isset($application->cnic_front))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/cnic_front/' . $application->cnic_front) }}" target="_blank">View Uploaded CNIC Front Side</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="cnic_back" class="form-label">CNIC Back Side</label>
                                            <div class="form-control">
                                                @if(isset($application->cnic_back))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/cnic_back/' . $application->cnic_back) }}" target="_blank">View Uploaded CNIC Back Side</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="passport" class="form-label">Passport</label>
                                            <div class="form-control">
                                                @if(isset($application->passport))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/passport/' . $application->passport) }}" target="_blank">View Uploaded Passport</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="photocopy_visa" class="form-label">Photocopy of Visa</label>
                                            <div class="form-control">
                                                @if(isset($application->photocopy_visa))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/photocopy_visa/' . $application->photocopy_visa) }}" target="_blank">View Uploaded Photocopy of Visa</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-12">
                                            <label for="photocopy_visa" class="form-label">Which attestations have you completed?</label>
                                            <textarea name="attestation_description" class="form-control" id="" rows="5" readonly>{{ $application->attestation_description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row g-4">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Final Declaration Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="declaration" class="form-label fw-bold">Declaration</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="declaration" 
                                                    value="understand & submit" 
                                                    {{ old('declaration', $application->declaration ?? '') == 'understand & submit' ? 'checked' : '' }} disabled>

                                                <label class="form-check-label ms-2" for="declaration">
                                                    I have read and understood the terms and conditions. I take responsibility for any delays or rejections caused by incomplete submissions.
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @elseif(Auth::user()->satellite_student || (in_array(Auth::user()->role_id,[1, 11, 12, 13, 14, 15, 16, 17]) && $applicationCreator && $applicationCreator->satellite_student && !$applicationCreator->ExtStudentNo))
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Passport Information Section</h5>
                                            </div>
                                        </div>
                                        @if ($application->has_passport !== null)
                                            <div class="row g-3 mb-3">
                                                <div class="col-12 col-lg-6">
                                                    <label for="" class="form-label">Do you have a passport?</label>
                                                    <div class="form-control">
                                                        <div class="form-check form-check-inline col-sm-5">
                                                            <input class="form-check-input" type="radio" name="has_passport" value="Yes" 
                                                                {{ $application->has_passport == 'Yes' ? 'checked' : '' }} disabled>
                                                            <label class="form-check-label" for="passport_yes">Yes</label>
                                                        </div>
                                                        <div class="form-check form-check-inline col-sm-5">
                                                            <input class="form-check-input" type="radio" name="has_passport" value="No" 
                                                                {{ $application->has_passport == 'No' ? 'checked' : '' }} disabled>
                                                            <label class="form-check-label" for="passport_no">No</label>
                                                        </div>
                                                    </div> 
                                                </div>
                                    
                                                @if ($application->has_passport == 'No')
                                                    <div id="passportReceiptField">
                                                        <div class="col-md-6">
                                                            <label for="passport_receipt" class="form-label col-6">Upload Passport Receipt</label>
                                                            <div class="form-control">
                                                                @if(isset($application->passport_receipt))
                                                                    <a class="text-success" href="{{ asset('public/passportReceipt/' . $application->passport_receipt) }}" target="_blank">View Uploaded passport receipt</a>
                                                                @else
                                                                    <span>No file uploaded</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="col-12 col-lg-6">
                                                        <label for="passport_number" class="form-label">Passport Number</label>
                                                        <input type="text" class="form-control" name="passport_number" value="{{ $application->passport_number ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="pas_isu_date" class="form-label">Passport Issuance Date</label>
                                                        <input type="date" class="form-control datepicker" id="pas_isu_date" name="pas_isu_date" value="{{ $application->pas_isu_date ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="pas_exp_date" class="form-label">Passport Expiration Date</label>
                                                        <input type="date" class="form-control datepicker" id="pas_exp_date" name="pas_exp_date" value="{{ $application->pas_exp_date ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="country_of_issuance" class="form-label">Country of Issuance</label>
                                                        <input type="text" class="form-control" id="country_of_issuance" name="country_of_issuance" value="{{ $application->countryIssuance->name ?? 'N/A' }}" readonly>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="province_issuance" class="form-label">State/Province of Issuance</label>
                                                        <textarea class="form-control" name="province_issuance" id="province_issuance" rows="3" readonly>{{ $application->province_issuance ?? 'N/A' }}</textarea>
                                                    </div>
                                                    <div class="col-12 col-lg-6">
                                                        <label for="embassy_visa" class="form-label">Consulate/Embassy for Visa Application</label>
                                                        <textarea class="form-control" name="embassy_visa" id="embassy_visa" rows="1" readonly>{{ $application->embassy_visa ?? 'N/A' }}</textarea>
                                                    </div>
                                                @endif
                                            </div>
                                        @else
                                            <h5 class="text-center text-muted">You did not provide passport information at the time of submitting the application.</h5>
                                        @endif
                                    </div>
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Document Upload Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="cv" class="form-label">CV</label>
                                            <div class="form-control">
                                                @if(isset($application->cv))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/cv/' . $application->cv) }}" target="_blank">View Uploaded CV</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="transcript" class="form-label">Transcript</label>
                                            <div class="form-control">
                                                @if(isset($application->transcript))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/transcript/' . $application->transcript) }}" target="_blank">View Uploaded Transcript</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_certificate" class="form-label">Matric Certificate</label>
                                            <div class="form-control">
                                                @if(isset($application->matric_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/matric_certificate/' . $application->matric_certificate) }}" target="_blank">View Uploaded Matric Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="matric_mark_sheet" class="form-label">Matric Marks Sheet</label>
                                            <div class="form-control">
                                                @if(isset($application->matric_mark_sheet))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/matric_mark_sheet/' . $application->matric_mark_sheet) }}" target="_blank">View Uploaded Matric Marks Sheet</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_certificate" class="form-label">FA/FSC/ICS Marks Certificate</label>
                                            <div class="form-control">
                                                @if(isset($application->intermediate_mark_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/intermediate_mark_certificate/' . $application->intermediate_mark_certificate) }}" target="_blank">View Uploaded FA/FSC/ICS Marks Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="intermediate_mark_sheet" class="form-label">FA/FSC/ICS Marks Sheet</label>
                                            <div class="form-control">
                                                @if(isset($application->intermediate_mark_sheet))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/intermediate_mark_sheet/' . $application->intermediate_mark_sheet) }}" target="_blank">View Uploaded FA/FSC/ICS Marks Sheet</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="bs_dmc" class="form-label">Bachelor's DMC</label>
                                            <div class="form-control">
                                                @if(isset($application->bs_dmc))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/bs_dmc/' . $application->bs_dmc) }}" target="_blank">View Uploaded BS DMC</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="bs_certificate" class="form-label">Bachelor's Certificate</label>
                                            <div class="form-control">
                                                @if(isset($application->bs_certificate))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/bs_certificate/' . $application->bs_certificate) }}" target="_blank">View Uploaded BS Certificate</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="cnic_front" class="form-label">CNIC Front Side</label>
                                            <div class="form-control">
                                                @if(isset($application->cnic_front))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/cnic_front/' . $application->cnic_front) }}" target="_blank">View Uploaded CNIC Front Side</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="cnic_back" class="form-label">CNIC Back Side</label>
                                            <div class="form-control">
                                                @if(isset($application->cnic_back))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/cnic_back/' . $application->cnic_back) }}" target="_blank">View Uploaded CNIC Back Side</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="passport" class="form-label">Passport</label>
                                            <div class="form-control">
                                                @if(isset($application->passport))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/passport/' . $application->passport) }}" target="_blank">View Uploaded Passport</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="photocopy_visa" class="form-label">Photocopy of Visa</label>
                                            <div class="form-control">
                                                @if(isset($application->photocopy_visa))
                                                    <a class="text-success" href="{{ asset('public/uploads/upload-document/photocopy_visa/' . $application->photocopy_visa) }}" target="_blank">View Uploaded Photocopy of Visa</a>
                                                @else
                                                    <span>No file uploaded</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-12">
                                            <label for="photocopy_visa" class="form-label">Which attestations have you completed?</label>
                                            <textarea name="attestation_description" class="form-control" id="" rows="5" readonly>{{ $application->attestation_description }}</textarea>
                                        </div>
                                    </div>
                                    <div class="row g-4">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Final Declaration Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label for="declaration" class="form-label fw-bold">Declaration</label>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="declaration" 
                                                    value="understand & submit" 
                                                    {{ old('declaration', $application->declaration ?? '') == 'understand & submit' ? 'checked' : '' }} disabled>

                                                <label class="form-check-label ms-2" for="declaration">
                                                    I have read and understood the terms and conditions. I take responsibility for any delays or rejections caused by incomplete submissions.
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endif
                            @if ($hiddenApplicationsection)
                                @if (Auth::user()->StudentNo || (in_array(Auth::user()->role_id,[1, 11, 12, 13, 14, 15, 16, 17]) && $applicationCreator && $applicationCreator->StudentNo && !$applicationCreator->ExtStudentNo))
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Student Application Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="university_id" class="form-label">University</label>
                                            <input type="text" class="form-control" name="university_id" value="{{$FetchStudentApplication->university->university_name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="department_id" class="form-label">Department</label>
                                            <input type="text" class="form-control" name="department_id" value="{{ $FetchStudentApplication->department->department_name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="program_id" class="form-label">Program</label>
                                            <input type="text" class="form-control" name="program_id" value="{{ $FetchStudentApplication->program->prog_name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-6 col-lg-12">
                                            <label for="program_id" class="form-label">Eligibility Criteria</label>
                                            <textarea name="define_eligibility_criteria" id="" rows="5" class="form-control" readonly>{{ $eligibilityCriteria }}</textarea>
                                        </div>
                                    </div>
                                @elseif(Auth::user()->satellite_student || (in_array(Auth::user()->role_id,[1, 11, 12, 13, 14, 15, 16]) && $applicationCreator && $applicationCreator->satellite_student && !$applicationCreator->ExtStudentNo))
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Student Application Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="university_id" class="form-label">University</label>
                                            <input type="text" class="form-control" name="university_id" value="{{$FetchStudentApplication->university->university_name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="department_id" class="form-label">Department</label>
                                            <input type="text" class="form-control" name="department_id" value="{{ $FetchStudentApplication->department->department_name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="program_id" class="form-label">Program</label>
                                            <input type="text" class="form-control" name="program_id" value="{{ $FetchStudentApplication->program->prog_name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-6 col-lg-12">
                                            <label for="program_id" class="form-label">Eligibility Criteria</label>
                                            <textarea name="define_eligibility_criteria" id="" rows="5" class="form-control" readonly>{{ $eligibilityCriteria }}</textarea>
                                        </div>
                                    </div>
                                @else
                                    <div class="row g-3">
                                        <div class="row mt-5">
                                            <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                                <h5 class="mb-2 pt-2" style="padding-left: 15px;">Student Application Section</h5>
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="university_id" class="form-label">University</label>
                                            <input type="text" class="form-control" name="university_id" value="{{ $FetchStudentApplication->Inbounduniversity->name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="department_id" class="form-label">Department</label>
                                            <input type="text" class="form-control" name="department_id" value="{{ $FetchStudentApplication->inbound_department->name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-12 col-lg-6">
                                            <label for="program_id" class="form-label">Program</label>
                                            <input type="text" class="form-control" name="program_id" value="{{ $FetchStudentApplication->inboundprogram->name ?? 'N/A' }}" readonly>
                                        </div>
                                        <div class="col-6 col-lg-12">
                                            <label for="program_id" class="form-label">Eligibility Criteria</label>
                                            <textarea name="define_eligibility_criteria" id="" rows="5" class="form-control" readonly>{{ $eligibilityCriteria }}</textarea>
                                        </div>
                                    </div>
                                @endif
                                @if (Auth::user()->StudentNo || Auth::user()->satellite_student || (in_array(Auth::user()->role_id,[1, 11, 12, 13, 14, 15, 16, 17]) && $applicationCreator && $applicationCreator->StudentNo && !$applicationCreator->ExtStudentNo))
                                    <div class="row mt-3">
                                        <div class="col-6 col-lg-12">
                                            <label for="program_id" class="form-label fw-bold">Student Selected Courses</label>
                                            <ul>
                                                @foreach ($courses as $course)
                                                    <li>{{ $course }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @elseif((Auth::user()->satellite_student || (in_array(Auth::user()->role_id,[11, 12, 13, 14, 15, 16, 1, 17]) && $applicationCreator && $applicationCreator->satellite_student && !$applicationCreator->ExtStudentNo)))
                                    <div class="row mt-3">
                                        <div class="col-6 col-lg-12">
                                            <label for="program_id" class="form-label fw-bold">Student Selected Courses</label>
                                            <ul>
                                                @foreach ($courses as $course)
                                                    <li>{{ $course }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            @endif
                            {{-- @if($rejectionapproval->isNotEmpty())
                                @php
                                    $groupedRejectionApproval = $rejectionapproval->groupBy('order_number');
                                @endphp
                                <div class="row g-3">
                                    <div class="row mt-5">
                                        <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                            <h5 class="mb-2 pt-2" style="padding-left: 15px;">Update Remarks from Student</h5>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered mb-4">
                                            <thead class="table-secondary">
                                                <tr>
                                                    <th>&nbsp;</th>
                                                    @foreach ($groupedRejectionApproval as $orderNumber => $rejections)
                                                        <th>Order {{ $orderNumber }}</th>
                                                    @endforeach
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <th class="text-danger">Rejection Reason</th>
                                                    @foreach ($groupedRejectionApproval as $rejections)
                                                        <td>
                                                            @php 
                                                                $firstEntry = true; 
                                                                $index = 1;
                                                            @endphp
                                                            @foreach ($rejections as $rej_remarks)
                                                                @if ($firstEntry)
                                                                    <span class="p-2 text-dark bordered rounded" style="background: #dab1b1">
                                                                        <strong>{{ $rej_remarks->receivedBy->name ?? 'N/A' }}</strong> 
                                                                        -[{{ $rej_remarks->receivedBy->designation ?? 'N/A' }}]
                                                                    </span>
                                                                    <hr class="my-2 border-dark">
                                                                    @php $firstEntry = false; @endphp
                                                                @endif
                                                                
                                                                @php $reasons = explode('|', $rej_remarks->reason); @endphp
                                                                @foreach ($reasons as $reason)
                                                                    <div>{{ $index }} = {{ $reason }}</div>
                                                                    @php $index++; @endphp
                                                                @endforeach
                                                            @endforeach
                                                        </td>
                                                    @endforeach
                                                </tr>
                                                <tr>
                                                    <th class="text-success">Student Remarks</th>
                                                    @foreach ($groupedRejectionApproval as $rejections)
                                                        <td>
                                                            @php 
                                                                $firstEntry = true;
                                                                $index = 1;
                                                            @endphp
                                                            @foreach ($rejections as $rej_remarks)
                                                                @if ($firstEntry)
                                                                    <span class="p-2 text-dark bordered rounded" style="background: #9bcd91">
                                                                        <strong>{{ $rej_remarks->createdBy->FullName ?? 'N/A' }}</strong>
                                                                    </span>
                                                                    <hr class="my-2 border-dark">
                                                                    @php $firstEntry = false; @endphp
                                                                @endif
                                                                @php $remarks = explode('|', $rej_remarks->rejection_remarks); @endphp
                                                                @foreach ($remarks as $remark)
                                                                    <div>{{ $index }} = {{ $remark }}</div>
                                                                    @php $index++; @endphp
                                                                @endforeach
                                                            @endforeach
                                                        </td>
                                                    @endforeach
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif --}}
                            @if($approvallog->isNotEmpty())
                                @php
                                    $groupedApproval = $approvallog->groupBy('order_number');
                                @endphp
                                <div class="row g-3">
                                    <div class="row mt-5">
                                        <div class="p-2 col-sm-4" style="border-radius: 300px; background-color:#cce3c4b5;">
                                            <h5 class="mb-2 pt-2" style="padding-left: 15px;">Student Approvel Log</h5>
                                        </div>
                                    </div>
                                    <div class="table-responsive-sm">
                                        <table class="table table-bordered mb-4">
                                            <thead>
                                                <tr>
                                                    <th style="width: 10%;">Order #</th>
                                                    <th style="width: 20%;">Approver</th>
                                                    <th style="width: 20%;">Student</th>                                                    
                                                    <th style="width: 15%;">Status</th>
                                                    <th style="width: 15%;">Date</th>
                                                    <th style="width: 20%;">Approver Remarks</th>
                                                    <th style="display: inline-block; width: auto; white-space: nowrap;">
                                                        Update Remarks By Student
                                                    </th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($groupedApproval as $orderNumber => $grouped_log)
                                                    @foreach ($grouped_log as $loopIndex => $approval_log)
                                                        <tr>
                                                            @if ($loopIndex == 0)
                                                                <td rowspan="{{ count($grouped_log) }}" 
                                                                    style="vertical-align: middle; text-align: center; font-weight: bold;">
                                                                    {{ $orderNumber }}
                                                                </td>
                                                                <td rowspan="{{ count($grouped_log) }}" style="vertical-align: middle;">
                                                                    {{ $approval_log->receivedBy->name ?? 'N/A' }}
                                                                    [{{ $approval_log->receivedBy->designation ?? 'N/A' }}]
                                                                </td>
                                                            @endif
                                                            <td style="vertical-align: middle;">{{ $approval_log->createdBy->FullName }}</td>
                                                            {{-- <td style="word-wrap: break-word; vertical-align: top;">
                                                                {{ $approval_log->createdBy->FullName ?? ($approval_log->receivedBy->name ?? 'N/A') }}
                                                                - {{ $approval_log->receivedBy->designation }}
                                                            </td> --}}
                                                            <td>
                                                                @if ($approval_log->approval_status == 2)
                                                                    <div class="badge bg-warning">Update</div>
                                                                @elseif($approval_log->approval_status == 0)
                                                                    <div class="badge bg-danger">Reject</div>
                                                                @elseif($approval_log->approval_status == 1)
                                                                    <div class="badge bg-success">Approved</div>
                                                                @else
                                                                    <div>N/A</div>
                                                                @endif
                                                            </td>
                                                            <td>{{ $approval_log->created_at ? $approval_log->created_at->format('d-M-Y H:i') : 'N/A' }}</td>
                                                            {{-- <td style="word-wrap: break-word; vertical-align: top;">
                                                                <span>
                                                                    <strong class="badge bg-info text-light">Date</strong>
                                                                    {{ \Carbon\Carbon::parse($approval_log['created_at'])->format('d-m-Y') }}
                                                                </span>
                                                                <br>
                                                                <span>
                                                                    <strong
                                                                        class="badge bg-secondary text-light">Time</strong>
                                                                    {{ \Carbon\Carbon::parse($approval_log['created_at'])->format('h:i:s A') }}
                                                                </span>
                                                            </td> --}}
                                                            <td>{{ $approval_log->reason ?? 'N/A' }}</td>
                                                            <td>{{ $approval_log->rejection_remarks ?? 'N/A' }}</td>
                                                        </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @endif
                            @include('applicationform.approvaltable')
                            @if ($examsectionshow)
                                <div class="container mt-4">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <div class="py-3 px-4 rounded-pill" style="background-color: #cce3c4b5;">
                                                <h5 class="mb-0 text-capitalize fw-semibold">Student Meeting Scheduler</h5>
                                            </div>
                                        </div>
                                        <div class="row mt-3">
                                            <div class="col-auto">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="formToggle" id="interviewToggle" value="interview">
                                                    <label class="form-check-label" for="interviewToggle">Schedule Interview</label>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="formToggle" id="uploadDocsToggle" value="document">
                                                    <label class="form-check-label" for="uploadDocsToggle">Upload Documents</label>
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="formToggle" id="detailsToggle" value="details">
                                                    <label class="form-check-label" for="detailsToggle">Upload Interview Details</label>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="col-12">
                                            <form method="POST" action="{{ route('googlecreatemeeting', $application->id) }}" 
                                                    class="p-4 border rounded-4 shadow-sm bg-white" id="interviewForm">
                                                @csrf
                                                <h4 class="mb-4">📅 Schedule Student Interview</h4>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="meeting_title" class="form-label">Meeting Title</label>
                                                        <input type="text" id="meeting_title" name="meeting_title" class="form-control"  placeholder="e.g., Meeting Title" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="interviewer_email" class="form-label">interviewer</label>
                                                        <input type="email" id="interviewer_email" name="interviewer_email" class="form-control" placeholder="e.g., interviewer@university.edu" required>
                                                    </div>                           
                                                    <div class="col-md-6 mb-3">
                                                        <label for="student_email" class="form-label">Student Email</label>
                                                        <input type="email" id="student_email" name="student_email" class="form-control" placeholder="e.g., student@university.edu" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="start_time" class="form-label">Start Time</label>
                                                        <input type="datetime-local" id="start_time" name="start_time" class="form-control" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="end_time" class="form-label">End Time</label>
                                                        <input type="datetime-local" id="end_time" name="end_time" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="mt-3">
                                                    <button type="submit" class="btn btn-primary btn-sm px-4">
                                                        <i class="bi bi-calendar-plus me-1"></i> Schedule Interview
                                                    </button>
                                                </div>
                                            </form>
                                        </div> --}}
                                        <div class="col-12">
                                            <form method="POST" action="{{ route('googlecreatemeeting', $application->id) }}" 
                                                class="p-4 border rounded-4 shadow-sm bg-white" id="interviewForm">
                                                @csrf
                                                <h4 class="mb-4">📅 Schedule Student Interview</h4>
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label for="meeting_title" class="form-label">Meeting Title</label>
                                                        <input type="text" id="meeting_title" name="meeting_title" 
                                                            class="form-control" placeholder="e.g., Meeting Title"
                                                            value="{{ old('meeting_title', $meetingcreate->meeting_title ?? '') }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="interviewer_email" class="form-label">Interviewer</label>
                                                        <input type="email" id="interviewer_email" name="interviewer_email" 
                                                            class="form-control" placeholder="e.g., interviewer@university.edu"
                                                            value="{{ old('interviewer_email', $meetingcreate->interviewer_email ?? '') }}" required>
                                                    </div>                           
                                                    <div class="col-md-6 mb-3">
                                                        <label for="student_email" class="form-label">Student Email</label>
                                                        <input type="email" id="student_email" name="student_email" 
                                                            class="form-control" placeholder="e.g., student@university.edu"
                                                            value="{{ old('student_email', $meetingcreate->student_email ?? '') }}" required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="start_time" class="form-label">Start Time</label>
                                                        <input type="datetime-local" id="start_time" name="start_time" 
                                                            class="form-control"
                                                            value="{{ old('start_time', isset($meetingcreate->start_time) ? \Carbon\Carbon::parse($meetingcreate->start_time)->format('Y-m-d\TH:i') : '') }}"
                                                            required>
                                                    </div>
                                                    <div class="col-md-6 mb-3">
                                                        <label for="end_time" class="form-label">End Time</label>
                                                        <input type="datetime-local" id="end_time" name="end_time" 
                                                            class="form-control"
                                                            value="{{ old('end_time', isset($meetingcreate->end_time) ? \Carbon\Carbon::parse($meetingcreate->end_time)->format('Y-m-d\TH:i') : '') }}"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="mt-3">
                                                    @if(!$meetingcreate)
                                                        <button type="submit" id="submitBtn" class="btn btn-primary btn-sm px-4">
                                                            <span id="btnText">
                                                                <i class="bi bi-calendar-plus me-1"></i> Schedule Interview
                                                            </span>
                                                        </button>
                                                    @else
                                                        <div class="alert alert-success mb-0">
                                                            <i class="bi bi-check2-circle me-1"></i> Interview Already Scheduled
                                                        </div>
                                                    @endif
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                    {{-- <div class="col-12 form-container" id="detailsForm" style="display: none;">
                                        <form method="POST" action="{{ route('saveinterviewdetails', ['id' => $applicationForm->id]) }}" class="p-4 border rounded-4 shadow-sm bg-white">
                                            @csrf
                                            <h4 class="mb-4">📝 Interview Details</h4>
                                            
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="interview_date" class="form-label">Interview Date</label>
                                                    <input type="date" id="interview_date" name="interview_date" class="form-control" required>
                                                </div>
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label for="interview_time" class="form-label">Interview Time</label>
                                                    <input type="time" id="interview_time" name="interview_time" class="form-control" required>
                                                </div>
                                                
                                                <div class="col-md-12 mb-3">
                                                    <label for="interviewers" class="form-label">Interview Panel Members</label>
                                                    <select id="interviewers" name="interviewers[]" class="form-select form-control select2" multiple required>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                                                        @endforeach
                                                    </select>
                                                    <small class="form-text text-muted">Hold Ctrl (Windows) or Command (Mac) to select multiple members.</small>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="interview_outcome" class="form-label">Outcome</label>
                                                    <select id="interview_outcome" name="interview_outcome" class="form-select select2" required>
                                                        <option selected disabled>Select Outcome</option>
                                                        <option value="passed">Passed</option>
                                                        <option value="failed">Failed</option>
                                                        <option value="conditional_passed">Conditional Pass</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="remarks" class="form-label">Remarks/Notes</label>
                                                    <textarea id="remarks" name="interview_remarks" class="form-control" rows="4" placeholder="Detailed notes about the interview..."></textarea>
                                                </div>
                                            </div>
                                            
                                            <div class="mt-3">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-save me-1"></i> Save Interview Details
                                                </button>
                                            </div>
                                        </form>
                                    </div> --}}
                                    <div class="col-12 form-container" id="detailsForm" style="display: none;">
                                        <form method="POST" action="{{ route('saveinterviewdetails', ['id' => $applicationForm->id]) }}" class="p-4 border rounded-4 shadow-sm bg-white">
                                            @csrf
                                            <h4 class="mb-4">📝 Interview Details</h4>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label for="interview_date" class="form-label">Interview Date</label>
                                                    <input type="date" id="interview_date" name="interview_date" class="form-control" 
                                                        value="{{ $interviewdetails->interview_date ?? '' }}" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label for="interview_time" class="form-label">Interview Time</label>
                                                    <input type="time" id="interview_time" name="interview_time" class="form-control" 
                                                        value="{{ $interviewdetails->interview_time ?? '' }}" required>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="interviewers" class="form-label">Interview Panel Members</label>
                                                    <select id="interviewers" name="interviewers[]" class="form-select form-control select2" multiple required>
                                                        @foreach ($users as $user)
                                                            <option value="{{ $user->id }}" 
                                                                @if(isset($interviewdetails->interviewers) && in_array($user->id, json_decode($interviewdetails->interviewers, true)))
                                                                    selected
                                                                @endif
                                                            >{{ $user->name }} - [{{$user->designation }}] - [{{$user->email }}]</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label for="interview_outcome" class="form-label">Outcome</label>
                                                    <select id="interview_outcome" name="interview_outcome" class="form-select select2" required>
                                                        <option disabled selected>- Select Outcome -</option>
                                                        <option value="passed" {{ (isset($interviewdetails->interview_outcome) && $interviewdetails->interview_outcome == 'passed') ? 'selected' : '' }}>Passed</option>
                                                        <option value="failed" {{ (isset($interviewdetails->interview_outcome) && $interviewdetails->interview_outcome == 'failed') ? 'selected' : '' }}>Failed</option>
                                                        <option value="conditional" {{ (isset($interviewdetails->interview_outcome) && $interviewdetails->interview_outcome == 'conditional') ? 'selected' : '' }}>Conditional Pass</option>
                                                    </select>
                                                </div> 
                                                <div class="col-md-12 mb-3">
                                                    <label for="interview_remarks" class="form-label">Remarks/Notes</label>
                                                    <textarea id="interview_remarks" name="interview_remarks" class="form-control" rows="4" 
                                                        placeholder="Detailed notes about the interview...">{{ $interviewdetails->interview_remarks ?? '' }}</textarea>
                                                </div>
                                            </div>
                                            @if(!$interviewdetails || !$interviewdetails->interview_date)
                                                <div class="mt-3">
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="bi bi-save me-1"></i> {{ $interviewdetails ? 'Update' : 'Save' }} Interview Details
                                                    </button>
                                                </div>
                                            @endif
                                        </form>
                                    </div>
                                    <form action="{{ route('examdepartmentstore', ['id' => $applicationForm->id]) }}" 
                                        method="POST" enctype="multipart/form-data" id="documentForm">
                                        @csrf
                                        <div class="mt-4">
                                            <label class="form-label fw-semibold">Attach Documents</label>
                                            <div id="file-upload-section">
                                                @if(count($examDocuments) > 0)
                                                    @foreach ($examDocuments as $index => $doc)
                                                        <div class="file-group row mb-3">
                                                            <div class="col-md-5">
                                                                <input type="text" name="document_label[]" class="form-control"
                                                                    placeholder="Document title" value="{{ old('document_label.' . $index, $doc->document_label) }}" required>
                                                            </div>
                                                            <div class="col-md-6">
                                                                @if(!empty($doc->document_name))
                                                                    <div class="d-flex align-items-center">
                                                                        <input type="file" name="document_name[]" class="form-control"
                                                                            @if(Auth::user()->role_id == 16) disabled @endif>
                                                                    </div>
                                                                    <small>
                                                                        View file:
                                                                        <a class="text-decoration-underline text-danger"
                                                                            href="{{ asset('public/examrequiredfiles/' . $doc->document_name) }}"
                                                                            target="_blank">{{ $doc->document_name }}
                                                                        </a>
                                                                    </small>
                                                                @else
                                                                    <input type="file" name="document_name[]" class="form-control"
                                                                        @if(Auth::user()->role_id == 16) disabled @endif>
                                                                @endif
                                                            </div>
                                                            <div class="col-md-1 d-flex align-items-center mb-3">
                                                                @if($index === 0)
                                                                    <button type="button" class="btn btn-info btn-sm add-file-btn me-1">
                                                                        <i class='bx bx-plus'></i>
                                                                    </button>
                                                                    <button type="button" class="btn btn-danger btn-sm remove-btn d-none">
                                                                        <i class='bx bx-minus'></i>
                                                                    </button>
                                                                @else
                                                                    <button type="button" class="btn btn-danger btn-sm remove-btn">
                                                                        <i class='bx bx-minus'></i>
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="file-group row mb-3">
                                                        <div class="col-md-5">
                                                            <input type="text" name="document_label[]" class="form-control"
                                                                placeholder="Document title" required>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <input type="file" name="document_name[]" class="form-control"
                                                                @if(Auth::user()->role_id == 16) disabled @endif>
                                                        </div>
                                                        <div class="col-md-1 d-flex align-items-center mb-3">
                                                            <button type="button" class="btn btn-info btn-sm add-file-btn me-1">
                                                                <i class='bx bx-plus'></i>
                                                            </button>
                                                            {{-- <button type="button" class="btn btn-danger btn-sm remove-btn">
                                                                <i class='bx bx-minus'></i>
                                                            </button> --}}
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        @if($examDocuments->isEmpty() || $examDocuments->whereNull('document_name')->count() == $examDocuments->count())
                                            <button type="submit" class="btn btn-primary btn-sm">Submit</button>
                                        @endif
                                    </form>
                                </div>  
                            @elseif($examDocuments->isNotEmpty())
                                {{-- Interview Details (read-only) --}}
                                {{-- <form class="p-4 border rounded-4 shadow-sm bg-white">
                                    <h4 class="mb-4">📝 Interview Details</h4>
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="interview_date" class="form-label">Interview Date</label>
                                            <input type="date" id="interview_date" class="form-control"
                                                   value="{{ $examDocuments->interview_date ?? '' }}" readonly>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="interview_time" class="form-label">Interview Time</label>
                                            <input type="time" id="interview_time" class="form-control"
                                                   value="{{ $examDocuments->interview_time ?? '' }}" readonly>
                                        </div>
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Interview Panel Members</label>
                                            <select class="form-select select2" multiple disabled>
                                                @foreach ($users as $user)
                                                    <option value="{{ $user->id }}"
                                                        @if(isset($examDocuments) && isset($examDocuments->interviewers) && in_array($user->id, json_decode($examDocuments->interviewers, true)))
                                                            selected
                                                        @endif
                                                    >{{ $user->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Outcome</label>
                                            <select class="form-select select2" disabled>
                                                <option value="" disabled {{ !isset($examDocuments) || !isset($examDocuments->interview_outcome) ? 'selected' : '' }}>Select Outcome</option>
                                                <option value="passed" {{ isset($examDocuments) && $examDocuments->interview_outcome == 'passed' ? 'selected' : '' }}>Passed</option>
                                                <option value="failed" {{ isset($examDocuments) && $examDocuments->interview_outcome == 'failed' ? 'selected' : '' }}>Failed</option>
                                                <option value="conditional" {{ isset($examDocuments) && $examDocuments->interview_outcome == 'conditional' ? 'selected' : '' }}>Conditional Pass</option>
                                            </select>
                                        </div>
                                
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Remarks/Notes</label>
                                            <textarea class="form-control" rows="4" readonly>{{ $examDocuments->interview_remarks ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </form> --}}
                                {{-- Attach Documents (students can submit files, labels readonly, no buttons) --}}
                                {{-- <form action="{{ route('examdepartmentstore', ['id' => $applicationForm->id]) }}" method="POST" enctype="multipart/form-data" class="p-4 mt-4 border rounded-4 shadow-sm bg-white">
                                    @csrf
                                    <label class="form-label fw-semibold">Attach Documents</label>
                                    <div id="file-upload-section">
                                        @if(count($examDocumentsLabels) > 0)
                                        @foreach ($examDocumentsLabels as $index => $documentLabel)
                                            <div class="file-group row mb-3">
                                                <div class="col-md-5">
                                                    @php 
                                                        $labelName = 'document_label.' . $index; 
                                                        $fileNameKey = 'document_name.' . $index;
                                                    @endphp

                                                    <input type="text" name="document_label[]" 
                                                        value="{{ old('document_label.' . $index, $documentLabel) }}"
                                                        class="form-control @error($labelName) is-invalid @enderror" readonly>

                                                    @error($labelName)
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6">
                                                    <span class="text-danger fw-bold">*</span>
                                                    <small class="text-primary">(Allowed files: pdf, doc, docx | Max: 5MB)</small>
                                                    @if(isset($examDocumentsFiles[$index]) && !empty($examDocumentsFiles[$index]))
                                                    <div class="d-flex align-items-center mb-1">
                                                        <input type="file" name="document_name[]" 
                                                            class="form-control @error($fileNameKey) is-invalid @enderror"
                                                            disabled>
                                                    </div>
                                                        <small>
                                                            View file: 
                                                            <a class="text-decoration-underline text-danger" 
                                                                href="{{ asset('public/examrequiredfiles/' . $examDocumentsFiles[$index]) }}" 
                                                                target="_blank">{{ $examDocumentsFiles[$index] }}</a>
                                                        </small>
                                                    @else
                                                        <input type="file" name="document_name[]" 
                                                            class="form-control @error($fileNameKey) is-invalid @enderror">
                                                    @endif
                                                    @error($fileNameKey)
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endforeach
                                        @else
                                            <div class="file-group row mb-3">
                                                <div class="col-md-5">
                                                    <input type="text" name="document_label[]" class="form-control" placeholder="Document title" readonly>
                                                </div>
                                                <div class="col-md-6">
                                                    <input type="file" name="document_name[]" class="form-control">
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    @if($user->role_id == 16)
                                        <div class="mt-3">
                                            <button type="submit" class="btn btn-primary">Submit Documents</button>
                                        </div>
                                    @endif
                                </form> --}}
                                <form action="{{ route('examdepartmentstore', ['id' => $applicationForm->id]) }}"
                                    method="POST" enctype="multipart/form-data" class="p-4 mt-4 border rounded-4 shadow-sm bg-white" id="studentdecoment">
                                    @csrf
                                    <div class="row mb-3">
                                        <div class="col-lg-6">
                                            <label class="form-label fw-semibold">Attach Documents</label>
                                        </div>
                                        <div class="col-lg-6">
                                            <label class="form-label">
                                                <span class="text-danger fw-bold">*</span>
                                                <small class="text-primary">(Allowed files: pdf, doc, docx | Max: 5MB)</small>
                                            </label>
                                        </div>
                                    </div>
                                    @if($examDocuments->count() > 0)
                                        @foreach ($examDocuments as $index => $doc)
                                            <div class="row mb-5">
                                                <input type="hidden" name="id" value="{{ $doc->id }}">
                                                <div class="col-12 col-lg-6">
                                                    <input type="text"
                                                        name="document_label[]"
                                                        value="{{ old('document_label.' . $index, $doc->document_label) }}"
                                                        class="form-control"
                                                        readonly>
                                                </div>
                                                <div class="col-12 col-lg-6">
                                                    @if(!empty($doc->document_name))
                                                        <input type="file" id="document-file" name="document_name[]" class="form-control file-input" accept=".pdf,.doc,.docx">
                                                        <small>
                                                            View file:
                                                            <a class="text-decoration-underline text-danger"
                                                            href="{{ asset('public/examrequiredfiles/' . $doc->document_name) }}"
                                                            target="_blank">{{ $doc->document_name }}</a>
                                                        </small>
                                                    @else
                                                        <input type="file" id="document-file" name="document_name[]" class="form-control file-input" accept=".pdf,.doc,.docx" required>
                                                    @endif
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div class="row mb-5">
                                            <div class="col-12 col-lg-6">
                                                <input type="text" name="document_label[]" class="form-control" placeholder="Document title" readonly>
                                            </div>
                                            <div class="col-12 col-lg-6">
                                                <input type="file" id="document-file" name="document_name[]" class="form-control file-input" accept=".pdf,.doc,.docx">
                                            </div>
                                        </div>
                                    @endif
                                    {{-- <div class="text-end">
                                        <button type="submit" class="btn btn-primary" id="submitBtn" disabled>
                                            Submit Documents
                                        </button>
                                    </div> --}}
                                    @if($examDocuments->where('applicationform_id', $applicationForm->id)->whereNotNull('document_name')->count() == 0)
                                        <div class="text-end">
                                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                                Submit Documents
                                            </button>
                                        </div>
                                    @endif
                                </form>
                            @endif
                            @if ($approvalAtOrderNumber)
                                <div class="container mt-4">
                                    <div class="row p-3 rounded mb-3" style="background-color: rgb(237, 237, 221)">
                                        <h5 class="mb-2 text-success">Approvals For Student Profile</h5>
                                        <div class="col-sm-12">
                                            <form method="POST" action="{{ route('updateapproval', ['id' => $application->id]) }}" onsubmit="showApprovalLoading(event)">
                                                @csrf
                                                @method('PUT')
                                                <div class="row g-3 mb-3">
                                                    <div class="col-md-6 col-xl-4">
                                                        <label class="form-label">Approval Status</label>
                                                        <select name="approval_status" id="approval_status"
                                                            class="form-select form-select-sm" aria-label=".form-select-sm example" required>
                                                            <option selected disabled>Choose Approval</option>
                                                            <option value="1">Recommend</option>
                                                            <option value="0">Reject</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-lg-12">
                                                        <div class="form-group">
                                                            <label for="reason" class="text-capitalized">Reason for this approval</label>
                                                            <textarea name="reason" class="form-control" placeholder="write some text.." required>{{ old('reason') }}</textarea>
                                                            @error('reason')
                                                                <div class="invalid-feedback">
                                                                    {{ $message }}
                                                                </div>
                                                            @enderror
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="float-end">
                                                    <button type="submit" id="submitBtn" class="btn btn-success"><i class='bx bx-check-circle'></i> Submit</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="row mt-3">
                                    <div class="col-sm-12">
                                        <div class="gap-3 float-end">
                                            <a type="button" href="{{ route('managestudentprofile')}}" class="btn btn-secondary"><i class="bx bxs-message-square-x"></i> Back</a>
                                        </div>
                                    </div>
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
    document.getElementById('interviewForm').addEventListener('submit', function(e) {
        let form = this;
        if (form.checkValidity()) {
            let submitBtn = document.getElementById('submitBtn');
            let btnText = document.getElementById('btnText');
            
            submitBtn.disabled = true;
            btnText.innerHTML = `
                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                Scheduling...
            `;
        }
    });
</script>
<script>
    function showApprovalLoading(event) {
        const form = event.target;
        const button = form.querySelector('#submitBtn');

        // Save original button text if not already saved
        if (!button.dataset.originalHtml) {
            button.dataset.originalHtml = button.innerHTML;
        }

        // Disable + show spinner
        button.disabled = true;
        button.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            Sending to Approvals...
        `;
    }
</script>
<script>
    document.getElementById('submitBtn').addEventListener('click', function (event) {
        const approvalStatus = document.getElementById('approval_status').value;
        const reasonField = document.querySelector('textarea[name="reason"]');
        const reasonValue = reasonField.value.trim();
        reasonField.classList.remove('is-invalid');
        const errorMessage = document.querySelector('.reason-error');
        if (errorMessage) {
            errorMessage.remove();
        }
        if (approvalStatus === '0' && reasonValue === '') {
            event.preventDefault();
            reasonField.classList.add('is-invalid');
            const errorDiv = document.createElement('div');
            errorDiv.className = 'reason-error text-danger mt-1';
            errorDiv.innerText = 'Reason is required for rejection.';
            reasonField.parentNode.appendChild(errorDiv);
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const fileUploadSection = document.getElementById('file-upload-section');
        const hasEmployeeId = {{ $hasEmployeeId ? 'true' : 'false' }};

        fileUploadSection.addEventListener('click', function(e) {
            // Add new file input row
            if (e.target.closest('.add-file-btn')) {
                addNewFileRow();
            }

            // Remove file input row
            if (e.target.closest('.remove-btn')) {
                const group = e.target.closest('.file-group');
                group.remove();
                
                // If we deleted the first row, make the new first row show the add button
                const firstRow = fileUploadSection.querySelector('.file-group');
                if (firstRow) {
                    firstRow.querySelector('.remove-btn').classList.add('d-none');
                    firstRow.querySelector('.add-file-btn').classList.remove('d-none');
                }
            }
        });

        function addNewFileRow() {
            const newGroup = document.createElement('div');
            newGroup.className = 'file-group row mb-3';
            const fileDisabledAttr = hasEmployeeId ? 'disabled' : '';

            newGroup.innerHTML = `
                <div class="col-md-5">
                    <input type="text" name="document_label[]" class="form-control" placeholder="Document title" required>
                </div>
                <div class="col-md-6">
                    <input type="file" name="document_name[]" class="form-control" ${fileDisabledAttr}>
                </div>
                <div class="col-md-1 d-flex align-items-center">
                    <button type="button" class="btn btn-danger btn-sm remove-btn mt-2"><i class='bx bx-minus'></i></button>
                </div>
            `;

            fileUploadSection.appendChild(newGroup);
            
            // Hide add button on previous first row
            const addButtons = document.querySelectorAll('.add-file-btn');
            if (addButtons.length > 1) {
                addButtons[0].classList.add('d-none');
            }
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const interviewToggle = document.getElementById('interviewToggle');
        const uploadDocsToggle = document.getElementById('uploadDocsToggle');
        const detailsToggle = document.getElementById('detailsToggle');
        const interviewForm = document.getElementById('interviewForm');
        const documentForm = document.getElementById('documentForm');
        const detailsForm = document.getElementById('detailsForm');

        // Hide all forms initially
        interviewForm.style.display = 'none';
        documentForm.style.display = 'none';
        detailsForm.style.display = 'none';

        interviewToggle.addEventListener('change', function () {
            interviewForm.style.display = this.checked ? 'block' : 'none';
            documentForm.style.display = 'none';
            detailsForm.style.display = 'none';
        });

        uploadDocsToggle.addEventListener('change', function () {
            documentForm.style.display = this.checked ? 'block' : 'none';
            interviewForm.style.display = 'none';
            detailsForm.style.display = 'none';
        });

        detailsToggle.addEventListener('change', function () {
            detailsForm.style.display = this.checked ? 'block' : 'none';
            interviewForm.style.display = 'none';
            documentForm.style.display = 'none';
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.querySelector('#documentForm');
        const submitBtn = form.querySelector('button[type="submit"]');
        const fileInputs = form.querySelectorAll('input[type="file"]');
    
        // Function to check if all file inputs have a file selected
        function checkFilesFilled() {
            let allFilled = true;
            fileInputs.forEach(input => {
                if (!input.value) {
                    allFilled = false;
                }
            });
            submitBtn.disabled = !allFilled;
        }
    
        // Initial check
        checkFilesFilled();
    
        // Add change listeners
        fileInputs.forEach(input => {
            input.addEventListener('change', checkFilesFilled);
        });
    
        // Disable button after submit to prevent double submission
        form.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Submitting...';
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const documentForm = document.getElementById('documentForm');
        const submitBtn = documentForm.querySelector('button[type="submit"]');
        const maxSize = 5 * 1024 * 1024; // 5MB

        // ===== Enable submit button only if label is filled =====
        function checkLabels() {
            let hasValue = false;
            const labelInputs = documentForm.querySelectorAll("input[name='document_label[]']");
            const fileInputs = documentForm.querySelectorAll("input[name='document_name[]']");

            labelInputs.forEach((labelInput, index) => {
                const fileInput = fileInputs[index];

                // File input is disabled if label is empty (unless already disabled by role)
                if (fileInput && fileInput.getAttribute("disabled") === null) {
                    fileInput.disabled = labelInput.value.trim() === "";
                }

                if (labelInput.value.trim() !== "") {
                    hasValue = true;
                }
            });

            submitBtn.disabled = !hasValue;
        }

        checkLabels();

        documentForm.addEventListener("input", function(e) {
            if (e.target.name === "document_label[]") {
                checkLabels();
            }
        });

        // ===== Validate files before submit =====
        documentForm.addEventListener('submit', function(e) {
            const fileInputs = documentForm.querySelectorAll('input[name="document_name[]"]');
            let isValid = true;

            fileInputs.forEach(input => {
                if (!input.disabled) {
                    if (input.files.length > 0) {
                        const file = input.files[0];
                        if (file.size > maxSize) {
                            isValid = false;
                            alert(`"${file.name}" exceeds 5MB. Please upload files 5MB or smaller.`);
                        }
                    } else {
                        isValid = false;
                        alert('Please upload all required files.');
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
            }
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const fileInputs = document.querySelectorAll(".file-input");
        // const submitBtn = document.getElementById("submitBtn");
        function validateFiles() {
            let valid = false;

            fileInputs.forEach(input => {
                if (input.files.length > 0) {
                    const file = input.files[0];
                    const allowedTypes = ["application/pdf",
                        "application/msword",
                        "application/vnd.openxmlformats-officedocument.wordprocessingml.document"];
                    const maxSize = 5 * 1024 * 1024;

                    if (allowedTypes.includes(file.type) && file.size <= maxSize) {
                        valid = true;
                    } else {
                        alert("Only PDF, DOC, DOCX files are allowed and must be less than 5 MB.");
                        input.value = "";
                        valid = false;
                    }
                }
            });
            // submitBtn.disabled = !valid;
        }
        fileInputs.forEach(input => {
            input.addEventListener("change", validateFiles);
        });
    });
</script>
@endsection
