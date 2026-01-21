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
	<link rel="stylesheet href="{{asset('public/assets/sass/dark-theme.css') }}">
	<link href="{{asset('public/assets/css/icons.css') }}" rel="stylesheet">
    <link href="{{asset('public/assets/css/select2.min.css')}}" rel="stylesheet">
	<title>RIO - Sign Up</title>
    <style>
        @media (min-width: 1200px) {
            .auth-cover-left {
                position: fixed;
                right: 0;
                top: 0;
                bottom: 0;
                width: 68.333333%;
                padding: 0;
                overflow: hidden;
            }
            
            .auth-cover-left img {
                width: 100%;
                height: 100%;
            }
            
            .auth-cover-right {
                width: 33.666667%;
                min-height: 100vh;
                overflow-y: auto;
            }
            
            .wrapper {
                display: flex;
            }
        }
        
        @media (max-width: 1199.98px) {
            .auth-cover-right {
                width: 100%;
            }
        }
        
        .image-overlay-content {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding-bottom: 2rem;
			color: #fff;
        }
    </style>
</head>
<body class="">
	<div class="wrapper">
		<div class="section-authentication-cover">
			<div class="">
				<div class="row g-0">
					<div class="col-12 col-xl-4 col-xxl-4 auth-cover-right" style="background-color: #fff;">
						<div class="card rounded-0 m-1 shadow-none bg-transparent mb-0">
							<div class="card-body p-sm-5">
                                <div class="mb-5">
                                    <a href="#">
                                        <span><img src="{{asset('public/organizationlogo/riphah-logo.png')}}" alt="" height="50"></span>
                                    </a>
                                    <a href="#">
                                        <span><img src="{{asset('public/assets/images/icons/Final_RIO (2).PNG')}}" alt="" height="60"></span>
                                    </a>
                                </div>
                                <form class="row g-3" action="{{ route('storeexternaluser')}}" method="post">
                                    @csrf
                                    <div class="text-muted">
                                        <p class="mb-0"><strong>Note:</strong> Please fill the below details to create your account.</p>
                                    </div>
                                    <div class="col-12">
                                        <label for="student_category" class="form-label fw-bold text-info">Select your student category <small class="fw-bold text-danger">*</small></label>
                                        <select name="student_category" id="student_category_name" class="form-select form-control select2">
                                            <option selected disabled>- Select Student Category -</option>
                                            <option value="1">International Student</option>
                                            <option value="2">International Mobility/Exchange Student</option>
                                            <option value="3">Riphah Satellite Campus Student</option>
                                        </select>
                                        <span class="text-danger">{{ $errors->first('student_category') }}</span>
                                    </div>
                                    <hr>
                                    <div class="col-12">
                                        <label for="FirstName" class="form-label">First Name</label>
                                        <input type="text" name="FirstName" class="form-control" id="first_name" placeholder="Enter Your First Name" value="{{ old('FirstName') }}" >
                                        <span class="text-danger">{{ $errors->first('FirstName') }}</span>
                                    </div>
                                    <div class="col-12">
                                        <label for="LastName" class="form-label">Last Name</label>
                                        <input type="text" name="LastName" class="form-control" id="last_name" placeholder="Enter Your Last Name" value="{{ old('last_name') }}" >
                                        <span class="text-danger">{{ $errors->first('LastName') }}</span>
                                    </div>                                            
                                    <div class="col-12">
                                        <label for="email" class="form-label">Email Address</label>
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter YourEmail Address" value="{{ old('email') }}" >
                                        <span class="text-danger">{{ $errors->first('email') }}</span>
                                    </div>
                                    <div class="col-12">
                                        <label for="cgpa" class="form-label">Current CGPA</label>
                                        <input type="text" name="CGPA" class="form-control"  placeholder="Write your current cgpa" value="{{ old('CGPA') }}" >
                                        <span class="text-danger">{{ $errors->first('CGPA') }}</span>
                                    </div>
                                    <div class="col-12">
                                        <label for="program" class="form-label">Program</label>
                                        <select name="program_id" id="program" class="form-select form-control select2">
                                            <option selected disabled>- Select Program -</option>
                                            @foreach ($programs as $prog_data)
                                                <option value="{{ $prog_data->id }}">{{ $prog_data->name}}</option>
                                            @endforeach
                                        </select>
                                        <span class="text-danger">{{ $errors->first('program_id') }}</span>
                                    </div>
                                    <div class="col-12">
                                        <label for="password" class="form-label">Password</label>
                                        <div class="input-group" id="show_hide_password">
                                            <input type="password" name="password" class="form-control border-end-0" id="password" placeholder="Enter Password" >
                                            <a href="javascript:;" class="input-group-text bg-transparent">
                                                <i class='bx bx-hide'></i>
                                            </a>
                                        </div>
                                        <small id="passwordError" class="text-danger" style="display: none;">
                                            Password must be at least 8 characters long, include 1 uppercase letter, 1 number, and 1 special character.
                                        </small>
                                        <span class="text-danger">{{ $errors->first('password') }}</span>
                                    </div>
                                    <div class="col-12">
                                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                                        <div class="input-group" id="show_hide_password_confirmation">
                                            <input type="password" name="password_confirmation" class="form-control border-end-0" 
                                            id="password_confirmation" placeholder="Confirm Password" >
                                            <a href="javascript:;" class="input-group-text bg-transparent">
                                                <i class='bx bx-hide'></i>
                                            </a>
                                        </div>
                                        <small id="confirmPasswordError" class="text-danger" style="display: none;">
                                            Password do not match.
                                        </small>
                                        <span class="text-danger">{{ $errors->first('password_confirmation') }}</span>
                                    </div>
                                    <div class="col-12">
                                        <div class="d-grid gap-3">
                                            <button type="submit" class="btn btn-primary">Sign up</button>
                                            <p class="text-muted text-center">Back to <a href="{{ route('login') }}" class="text-muted ms-1"><b>Login</b></a></p>
                                        </div>
                                    </div>
                                </form>
							</div>
						</div>
					</div>
                    <div class="col-12 col-xl-8 col-xxl-8 auth-cover-left justify-content-center d-none d-xl-flex">
                        <div class="card rounded-0 mb-0">
                            <img src="{{ asset('public/assets/images/WhatsApp Image 2025-04-14 at 16.12.48_46e63e21.jpg') }}" class="img-fluid" style="height: 100%;" alt="Empowering Global Education Through Digital Learning"/>
                            <div class="image-overlay-content px-4">
                                <h2 class="text-white mb-3 text-center" style="font-weight: 700;">Welcome to RIO</h2>
                                <h4 class="text-white text-center mb-3">Empowering Global Education</h4>
                                <div class="text-center">
                                    <h5 class="text-white">Riphah Values</h5>
                                    <p class="lead text-white mb-2" style="font-weight: 300; font-size: 1.125rem; margin: 0 auto 20px auto; max-width: 700px;"><i class='bx bxs-quote-left'></i> Accountability - Team Work - Consultation &
                                        Harmony - Compassion - Pursuit of Excellence - Akhirah Oriented Desisions <i class='bx bxs-quote-right'></i>
                                    </p></br>
                                    <b class="text-dark">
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
    <script src="{{ asset('public/assets/js/custom.js') }}"></script>
    <script src="{{asset('public/assets/js/select2.min.js')}}"></script>
    <script>
		$(document).ready(function() {
			$('.select2').select2({
				allowClear: true,
				width: '100%',
			});
		});
	</script>
    <script>
        $(document).ready(function () {
            $('#student_category_name').change(function () {
                var selectedCategory = $(this).val();
                if (selectedCategory == '3') {
                    $('#program').closest('.col-12').hide();
                    return;
                } else {
                    $('#program').closest('.col-12').show();
                }
                $.ajax({
                    url: "{{ route('getFilteredPrograms') }}",
                    type: "POST",
                    data: {
                        student_category: selectedCategory,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function (data) {
                        $('#program').empty().append('<option selected disabled>- Select Program -</option>');
                        $.each(data, function (key, program) {
                            $('#program').append('<option value="' + program.id + '">' + program.name + '</option>');
                        });
                    },
                    error: function () {
                        alert('Error fetching programs. Please try again.');
                    }
                });
            });
        });
    </script>
	<!--app JS-->
	<script src="{{asset('public/assets/js/app.js')}}"></script>
</body>
</html>