/////// OPEN MODEL FOR Permission ///////////
function openPermissionModel(siteurl , id){
    $('#manage_permission').modal('toggle');
    $('#manage_permission').modal('show');
    $("#role_id").val(id);
    roleHasPermission(siteurl ,id);
}

////////////////////// CHANGE & SAVE PERMISSION ///////////////////
function roleHasPermission(siteurl, id){
    jQuery.ajaxSetup({
        headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });     
    $.ajax({
        type: "POST",
        url: siteurl,
        data: {
            id: id,
        },
        //   method: 'POST', //Post method,
        //   dataType: 'json',
        success: function(response){
            console.log(response)
            $('#permissiontable').html(response);
        }
    });
}
////////////////////// CHANGE & SAVE PERMISSION ///////////////////
function changePermission(siteurl,module_id,permission_name,unique_id){
    jQuery.ajaxSetup({
        headers: {
                'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
        }
    });
    const id = $("#role_id").val();
    if($("#checkbox"+unique_id).is(":checked")){
        var checked = 1;      
    } else if($("#checkbox"+unique_id).is(":not(:checked)")){            
        var checked = 0;      
    }         
    $.ajax({
        type: "POST",
        url: siteurl,
        data: {
            id: id,
            module_id: module_id,
            permission_name: permission_name,
            checked: checked,
        }
    });
}


// /////////// Permalink ////////////
function creat_link() {
    var res = $("#name").val();
    res = res.toLowerCase();
    res = res.replace(/ /gi, '-');
    $("#permalink").val(res);
}

//////////////////////   //// Menu Template //////////////////////////
function menus(url){
   
    var menutitle =$("#name").val();
    var menutitlearray= menutitle.split(' ');
    var menutitlestring= menutitlearray.join('-');
    // alert(menutitlearray[0].toLowerCase());
    if(menutitlearray[0].toLowerCase() === 'manage'){
        $("#menudescription").val(url+'/'+menutitlestring.charAt(0).toLowerCase()+ menutitlestring.toLowerCase().slice(1));
    }else{
        $("#menudescription").val(url+'/manage-'+menutitlestring.charAt(0).toLowerCase()+ menutitlestring.slice(1));
    }

}
////////////////// change URL ///////////////////
function changeurl(siteurl){

    var oldurl = $("#old_url").val();
    var newurl = $("#new_url").val();

		jQuery.ajaxSetup({
			headers: {
					'X-CSRF-TOKEN': jQuery('meta[name="csrf-token"]').attr('content')
			}
		});

$.ajax({

    type: "POST",
    url: siteurl,
    data: {

        oldurl: oldurl,
        newurl: newurl,
    },
    // method: 'POST', //Post method,
    // dataType: 'json',
    success: function(response) {

        alert("URL changes successfully");
        location.reload();

    }

});
}
///////////////////// Password and Confirm Password Validation ////////////////////////////
document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const passwordError = document.getElementById('passwordError');
    const confirmPasswordError = document.getElementById('confirmPasswordError');

    // Toggle Password Visibility
    function toggleVisibility(input, icon) {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        icon.classList.toggle('bx-hide');
        icon.classList.toggle('bx-show');
    }

    document.querySelector('#show_hide_password a').addEventListener('click', function (event) {
        event.preventDefault();
        toggleVisibility(password, this.querySelector('i'));
    });

    document.querySelector('#show_hide_password_confirmation a').addEventListener('click', function (event) {
        event.preventDefault();
        toggleVisibility(confirmPassword, this.querySelector('i'));
    });

    // Password Validation
    const regex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*(),.?":{}|<>]).{8,}$/;

    function validatePassword() {
        if (!regex.test(password.value)) {
            passwordError.style.display = 'block';
            password.setCustomValidity("Password must be at least 8 characters long, include 1 uppercase letter, 1 number, and 1 special character.");
        } else {
            passwordError.style.display = 'none';
            password.setCustomValidity('');
        }

        // Validate confirm password only if it's not empty
        if (confirmPassword.value.length > 0) {
            validateConfirmPassword();
        }
    }

    function validateConfirmPassword() {
        if (password.value !== confirmPassword.value && confirmPassword.value.length > 0) {
            confirmPasswordError.style.display = 'block';
            confirmPassword.setCustomValidity("Passwords do not match.");
        } else {
            confirmPasswordError.style.display = 'none';
            confirmPassword.setCustomValidity('');
        }
    }

    // Trigger validation on input
    password.addEventListener('input', validatePassword);
    confirmPassword.addEventListener('input', function () {
        if (password.value.length > 0) {
            validateConfirmPassword();
        }
    });
});

/////////////// form validations ///////////////
document.addEventListener("DOMContentLoaded", function() {
    function validateNumericInput(id, errorId) {
        var input = document.getElementById(id);
        var errorElement = document.getElementById(errorId);

        input.addEventListener('input', function() {
            var value = input.value;
            if (/^\d*$/.test(value)) {
                errorElement.style.display = 'none';
            } else {
                errorElement.style.display = 'block';
                input.value = value.replace(/\D/g, '');
                setTimeout(function() {
                    errorElement.style.display = 'none';
                }, 1500);
            }
        });
    }
    validateNumericInput('functionally_reports_to', 'functionally_reports_to_error');
    validateNumericInput('administratively_reports_to', 'administratively_reports_to_error');
});

