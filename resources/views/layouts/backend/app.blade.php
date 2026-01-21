<!doctype html>
<html lang="en" data-bs-theme="light">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="csrf-token" content="{{ csrf_token() }}">
	<!--favicon-->
	<link rel="icon" href="{{ asset('public/assets/images/header.jpeg') }}" type="image/png">
	<!--plugins-->
	<link href="{{asset('public/assets/plugins/vectormap/jquery-jvectormap-2.0.2.css')}}" rel="stylesheet">
	<link rel="stylesheet" href="{{ asset('public/assets/plugins/notifications/css/lobibox.min.css') }}" />
	<link href="{{asset('public/assets/plugins/simplebar/css/simplebar.css')}}" rel="stylesheet">
	<link href="{{asset('public/assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css')}}" rel="stylesheet">
	<link href="{{asset('public/assets/plugins/metismenu/css/metisMenu.min.css')}}" rel="stylesheet">
	<link href="{{asset('public/assets/plugins/datatable/css/dataTables.bootstrap5.min.css')}}" rel="stylesheet">
	<!-- loader-->
	<link href="{{asset('public/assets/css/pace.min.css')}}" rel="stylesheet"/>
	<script src="{{asset('public/assets/js/pace.min.js')}}"></script>
	<!-- Bootstrap CSS -->
	<link href="{{asset('public/assets/css/bootstrap.min.css')}}" rel="stylesheet">
	<link href="{{asset('public/assets/css/select2.min.css')}}" rel="stylesheet">
	<link href="{{asset('public/assets/css/bootstrap-extended.css')}}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&amp;display=swap" rel="stylesheet">
	
	<link href="{{asset('public/assets/sass/app.css')}}" rel="stylesheet">
	<link href="{{asset('public/assets/css/icons.css')}}" rel="stylesheet">
	{{-- <link href="{{asset('public../../../../unpkg.com/boxicons%402.1.4/css/boxicons.min.css')}}" rel="stylesheet"> --}}
	<!-- Theme Style CSS -->
	<link rel="stylesheet" href="{{asset('public/assets/sass/dark-theme.css')}}">
	<link rel="stylesheet" href="{{asset('public/assets/sass/semi-dark.css')}}">
	<link rel="stylesheet" href="{{asset('public/assets/sass/bordered-theme.css')}}">
	<!----- sweet alert ----------->
	<link rel="stylesheet" href="{{asset('public/assets/sweetalert/sweetalert2.min.css')}}">
	<link href="{{asset('public/assets/plugins/bs-stepper/css/bs-stepper.css')}}" rel="stylesheet" />
	<!-- Bootstrap Datepicker CSS -->
	<link href="{{asset('public/assets/css/datepicker/flatpickr.min.css')}}" rel="stylesheet">
	<title>RIO - Riphah International University</title>
	<style>
		.step.active .bs-stepper-circle {
			background-color: #636a95 !important;
			color: white;
		}

		.step.active .bs-stepper-label {
			font-weight: bold;
			color: #636a95 !important;
		}

		.sidebar-wrapper.active #sidebar-logo {
			position: relative;
			top: 2px;
			left: 5px;
			transition: all 0.3s ease-in-out;
		}

		#sidebar-logo {
			position: initial;
			top: 0;
			left: 0;
			transition: all 0.3s ease-in-out;
		}

		.is-invalid {
			border-color: red;
		}

		.error-message {
			color: red;
			font-size: 0.875rem;
			margin-top: 0.25rem;
		}

		.dataTables_length {
    		margin-bottom: 10px;
		}

		.dt-buttons {
			margin-bottom: 10px;
		}

		.dataTables_filter {
			margin-bottom: 10px;
			text-align: right;
		}

		.swal2-actions .swal2-confirm {
          margin: 10px;
        }
		
		.bs-stepper .step.active .step-trigger {
			background-color: #acc1d4 !important;
			color: white !important;
			padding: 7px 20px 5px 2px;
			border-radius: 5px;
		}

		.bs-stepper .step.active .bs-stepper-circle {
			background-color: #c7dfbf !important;
			color: #636a95 !important;
		}
		
		.spinner {
			border: 2px solid #f3f3f3;
			border-top: 2px solid #fff;
			border-radius: 50%;
			width: 14px;
			height: 14px;
			animation: spin 0.8s linear infinite;
			display: inline-block;
			vertical-align: middle;
			margin-right: 6px;
		}

		@keyframes spin {
			0% { transform: rotate(0deg); }
			100% { transform: rotate(360deg); }
		}
	</style>
</head>

