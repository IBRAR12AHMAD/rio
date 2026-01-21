
//     document.getElementById("declaration_date").value = new Date().toISOString().split('T')[0];


//     function previewImage(event) {
//         const fileInput = event.target;
//         const preview = document.getElementById('student_picture_preview');
//         const link = document.getElementById('student_picture_link');
//         const errorElement = document.getElementById('student_picture_error');

//         if (fileInput.files && fileInput.files[0]) {
//             const file = fileInput.files[0];
//             if (file.size > 2 * 1024 * 1024) { 
//                 errorElement.textContent = 'File size must not exceed 2MB.';
//                 errorElement.style.display = 'block';
//                 fileInput.value = '';
//                 preview.src = '';
//                 preview.style.display = 'none';
//                 link.style.display = 'none';
//                 return;
//             }
//             const validExtensions = ['image/jpeg', 'image/png', 'image/jpg'];
//             if (!validExtensions.includes(file.type)) {
//                 errorElement.textContent = 'Invalid file type. Allowed types are: jpeg, png, jpg.';
//                 errorElement.style.display = 'block';
//                 fileInput.value = ''; 
//                 preview.src = '';
//                 preview.style.display = 'none';
//                 link.style.display = 'none';
//                 return;
//             }
//             const reader = new FileReader();
//             reader.onload = function (e) {
//                 preview.src = e.target.result;
//                 preview.style.display = 'block';
//                 link.href = e.target.result;
//                 link.style.display = 'inline-block';
//                 errorElement.textContent = '';
//                 errorElement.style.display = 'none';
//             };
//             reader.readAsDataURL(file);
//         } else {
//             preview.src = '';
//             preview.style.display = 'none';
//             link.style.display = 'none';
//         }
//     }

//     document.addEventListener('DOMContentLoaded', function () {
//         const isPakistaniStudent = window.isPakistaniStudent;
//         const isInternationalStudent = window.isInternationalStudent;
    
//         function validatePhoneNumber(input, errorElementId) {
//             const phoneNumber = input.value;
//             const errorElement = document.getElementById(errorElementId);
//             input.value = input.value.replace(/[^0-9+]/g, '');
    
//             if (phoneNumber.length > 13) {
//                 input.value = phoneNumber.substring(0, 13);
//                 errorElement.textContent = '';
//             } else if (phoneNumber.length < 13) {
//                 if (isPakistaniStudent) {
//                     errorElement.textContent = 'Phone number must start with +92 and be exactly 13 digits.';
//                 } else if (isInternationalStudent) {
//                     errorElement.textContent = 'Please enter a correct phone number with your country code.';
//                 }
//                 setTimeout(() => errorElement.textContent = '', 1000);
//             } else if (isPakistaniStudent && !phoneNumber.startsWith('+92')) {
//                 errorElement.textContent = 'Phone number must start with +92 and be exactly 13 digits.';
//                 setTimeout(() => errorElement.textContent = '', 1000);
//             } else {
//                 errorElement.textContent = '';
//             }
//         }
    
//         function validatePhoneNumberOnBlur(input, errorElementId) {
//             const phoneNumber = input.value;
//             const errorElement = document.getElementById(errorElementId);
    
//             if (phoneNumber.length < 13 || (isPakistaniStudent && !phoneNumber.startsWith('+92'))) {
//                 errorElement.textContent = 'Incorrect phone number. Please ensure it starts with the correct country code and follows the international format (E.164).';
//             } else {
//                 errorElement.textContent = '';
//             }
//         }
    
//         const phoneInputs = [
//             { id: 'gsm_phone', errorId: 'gsm_phone_error' },
//             { id: 'mobile_phone', errorId: 'mobile_phone_error' },
//         ];
    
//         phoneInputs.forEach(({ id, errorId }) => {
//             const input = document.getElementById(id);
//             if (input) {
//                 input.addEventListener('input', () => validatePhoneNumber(input, errorId));
//                 input.addEventListener('blur', () => validatePhoneNumberOnBlur(input, errorId));
//             }
//         });
//     });

//     $(document).ready(function () {
//         const csrfToken = $('meta[name="csrf-token"]').attr('content');
    
//         $('#country').on('change', function () {
//             const countryId = $(this).val();
//             if (countryId) {
//                 $.ajax({
//                     url: window.fetchStateUrl,
//                     type: 'POST',
//                     headers: { 'X-CSRF-TOKEN': csrfToken },
//                     data: { country_id: countryId },
//                     success: function (states) {
//                         $('#state').empty().append('<option selected disabled>- Select State/Province -</option>');
//                         states.forEach(state => {
//                             $('#state').append(`<option value="${state.id}">${state.name}</option>`);
//                         });
//                         $('#state').prop('disabled', false);
//                         $('#city').empty().append('<option selected disabled>- Select City -</option>').prop('disabled', true);
//                     }
//                 });
//             }
//         });
    
