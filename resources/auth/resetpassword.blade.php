<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('public/assets/images/header.jpeg') }}" type="image/png">
    <!--plugins-->
    <link href="{{ asset('public/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet">
    <!-- loader-->
    <link href="{{ asset('public/assets/css/pace.min.css') }}" rel="stylesheet">
    <script src="{{ asset('public/assets/js/pace.min.js') }}"></script>
    <!-- Bootstrap CSS -->
    <link href="{{ asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('public/assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
    <link href="{{ asset('public/assets/sass/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('public/assets/sass/dark-theme.css') }}">
    <link href="{{ asset('public/assets/css/icons.css') }}" rel="stylesheet">
    <title>RIO - Reset Your Password</title>
    <style>
        .nav-tabs {
            border: none;
            margin-bottom: 1.5rem;
            flex-wrap: nowrap;
            white-space: nowrap;
        }

        .nav-link {
            background: rgba(255, 255, 255, 0.8);
            border: none;
            border-radius: 10px;
            margin: 0 5px;
            padding: 10px 15px;
            color: #333;
            font-weight: 500;
            transition: all 0.3s ease;
            display: inline-block;
        }

        .nav-link.active {
            background: linear-gradient(135deg, #007bff, #00bfff);
            color: white !important;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

        .nav-link:hover {
            background: linear-gradient(135deg, #007bff, #00bfff);
            color: white !important;
            box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
        }

        .image-overlay-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(198, 213, 197, 0.74));
            padding-bottom: 2rem;
            color: #fff;
        }

        .text-danger small {
            display: block;
            margin-top: 5px;
            font-size: 0.875rem;
        }

        .auth-cover-left {
            position: relative;
            background: url('{{ asset('public/assets/images/loginlogo/login image (2).png') }}') no-repeat center center;
            background-size: cover;
            background-repeat: no-repeat;
        }

        .auth-text-container {
            border-radius: 8px 8px 0 0;
            padding: 2rem !important;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
        }

        @media (min-width: 1400px) {
            .rightwidth {
                width: 40%;
            }

            .leftwidth {
                width: 60%;
            }
        }

        #show_hide_password a,
        #show_hide_password_confirmation a {
            cursor: pointer;
        }
    </style>
</head>

