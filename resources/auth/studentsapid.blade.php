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
	<title>RIO</title>
    <style>
        .nav-tabs {
            border: none;
            /* justify-content: center; */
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
    </style>
</head>
<body class="">
	<div class="wrapper">
		<div class="section-authentication-cover">
			<div class="">
				<div class="row g-0">
					<div class="col-12 col-xl-5 col-xxl-5 auth-cover-right justify-content-center" style="background-color: #ffffff">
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
                                <ul class="nav nav-tabs mb-3" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link active" data-bs-toggle="tab" href="#sapid" role="tab">
                                            <div class="d-flex align-items-center">
                                                <div class="tab-icon"><i class='bx bx-user font-12 me-1'></i></div>
                                                <div class="tab-title">University Student</div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" href="#adminlogin" role="tab">
                                            <div class="d-flex align-items-center">
                                                <div class="tab-icon"><i class='bx bxs-user-detail font-12 me-1'></i></div>
                                                <div class="tab-title">Admin</div>
                                            </div>
                                        </a>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <a class="nav-link" data-bs-toggle="tab" href="#internationalstudent" role="tab">
                                            <div class="d-flex align-items-center">
                                                <div class="tab-icon"><i class='bx bx-user-voice font-12 me-1'></i></div>
                                                <div class="tab-title">International Student</div>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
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
                                <div class="tab-content">
                                    <!-- University Student Tab -->
                                    <div class="tab-pane fade show active" id="sapid" role="tabpanel">
                                        @if (Session::has('success'))
                                            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="font-22 text-white"><i class='bx bxs-check-circle'></i></div>
                                                    <div class="ms-3">
                                                        <div class="text-white">{{ session('success') }}</div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        @elseif(Session::has('error'))
                                            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="font-22 text-white"><i class='bx bxs-message-square-x'></i></div>
                                                    <div class="ms-3">
                                                        <div class="text-white">{{ session('error') }}</div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        @endif
                                        <form class="row g-3" action="{{ route('getstudentdatafromsap') }}" method="POST" onsubmit="showLoadingButton(event)">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="text-muted">
                                                    <p class="mb-0"><strong>Note:</strong> Your SapId to access account.</p>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label for="sapid" class="form-label">SAP IDs</label>
                                                <input type="number" name="StudentNo" class="form-control" id="sapid" placeholder="Enter your sap id" required>
                                            </div>
                                            <div class="col-md-11">
                                                <div class="d-grid">
                                                    <button type="submit" id="verifyButton" class="btn btn-primary">Verify</button>
                                                </div>
                                            </div>
                                        </form>
                                        <div class="container-fluid py-3">
                                            <div class="row" style="text-align: center;">
                                                <div class="d-flex flex-column flex-sm-row justify-content-center align-items-center align-items-sm-start">
                                                    <p class="text-secondary mb-2">Already registered with your SAP ID?</p>
                                                    <a href="{{ route('studentlogin') }}" class="text-danger ms-1">Login here</a>
                                                </div>
                                                <div class="col-md-12">
                                                    <p class="text-muted">©{{ now()->year }} MIS Riphah. All rights reserved | <a href="{{ route('privacypolicy') }}" target="_blank"> Privacy policy</a></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Admin Tab -->
                                    <div class="tab-pane fade" id="adminlogin" role="tabpanel">
                                        @if (Session::has('success'))
                                            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="font-22 text-white"><i class='bx bxs-check-circle'></i></div>
                                                    <div class="ms-3">
                                                        <div class="text-white">{{ session('success') }}</div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        @elseif(Session::has('error'))
                                            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="font-22 text-white"><i class='bx bxs-message-square-x'></i></div>
                                                    <div class="ms-3">
                                                        <div class="text-white">{{ session('error') }}</div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        @endif
                                        <form class="row g-3" method="post" action="{{ route('userlogin') }}">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="text-muted">
                                                    <p class="mb-0 d-inline"><strong>Note:</strong> Email and password to access account.</p>
                                                </div>
                                            </div>                                                
                                            <div class="col-12">
                                                <label for="inputEmailAddress" class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" id="inputEmailAddress" placeholder="Enter Your Email Address" required>
                                            </div>
                                            <div class="col-12">
                                                <label for="inputChoosePassword" class="form-label">Password</label>
                                                <a class="float-end text-danger" href="{{ route('forresetpassword') }}" style="    padding-right: 50px;"><small>Forgot your password?</small></a>
                                                <div class="input-group" id="show_hide_password">
                                                    <input type="password" name="password" class="form-control border-end-0" id="inputChoosePassword" placeholder="Enter Password" required> 
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i class='bx bx-hide'></i></a>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-4">
                                                <div class="g-recaptcha mt-1" data-sitekey="{{ env('NOCAPTCHA_SITEKEY') }}"></div>
                                                @error('g-recaptcha-response')
                                                    <div class="text-danger mt-2">
                                                        <small><strong>{{ $message }}</strong></small>
                                                    </div>
                                                @enderror
                                            </div>                                    
                                            <div class="col-md-11">
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-primary" onclick="success_noti()">Sign in</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- International Student Tab -->
                                    <div class="tab-pane fade" id="internationalstudent" role="tabpanel">
                                        @if (Session::has('success'))
                                            <div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="font-22 text-white"><i class='bx bxs-check-circle'></i></div>
                                                    <div class="ms-3">
                                                        <div class="text-white">{{ session('success') }}</div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        @elseif(Session::has('error'))
                                            <div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="font-22 text-white"><i class='bx bxs-message-square-x'></i></div>
                                                    <div class="ms-3">
                                                        <div class="text-white">{{ session('error') }}</div>
                                                    </div>
                                                </div>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                            </div>
                                        @endif
                                        <form class="row g-3" action="{{ route('externaluserlogin')}}" method="POST">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="text-muted">
                                                    <p class="mb-0 d-inline"><strong>Note:</strong> Email and password to access account.</p>
                                                </div>
                                            </div>    
                                            <div class="col-12">
                                                <label for="inputEmailAddress" class="form-label">Email</label>
                                                <input type="email" name="email" class="form-control" id="inputEmailAddress" placeholder="Enter Your Email Address" required>
                                            </div>
                                            <div class="col-12">
                                                <label for="inputChoosePassword" class="form-label">Password</label>
                                                <a class="float-end text-danger" href="{{ route('forresetpassword') }} " style="    padding-right: 50px;"><small>Forgot your password?</small></a>
                                                <div class="input-group" id="show_hide_password">
                                                    <input type="password" name="password" class="form-control border-end-0" id="inputChoosePassword" placeholder="Enter Password" required> 
                                                    <a href="javascript:;" class="input-group-text bg-transparent"><i class='bx bx-hide'></i></a>
                                                </div>
                                            </div>
                                            <div class="col-12 mb-4">
                                                <div class="g-recaptcha mt-1" data-sitekey="{{ env('NOCAPTCHA_SITEKEY') }}"></div>
                                                @error('g-recaptcha-response')
                                                    <div class="text-danger mt-2">
                                                        <small><strong>{{ $message }}</strong></small>
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="col-md-11">
                                                <div class="d-grid">
                                                    <button type="submit" class="btn btn-primary">Sign in</button>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="text-center">
                                                    <p class="text-secondary mb-0">Don't have an account? <a class="text-danger" href="{{ route('register') }}">Signup here</a></p>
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
        $(document).ready(function () {
            $("#show_hide_password a").on('click', function (event) {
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
        });

        function showLoadingButton(event) {
            const button = document.getElementById('verifyButton');
            button.innerHTML = `
                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                <span class="visually-hidden">Loading...</span>
            `;
            button.disabled = true;
        }
    </script>    		
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabTitles = {
                'sapid': 'RIO - University Student SapId',
                'adminlogin': 'RIO - Admin Login',
                'internationalstudent': 'RIO - International Student Login'
            };
            function updatePageTitle(tabId) {
                if (tabTitles[tabId]) document.title = tabTitles[tabId];
            }
            document.querySelectorAll('.nav-link').forEach(tab => {
                tab.addEventListener('shown.bs.tab', function (event) {
                    updatePageTitle(event.target.getAttribute('href').substring(1));
                });
            });
            updatePageTitle(document.querySelector('.nav-link.active').getAttribute('href').substring(1));
        });
    </script>
	<!--app JS-->
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
	<script src="{{asset('public/assets/js/app.js')}}"></script>
</body>
</html>