//         $('#state').on('change', function () {
//             const stateId = $(this).val();
//             if (stateId) {
//                 $.ajax({
//                     url: window.fetchCityUrl,
//                     type: 'POST',
//                     headers: { 'X-CSRF-TOKEN': csrfToken },
//                     data: { state_id: stateId },
//                     success: function (cities) {
//                         $('#city').empty().append('<option selected disabled>- Select City -</option>');
//                         cities.forEach(city => {
//                             $('#city').append(`<option value="${city.id}">${city.city_name}</option>`);
//                         });
//                         $('#city').prop('disabled', false);
//                     }
//                 });
//             }
//         });
//     });


//     document.addEventListener('DOMContentLoaded', function () {
//         const today = new Date().toISOString().split('T')[0];
//         document.getElementById('visit_date').setAttribute('max', today);
//     });
    
//     function validateEmails() {
//         const universityEmail = document.getElementById('university_email');
//         const alternativeEmail = document.getElementById('alternative_email');
//         const universityEmailError = document.getElementById('university_email_error');
//         const alternativeEmailError = document.getElementById('alternative_email_error');

//         let hasError = false;
//         universityEmailError.style.display = 'none';
//         alternativeEmailError.style.display = 'none';
//         if (universityEmail.value.trim() === '' || alternativeEmail.value.trim() === '') {
//             return;
//         }
//         if (universityEmail.value.trim() === alternativeEmail.value.trim()) {
//             universityEmailError.textContent = "University email and alternative email must be different.";
//             universityEmailError.style.display = 'block';
//             alternativeEmailError.textContent = "University email and alternative email must be different.";
//             alternativeEmailError.style.display = 'block';
//             hasError = true;
//         }
//         const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
//         if (!emailPattern.test(universityEmail.value.trim())) {
//             universityEmailError.textContent = "Enter a valid university email address.";
//             universityEmailError.style.display = 'block';
//             hasError = true;
//         }
//         if (!emailPattern.test(alternativeEmail.value.trim())) {
//             alternativeEmailError.textContent = "Enter a valid alternative email address.";
//             alternativeEmailError.style.display = 'block';
//             hasError = true;
//         }
//         const submitButton = document.querySelector('button[type="submit"]');
//         if (submitButton) {
//             submitButton.disabled = hasError;
//         }
//     }
//     document.querySelectorAll('input[type="file"]').forEach((input) => {
//         input.addEventListener("change", function () {
//             const maxFileSize = 5 * 1024 * 1024;
//             const file = this.files[0];
//             clearInputError(this);

//             if (file && file.size > maxFileSize) {
//                 const errorMessage = document.createElement("div");
//                 errorMessage.classList.add("text-danger", "error-message");
//                 errorMessage.innerText = `The file "${file.name}" exceeds the maximum size of 5MB.`;
//                 this.classList.add("is-invalid");
//                 this.closest(".col-12").appendChild(errorMessage);
//                 this.value = "";
//             } else {
//                 this.classList.remove("is-invalid");
//             }
//         });
//     });
//     function clearInputError(input) {
//         const errorMessage = input.closest(".col-12").querySelector(".error-message");
//         if (errorMessage) {
//             errorMessage.remove();
//         }
//         input.classList.remove("is-invalid");
//     }


//     function toggleDisabilityDetails() {
//         const yesOption = document.getElementById('disability_status_yes');
//         const detailsSection = document.getElementById('disabilityDetails');

//         if (yesOption.checked) {
//             detailsSection.style.display = 'block';
//         } else {
//             detailsSection.style.display = 'none';
//         }
//     }
//     document.addEventListener("DOMContentLoaded", toggleDisabilityDetails);


//     document.addEventListener("DOMContentLoaded", function () {
//         const cnicInput = document.getElementById("parent_cnic");
//         const errorMessage = document.getElementById("cnic-error");

//         cnicInput.addEventListener("input", function () {
//             this.value = this.value.replace(/\D/g, '');
//             if (this.value.length > 13) {
//                 this.value = this.value.slice(0, 13);
//             }
//             if (this.value.length === 13) {
//                 errorMessage.style.display = "none";
//             } else {
//                 errorMessage.style.display = "block";
//             }
//         });
//     });

// ////////////////////// Passport section //////////////////////

//     document.addEventListener("DOMContentLoaded", function () {
//         let passportYes = document.getElementById("passport_yes");
//         let passportNo = document.getElementById("passport_no");
//         let passportFields = document.getElementById("passportFields");
//         let passportReceiptField = document.getElementById("passportReceiptField");
//         let passportReceiptInput = document.querySelector("input[name='passport_receipt']");
//         let hiddenPassport = document.getElementById("hidden_has_passport");
//         let form = document.getElementById("step5-form");

//         function toggleFields() {
//             if (passportYes.checked) {
//                 passportFields.style.display = "block";
//                 passportReceiptField.style.display = "none";
//                 setRequired(true, false);
//             } else if (passportNo.checked) {
//                 passportFields.style.display = "none";
//                 passportReceiptField.style.display = "block";
//                 setRequired(false, true);
//             } else {
//                 passportFields.style.display = "none";
//                 passportReceiptField.style.display = "none";
//                 setRequired(false, false);
//             }
//         }