document.addEventListener("DOMContentLoaded", function() {
    var password = document.getElementById('password');
    var passwordConfirmation = document.getElementById('password_confirmation');
    var passwordError = document.getElementById('password_error');
    var confirmPasswordError = document.getElementById('confirm_password_error');
    var togglePassword = document.getElementById('togglePassword');
    var togglePasswordConfirmation = document.getElementById('togglePasswordConfirmation');

    function validatePassword() {
        var passwordValue = password.value;
        var passwordCriteria = /^(?=.*[A-Z])(?=.*[!@#$%^&*])(?=.*[0-9]).{8,}$/;

        if (!passwordCriteria.test(passwordValue)) {
            passwordError.textContent =
                'Password must be at least 8 characters long, include an uppercase letter, a number, and a special character.';
            passwordError.style.display = 'block';
            setTimeout(function() {
                passwordError.style.display = 'none';
            }, 10000);
        } else {
            passwordError.style.display = 'none';
        }

        if (passwordValue && passwordConfirmation.value && passwordValue !== passwordConfirmation.value) {
            confirmPasswordError.textContent = 'Passwords do not match.';
            confirmPasswordError.style.display = 'block';
            setTimeout(function() {
                confirmPasswordError.style.display = 'none';
            }, 1000);
        } else {
            confirmPasswordError.style.display = 'none';
        }
    }

    function toggleVisibility(input, icon) {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        icon.classList.toggle('bi-eye');
        icon.classList.toggle('bi-eye-slash');
    }

    password.addEventListener('input', validatePassword);
    passwordConfirmation.addEventListener('input', validatePassword);

    togglePassword.addEventListener('click', function() {
        toggleVisibility(password, this.querySelector('i'));
    });

    togglePasswordConfirmation.addEventListener('click', function() {
        toggleVisibility(passwordConfirmation, this.querySelector('i'));
    });
});

function validatePhoneNumber(input) {
const phoneNumber = input.value;
const errorElement = document.getElementById('phone_error');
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

function validatePhoneNumberOnBlur(input) {
    const phoneNumber = input.value;
    const errorElement = document.getElementById('phone_error');
    if (phoneNumber.length < 13 || !phoneNumber.startsWith('+92')) {
        errorElement.textContent = 'Incorrect phone number. Please ensure it starts with +92 and has exactly 13 digits.';
    } else {
        errorElement.textContent = '';
    }
}
document.addEventListener('DOMContentLoaded', function () {
    const phoneNumberInput = document.querySelector('input[name="phone_number"]');
    if (phoneNumberInput) {
        phoneNumberInput.addEventListener('input', function() {
            validatePhoneNumber(phoneNumberInput);
        });
        phoneNumberInput.addEventListener('blur', function() {
            validatePhoneNumberOnBlur(phoneNumberInput);
        });
    }
});
//////////////////////// Project Name Special character ////////////////////
document.getElementById('form_validation').addEventListener('input', function() {
    var projectNameInput = this.value;
    var regexAlphabetic = /^[a-zA-Z ]*$/;
    var regexNumeric = /[0-9]/;
    var regexSpecial = /[^a-zA-Z ]/;
    var projectNameError = document.getElementById('form_validation_Error');

    if (regexNumeric.test(projectNameInput)) {
        projectNameError.textContent = "Numeric values are not allowed.";
        projectNameError.style.display = 'block';
        this.value = projectNameInput.replace(/[0-9]/g, '');
    } else if (regexSpecial.test(projectNameInput)) {
        projectNameError.textContent = "Special characters are not allowed.";
        projectNameError.style.display = 'block';
        this.value = projectNameInput.replace(/[^a-zA-Z ]/g, '');
    } else {
        projectNameError.style.display = 'none';
    }
    setTimeout(function() {
        projectNameError.style.display = 'none';
    }, 1500);
});
////////////////// email validation on runtime error ////////////////
function validateEmail() {
	const emailInput = document.getElementById('email');
	const error = document.getElementById('email_error');
	const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]{2,}\.[a-zA-Z]{2,}$/;
	
	if (emailPattern.test(emailInput.value)) {
		error.style.display = 'none';
	} else {
		error.style.display = 'block'; 
	}
}
///////////////// employee_id validation //////////////
function validateEmployeeId() {
    const input = document.getElementById('employee_id');
    const error = document.getElementById('employee_id_error');
    const regex = /^\d*$/; // Matches only numeric characters

    if (regex.test(input.value)) {
        error.style.display = 'none';
    } else {
        error.style.display = 'block';
        input.value = input.value.replace(/\D/g, ''); // Remove non-numeric characters
        setTimeout(() => {
            error.style.display = 'none';
        }, 1500); // Slightly longer timeout for visibility
    }
}