<body>
	<div class="wrapper">
		<x-layout.sidebar/>
	
		<x-layout.header/>

		@yield('content')

		<div class="overlay mobile-toggle-icon"></div>
		  <a href="javaScript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
		<x-layout.footer/>
	</div>
	<!-- Bootstrap JS -->
	<script src="{{asset('public/assets/js/bootstrap.bundle.min.js')}}"></script>
	<script src="{{asset('public/assets/js/jquery.min.js')}}"></script>
	<script src="{{asset('public/assets/js/custom.js')}}"></script>
	<script src="{{asset('public/assets/js/newcustom.js')}}"></script>
	<script src="{{asset('public/assets/plugins/simplebar/js/simplebar.min.js')}}"></script>
	<script src="{{asset('public/assets/plugins/metismenu/js/metisMenu.min.js')}}"></script>
	<script src="{{asset('public/assets/plugins/perfect-scrollbar/js/perfect-scrollbar.js')}}"></script>
	<script src="{{asset('public/assets/plugins/apexcharts-bundle/js/apexcharts.min.js')}}"></script>

	<script src="{{asset('public/assets/plugins/datatable/js/jquery.dataTables.min.js')}}"></script>
	<script src="{{asset('public/assets/plugins/datatable/js/dataTables.bootstrap5.min.js')}}"></script>
	<!--notification js -->
	<script src="{{ asset('public/assets/plugins/notifications/js/lobibox.min.js') }}"></script>
	<script src="{{ asset('public/assets/plugins/notifications/js/notifications.min.js') }}"></script>
	<script src="{{ asset('public/assets/plugins/notifications/js/notification-custom-script.js') }}"></script>
	<script src="{{asset('public/assets/plugins/bs-stepper/js/bs-stepper.min.js')}}"></script>
	<script src="{{asset('public/assets/plugins/bs-stepper/js/main.js')}}"></script>
	<script src="{{asset('public/assets/js/studentapplication.js')}}"></script>
	<script src="{{asset('public/assets/js/sweetalert2.min.js')}}"></script>
	<!-- Bootstrap Datepicker JS -->
	<script src="{{asset('public/assets/npm/flatpickr.js')}}"></script>
	<!-- Student Profile form all js files  -->
	<script src="{{asset('public/assets/js/studentprofileform/addform.js')}}"></script>
	<script src="{{asset('public/assets/js/studentprofileform/editform.js')}}"></script>
	<script>
		$(document).ready(function() {
			$('#example').DataTable();
		  } );
	</script>
	<script>
		$(document).ready(function() {
			var table = $('#example2').DataTable( {
				lengthChange: false,
				buttons: [ 'copy', 'excel', 'pdf', 'print']
			} );
			table.buttons().container()
				.appendTo( '#example2_wrapper .col-md-6:eq(0)' );
		} );
	</script>
	<script>
		$(document).ready(function() {
			$('.select2').select2({
				allowClear: true,
				width: '100%',
			});
		});
	</script>
	<script src="{{asset('public/assets/js/index.js')}}"></script>
	<script src="{{asset('public/assets/js/select2.min.js')}}"></script>
	<script src="{{asset('public/assets/plugins/peity/jquery.peity.min.js')}}"></script>
    <script>
       $(".data-attributes span").peity("donut")
    </script>
	<script>
		document.addEventListener('DOMContentLoaded', function () {
			flatpickr('#InputDate', {
				dateFormat: 'm/d/Y',
				allowInput: true
			});
    	});
	</script>
	<script>
		let sidebarOpen = false;

		const sidebar = document.querySelector('.sidebar-wrapper');
		const logo = document.getElementById('sidebar-logo');
		const mobileToggleMenu = document.querySelector('.mobile-toggle-menu');
		function toggleSidebar() {
			sidebarOpen = !sidebarOpen; 
			sidebar.classList.toggle('active', sidebarOpen);

			if (sidebarOpen) {
				if (window.innerWidth <= 768) {
					logo.src = "{{ asset('public/organizationlogo/riphah-logo.png') }}";
					logo.style.width = '80%';
					logo.style.height = 'auto';
					logo.style.objectFit = 'contain';
				} else {
					logo.src = "{{ asset('public/organizationlogo/crop.png') }}";
					logo.style.width = '40px';
					logo.style.height = 'auto';
				}
			} else {
				logo.src = "{{ asset('public/organizationlogo/riphah-logo.png') }}";
				logo.style.width = '80%';
				logo.style.height = 'auto';
			}
		}
		sidebar.addEventListener('mouseenter', function () {
			if (sidebarOpen && window.innerWidth > 768) {
				logo.src = "{{ asset('public/organizationlogo/riphah-logo.png') }}";
				logo.style.width = '80%'; 
				logo.style.height = 'auto';
			}
		});

		sidebar.addEventListener('mouseleave', function () {
			if (sidebarOpen && window.innerWidth > 768) {
				logo.src = "{{ asset('public/organizationlogo/crop.png') }}";
				logo.style.width = '40px';
				logo.style.height = 'auto';
				logo.style.transition = 'all 0.3s ease-in-out';
			}
		});
		document.addEventListener('click', function (event) {
			if (!sidebar.contains(event.target) && !mobileToggleMenu.contains(event.target)) {
				logo.src = "{{ asset('public/organizationlogo/riphah-logo.png') }}";
				logo.style.width = '80%';
				logo.style.height = 'auto';
			}
		});
		window.addEventListener('resize', function () {
			if (window.innerWidth > 768 && sidebarOpen) {
				logo.src = "{{ asset('public/organizationlogo/crop.png') }}";
				logo.style.width = '40px';
			} else if (window.innerWidth <= 768 && sidebarOpen) {
				logo.src = "{{ asset('public/organizationlogo/riphah-logo.png') }}";
				logo.style.width = '80%';
			}
		});
	</script>
	<script src="{{asset('public/assets/js/app.js')}}"></script>
	   @yield('script')
</body>
</html>