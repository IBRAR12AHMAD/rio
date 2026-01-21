
function saveActiveTab() {
    const activeTab = document.querySelector('.step.active');
    const activePane = document.querySelector('.bs-stepper-pane.active');

    if (activeTab && activePane) {
        localStorage.setItem('activeTabId', activeTab.id);
        localStorage.setItem('activePaneId', activePane.id);
    }
}
function restoreActiveTab() {
    const savedTabId = localStorage.getItem('activeTabId');
    const savedPaneId = localStorage.getItem('activePaneId');

    if (savedTabId && savedPaneId) {
        document.querySelectorAll('.step').forEach(el => el.classList.remove('active'));
        document.querySelectorAll('.bs-stepper-pane').forEach(el => el.classList.remove('active', 'show'));

        const savedTab = document.getElementById(savedTabId);
        const savedPane = document.getElementById(savedPaneId);

        if (savedTab && savedPane) {
            savedTab.classList.add('active');
            savedPane.classList.add('active', 'show');
        }
    } else {
        document.querySelector('.step').classList.add('active');
        document.querySelector('.bs-stepper-pane').classList.add('active', 'show');
    }
}
function handleFormSubmit(event, nextStepSelector) {
    event.preventDefault();
    const form = event.target;
    const route = form.getAttribute('data-route');
    const formData = new FormData(form);

    clearErrorMessages(form);

    fetch(route, {
        method: "POST",
        body: formData,
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
            "Accept": "application/json",
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(errorData => {
                throw new Error(errorData.error || 'An error occurred.');
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Move to the next step
            goToNextStep();
        } else {
            // Handle validation errors
            displayValidationErrors(form, data.errors || {});
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(`An error occurred: ${error.message}`);
    });
}

function clearErrorMessages(form) {
    const errorElements = form.querySelectorAll('.error-message');
    errorElements.forEach(element => element.remove());

    const invalidInputs = form.querySelectorAll('.is-invalid');
    invalidInputs.forEach(input => input.classList.remove('is-invalid'));
}

function displayValidationErrors(form, errors) {
    for (const [field, messages] of Object.entries(errors)) {
        const inputField = form.querySelector(`[name="${field}"]`);
        if (inputField) {
            const errorMessage = document.createElement('div');
            errorMessage.classList.add('text-danger', 'error-message');
            errorMessage.innerText = messages.join(', ');

            inputField.classList.add('is-invalid');
            inputField.closest('.col-12').appendChild(errorMessage);
        }
    }
}

function isFirstTab() {
    $(".module-tab").addClass("refreshUrl");
    const activePane = document.querySelector('.bs-stepper-pane.active');
    return activePane && activePane.id === 'step-1';
}

$(document).on("click", ".refreshUrl", function (event) {
    event.preventDefault();

    Swal.fire({
        title: 'save progress',
        text: "Do you want to save your progress?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Yes',
        cancelButtonText: 'No',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                text: "Progress saved successfully.",
                icon: "success",
                confirmButtonText: "Okay"
            }).then(() => {
                window.location.href = '/rio/manage-student-profile';
            });
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            $.ajax({
                url: '/rio/delete-application',
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    if (response.success) {
                        Swal.fire(
                            'Deleted!',
                            'Your application has been deleted successfully.',
                            'danger'
                        ).then(() => {
                            window.location.href = '/rio/manage-student-profile';
                        });
                    } else {
                        Swal.fire(
                            'Error!',
                            response.message,
                            'error'
                        ).then(() => {
                            window.location.href = '/rio/manage-student-profile';
                        });
                    }
                },
                error: function () {
                    Swal.fire(
                        'Error!',
                        'An error occurred while deleting the application.',
                        'error'
                    ).then(() => {
                        window.location.href = '/rio/manage-student-profile';
                    });
                }
            });
        }
    });
});

////live server code//////////
// $(document).on("click", ".refreshUrl", function (event) {
//     event.preventDefault();

//     Swal.fire({
//         title: 'Save progress',
//         text: "Do you want to save your progress?",
//         icon: 'question',
//         showCancelButton: true,
//         confirmButtonText: 'Yes',
//         cancelButtonText: 'No',
//         reverseButtons: true
//     }).then((result) => {
//         if (result.isConfirmed) {
//             Swal.fire({
//                 text: "Progress saved successfully.",
//                 icon: "success",
//                 confirmButtonText: "Okay"
//             }).then(() => {
//                 window.location.href = '/manage-student-profile';
//             });
//         } else if (result.dismiss === Swal.DismissReason.cancel) {
//             $.ajax({
//                 url: '/delete-application',
//                 type: 'POST',
//                 data: {
//                     _token: $('meta[name="csrf-token"]').attr('content')
//                 },
//                 success: function (response) {
//                     if (response.success) {
//                         Swal.fire(
//                             'Deleted!',
//                             'Your application has been deleted successfully.',
//                             'success'
//                         ).then(() => {
//                             window.location.href = '/manage-student-profile';
//                         });
//                     } else {
//                         Swal.fire(
//                             'Error!',
//                             response.message,
//                             'error'
//                         ).then(() => {
//                             window.location.href = '/manage-student-profile';
//                         });
//                     }
//                 },
//                 error: function (xhr, status, error) {
//                     console.error('AJAX Error:', xhr.responseText);
//                     Swal.fire(
//                         'Error!',
//                         'An error occurred while deleting the application.',
//                         'error'
//                     ).then(() => {
//                         window.location.href = '/manage-student-profile';
//                     });
//                 }
//             });
//         }
//     });
// });

document.querySelectorAll('.bs-stepper-pane form').forEach(form => {
    form.addEventListener('submit', (event) => {
        const nextStepSelector = form.closest('.bs-stepper-pane').nextElementSibling?.id;

        if (!isFirstTab()) {
            handleFormSubmit(event, `#${nextStepSelector}`);
        } else {
            goToNextStep();
        }
    });
});

