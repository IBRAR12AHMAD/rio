
    function previewImage(event) {
        const fileInput = event.target;
        const preview = document.getElementById('student_picture_preview');
        const link = document.getElementById('student_picture_link');
        const errorElement = document.getElementById('student_picture_error');

        if (fileInput.files && fileInput.files[0]) {
            const file = fileInput.files[0];
            if (file.size > 2 * 1024 * 1024) { 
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
    document.addEventListener('DOMContentLoaded', function () {
        const today = new Date().toISOString().split('T')[0];
        document.getElementById('visit_date').setAttribute('max', today);
    });
    ///////////////////////////////// End Address section ///////////////////////////

    document.querySelectorAll('input[type="file"]').forEach((input) => {
        input.addEventListener("change", function () {
            const maxFileSize = 5 * 1024 * 1024;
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
    function clearInputError(input) {
        const errorMessage = input.closest(".col-12").querySelector(".error-message");
        if (errorMessage) {
            errorMessage.remove();
        }
        input.classList.remove("is-invalid");
    }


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


       ////////////////////////////// CONTROL RADIO BUTTON OF PASSPORT SECTION //////////////////////////////

    document.addEventListener("DOMContentLoaded", function () {
        const passportYes = document.getElementById("passport_yes");
        const passportNo = document.getElementById("passport_no");
        const passportDetails = document.getElementById("passportDetails");
        const passportReceiptField = document.getElementById("passportReceiptField");
        const passportReceiptInput = document.querySelector('input[name="passport_receipt"]');
        const noSelectionMessage = document.getElementById("noSelectionMessage");

        function togglePassportFields() {
            let selectedValue = document.querySelector('input[name="has_passport"]:checked')?.value;

            if (!selectedValue) {
                noSelectionMessage.style.display = "block";
                passportDetails.style.display = "none";
                passportReceiptField.style.display = "none";
            } else {
                noSelectionMessage.style.display = "none";

                if (selectedValue === "Yes") {
                    passportDetails.style.display = "block";
                    passportReceiptField.style.display = "none";
                    clearPassportReceiptField();
                } else {
                    passportDetails.style.display = "none";
                    passportReceiptField.style.display = "block";
                    clearPassportDetailsFields();
                }
            }
        }

        function clearPassportDetailsFields() {
            document.querySelector('input[name="passport_number"]').value = "";
            document.querySelector('input[name="pas_isu_date"]').value = "";
            document.querySelector('input[name="pas_exp_date"]').value = "";
            document.querySelector('select[name="country_of_issuance"]').selectedIndex = 0;
            document.querySelector('textarea[name="province_issuance"]').value = "";
            document.querySelector('textarea[name="embassy_visa"]').value = "";
        }

        function clearPassportReceiptField() {
            if (passportReceiptInput) {
                passportReceiptInput.value = "";
            }
        }

        togglePassportFields();

        passportYes.addEventListener("change", togglePassportFields);
        passportNo.addEventListener("change", togglePassportFields);
    });

   ////////////////////////////// CNIC VALIDATION ONLY    //////////////////////////////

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

   ////////////////////////////// disablity description handel    //////////////////////////////

    function toggleDisabilityDetails() {
        var yesOption = document.getElementById("disability_status_yes");
        var disabilityDetails = document.getElementById("disabilityDetails");
        var disabilityDescription = document.getElementById("disability_description");
 
        if (yesOption.checked) {
            disabilityDetails.style.display = "block";
            disabilityDescription.setAttribute("required", "required");
        } else {
            disabilityDetails.style.display = "none";
            disabilityDescription.removeAttribute("required");
            disabilityDescription.value = '';
        }
    }
    document.addEventListener("DOMContentLoaded", function() {
        toggleDisabilityDetails();
    });

   ///////////////////////////// Language Proficiency test    //////////////////////////////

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

    ////////////////////////////// medical condition input container //////////////////////////////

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

   ////////////////////////////// fixed current date    //////////////////////////////
    document.addEventListener("DOMContentLoaded", function() {
        const declarationDateInput = document.getElementById("declaration_date");
        if (!declarationDateInput.value) {
            const today = new Date().toISOString().split('T')[0];
            declarationDateInput.value = today;
            document.getElementById("declaration_date_hidden").value = today;
        }
    });

    ////////////////////////////// psychological details    //////////////////////////////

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

    ////////////////////////////// accommodation details textarea    //////////////////////////////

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
