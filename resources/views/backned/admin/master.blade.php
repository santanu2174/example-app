
<!doctype html>
<html lang="en">

<head>
	@include('backned.section.link')
	
	<title>LMS -Admin Dashboard</title>

	<style>
		html{
			visibility: hidden;
			opacity: 0;
			transition: opacity 0.3s ease-in-out;
		}
	</style>

	<script>
		(function(){
			if(localStorage.getItem('theme') === 'dark'){
				document.documentElement.classList.add('dark-theme');
			}else{
				document.documentElement.classList.remove('dark-theme');
                document.documentElement.classList.add('light-theme');
			}
			document.documentElement.style.visibility = 'visible';
			document.documentElement.style.opacity = '1';
		})();
	</script>
</head>

<body>
	<!--wrapper-->
	<div class="wrapper">
		<!--sidebar wrapper -->
		@include('backned.section.sidebar')
		<!--end sidebar wrapper -->
		<!--start header -->
		@include('backned.section.header')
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
	@yield('script')
</body>

</html>