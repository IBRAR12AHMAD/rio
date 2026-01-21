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
	<link href="{{asset('public/assets/sass/login.css') }}" rel="stylesheet">
	<link rel="stylesheet" href="{{asset('public/assets/sass/dark-theme.css') }}">
	<link href="{{asset('public/assets/css/icons.css') }}" rel="stylesheet">
	<title>RIO - Forgot Password?</title>
</head>
<body class="">
	<div class="wrapper">
		<div class="section-authentication-cover">
			<div class="">
				<div class="row g-0">
					<div class="col-12 col-xl-5 col-xxl-4 auth-cover-right justify-content-center" style="background-color: #fff;">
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
									<div class="alert alert-success border-0 bg-success alert-dismissible fade show py-2">
										<div class="d-flex align-items-center">
											<div class="font-22 text-white"><i class='bx bxs-check-circle'></i></div>
												<div class="ms-3">
													<div class="text-white">{{ session('success') }}</div>
												</div>
										</div>
										<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
									</div>
								@endif
								@if ($errors->any())
									<div class="alert alert-danger border-0 bg-danger alert-dismissible fade show py-2">
										<div class="d-flex align-items-center">
										<div class="font-22 text-white"><i class='bx bxs-message-square-x'></i></div>
											<div class="ms-3">
												@foreach ($errors->all() as $error)
													<div class="text-white">{{ $error }}</div>
												@endforeach
											</div>
										</div>
										<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
									</div>
								@endif
								<form class="row g-3" action="{{ route('forgetpassword') }}" method="POST" onsubmit="showLoadingButton(event)">
									@csrf
									<div class="text-muted">
										<p class="mb-0 d-inline"><strong>Note: </strong>Enter your email address and we'll send you an email<br>
											with instructions to reset your password.
										</p>
									</div>													
									<div class="col-12">
										<label class="form-label">Email Address</label>
										<input type="text" name="email" class="form-control" placeholder="Enter Your Official Email Addrees" required/>
									</div>
									<div class="col-12">
										<div class="d-grid gap-4">
											<button type="submit" id="send_email" class="btn btn-primary">Send Email</button>
											<p class="text-muted text-center">Back to <a href="{{ route('login') }}" class="text-muted ms-1"><b>Log In</b></a></p>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
					<div class="col-12 col-xl-7 col-xxl-8 auth-cover-left d-none d-xl-flex position-relative">
                        <div class="card rounded-0 mb-0 h-100 w-100 bg-cover"></div>
						<div class="image-overlay-content text-center">
							<h2 class="mb-3 text-light" style="font-weight: 700;">Welcome to RIO</h2>
							<h4 class="mb-3 text-light">Empowering Global Education</h4>
							<h6 class="text-light">Riphah Values</h6>
							<p class="lead mb-2" style="font-weight: 300; font-size: 1.125rem; margin: 0 auto 20px auto; max-width: 700px;"><i class='bx bxs-quote-left'></i> Accountability - Team Work - Consultation &
								Harmony - Compassion - Pursuit of Excellence - Akhirah Oriented Desisions <i class='bx bxs-quote-right'></i>
							</p>
							<b>
								Designed and Developed by the MIS Department
							</b>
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
		function showLoadingButton(event) {
			const button = document.getElementById('send_email');
			button.innerHTML = `
				<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
				<span class="visually-hidden">Loading...</span>
			`;
			button.disabled = true;
		}
	</script>
	<!--app JS-->
	<script src="{{asset('public/assets/js/app.js')}}"></script>
</body>
</html>