<div class="sidebar-wrapper" data-simplebar="true">
			<div class="sidebar-header">
				<div>
					<img src="{{asset('backend/assets/images/logo-icon.png')}}" class="logo-icon" alt="logo icon">
				</div>
				<div>
					<h4 class="logo-text">Rocker</h4>
				</div>
				<div class="toggle-icon ms-auto"><i class='bx bx-arrow-back'></i>
				</div>
			 </div>
			<!--navigation-->
			<ul class="metismenu" id="menu">
				<li class="{{setSidebar(['admin.dashboard'])}}">
					<a href="{{ route('admin.dashboard') }}">
						<div class="parent-icon"><i class='bx bx-category'></i>
						</div>
						<div class="menu-title">Dashboard</div>
</a>
				</li>
				<li class="{{setSidebar(['admin.category*,admin.subcategory*'])}}">
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class="bx bx-category"></i>
						</div>
						<div class="menu-title">Managed Category</div>
					</a>
					<ul>
						<li class="{{setSidebar(['admin.category*'])}}"> <a href="{{route('admin.category.index')}}"><i class='bx bx-radio-circle'></i>Category</a>
						<li class="{{setSidebar(['admin.subcategory*'])}}"> <a href="{{route('admin.subcategory.index')}}"><i class='bx bx-radio-circle'></i>Subcategory</a>
						</li>
						
					</ul>
				</li>

				<li class="{{setSidebar(['admin.all.course'])}}">
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class="bx bx-category"></i>
						</div>
						<div class="menu-title">Managed Courses</div>
					</a>
					<ul>
						<li class="{{setSidebar(['admin.all.course'])}}"> <a href="{{route('admin.all.course')}}"><i class='bx bx-radio-circle'></i>All Courses</a></li>
					</ul>
				</li>

				<li class="{{setSidebar(['admin.orders'])}}">
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class="bx bx-store"></i>
						</div>
						<div class="menu-title">Managed Orders</div>
					</a>
					<ul>
						<li class="{{setSidebar(['admin.orders'])}}"> <a href="{{route('admin.orders')}}"><i class='bx bx-radio-circle'></i>All Orders</a></li>
					</ul>
				</li>

				<li class="{{setSidebar(['admin.slider*'])}}">
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class="bx bx-category"></i>
						</div>
						<div class="menu-title">Application Settings</div>
					</a>
					<ul>
						<li class="{{setSidebar(['admin.slider*'])}}"> <a href="{{route('admin.slider.index')}}"><i class='bx bx-radio-circle'></i>Managed Slider</a>
						
						</li>
						<li class="{{setSidebar(['admin.instructor*'])}}">
							<a class="has-arrow" href="javascript:;">
								<i class='bx bx-radio-circle'></i>Managed Instructor
							</a>
							<ul>
								<li> <a href="{{route('admin.instructor.index')}}"><i class="bx bx-radio-circle"></i>All Instructor</a>
								</li>
								<li> <a href="{{route('admin.instructor.active')}}"><i class="bx bx-radio-circle"></i>Active Instructor</a>
								</li>
							</ul>
						</li>
						<li class="{{setSidebar(['admin.info*', 'admin.partner*', 'admin.subscriber*'])}}"> 
							<a href="javascript:;" class="has-arrow">
								<i class='bx bx-radio-circle'></i>Managed Info
							</a>
							<ul>
								<li class="{{setSidebar(['admin.info*'])}}"> <a href="{{route('admin.info.index')}}"><i class="bx bx-radio-circle"></i>All Info</a></li>
								<li class="{{setSidebar(['admin.partner*'])}}"> <a href="{{route('admin.partner.index')}}"><i class="bx bx-radio-circle"></i>Manage Partner</a></li>
								<li class="{{setSidebar(['admin.subscriber*'])}}"> <a href="{{route('admin.subscriber.index')}}"><i class="bx bx-radio-circle"></i>Manage Subscriber</a></li>
							</ul>
						</li>
						
					</ul>
				</li>

				<li class="{{setSidebar(['admin.smtp.setting', 'admin.stripe.setting', 'admin.google.setting', 'admin.razorpay.setting'])}}">
					<a href="javascript:;" class="has-arrow">
						<div class="parent-icon"><i class="bx bx-cog"></i>
						</div>
						<div class="menu-title">Configuration Setting</div>
					</a>
					<ul>
						<li class="{{setSidebar(['admin.smtp.setting'])}}"> <a href="{{route('admin.smtp.setting')}}"><i class='bx bx-radio-circle'></i>Mail Setting</a></li>
						<li class="{{setSidebar(['admin.stripe.setting'])}}"> <a href="{{route('admin.stripe.setting')}}"><i class='bx bx-radio-circle'></i>Stripe Setting</a></li>
						<li class="{{setSidebar(['admin.google.setting'])}}"> <a href="{{route('admin.google.setting')}}"><i class='bx bx-radio-circle'></i>Google Setting</a></li>
						<li class="{{setSidebar(['admin.razorpay.setting'])}}"> <a href="{{route('admin.razorpay.setting')}}"><i class='bx bx-radio-circle'></i>Razorpay Setting</a></li>
					</ul>
				</li>
				
				
				
				
				
				
				
				
			</ul>
			<!--end navigation-->
		</div>