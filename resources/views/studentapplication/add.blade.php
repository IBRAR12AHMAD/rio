@extends('layouts.backend.app')
@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <div class="row mb-3">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Create Student Application</h4>
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="javascript:void(0);" style="color: #505d69; text-decoration: none !important;">Dashboard</a>
                        </li>
                        <li>
                            <span class="mx-2"><a href="javascript:void(0);"><i class="bx bx-home-alt"></a></i></span>student application
                        </li>
                    </ol>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xl-12">
                <div class="card">
                    <div class="card-header">
                        <h5>Create Student Application</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('storestudentapplication') }}" class="g-3 app-form" id="form-validation">
                            @csrf
                            <div class="row">
                                @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">University Name</label>
                                            <select name="university_id" class="form-select form-control select2" id="university-select">
                                                <option selected disabled>- Select University -</option>
                                                @foreach ($universities as $university)
                                                    <option value="{{ $university->id }}">{{ $university->university_name }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">University Name</label>
                                            <select name="university_id" class="form-select form-control select2" id="university-select">
                                                <option selected disabled>- Select University -</option>
                                                @foreach ($inbounduniversity as $university)
                                                    <option value="{{ $university->id }}">{{ $university->name }}</option>
                                                @endforeach
                                            </select>
                                            <span class="text-danger">{{ $errors->first('university_id') }}</span>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Department Name</label>
                                        <select name="department_id" class="form-select form-select select2" id="department-select">
                                            <option selected disabled>- Select Department -</option>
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
                                        </select>
                                        <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-3">
                                    <div class="col-sm-12">
                                        <label for="define_eligibility_criteria" class="form-label" style="display: none;" id="criteria-label">Eligibility Criteria For This Program</label>
                                        <textarea name="define_eligibility_criteria" rows="5" class="form-control" readonly style="display: none;" id="criteria-textarea"></textarea>
                                    </div>
                                </div>
                            </div>
                            @if (Auth::user()->StudentNo || Auth::user()->satellite_student)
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
                                    <div class="col-md-5">
                                        <label class="form-label fw-bold">Selected Courses</label>
                                        <div class="border border-danger shadow-sm p-2 rounded" style="height: 200px; overflow-y: auto;">
                                            <input type="text" id="selectedCourseSearch" class="form-control mb-2" placeholder="Search for a selected course..." onkeyup="filterCourses('selectedCourseSearch', 'selectedCourses')">
                                            <select id="selectedCourses" name="course_id[]" class="form-select border-0 @error('course_id') is-invalid @enderror" multiple style="height: 140px; overflow-y: auto;">
                                                
                                            </select>
                                        </div>
                                        @error('course_id')
                                            <span id="courseError" class="text-danger">{{ $message }}</span>
                                        @enderror
                                        <span id="courseError" class="text-danger" style="display: none;"></span>
                                    </div>
                                </div>
                            @endif
                            <div class="col-12">
                                <div class="text-end">
                                    <button type="submit" class="btn btn-success btn-sm" id="submitBtn" style="display: none;"><i class="bx bx-check-circle"></i> Submit</button>
                                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.location='{{ route('managestudentapplication') }}'"><i class="bx bxs-message-square-x"></i> Cancel</button>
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
            const form = document.getElementById("form-validation");
            const submitBtn = document.getElementById("submitBtn");

            if (form && submitBtn) {
                form.addEventListener("submit", function () {
                    if (!submitBtn.dataset.originalHtml) {
                        submitBtn.dataset.originalHtml = submitBtn.innerHTML;
                    }

                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                        <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                        Creating Application...
                    `;
                });
            }
        });
    </script>
    <script>
        $(document).ready(function () {
            $('form').on('submit', function (e) {
                let userType = "{{ Auth::user()->StudentNo || Auth::user()->satellite_student ? 'student' : (Auth::user()->ExtStudentNo ? 'ext_student' : '') }}";
                if (userType === 'student') {
                    let selectedCourses = $('#selectedCourses option').map(function () {
                        return $(this).val();
                    }).get();

                    if (selectedCourses.length === 0) {
                        $('#courseError').text('Please select at least one course.').show();
                        e.preventDefault();
                        return false;
                    } else {
                        $('#courseError').hide();
                    }
                    selectedCourses.forEach(function (courseId) {
                        $('<input>').attr({
                            type: 'hidden',
                            // name: 'course_id[]',
                            value: courseId
                        }).appendTo('form');
                    });
                }
        });
        function filterCourses(searchId, listId) {
            let searchValue = document.getElementById(searchId).value.toLowerCase();
            let options = document.getElementById(listId).options;

            for (let i = 0; i < options.length; i++) {
                let courseText = options[i].text.toLowerCase();
                options[i].style.display = courseText.includes(searchValue) ? "" : "none";
            }
        }
        $('select[name="university_id"]').on('change', function () {
                let universityId = $(this).val();
                let userType = "{{ Auth::user()->StudentNo || Auth::user()->satellite_student ? 'student' : (Auth::user()->ExtStudentNo ? 'ext_student' : '') }}"; 

                if (universityId) {
                    $.ajax({
                        url: "{{ route('getDepartments') }}",
                        type: "POST",
                        data: {
                            university_id: universityId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (data) {
                            let departmentDropdown = $('select[name="department_id"]');
                            departmentDropdown.empty();
                            departmentDropdown.append('<option selected disabled>- Select Department -</option>');

                            $.each(data, function (key, dept) {
                                let departmentName = userType === 'student' ? dept.department_name : dept.name;
                                departmentDropdown.append('<option value="' + dept.id + '">' + departmentName + '</option>');
                            });
                        }
                    });
                } else {
                    $('select[name="department_id"]').empty().append('<option selected disabled>- Select Department -</option>');
                }
            });
        });
        $(document).ready(function () {
            $('select[name="department_id"]').on('change', function () {
                let departmentId = $(this).val();
                let userType = "{{ Auth::user()->StudentNo || Auth::user()->satellite_student ? 'student' : (Auth::user()->ExtStudentNo ? 'ext_student' : '') }}"; 

                if (departmentId) {
                    $.ajax({
                        url: "{{ route('getPrograms') }}",
                        type: "POST",
                        data: {
                            department_id: departmentId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (data) {
                            let programDropdown = $('select[name="program_id"]');
                            programDropdown.empty();
                            programDropdown.append('<option selected disabled>- Select Program -</option>');

                            $.each(data, function (key, program) {
                                let programName = userType === 'student' ? program.prog_name : program.name;
                                programDropdown.append('<option value="' + program.id + '">' + programName + '</option>');
                            });
                        }
                    });
                } else {
                    $('select[name="program_id"]').empty().append('<option selected disabled>- Select Program -</option>');
                }
            });
        });
        $(document).ready(function () {
            $('select[name="program_id"]').on('change', function () {
                let programId = $(this).val();
                let userType = "{{ Auth::user()->StudentNo || Auth::user()->satellite_student ? 'student' : (Auth::user()->ExtStudentNo ? 'ext_student' : '') }}";

                if (programId) {
                    $.ajax({
                        url: "{{ route('getcoursesbyprogram') }}",
                        type: "POST",
                        data: {
                            program_id: programId,
                            user_type: userType,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (data) {
                            let courseList = $('#courseList');
                            let selectedCourses = $('#selectedCourses');
                            
                            courseList.empty();
                            selectedCourses.empty();

                            $.each(data, function (key, course) {
                                courseList.append('<option value="' + course.id + '">' + course.course_name + '</option>');
                            });

                            $('#course-selection-section').show();
                        },
                    });
                } else {
                    $('#courseList').empty();
                    $('#selectedCourses').empty();
                    $('#course-selection-section').hide();
                }
            });
        });
        $(document).ready(function () {
            const submitButton = $('.btn-success');
            const eligibilityError = $('.eligibility-error');
            const criteriaTextarea = $('#criteria-textarea');
            const criteriaLabel = $('#criteria-label');
            const courseSelectionSection = $('#course-selection-section');
            const courseList = $('#courseList');
            const selectedCourses = $('#selectedCourses');
            const addSelection = $('#addSelection');
            const removeSelected = $('#removeSelected');
            const clearAll = $('#clearAll');

            let selectedCourseIds = [];

            submitButton.hide();
            eligibilityError.hide();
            criteriaTextarea.hide();
            criteriaLabel.hide();
            courseSelectionSection.hide();

            $('select[name="program_id"]').on('change', function () {
                const programId = $(this).val();
                console.log("Program selected: ", programId);

                if (programId) {
                    $.ajax({
                        url: "{{ route('validateCgpa') }}",
                        type: "POST",
                        data: {
                            id: programId,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (response) {
                            console.log("AJAX response received: ", response);
                            if (response.eligible) {
                                Swal.fire({
                                    icon: "success",
                                    title: "Congratulations!",
                                    text: "You are eligible for this program.",
                                    confirmButtonText: "OK"
                                }).then((result) => {
                                    if (result.isConfirmed) {
                                        criteriaTextarea.show().val(response.criteria || 'No eligibility criteria defined for this program.');
                                        criteriaLabel.show();
                                        submitButton.show();
                                        courseSelectionSection.show();
                                        courseList.empty();
                                        selectedCourses.empty();
                                        selectedCourseIds = [];
                                        $.each(response.courses, function (key, course) {
                                            courseList.append('<option value="' + course.id + '">' + course.course_name + '</option>');
                                        });

                                        updateSelectedCourseIds();
                                    }
                                });
                            } else {
                                const requiredCgpaMessage = response.required_cgpa
                                    ? `The required CGPA for this program is ${response.required_cgpa}.`
                                    : '';

                                criteriaTextarea.show().val(response.criteria || 'No eligibility criteria defined for this program.');
                                criteriaLabel.show();
                                submitButton.hide();
                                eligibilityError.text(`${response.message} ${requiredCgpaMessage}`).show();
                                courseSelectionSection.hide();
                                courseList.empty();
                                selectedCourses.empty();
                                selectedCourseIds = [];

                                Swal.fire({
                                    icon: "error",
                                    title: "Oops...",
                                    text: `${response.message} ${requiredCgpaMessage}`,
                                    confirmButtonText: "OK"
                                });
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error("AJAX error: ", error);
                            submitButton.hide();
                            eligibilityError.text("An error occurred while validating your eligibility.").show();
                            courseSelectionSection.hide();
                            courseList.empty();
                            selectedCourses.empty();
                            selectedCourseIds = [];

                            Swal.fire({
                                icon: "error",
                                title: "Oops...",
                                text: "An error occurred while validating your eligibility.",
                                confirmButtonText: "OK"
                            });
                        }
                    });
                } else {
                    console.log("No program selected.");
                    submitButton.hide();
                    criteriaTextarea.hide().val('');
                    criteriaLabel.hide();
                    courseSelectionSection.hide();
                    courseList.empty();
                    selectedCourses.empty();
                    selectedCourseIds = [];
                }
            });
            addSelection.on('click', function () {
                $('#courseList option:selected').each(function () {
                    const courseId = $(this).val();
                    const courseName = $(this).text();
                    selectedCourses.append('<option value="' + courseId + '">' + courseName + '</option>');
                    $(this).remove();

                    selectedCourseIds.push(courseId);
                    updateSelectedCourseIds();
                });
            });

            removeSelected.on('click', function () {
                $('#selectedCourses option:selected').each(function () {
                    const courseId = $(this).val();
                    const courseName = $(this).text();

                    courseList.append('<option value="' + courseId + '">' + courseName + '</option>');
                    $(this).remove();

                    selectedCourseIds = selectedCourseIds.filter(id => id !== courseId);
                    updateSelectedCourseIds();
                });
            });

            clearAll.on('click', function () {
                $('#selectedCourses option').each(function () {
                    const courseId = $(this).val();
                    const courseName = $(this).text();
                    courseList.append('<option value="' + courseId + '">' + courseName + '</option>');
                });

                selectedCourses.empty();
                selectedCourseIds = [];
                updateSelectedCourseIds();
            });
            function updateSelectedCourseIds() {
                console.log("Selected Course IDs:", selectedCourseIds);
            }
        });
    </script>
    <script>
        document.getElementById("addSelection").addEventListener("click", function() {
            let courseList = document.getElementById("courseList");
            let selectedCourses = document.getElementById("selectedCourses");

            Array.from(courseList.selectedOptions).forEach(option => {
                selectedCourses.appendChild(option);
            });
        });
        document.getElementById("removeSelected").addEventListener("click", function() {
            let courseList = document.getElementById("courseList");
            let selectedCourses = document.getElementById("selectedCourses");

            Array.from(selectedCourses.selectedOptions).forEach(option => {
                courseList.appendChild(option);
            });
        });
        document.getElementById("clearAll").addEventListener("click", function() {
            let courseList = document.getElementById("courseList");
            let selectedCourses = document.getElementById("selectedCourses");

            Array.from(selectedCourses.options).forEach(option => {
                courseList.appendChild(option);
            });
        }); 
    </script>
@endsection