@extends('layouts.master')
@section('content')
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <!-- Page Content -->
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Edit User</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('listing_client_users') }}">Users</a></li>
                            <li class="breadcrumb-item active">Edit User</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        <a href="{{route('listing_client_users')}}" class="btn back-btn btn-primary"><i class="fa fa-arrow-left"></i> Back </a>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            {{-- message --}}
            {!! Toastr::message() !!}

            <!-- /Page Header -->
            <div class="card-top-wrap client-form-top">
                <ul class="nav nav-tabs nav-single" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                            aria-controls="home" aria-selected="true">Basic Inforamation</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="visibility-tab" data-toggle="tab" href="#visibility" role="tab"
                            aria-controls="visibility" aria-selected="false">Visibility</a>
                    </li>
                </ul>
            </div>
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-12 scroll-table">
                        <div class="card-wrap">
                            @php
                                $user = $client_user[0];
                                $visibility = !empty($client_users_rules) ? unserialize($client_users_rules[0]->visibility) : [];
                            @endphp
                            <form action="{{ route('edit_client_user_post', ['id'=>$user->id]) }}" method="POST" id="editClientUser"
                                enctype="multipart/form-data">
                                @csrf                            
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel"
                                        aria-labelledby="home-tab">
                                        <input type="hidden" name="user_id" value="{{$user->id}}">
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label for="first_name">First Name<span style="color: red">*</span></label>
                                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                                    id="first_name" name="first_name" placeholder="Enter First Name" value="{{$user->first_name}}">
                                                @error('first_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="last_name">Last Name<span style="color: red">*</span></label>
                                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                                    id="last_name" name="last_name" placeholder="Enter Last Name" value="{{$user->last_name}}">
                                                @error('last_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Email">Work Email</label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                    id="userEmail" name="email" placeholder="Enter Email" value="{{$user->email}}" readonly>
                                                
                                            </div>
                                        </div>
                                        
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label for="Contact">Contact<span style="color: red">*</span></label>
                                                <input type="text" class="form-control" id="userContact" name="phone_number"
                                                    placeholder="Enter Contact" value="{{$user->phone_number}}">
                                                <label for="phone_number" class="errer" style="display: none;">Please enter valid
                                                    number</label>

                                            </div>
                                            @php
                                                $date = new DateTime($user->join_date);
                                                $result = $date->format('Y-m-d');

                                                $DateOfBirth = new \DateTime($user->date_of_birth);
                                                $DOB = $DateOfBirth->format('Y-m-d');
                                            @endphp
                                            <div class="form-group col-md-3">
                                                <label for="date">Joining Date<span style="color: red">*</span></label>
                                                <input type="date" class="form-control" id="joinDate" name="join_date"
                                                    placeholder="Enter Date" value="{{$result}}">
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Location">Location<span style="color: red">*</span></label>
                                                <input type="text" class="form-control" id="userLocation" name="location"
                                                    placeholder="Enter Address" value="{{$user->location ?? ''}}">
                                            </div>

                                            {{-- <div class="form-group col-md-3">
                                                <label for="Gender">Gender</label>
                                                <select name="gender" id="gender" class="form-control">
                                                    <option disabled="disabled" selected>Select Gender</option>
                                                    <option value="Male" {{ $user->gender == "Male" ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{ $user->gender == "Female" ? 'selected' : '' }}>Female</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="date">Date Of Birth</label>
                                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                                    placeholder="Enter Date Of Birth" value="{{ $DOB ?? '' }}">
                                            </div> --}}
                                            <div class="form-group col-md-6">
                                                <label for="job_title">Job Title</label>
                                                <input type="text" class="form-control" id="job_title" name="job_title"
                                                    placeholder="Enter Job Title" value="{{$user->job_title}}">
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label for="Profile Image" class="d-none d-md-block" style="opacity: 0;">Profile Image</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Profile Image</span>
                                                        <img src="{{asset('public/'.$user->avatar)}}" alt="" height="40px">
                                                    </div>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="ProfileImage"
                                                            name="image">
                                                        <label class="custom-file-label" for="Profile Image"><img src="{{URL::to("assets/images/attech-pin-icon.svg")}}"></label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>  
                                    <div class="tab-pane fade" id="visibility" role="tabpanel" aria-labelledby="visibility-tab">
                                        <div class="row">
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">

                                                <div class="checkbox-group">
                                                    <input type="checkbox" name="all_visibility" value="allVisibility" id="allVisibility" />
                                                    <label for="allVisibility">All Access</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row visibility_admin">
                                            @if (Auth::user()->role_id == 1 )
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Client">Client</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="show_client" id="show_client" {{ in_array('show_client',$visibility) ? 'checked' : '' }} /> 
                                                        <label for="show_client">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="add_client" id="add_client" {{ in_array('add_client',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_client">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="edit_client" id="edit_client" {{ in_array('edit_client',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_client">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="update_client_status" id="update_client_status" {{ in_array('update_client_status',$visibility) ? 'checked' : '' }} />
                                                        <label for="update_client_status">Status Change</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Client">All Client Users</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="show_admin_client_users" id="show_admin_client_users" {{ in_array('show_admin_client_users',$visibility) ? 'checked' : '' }} /> 
                                                        <label for="show_admin_client_users">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="add_admin_client_users" id="add_admin_client_users" {{ in_array('add_admin_client_users',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_admin_client_users">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="edit_admin_client_users" id="edit_admin_client_users" {{ in_array('edit_admin_client_users',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_admin_client_users">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Client[]" value="update_admin_client_status" id="update_admin_client_status" {{ in_array('update_admin_client_status',$visibility) ? 'checked' : '' }} />
                                                        <label for="update_admin_client_status">Status Change</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Users">Users</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Users[]" value="show_admin_users" id="show_admin_users" {{ in_array('show_admin_users',$visibility) ? 'checked' : '' }} /> 
                                                        <label for="show_admin_users">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Users[]" value="add_admin_users" id="add_admin_users" {{ in_array('add_admin_users',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_admin_users">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Users[]" value="edit_admin_users" id="edit_admin_users" {{ in_array('edit_admin_users',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_admin_users">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Users[]" value="update_admin_status" id="update_admin_status" {{ in_array('update_admin_status',$visibility) ? 'checked' : '' }} />
                                                        <label for="update_admin_status">Status Change</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Holiday">Holidays</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Holiday[]" value="show_admin_holidays" id="show_admin_holidays" {{ in_array('show_admin_holidays',$visibility) ? 'checked' : '' }} /> 
                                                        <label for="show_admin_holidays">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Holiday[]" value="add_admin_holidays" id="add_admin_holidays" {{ in_array('add_admin_holidays',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_admin_holidays">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Holiday[]" value="edit_admin_holidays" id="edit_admin_holidays" {{ in_array('edit_admin_holidays',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_admin_holidays">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Holiday[]" value="delete_admin_holidays" id="delete_admin_holidays" {{ in_array('delete_admin_holidays',$visibility) ? 'checked' : '' }} />
                                                        <label for="delete_admin_holidays">Delete</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Shift_Type">Shift Type</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Type[]" value="show_shift_type" id="show_shift_type" {{ in_array('show_shift_type',$visibility) ? 'checked' : '' }} /> 
                                                        <label for="show_shift_type">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Type[]" value="add_shift_type" id="add_shift_type" {{ in_array('add_shift_type',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_shift_type">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Type[]" value="edit_shift_type" id="edit_shift_type" {{ in_array('edit_shift_type',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_shift_type">Edit</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Nurse">Nurse</label>
                                                    
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse[]" value="show_nurse" id="show_nurse" {{ in_array('show_nurse',$visibility) ? 'checked' : '' }} />
                                                        <label for="show_nurse">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse[]" value="add_nurse" id="add_nurse" {{ in_array('add_nurse',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_nurse">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse[]" value="edit_nurse" id="edit_nurse" {{ in_array('edit_nurse',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_nurse">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse[]" value="delete_nurse" id="delete_nurse" {{ in_array('delete_nurse',$visibility) ? 'checked' : '' }} />
                                                        <label for="delete_nurse">Delete</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse[]" value="update_nurse_status" id="update_nurse_status" {{ in_array('update_nurse_status',$visibility) ? 'checked' : '' }} />
                                                        <label for="update_nurse_status">Status Change</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Nurse_Position">Nurse Position</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse_Position[]" value="show_nurse_position" id="show_nurse_position" {{ in_array('show_nurse_position',$visibility) ? 'checked' : '' }} />
                                                        <label for="show_nurse_position">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse_Position[]" value="add_nurse_position" id="add_nurse_position" {{ in_array('add_nurse_position',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_nurse_position">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse_Position[]" value="edit_nurse_position" id="edit_nurse_position" {{ in_array('edit_nurse_position',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_nurse_position">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Nurse_Position[]" value="delete_nurse_position" id="delete_nurse_position" {{ in_array('delete_nurse_position',$visibility) ? 'checked' : '' }} />
                                                        <label for="delete_nurse_position">Delete</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Shift_Schedule">Shift Schedule</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Schedule[]" value="show_shift_schedule" id="show_shift_schedule" {{ in_array('show_shift_schedule',$visibility) ? 'checked' : '' }} />
                                                        <label for="show_shift_schedule">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Schedule[]" value="edit_shift_schedule" id="edit_shift_schedule" {{ in_array('edit_shift_schedule',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_shift_schedule">Edit</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Shift_Request">Shift Request</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Request[]" value="show_shift_request" id="show_shift_request" {{ in_array('show_shift_request',$visibility) ? 'checked' : '' }} />
                                                        <label for="show_shift_request">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Request[]" value="approve_shift_request" id="approve_shift_request" {{ in_array('approve_shift_request',$visibility) ? 'checked' : '' }} />
                                                        <label for="approve_shift_request">Approval</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Request[]" value="decline_shift_request" id="decline_shift_request" {{ in_array('decline_shift_request',$visibility) ? 'checked' : '' }} />
                                                        <label for="decline_shift_request">Decline</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Timesheet">Timesheet</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="show_timesheet" id="show_timesheet" {{ in_array('show_timesheet',$visibility) ? 'checked' : '' }} />
                                                        <label for="show_timesheet">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="add_timesheet" id="add_timesheet" {{ in_array('add_timesheet',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_timesheet">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="edit_timesheet" id="edit_timesheet" {{ in_array('edit_timesheet',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_timesheet">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="approve_status_timesheet" id="approve_status_timesheet" {{ in_array('approve_status_timesheet',$visibility) ? 'checked' : '' }} />
                                                        <label for="approve_status_timesheet">Approve</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="decline_status_timesheet" id="decline_status_timesheet" {{ in_array('decline_status_timesheet',$visibility) ? 'checked' : '' }} />
                                                        <label for="decline_status_timesheet">Decline</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Late_Call">Late Call</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Late_Call[]" value="show_late_call" id="show_late_call" {{ in_array('show_late_call',$visibility) ? 'checked' : '' }} />
                                                        <label for="show_late_call">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Late_Call[]" value="add_late_call" id="add_late_call" {{ in_array('add_late_call',$visibility) ? 'checked' : '' }} />
                                                        <label for="add_late_call">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Late_Call[]" value="assign_late_call" id="assign_late_call" {{ in_array('assign_late_call',$visibility) ? 'checked' : '' }} />
                                                        <label for="assign_late_call">Assign</label>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            @if (Auth::user()->role_id == 2 )
                                                <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                    <div class="checkbox-wrap">
                                                        <label class="form-label" for="Users">Users</label>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Users[]" value="show_client_users" id="show_client_users" {{ in_array('show_client_users',$visibility) ? 'checked' : '' }} />
                                                            <label for="show_client_users">Show</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Users[]" value="add_client_users" id="add_client_users" {{ in_array('add_client_users',$visibility) ? 'checked' : '' }} />
                                                            <label for="add_client_users">Add</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Users[]" value="edit_client_users" id="edit_client_users" {{ in_array('edit_client_users',$visibility) ? 'checked' : '' }} />
                                                            <label for="edit_client_users">Edit</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Users[]" value="status_change" id="status_change" {{ in_array('status_change',$visibility) ? 'checked' : '' }} />
                                                            <label for="status_change">Status Change</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                    <div class="checkbox-wrap">
                                                        <label class="form-label" for="Shift_Schedule">Shift Schedule</label>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Shift_Schedule[]" value="show_shift_schedule" id="show_shift_schedule" {{ in_array('show_shift_schedule',$visibility) ? 'checked' : '' }} />
                                                            <label for="show_shift_schedule">Show</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Shift_Schedule[]" value="add_shift_schedule" id="add_shift_schedule" {{ in_array('add_shift_schedule',$visibility) ? 'checked' : '' }} />
                                                            <label for="add_shift_schedule">Add</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Shift_Schedule[]" value="edit_shift_schedule" id="edit_shift_schedule" {{ in_array('edit_shift_schedule',$visibility) ? 'checked' : '' }} />
                                                            <label for="edit_shift_schedule">Edit</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                    <div class="checkbox-wrap">
                                                        <label class="form-label" for="Holiday">Holiday</label>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Holiday[]" value="show_holiday" id="show_holiday" {{ in_array('show_holiday',$visibility) ? 'checked' : '' }} />
                                                            <label for="show_holiday">Show</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Holiday[]" value="approve_holiday" id="approve_holiday" {{ in_array('approve_holiday',$visibility) ? 'checked' : '' }} />
                                                            <label for="approve_holiday">Approve</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Holiday[]" value="pending_holiday" id="pending_holiday" {{ in_array('pending_holiday',$visibility) ? 'checked' : '' }} />
                                                            <label for="pending_holiday">Pending</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                    <div class="checkbox-wrap">
                                                        <label class="form-label" for="Shift_Type">Shift Type</label>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Shift_Type[]" value="show_shift_type" id="show_shift_type" {{ in_array('show_shift_type',$visibility) ? 'checked' : '' }}/>
                                                            <label for="show_timesheet">Show</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                    <div class="checkbox-wrap">
                                                        <label class="form-label" for="Timesheet">Timesheet</label>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Timesheet[]" value="show_timesheet" id="show_timesheet" {{ in_array('show_timesheet',$visibility) ? 'checked' : '' }} />
                                                            <label for="show_timesheet">Show</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Timesheet[]" value="add_timesheet" id="add_timesheet" {{ in_array('add_timesheet',$visibility) ? 'checked' : '' }} />
                                                            <label for="add_timesheet">Add</label>
                                                        </div>
                                                        {{-- <div class="checkbox-group">
                                                            <input type="checkbox" name="Timesheet[]" value="edit_timesheet" id="edit_timesheet" {{ in_array('edit_timesheet',$visibility) ? 'checked' : '' }} />
                                                            <label for="edit_timesheet">Edit</label>
                                                        </div> --}}
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Timesheet[]" value="approve_status_timesheet" id="approve_status_timesheet" {{ in_array('approve_status_timesheet',$visibility) ? 'checked' : '' }} />
                                                            <label for="approve_status_timesheet">Approve</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Timesheet[]" value="decline_status_timesheet" id="decline_status_timesheet" {{ in_array('decline_status_timesheet',$visibility) ? 'checked' : '' }} />
                                                            <label for="decline_status_timesheet">Decline</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                    <div class="checkbox-wrap">
                                                        <label class="form-label" for="Late_Call">Late Call</label>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Late_Call[]" value="show_late_call" id="show_late_call" {{ in_array('show_late_call',$visibility) ? 'checked' : '' }} />
                                                            <label for="show_late_call">Show</label>
                                                        </div>
                                                        <div class="checkbox-group">
                                                            <input type="checkbox" name="Late_Call[]" value="add_late_call" id="add_late_call" {{ in_array('add_late_call',$visibility) ? 'checked' : '' }} />
                                                            <label for="add_late_call">Add</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endif
                                            
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" id="changetabbutton" class="btn btn-custom">Next</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Content -->

    </div>
    <!-- /Page Wrapper -->
@section('script')
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.1.62/jquery.inputmask.bundle.js"></script>
    <script type="text/javascript">
        // display image preview
       function loadFile (e,cls) {
            file = e.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function (event) {
                    $("."+cls)
                        .attr("src", event.target.result);
                };
                reader.readAsDataURL(file);
            }
        }

        $(document).ready(function() {
            
            var dtToday = new Date();
            // console.log(dtToday);
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear() - 15;
            // console.log(month);
            // console.log(day);
            // console.log(year); 
            if(month < 10){
                month = '0' + month.toString();
            } if(day < 10){
                day = '0' + day.toString();
            }    
            var minDate = year + '-' + month + '-' + day;
            var maxDate = year + '-' + month + '-' + day;
            $('#date_of_birth').attr('max', maxDate);

            jQuery("#userContact").keyup(function(e) {

                var ln = ($(this).val().length) - 1;

                if (jQuery(this).val().substr(3, 1) == "1") {

                    let a = jQuery(this).val();

                    a = a.replaceAt(3, "_");

                    jQuery(this).val(a);

                    jQuery(this).focus();

                    return false;

                }

            });

            var phones = [{
                "mask": "+1(###) ###-####"
            }, {
                "mask": "(###) ###-##############"
            }];

            jQuery('#userContact').inputmask({

                mask: phones,

                greedy: false,

                definitions: {
                    '#': {
                        validator: "[0-9]",
                        cardinality: 1
                    }
                }

            });

            jQuery.validator.addMethod("matches", function(phone, element) {

                return phone.match(/^\+?1\(?(\d{3})\)?[- ]?(\d{3})[- ]?(\d{4})$/);

            }, "Please enter valid phone number");

            // jQuery.validator.addMethod('email_rule', function(value, element) {
            //     if (/^\b[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,4}\b$/i.test(value)) {
            //         console.log(value);
            //         return true;
            //     } else {
            //         console.log('fail');
            //         return false;
            //     };
            // });
            
            $('#changetabbutton').click(function() {

                var basicstep = false;
                $('#editClientUser').validate({
                    rules: {
                        first_name: {
                            required: true,
                        },
                        last_name: {
                            required: true,
                        },
                        phone_number: {
                            required: true,
                            matches: true
                        },
                        location: {
                            required: true,
                        },
                        join_date: {
                            required: true,
                        },
                        date_of_birth:{
                            max: maxDate,                     
                        },
                    },
                    messages: {
                        first_name: "Please enter first name",
                        last_name: "Please enter last name",
                        location: "Please enter location",
                        join_date: "Please select date",
                        // date_of_birth:{
                        //     max: "You must be at least 15 years old to register.",
                        // },
                        phone_number: {
                            required: "Please enter contact",
                            // number: "Please enter only numbers"
                        }
                    },
                    submitHandler: function() {
                        if($('#myTab #visibility-tab').hasClass("active")){
                            if(basicstep === true){
                                form.submit();
                            } else {
                                $('#myTab a[href="#home"]').tab('show');
                                $('#changetabbutton').text('Next');
                                toastr.error('Please fill all required fields')
                            }
                        } else{
                            $('#myTab a[href="#visibility"]').tab('show');
                            $('#changetabbutton').text('Submit');
                            basicstep = true;
                        }
                    }
                });
               
            })
            
            $('#allVisibility').change(function () {
                var checkboxes = $('.visibility_admin').find('input[type="checkbox"]');

                if ($('#allVisibility').is(':checked')) {
                    checkboxes.each(function() {
                        $(this).prop('checked', true)
                    });

                } else {
                    checkboxes.each(function() {
                        $(this).prop('checked', false)
                    });
                }
            });
            // $('#editClientUser').validate({ // initialize the plugin
            //     rules: {
            //         name: {
            //             required: true,
            //         },
            //         phone_number: {
            //             required: true,
            //             matches: true
            //         },
            //         location: {
            //             required: true,
            //         },
            //         join_date: {
            //             required: true,
            //         },
            //         gender:{
            //             required:true,
            //         },
            //         date_of_birth:{
            //             required: true,
            //             max: maxDate,                     
            //         },
            //     },
            //     messages: {
            //         name: "Please enter nurse name",
            //         location: "Please enter nurse location",
            //         nurse_position: "Please select nurse position",
            //         join_date: "Please select date",
            //         gender: "Please select gender",
            //         date_of_birth:{
            //             required:  "Please select DOB",
            //             max: "You must be at least 15 years old to register.",
            //         },
            //         phone_number: {
            //             required: "Please enter nurse contact",
            //             // number: "Please enter only numbers"
            //         }
            //     }
            // });
        });
    </script>

    {{-- update js --}}
    <script>
        // $(document).on('click','.userUpdate',function()
        // {
        //     var _this = $(this).parents('tr');
        //     $('#e_id').val(_this.find('.user_id').text());
        //     $('#e_name').val(_this.find('.name').text());
        //     $('#e_email').val(_this.find('.email').text());
        //     $('#e_role_name').val(_this.find('.role_name').text()).change();
        //     $('#e_position').val(_this.find('.position').text()).change();
        //     $('#e_phone_number').val(_this.find('.phone_number').text());
        //     $('#e_department').val(_this.find('.department').text());
        //     $('#e_status').val(_this.find('.status_s').text()).change();
        //     $('#e_image').val(_this.find('.avatar').data('avatar'));
        // });
    </script>

    {{-- delete js --}}
    <script>
        // $(document).on('click','.userDelete',function()
        // {
        //     var _this = $(this).parents('tr');
        //     $('.e_id').val(_this.find('.id').data('id'));
        //     $('#e_avatar').val(_this.find('.avatar').data('avatar'));
        // });
    </script>
@endsection
@endsection