<body class="">
    <div class="wrapper">
        <div class="section-authentication-cover">
            <div class="">
                <div class="row g-0">
                    <div class="col-12 col-xl-5 col-xxl-5 auth-cover-right justify-content-center"
                        style="background-color: #fff;">
                        <div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
                            <div class="card-body p-sm-5">
                                <div class="mb-5">
                                    <a href="#">
                                        <span><img src="{{ asset('public/organizationlogo/riphah-logo.png') }}"
                                                alt="" height="50"></span>
                                    </a>
                                    <a href="#">
                                        <span><img src="{{ asset('public/assets/images/icons/Final_RIO (2).PNG') }}"
                                                alt="" height="60"></span>
                                    </a>
                                </div>
                                @if (Session::has('success'))
                                    <div
                                        class="alert alert-success border-0 bg-success alert-dismissible fade show py-1">
                                        <div class="d-flex align-items-center">
                                            <div class="font-35 text-white"><i class='bx bxs-check-circle'></i></div>
                                            <div class="ms-3">
                                                <div class="text-white">{{ session('success') }}</div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                @if (Session::has('error'))
                                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-1">
                                        <div class="d-flex align-items-center">
                                            <div class="font-35 text-white"><i class='bx bxs-message-square-x'></i>
                                            </div>
                                            <div class="ms-3">
                                                <div class="text-white">{{ session('error') }}</div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif
                                <div class="p-2">
                                    <div class="text-center mb-3">
                                        <p class="text-muted">
                                            Your new password must be different from the previous.
                                        </p>
                                    </div>
                                    <div class="form-body">
                                        <form method="post" action="{{ route('changepassword') }}">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $user->unique_id }}">
                                            <div class="col-12 mb-3">
                                                <label for="inputNewPassword" class="form-label">New Password</label>
                                                <div class="input-group" id="show_hide_password">
                                                    <input type="password" name="new_password"
                                                        class="form-control border-end-0" id="password"
                                                        placeholder="Enter New Password" required>
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i
                                                            class='bx bx-hide'></i></a>
                                                </div>
                                                <small id="passwordError" class="text-danger" style="display: none;">
                                                    Password must be at least 8 characters long, include 1 uppercase
                                                    letter, 1 number, and 1 special character.
                                                </small>
                                                <span class="text-danger">{{ $errors->first('new_password') }}</span>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label for="inputConfirmPassword" class="form-label">Confirm
                                                    Password</label>
                                                <div class="input-group" id="show_hide_password_confirmation">
                                                    <input type="password" name="new_password_confirmation"
                                                        class="form-control border-end-0" id="password_confirmation"
                                                        placeholder="Confirm Your Password" required>
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i
                                                            class='bx bx-hide'></i></a>
                                                </div>
                                                <small id="confirmPasswordError" class="text-danger"
                                                    style="display: none;">
                                                    Password do not match.
                                                </small>
                                                <span
                                                    class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                            </div>
                                            <div class="col-12">
                                                <div class="d-grid gap-3">
                                                    <button type="submit" class="btn btn-primary">Change
                                                        Password</button>
                                                    <p class="text-muted text-center">Back to <a
                                                            href="{{ route('login') }}"
                                                            class="text-muted ms-1"><b>Login</b></a></p>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 col-xxl-7 auth-cover-left d-none d-xl-flex">
                        <div class="container h-100 d-flex align-items-end">
                            <div class="auth-text-container w-100 py-4"
                                style="background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));">
                                <h2 class="text-white mb-3 text-center" style="font-weight: 700;">Welcome to RIO</h2>
                                <h4 class="text-white text-center mb-3">Empowering Global Education</h4>
                                <div class="text-center">
                                    <h5 class="text-white">Riphah Values</h5>
                                    <p class="lead text-white mb-2"
                                        style="font-weight: 300; font-size: 1.125rem; margin: 0 auto 20px auto; max-width: 700px;">
                                        <i class='bx bxs-quote-left'></i> Accountability - Team Work - Consultation &
                                        Harmony - Compassion - Pursuit of Excellence - Akhirah Oriented Desisions <i
                                            class='bx bxs-quote-right'></i>
                                    </p>
                                    <b class="text-white d-block pb-2">
                                        Designed and Developed by the MIS Department
                                    </b>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="{{ asset('public/assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--plugins-->
    <script src="{{ asset('public/assets/js/jquery.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugins/simplebar/js/simplebar.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugins/metismenu/js/metisMenu.min.js') }}"></script>
    <script src="{{ asset('public/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js') }}"></script>
    <script>
        $(document).ready(function() {
            $("#show_hide_password a").on('click', function(event) {
                event.preventDefault();
                if ($('#show_hide_password input').attr("type") == "text") {
                    $('#show_hide_password input').attr('type', 'password');
                    $('#show_hide_password i').addClass("bx-hide");
                    $('#show_hide_password i').removeClass("bx-show");
                } else if ($('#show_hide_password input').attr("type") == "password") {
                    $('#show_hide_password input').attr('type', 'text');
                    $('#show_hide_password i').removeClass("bx-hide");
                    $('#show_hide_password i').addClass("bx-show");
                }
            });

            $("#show_hide_password_confirmation a").on('click', function(event) {
                event.preventDefault();
                if ($('#show_hide_password_confirmation input').attr("type") == "text") {
                    $('#show_hide_password_confirmation input').attr('type', 'password');
                    $('#show_hide_password_confirmation i').addClass("bx-hide");
                    $('#show_hide_password_confirmation i').removeClass("bx-show");
                } else if ($('#show_hide_password_confirmation input').attr("type") == "password") {
                    $('#show_hide_password_confirmation input').attr('type', 'text');
                    $('#show_hide_password_confirmation i').removeClass("bx-hide");
                    $('#show_hide_password_confirmation i').addClass("bx-show");
                }
            });

            // Password validation
            $('#password').on('input', function() {
                const password = $(this).val();
                const regex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

                if (!regex.test(password)) {
                    $('#passwordError').show();
                } else {
                    $('#passwordError').hide();
                }

                checkPasswordMatch();
            });

            $('#password_confirmation').on('input', function() {
                checkPasswordMatch();
            });

            function checkPasswordMatch() {
                const password = $('#password').val();
                const confirmPassword = $('#password_confirmation').val();

                if (confirmPassword && password !== confirmPassword) {
                    $('#confirmPasswordError').show();
                } else {
                    $('#confirmPasswordError').hide();
                }
            }
        });
    </script>
    <!--app JS-->
    <script src="{{ asset('public/assets/js/app.js') }}"></script>
</body>

</html>
