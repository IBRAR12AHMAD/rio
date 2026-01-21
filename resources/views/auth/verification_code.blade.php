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
	<title>RIO - Verification Code</title>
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
								@endif
                                <p class="text-muted text-center">Enter the 6-digit code sent to your registered email.</p>
                                <form id="verificationForm" method="POST" action="{{ route('verifycode') }}">
                                    @csrf
                                    <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                                    <div class="col-12">
                                      <div class="d-flex justify-content-between gap-2">
                                          <input type="text" class="form-control text-center" id="one" maxlength="1" onkeyup="focusNext(this,'two')" name="digit1" style="max-width: 60px;">
                                          <input type="text" class="form-control text-center" id="two" maxlength="1" onkeyup="focusNext(this,'three')" name="digit2" style="max-width: 60px;">
                                          <input type="text" class="form-control text-center" id="three" maxlength="1" onkeyup="focusNext(this,'four')" name="digit3" style="max-width: 60px;">
                                          <input type="text" class="form-control text-center" id="four" maxlength="1" onkeyup="focusNext(this,'five')" name="digit4" style="max-width: 60px;">
                                          <input type="text" class="form-control text-center" id="five" maxlength="1" onkeyup="focusNext(this,'six')" name="digit5" style="max-width: 60px;">
                                          <input type="text" class="form-control text-center" id="six" maxlength="1" name="digit6" style="max-width: 60px;">
                                      </div>
                                  </div>                          
                                  <div class="d-grid gap-3 mt-4">
                                      <button type="submit" class="btn btn-primary">Click Verification</button>
                                      <p class="text-muted text-center">Back to <a href="{{ route('login') }}" class="text-muted ms-1"><b>Log In</b></a></p>
                                  </div>
                                </form>
                                <div class="text-center">
                                    <p class="text-danger"><span>Do not share the verification code with anyone!</span></p>
                                </div>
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
	<!--app JS-->
	<script src="{{asset('public/assets/js/app.js')}}"></script>
</body>
</html>