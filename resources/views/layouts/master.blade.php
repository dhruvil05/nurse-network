<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
	<meta name="description" content="SoengSouy Admin Template">
	<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, management, minimal, modern, accounts, invoice, html5, responsive, CRM, Projects">
	<meta name="author" content="SoengSouy Admin Template">
	<meta name="robots" content="noindex, nofollow">
	<title>Dashboard - HRMS</title>
	<!-- Favicon -->
	<link rel="shortcut icon" type="image/x-icon" href="{{ URL::to('assets/img/favicon.png') }}">
	<!-- Bootstrap CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/bootstrap.min.css') }}">
	<!-- Fontawesome 6.5.2 CSS -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<!-- Fontawesome 4 CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/font-awesome.min.css') }}">
	<!-- Lineawesome CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/line-awesome.min.css') }}">
	<!-- Datatable CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/dataTables.bootstrap4.min.css') }}">
	<!-- Select2 CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/select2.min.css') }}">
	<!-- Datetimepicker CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/bootstrap-datetimepicker.min.css') }}">
	<!-- Chart CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/plugins/morris/morris.css') }}">
	<!-- sweetalert2 css -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/sweetalert/sweetalert2.min.css') }}">
	<!-- Main CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/style.css') }}">
	<!-- New Main CSS -->
	<link rel="stylesheet" href="{{ URL::to('assets/css/new-style.css') }}">
	{{-- message toastr --}}
	<link rel="stylesheet" href="{{ URL::to('assets/css/toastr.min.css') }}">
	<script src="{{ URL::to('assets/js/toastr_jquery.min.js') }}"></script>
	<script src="{{ URL::to('assets/js/toastr.min.js') }}"></script>
</head>