function goToNextStep() {
    const activeTab = document.querySelector('.step.active');
    const activePane = document.querySelector('.bs-stepper-pane.active');

    if (!activeTab || !activePane) return;

    const nextTab = activeTab.nextElementSibling;
    const nextPane = activePane.nextElementSibling;

    if (!nextTab || !nextPane) {
        window.location.href = '/rio/manage-student-profile';
        return;
    }
    activeTab.classList.remove('active');
    activePane.classList.remove('active', 'show');

    nextTab.classList.add('active');
    nextPane.classList.add('active', 'show');

    window.scrollTo(0, 0);
}

function goToPreviousStep() {
    const activeTab = document.querySelector('.step.active');
    const activePane = document.querySelector('.bs-stepper-pane.active');

    if (!activeTab || !activePane) return;

    const previousTab = activeTab.previousElementSibling;
    const previousPane = activePane.previousElementSibling;

    if (!previousTab || !previousPane) return;

    activeTab.classList.remove('active');
    activePane.classList.remove('active', 'show');

    previousTab.classList.add('active');
    previousPane.classList.add('active', 'show');

    window.scrollTo(0, 0);
}

document.getElementById("dob").addEventListener("change", function (event) {
    const dob = new Date(event.target.value);
    const formattedDate = dob.toISOString().split('T')[0];
    event.target.value = formattedDate;
});

document.getElementById('step7-form').addEventListener('submit', function (event) {
    const applicationPeriod = document.getElementById('application_period').value;

    if (!applicationPeriod) {
        event.preventDefault();
        alert('Please select an application period.');
    }
});

document.getElementById('final-submit').addEventListener('submit', function (e) {
    const declaration = document.querySelector('input[name="declaration"]:checked');
    if (!declaration) {
        e.preventDefault();
        alert('You must agree to the declaration before submitting.');
    }
});

///////////////// Disable the button initially ///////////////
// function handleFormSubmit(event, nextStepSelector) {
//     event.preventDefault();
//     const form = event.target;
//     const nextButton = form.querySelector('button[type="submit"]');
//     const route = form.getAttribute('data-route');
//     const formData = new FormData(form);

//     clearErrorMessages(form);

//     disableButton(nextButton);

//     fetch(route, {
//         method: "POST",
//         body: formData,
//         headers: {
//             "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
//             "Accept": "application/json",
//         }
//     })
//     .then(response => {
//         if (!response.ok) {
//             return response.json().then(errorData => {
//                 throw new Error(errorData.error || 'An error occurred.');
//             });
//         }
//         return response.json();
//     })
//     .then(data => {
//         if (data.success) {
//             goToNextStep();
//         } else {
//             displayValidationErrors(form, data.errors || {});
//             enableButton(nextButton);
//         }
//     })
//     .catch(error => {
//         console.error('Error:', error);
//         alert(`An error occurred: ${error.message}`);
//         enableButton(nextButton);
//     });
// }

// function enableButton(button) {
//     button.disabled = false;
// }

// function disableButton(button) {
//     button.disabled = true;
// }

function handleFormSubmit(event) {
    event.preventDefault();
    const form = event.target;
    const submitButton = form.querySelector('button[type="submit"]');
    const route = form.getAttribute('data-route');
    const formData = new FormData(form);

    // Save original button text if not already saved
    if (!submitButton.dataset.originalHtml) {
        submitButton.dataset.originalHtml = submitButton.innerHTML;
    }

    // Show spinner + disable button
    submitButton.disabled = true;
    submitButton.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>Submitting...
    `;

    fetch(route, {
        method: "POST",
        body: formData,
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
            "Accept": "application/json",
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // ✅ go to next step if you want
            if (typeof goToNextStep === 'function') goToNextStep();
        } else {
            // Show validation errors if any
            if (typeof displayValidationErrors === 'function') {
                displayValidationErrors(form, data.errors || {});
            }
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert(`An error occurred: ${error.message}`);
    })
    .finally(() => {
        // Restore button text & enable
        submitButton.disabled = false;
        submitButton.innerHTML = submitButton.dataset.originalHtml;
    });
}

document.querySelectorAll('.bs-stepper-pane form').forEach(form => {
    form.addEventListener('submit', (event) => {
        const nextButton = form.querySelector('button[type="submit"]');
        const nextStepSelector = form.closest('.bs-stepper-pane').nextElementSibling?.id;
        if (!validateFormFields(form)) {
            event.preventDefault();
            return;
        }
        disableButton(nextButton);
        if (!isFirstTab()) {
            handleFormSubmit(event, `#${nextStepSelector}`);
        } else {
            goToNextStep();
        }
    });
});

function validateFormFields(form) {
    let isValid = true;
    clearErrorMessages(form);

    form.querySelectorAll('[required]').forEach(input => {
        if (!input.value.trim()) {
            const errorMessage = document.createElement('div');
            errorMessage.classList.add('text-danger', 'error-message');
            errorMessage.innerText = 'This field is required.';

            input.classList.add('is-invalid');
            input.closest('.col-12').appendChild(errorMessage);
            isValid = false;
        }
    });

    return isValid;
}

function disableButton(button) {
    button.disabled = true;
    setTimeout(() => {
        button.disabled = false;
    }, 10000);
}

/////////////////// validateEmail //////////////////////
function validateEmail(inputId, errorId) {
    const emailInput = document.getElementById(inputId);
    const error = document.getElementById(errorId);
    const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]{2,}\.[a-zA-Z]{2,}$/;

    if (emailPattern.test(emailInput.value)) {
        error.style.display = 'none';
    } else {
        error.style.display = 'block';
    }
}




