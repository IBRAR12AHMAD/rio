<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!--favicon-->
    <link rel="icon" href="{{ asset('public/assets/images/header.jpeg') }}" type="image/png">
    <!--plugins-->
    <link href="{{asset('public/assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}') }}" rel="stylesheet">
    <link href="{{asset('public/assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet">
    <!-- loader-->
    <link href="{{asset('public/assets/css/pace.min.css') }}" rel="stylesheet">
    <script src="{{asset('public/assets/js/pace.min.js') }}"></script>
    <!-- Bootstrap CSS -->
    <link href="{{asset('public/assets/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/css/bootstrap-extended.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
    <link href="{{asset('public/assets/sass/app.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('public/assets/sass/dark-theme.css') }}">
    <link href="{{asset('public/assets/css/icons.css') }}" rel="stylesheet">
    <title>RIO - Verification Code</title>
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

        .g-recaptcha {
            transform: scale(1.40);
            transform-origin: 0 0;
            margin: 0 auto;
            display: inline-block;
            margin-bottom: 20px;
        }
        .text-danger small {
            display: block;
            margin-top: 5px;
            font-size: 0.875rem;
        }
        @media (max-width: 991px) {
            .g-recaptcha {
                transform: scale(1.10);
            }
        }

        @media (max-width: 767px) {
            .g-recaptcha {
                transform: scale(0.85);
            }
        }

        @media (max-width: 480px) {
            .g-recaptcha {
                transform: scale(1.0);
            }
        }
        .auth-cover-left {
            position: relative;
            background: url('{{ asset("public/assets/images/loginlogo/login image (2).png") }}') no-repeat center center;
            background-size: cover;
            background-repeat: no-repeat;
        }
        .auth-text-container {
            border-radius: 8px 8px 0 0;
            padding: 2rem !important;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
        }
        @media (min-width: 1400px){
            .rightwidth {
                width: 40%;
            }
            .leftwidth{
                width: 60%;
            }
        }
        
        /* Verification code specific styles */
        .code-input {
            width: 18%;
            text-align: center;
            font-size: 1.2rem;
            font-weight: bold;
        }
        .code-input-container {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 1.5rem;
        }
        .code-input-container input {
            height: 60px;
            font-size: 1.5rem;
        }
    </style>