<body>
	@yield('style')
	<style>    
		.invalid-feedback{
			font-size: 14px;
		}
		.error{
			color: red;
		}
		.select-item {
		    display: flex;
		    align-items: center;
		    margin-right: 10px;
		}
		.select-item>label {
		    margin-right: 10px;
		    margin-bottom: 0;
		    color: #818181;
		}
		.select_clients, .custom-select-box {
		    border: 1px solid #E2E2E2;
		    border-radius: 5px;
		    color: #818181;
		    height: 40px;
		    padding: 10px 25px 10px 15px;
		    width: 100%;
		}
		.nav-item .form-group.select-focus {
		    margin: 0;
		}
	</style>
	<!-- Main Wrapper -->
	<div class="main-wrapper">
		<!-- Loader -->
		<div id="loader-wrapper">
			<div id="loader">
				<div class="loader-ellips">
				  <span class="loader-ellips__dot"></span>
				  <span class="loader-ellips__dot"></span>
				  <span class="loader-ellips__dot"></span>
				  <span class="loader-ellips__dot"></span>
				</div>
			</div>
		</div>
		<!-- /Loader -->

		<!-- Header -->
		<div class="header">
			<!-- Logo -->
			<div class="header-left">
				<a href="{{ route('home') }}" class="logo">
					<!-- <img src="{{ URL::to('public/'. Auth::user()->avatar) }}" width="40" height="40" alt=""> -->
					<img class="logo-full" src="{{ URL::to('assets/images/tnn-logo.svg') }}" width="200" height="53" alt="TNN Logo">
					<img class="logo-small" src="{{ URL::to('assets/images/tnn-logo-small.svg') }}" width="63" height="53" alt="TNN Logo">
				</a>
			</div>
			<!-- /Logo -->
			<a id="toggle_btn" href="javascript:void(0);">
				<span class="bar-icon">
					<span></span>
					<span></span>
					<span></span>
				</span>
			</a>
			<?php 
				if(Auth::user()->role_id == 1 || Auth::user()->role_id == 2){
					$user_client_id = auth()->user()->id;
					if(!empty($user_client_id)){
						$parent_data = DB::table('client_users')
								->where('user_id', $user_client_id)
								->get('client_id');
						if(!empty($parent_data) && count($parent_data) > 0){
							session()->put('parent_id', $parent_data[0]->client_id);
							// dump($parent_data[0]->client_id);
						}else{
							session()->put('parent_id', '');
						}
					}else{
						session()->put('parent_id', '');
					}
				}
			?>
			<!-- Header Title -->
			<div class="page-title-box">
				<h3>Hi, {{ Auth::user()->name }}</h3>
			</div>
			<!-- /Header Title -->
			<a id="mobile_btn" class="mobile_btn" href="#sidebar">
				<span class="bar-icon">
					<span></span>
					<span></span>
					<span></span>
				</span>
			</a>
			<!-- Header Menu -->
			<ul class="nav user-menu">
				@if (Auth::user()->role_name == "Client" && Auth::user()->role_id == 2)
					{{ session()->put('client_id', Auth::user()->id)}}
				@endif

				@if (Auth::user()->role_id == 1)
					<li class="nav-item select-item" >
						<label for="select-focus" >Clients: </label>
						<div class="form-group  select-focus">
							<?php
								
								// $clients = DB::select("select * from users where role_name = 'Client' or role_name = 'Admin' ORDER BY id ASC");
								$admin = DB::select("select * from users where role_name = 'Admin' and status = 'Active' ORDER BY id ASC");
								$clients = DB::table('users')
								->select('users.id','users.name','clients.user_id')
								->join('clients','clients.user_id','=','users.id')
								->where(['role_name' => 'Client'])
								->where(['status' => 'Active'])
								->get();
								$client_id = Session::get('client_id');
								
							?>
							<select class="form-select floating select_clients" id="client_id">
								@foreach($admin as $user)
									<option value="{{$user->id}}" {{ ($client_id == $user->id) ? 'selected' : '' }} >{{$user->name}}</option>
								@endforeach
								@foreach($clients as $user)
									<option value="{{$user->id}}" {{ ($client_id == $user->id) ? 'selected' : '' }} >{{$user->name}}</option>
								@endforeach
							</select>
						</div>
					</li>
				@endif
				
				<!-- Search -->
				 {{--
				<li class="nav-item">
					<div class="top-nav-search">
						<a href="javascript:void(0);" class="responsive-search"> <i class="fa fa-search"></i> </a>
						<form action="search.html" autocomplete="off">
							<input class="form-control with-clear_search" type="search" id="search" name="search" placeholder="Search here">
							<button class="btn" type="submit">
								<i class="fa fa-search"></i>
							</button>
						</form>
					</div>
				</li>
				--}}
				<!-- /Search -->

				<!-- Flag -->
				{{--
				<li class="nav-item dropdown has-arrow flag-nav">
					<a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" role="button">
						<img src="{{ URL::to('assets/img/flags/us.png') }}" alt="" height="20"> <span>English</span>
					</a>
					<div class="dropdown-menu dropdown-menu-right">
						<a href="javascript:void(0);" class="dropdown-item">
						<img src="{{ URL::to('assets/img/flags/us.png') }}" alt="" height="16"> English </a>
						<a href="javascript:void(0);" class="dropdown-item">
						<img src="{{ URL::to('assets/img/flags/kh.png') }}" alt="" height="16"> Khmer </a>
					</div>
				</li>
				--}}
				<!-- /Flag -->

				<!-- Notifications -->
				<?php
					$client_id = Session::get('client_id');
					// dump($client_id);
				?>
				<li class="nav-item dropdown notifications-sidebar">
					<a href="#" id="notifications" class="dropdown-toggle nav-link" title="Notification" data-toggle="dropdown" data-id="{{ session('client_id') }}">
						<i class="fa fa-bell-o"></i>
						<span class="badge badge-pill" id="notifications-count"></span> 
					</a>
					<div class="dropdown-menu notifications" id="div-to-toggle">
						<div class="topnav-dropdown-header">
							<div class="notification_main">
								<div class="notification-title">Notifications</div> 
								<div id="close-btn"><i class="fa-solid fa-xmark"></i></div>
							</div>
							
							<div class="mark_all_div">
								<a href="javascript:void(0)" class="clear-noti" id="mark-all-read-btn" data-id="{{ session('client_id') }}" style="color: #107BBF;font-weight: 600;"><svg width="16" height="16" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg" class="" xmlns:xlink="http://www.w3.org/1999/xlink"><path class="u_fill" d="M17.496 20.507l2.064 2.088 12.373-12.52L34 12.166 19.56 26.778l-9.302-9.412 2.067-2.091 3.106 3.143 2.065 2.088v.001zm.003-4.182L24.737 9l2.06 2.085-7.238 7.325-2.06-2.085zm-4.132 8.363l-2.066 2.09L2 17.366l2.067-2.091 2.065 2.09-.002.001 7.237 7.322z" fill="#60B158"></path></svg> Mark all as read </a> 
							</div>
						</div>
						
						<div class="noti-content" id="noti-content">
							<ul class="notification-list">
								<li class="notification-message">
									<a href="#" id="notification-list">
										<div class="media">
											{{-- <span class="avatar">
												<img alt="" src="{{ URL::to('/assets/images/'.Auth::user()->avatar) }}">
											</span> --}}
											<div class="media-body">
												{{-- <p class="noti-details"><span class="noti-title">John Doe</span> added new task <span class="noti-title">Patient appointment booking</span></p>
												<p class="noti-time"><span class="notification-time">4 mins ago</span></p> --}}
											</div>
										</div>
									</a>
								</li>								
							</ul>
						</div>
						<div class="topnav-dropdown-footer"> <a href="{{ route('notifications-viewAllNotifications') }}">View all Notifications <i class="fa-solid fa-caret-right"></i></a> </div>
					</div>
				</li>
				<!-- /Notifications -->
				
				<!-- Message Notifications -->
				{{--
				<li class="nav-item dropdown">
					<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown">
						<i class="fa fa-comment-o"></i> <span class="badge badge-pill">8</span>
					</a>
					<div class="dropdown-menu notifications">
						<div class="topnav-dropdown-header">
							<span class="notification-title">Messages</span> 
							<a href="javascript:void(0)" class="clear-noti"> Clear All </a>
						 </div>
						<div class="noti-content">
							<ul class="notification-list">
								<li class="notification-message">
									<a href="chat.html">
										<div class="list-item">
											<div class="list-left">
												<span class="avatar">
													<img alt="" src="{{ URL::to('/assets/images/'.Auth::user()->avatar) }}">
												</span>
											</div>
											<div class="list-body">
												<span class="message-author">Richard Miles </span> 
												<span class="message-time">12:28 AM</span>
												<div class="clearfix"></div>
												<span class="message-content">Lorem ipsum dolor sit amet, consectetur adipiscing</span> 
											</div>
										</div>
									</a>
								</li>
								<li class="notification-message">
									<a href="chat.html">
										<div class="list-item">
											<div class="list-left">
												<span class="avatar">
													<img alt="" src="{{ URL::to('/assets/images/'. Auth::user()->avatar) }}">
												</span>
											</div>
											<div class="list-body">
												<span class="message-author">John Doe</span> 
												<span class="message-time">6 Mar</span>
												<div class="clearfix"></div> 
												<span class="message-content">Lorem ipsum dolor sit amet, consectetur adipiscing</span> 
											</div>
										</div>
									</a>
								</li>
								<li class="notification-message">
									<a href="chat.html">
										<div class="list-item">
											<div class="list-left">
												<span class="avatar">
													<img alt="" src="{{ URL::to('/assets/images/'. Auth::user()->avatar) }}">
												</span>
											</div>
											<div class="list-body">
												<span class="message-author"> Tarah Shropshire </span>
												<span class="message-time">5 Mar</span>
												<div class="clearfix"></div> 
												<span class="message-content">Lorem ipsum dolor sit amet, consectetur adipiscing</span> 
											</div>
										</div>
									</a>
								</li>
								<li class="notification-message">
									<a href="chat.html">
										<div class="list-item">
											<div class="list-left">
												<span class="avatar">
													<img alt="" src="{{ URL::to('/assets/images/'. Auth::user()->avatar) }}">
													</span>
												</div>
											<div class="list-body">
												<span class="message-author">Mike Litorus</span>
												<span class="message-time">3 Mar</span>
												<div class="clearfix"></div>
												<span class="message-content">Lorem ipsum dolor sit amet, consectetur adipiscing</span> 
											</div>
										</div>
									</a>
								</li>
								<li class="notification-message">
									<a href="chat.html">
										<div class="list-item">
											<div class="list-left">
												<span class="avatar">
													<img alt="" src="{{ URL::to('/assets/images/'.Auth::user()->avatar) }}">
												</span>
											</div>
											<div class="list-body">
												<span class="message-author"> Catherine Manseau </span>
												<span class="message-time">27 Feb</span>
												<div class="clearfix"></div>
												<span class="message-content">Lorem ipsum dolor sit amet, consectetur adipiscing</span>
											</div>
										</div>
									</a>
								</li>
							</ul>
						</div>
						<div class="topnav-dropdown-footer"> <a href="chat.html">View all Messages</a> </div>
					</div>
				</li>
				--}}
				<!-- /Message Notifications -->
				<li class="nav-item dropdown has-arrow main-drop">
					<a href="#" class="dropdown-toggle nav-link" data-toggle="dropdown" title="Profile">
						<span class="user-img">
						<img src="{{ URL::to('public/'. Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
						<span class="status online"></span></span>
						<span>{{ Session::get('name') }}</span>
					</a>
					<div class="dropdown-menu">
						<a class="dropdown-item" href="{{ route('profile_user') }}">My Profile</a>
						{{-- <a class="dropdown-item" href="{{ route('company/settings/page') }}">Settings</a> --}}
						<a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
					</div>
				</li>
			</ul>
			<!-- /Header Menu -->

			<!-- Mobile Menu -->
			<div class="dropdown mobile-user-menu">
				<a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
					<i class="fa fa-ellipsis-v"></i>
				</a>
				<div class="dropdown-menu dropdown-menu-right">
					<a class="dropdown-item" href="{{ route('profile_user') }}">My Profile</a>
					{{-- <a class="dropdown-item" href="{{ route('company/settings/page') }}">Settings</a> --}}
					<a class="dropdown-item" href="{{ route('logout') }}">Logout</a>
				</div>
			</div>
			<!-- /Mobile Menu -->

		</div>
		<!-- /Header -->
		<!-- Sidebar -->
		@include('sidebar.sidebar')
		<!-- /Sidebar -->
		<!-- Page Wrapper -->
		@yield('content')
		<!-- /Page Wrapper -->
	</div>
	<!-- /Main Wrapper -->

	<!-- jQuery -->
	<script src="{{ URL::to('assets/js/jquery-3.5.1.min.js') }}"></script>
	<!-- Bootstrap Core JS -->
	<script src="{{ URL::to('assets/js/popper.min.js') }}"></script>
	<script src="{{ URL::to('assets/js/bootstrap.min.js') }}"></script>
	<!-- Chart JS -->
	<script src="{{ URL::to('assets/plugins/morris/morris.min.js') }}"></script>
	<script src="{{ URL::to('assets/plugins/raphael/raphael.min.js') }}"></script>
	<script src="{{ URL::to('assets/js/chart.js') }}"></script>
	<script src="{{ URL::to('assets/js/Chart.min.js') }}"></script>
	<script src="{{ URL::to('assets/js/line-chart.js') }}"></script>	
	<!-- Slimscroll JS -->
	<script src="{{ URL::to('assets/js/jquery.slimscroll.min.js') }}"></script>
	<!-- Select2 JS -->
	<script src="{{ URL::to('assets/js/select2.min.js') }}"></script>
	<!-- Datetimepicker JS -->
	<script src="{{ URL::to('assets/js/moment.min.js') }}"></script>
	<script src="{{ URL::to('assets/js/bootstrap-datetimepicker.min.js') }}"></script>
	<!-- Datatable JS -->
	<script src="{{ URL::to('assets/js/jquery.dataTables.min.js') }}"></script>
	<!-- <script src="{{ URL::to('assets/js/dataTables.fixedHeader.min.js') }}"></script>
	<script src="{{ URL::to('assets/js/fixedHeader.dataTables.js') }}"></script> -->
	<script src="{{ URL::to('assets/js/dataTables.bootstrap4.min.js') }}"></script>
	<!-- Multiselect JS -->
	<script src="{{ URL::to('assets/js/multiselect.min.js') }}"></script>
	<!-- validation-->
	<script src="{{ URL::to('assets/js/jquery.validate.js') }}"></script>	
	<!-- Custom JS -->
	<script src="{{ URL::to('assets/js/app.js') }}"></script>
	<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js" ></script>-->
	<script src="{{ URL::to('assets/css/sweetalert/sweetalert2.all.min.js') }}"></script>
	<!-- date & time -->
	<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script>

    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.0.1/js/tempusdominus-bootstrap-4.min.js">
    </script>
	
	<script type="text/javascript">
		$(document).ready(function(){
			// handleNotification();
    
		    $.ajaxSetup({
		        headers: {
		            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
		        }
		    });

		    $(".select_clients").change(function(){
                var client_id = $(this).val();
                console.log(client_id);
                $.ajax({
                   url: "{{route('home/set_client_ssession')}}",
                   type: "POST",
                   data: "client_id=" + client_id , 
                   success: function(result) {                                                    
                            window.location.reload();                        
                   }
               });
            });
		});
	</script>
	<script>
		$(document).ready(function () {

			// $("#notifications").on('click', function() {
				var client_id = $(this).attr('data-id');
				$.ajax({
					url: "{{ route('show-notifications') }}",
					type: "POST",
					data: {
						'_token': '{{ csrf_token() }}',
						'client_id': client_id,
					},
					success: function(data) {
						var notificationList = $('#notification-list');	
						notificationList.empty();
						var notificationUnreadCount = $('#notifications-count').text(data.unread_count.length);						

						if (data.unread_count && data.unread_count.length > 0) {							
                            $.each(data.unread_count, function(index, notification) {
								let formattedDate = moment(notification.created_at).format('MM/DD/YYYY hh:mm A');
                                var notificationHtml = '<div class="notification d-flex">';
								notificationHtml += '<div>';
								notificationHtml += `<img class="avatar" src="{{asset('/public/${notification.avatar}')}}" alt="Avatar">`;
                                notificationHtml += '</div>';
                                notificationHtml += '<div>';
                                notificationHtml += '<p class="noti-details" style="color: black;">' + notification.user_name	+ '</p>';            
                                notificationHtml += '<p class="noti-details">' + notification.message + '</p>';            
								notificationHtml += '<p class="noti-time"><span class="notification-time">' + formattedDate + '</span></p>';
                                notificationHtml += '</div>';
                                notificationHtml += '</div><hr>';
									
                                notificationList.append(notificationHtml);								
                            });
                        } else {
                            // notificationList.append('<p style="text-align:center;padding-top: 127px;">No unread notifications</p>');
                            notificationList.append('<div class="not-found-wrap"><img class="not-notification-img" src="../assets/images/no-new-notification2.svg" alt="no-shift"><h5 class="mb-0">No New Notification</h5></div>');
                        }			               
					},
					error: function(xhr, status, error) {
						console.log('Error: ' + error);
					}
				});
			// });
		});
	</script>

	<script>
		$(document).ready(function() {
			$('#mark-all-read-btn').on('click', function() {

				var client_id = $(this).attr('data-id');
				$.ajax({
					url: '{{ route("notifications-markAllAsRead") }}',
					type: 'POST',
					data: {
						_token: '{{ csrf_token() }}',
						'client_id': client_id,
					},
					success: function(response) {

						if (response.mark_as_all_read_count) {
							
							$('#mark-all-read-btn').prop('disabled', true);
							$('#notifications-count').text(0);                
                            $('#notification-list').empty();
							var notificationList = $('#notification-list');	
							// notificationList.append('<p style="text-align:center;padding-top: 127px;">No unread notifications</p>');
							notificationList.append('<div class="not-found-wrap"><img class="not-notification-img" src="../assets/images/no-new-notification2.svg" alt="no-shift"><h5 class="mb-0">No New Notification</h5></div>');
						}
					},
					error: function(xhr, status, error) {
						console.log('Error: ' + error);
					}
				});
			});

			jQuery('#notifications').on('click', function(e) {
                jQuery('body').toggleClass('overlay-active');
            });
		});

		/*-------------------------- notification close ------------------ */

	    jQuery('#close-btn').click(function () {
	        jQuery('#div-to-toggle').css('display','none');
	    });

	</script>
	@yield('script')
</body>
</html>