//         function setRequired(passportRequired, receiptRequired) {
//             document.querySelector("input[name='passport_number']").toggleAttribute("required", passportRequired);
//             document.querySelector("input[name='pas_isu_date']").toggleAttribute("required", passportRequired);
//             document.querySelector("input[name='pas_exp_date']").toggleAttribute("required", passportRequired);
//             document.querySelector("select[name='country_of_issuance']").toggleAttribute("required", passportRequired);
//             document.querySelector("textarea[name='province_issuance']").toggleAttribute("required", passportRequired);
//             document.querySelector("textarea[name='embassy_visa']").toggleAttribute("required", passportRequired);

//             if (!document.querySelector(".text-danger.text_decoration_underline")) {
//                 passportReceiptInput.toggleAttribute("required", receiptRequired);
//             }
//         }

//         passportReceiptInput.addEventListener("change", function () {
//             if (passportReceiptInput.files.length > 0) {
//                 passportReceiptInput.removeAttribute("required");
//             } else {
//                 passportReceiptInput.setAttribute("required", "true");
//             }
//         });

//         function setHiddenValue() {
//             if (passportYes.checked) {
//                 hiddenPassport.value = "Yes";
//             } else if (passportNo.checked) {
//                 hiddenPassport.value = "No";
//             } else {
//                 hiddenPassport.value = "";
//             }
//         }

//         form.addEventListener("submit", function (event) {
//             if (!passportYes.checked && !passportNo.checked) {
//                 hiddenPassport.value = "";
//             }
//         });

//         let storedValue = "{{ old('has_passport', $application->has_passport) }}";
//         if (storedValue === "Yes") {
//             passportYes.checked = true;
//         } else if (storedValue === "No") {
//             passportNo.checked = true;
//         }

//         toggleFields();
//         passportYes.addEventListener("change", toggleFields);
//         passportNo.addEventListener("change", toggleFields);
//         passportYes.addEventListener("change", setHiddenValue);
//         passportNo.addEventListener("change", setHiddenValue);
//     });

// ////////////////////// disablity description //////////////////////

//     function toggleDisabilityDetails() {
//         const yesOption = document.getElementById('disability_status_yes');
//         const detailsSection = document.getElementById('disabilityDetails');
//         const descriptionField = document.getElementById('disability_description');
//         if (yesOption.checked) {
//             detailsSection.style.display = 'block';
//             descriptionField.setAttribute('required', 'required');
//         } else {
//             detailsSection.style.display = 'none';
//             descriptionField.removeAttribute('required');
//         }
//     }
//     document.addEventListener("DOMContentLoaded", toggleDisabilityDetails);

// ////////////////////// Language Proficiency test //////////////////////

//     function toggleLanguageProficiencyTest() {
//         var yesOption = document.getElementById("proficiency_test_yes");
//         var scoreInputContainer = document.getElementById("score_input_container");
//         var fileUploadContainer = document.getElementById("language_proficiency_letter_container");

//         if (yesOption.checked) {
//             scoreInputContainer.style.display = "block";
//             fileUploadContainer.style.display = "block";
//         } else {
//             scoreInputContainer.style.display = "none";
//             fileUploadContainer.style.display = "none";
//         }
//     }
//     document.addEventListener("DOMContentLoaded", function() {
//         toggleLanguageProficiencyTest();
//     });

// ////////////////////// medical condition input container //////////////////////

//     function toggleMedicalConditionInput() {
//         var yesOption = document.getElementById("medical_conditions_yes");
//         var inputContainer = document.getElementById("medical_condition_input_container");

//         if (yesOption.checked) {
//             inputContainer.style.display = "block";
//         } else {
//             inputContainer.style.display = "none";
//         }
//     }
//     document.addEventListener("DOMContentLoaded", function() {
//         toggleMedicalConditionInput();
//     });

// ////////////////////// psychological details //////////////////////

//     function toggleTextarea() {
//         const yesOption = document.querySelector('input[name="psychological_support"][value="yes"]');
//         const noOption = document.querySelector('input[name="psychological_support"][value="no"]');
//         const textareaDiv = document.getElementById('psychological_details');
//         const textarea = document.getElementById('psychological_details_textarea');

//         if (yesOption.checked) {
//             textareaDiv.style.display = 'block';
//             textarea.setAttribute('required', 'required');
//         } else if (noOption.checked) {
//             textareaDiv.style.display = 'none';
//             textarea.removeAttribute('required');
//             textarea.value = '';
//         }
//     }
//     document.addEventListener('DOMContentLoaded', function () {
//         toggleTextarea();
//     });

// ////////////////////// accommodation details textarea //////////////////////

//     function toggleAccommodationDetails() {
//         let accommodationYes = document.querySelector('input[name="accommodation_in_pak"][value="yes"]').checked;
//         let detailsDiv = document.getElementById("accommodation_details");
        
//         if (accommodationYes) {
//             detailsDiv.style.display = "block";
//         } else {
//             detailsDiv.style.display = "none";
//             document.getElementById("accommodation_details_textarea").value = "";
//         }
//     }
//     document.addEventListener("DOMContentLoaded", function() {
//         toggleAccommodationDetails();
//     });