</head>
<body class="">
    <div class="wrapper">
        <div class="section-authentication-cover">
            <div class="">
                <div class="row g-0">
                    <div class="col-12 col-xl-5 col-xxl-5 auth-cover-right justify-content-center" style="background-color: #fff;">
                        <div class="card rounded-0 m-3 shadow-none bg-transparent mb-0">
                            <div class="card-body p-sm-5">
                                <div class="mb-5">
                                    <a href="#">
                                        <span><img src="{{asset('public/organizationlogo/riphah-logo.png')}}" alt="" height="50"></span>
                                    </a>
                                    <a href="#">
                                        <span><img src="{{asset('public/assets/images/icons/Final_RIO (2).PNG')}}" alt="" height="60"></span>
                                    </a>
                                </div>
                                @if (Session::has('success'))
                                    <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-1">
                                        <div class="d-flex align-items-center">
                                            <div class="font-35 text-white"><i class='bx bxs-check-circle'></i></div>
                                            <div class="ms-3">
                                                <div class="text-white">{{ session('success') }}</div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif
                                @if (Session::has('error'))
                                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-1">
                                        <div class="d-flex align-items-center">
                                            <div class="font-35 text-white"><i class='bx bxs-message-square-x'></i></div>
                                            <div class="ms-3">
                                                <div class="text-white">{{ session('error') }}</div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close" id="close-alert"></button>
                                    </div>
                                    @if (session('error_type') === 'unregistered_email')
                                        <script>
                                            document.getElementById('close-alert').addEventListener('click', function () {
                                                window.location.href = "{{ route('login') }}";
                                            });
                                        </script>
                                    @endif
                                @endif
                                @if($errors->any())
                                    <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                                        <div class="d-flex align-items-center">
                                            <div class="font-22 text-white"><i class='bx bxs-message-square-x'></i></div>
                                            <div class="ms-3">
                                                <div class="text-white">
                                                    @foreach ($errors->all() as $error)
                                                        <div>{{ $error }}</div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif
                                <div class="form-body">
                                    <h4 class="mt-3 text-center font-weight-bold">Verify Your Account</h4>
                                    <p class="text-muted text-center mb-4">Enter the 6-digit code sent to your registered email.</p>
                                    
                                    <form id="verificationForm" method="POST" action="{{ route('verifycode') }}">
                                        @csrf
                                        <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                                        <div class="code-input-container">
                                            <input type="text" class="form-control text-center" id="one" maxlength="1" onkeyup="focusNext(this,'two')" name="digit1">
                                            <input type="text" class="form-control text-center" id="two" maxlength="1" onkeyup="focusNext(this,'three')" name="digit2">
                                            <input type="text" class="form-control text-center" id="three" maxlength="1" onkeyup="focusNext(this,'four')" name="digit3">
                                            <input type="text" class="form-control text-center" id="four" maxlength="1" onkeyup="focusNext(this,'five')" name="digit4">
                                            <input type="text" class="form-control text-center" id="five" maxlength="1" onkeyup="focusNext(this,'six')" name="digit5">
                                            <input type="text" class="form-control text-center" id="six" maxlength="1" name="digit6">
                                        </div>
                                        
                                        <div class="d-grid gap-3 mt-4">
                                            <button type="submit" class="btn btn-primary">Verify Code</button>
                                            <p class="text-muted text-center">Back to <a href="{{ route('login') }}" class="text-muted ms-1"><b>Log In</b></a></p>
                                        </div>
                                    </form>
                                    
                                    <div class="text-center mt-3">
                                        <p class="text-danger"><span>Do not share the verification code with anyone!</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-7 col-xxl-7 auth-cover-left d-none d-xl-flex">
                        <div class="container h-100 d-flex align-items-end">
                            <div class="auth-text-container w-100 py-4" style="background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));">
                                <h2 class="text-white mb-3 text-center" style="font-weight: 700;">Welcome to RIO</h2>
                                <h4 class="text-white text-center mb-3">Empowering Global Education</h4>
                                <div class="text-center">
                                    <h5 class="text-white">Riphah Values</h5>
                                    <p class="lead text-white mb-2" style="font-weight: 300; font-size: 1.125rem; margin: 0 auto 20px auto; max-width: 700px;">
                                        <i class='bx bxs-quote-left'></i> Accountability - Team Work - Consultation &
                                        Harmony - Compassion - Pursuit of Excellence - Akhirah Oriented Desisions <i class='bx bxs-quote-right'></i>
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
    <script src="{{asset('public/assets/js/bootstrap.bundle.min.js')}}"></script>
    <!--plugins-->
    <script src="{{asset('public/assets/js/jquery.min.js')}}"></script>
    <script src="{{asset('public/assets/plugins/simplebar/js/simplebar.min.js')}}"></script>
    <script src="{{asset('public/assets/plugins/metismenu/js/metisMenu.min.js')}}"></script>
    <script src="{{asset('public/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js')}}"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.getElementById('verificationForm').addEventListener('submit', function (event) {
                let inputs = [
                    document.querySelector('input[name="digit1"]').value,
                    document.querySelector('input[name="digit2"]').value,
                    document.querySelector('input[name="digit3"]').value,
                    document.querySelector('input[name="digit4"]').value,
                    document.querySelector('input[name="digit5"]').value,
                    document.querySelector('input[name="digit6"]').value,
                ];

                let code = inputs.join('');

                if (code.length !== 6) {
                    event.preventDefault();
                    alert('Please enter a 6-digit verification code.');
                    return;
                }

                let hiddenInput = document.createElement('input');
                hiddenInput.type = 'hidden';
                hiddenInput.name = 'authenticated_id';
                hiddenInput.value = code;
                this.appendChild(hiddenInput);
            });
        });

        function focusNext(current, next) {
            if (current.value.length) {
                document.getElementById(next).focus();
            }
        }
    </script>
</body>
</html>