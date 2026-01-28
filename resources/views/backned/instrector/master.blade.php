
<!doctype html>
<html lang="en">

<head>
	@include('backned.section.link')
	
	<title>LMS -Instructor Dashboard</title>
</head>

<body>
	<!--wrapper-->
	<div class="wrapper">
		<!--sidebar wrapper -->
		@include('backned.instrector.sidebar')
		<!--end sidebar wrapper -->
		<!--start header -->
		@include('backned.instrector.header')
		<!--end header -->
		<!--start page wrapper -->
		<div class="page-wrapper">
            @yield('content')
			
		</div>
		<!--end page wrapper -->
		@include('backned.section.footer')
	</div>
	<!--end wrapper-->


	
	@include('backned.section.script')
</body>

</html>