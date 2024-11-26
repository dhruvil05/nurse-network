@extends('layouts.master')
@section('content')
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <!-- Page Content -->
        <div class="content container-fluid">
            <?php 
                $client_id = Route::current()->parameter('client_id') ?? '';
            ?>
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Edit Clients User</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('listing_admin_client_users', ['client_id'=>$client_id]) }}">Clients Users</a></li>
                            <li class="breadcrumb-item active">Edit User</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        <a href="{{route('listing_admin_client_users', ['client_id'=>$client_id])}}" class="btn back-btn btn-primary"><i class="fa fa-arrow-left"></i> Back </a>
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
                            <form action="{{ route('edit_admin_client_user_post', ['client_id'=>$client_id, 'id'=>$user->id]) }}" method="POST" id="editClientUser"
                                enctype="multipart/form-data">
                                @csrf                            
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel"
                                        aria-labelledby="home-tab">
                                        <input type="hidden" name="user_id" value="{{$user->id}}">
                                        {{-- <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="client_id">Clients<span style="color: red">*</span></label>
                                                <?php
                    								$clients = DB::table('users')
                    								->select('users.id','users.name','clients.user_id')
                    								->join('clients','clients.user_id','=','users.id')
                    								->where(['role_name' => 'Client'])
                    								->where(['status' => 'Active'])
                    								->get();
                    								
                    							?>
                    							<select name="client_id"  class="form-control @error('client_id') is-invalid @enderror" disabled>
                    							    
                    								@foreach($clients as $client)
                    									<option value="{{$client->id}}" {{$client_id == $client->id ? 'selected' : '' }}>{{$client->name}}</option>
                    								@endforeach
                    							</select>
                                                @error('client_id')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            
                                        </div> --}}
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="first_name">First Name<span style="color: red">*</span></label>
                                                <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                                    id="first_name" name="first_name" placeholder="Enter First Name" value="{{$user->first_name}}">
                                                @error('first_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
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
                                                    placeholder="Enter Address" value="{{$user->location}}">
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
                                        <div class="row visibility_parent">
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
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Timesheet">Timesheet</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="show_timesheet" id="show_timesheet" {{ in_array('show_timesheet',$visibility) ? 'checked' : '' }} />
                                                        <label for="show_timesheet">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="edit_timesheet" id="edit_timesheet" {{ in_array('edit_timesheet',$visibility) ? 'checked' : '' }} />
                                                        <label for="edit_timesheet">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="approve_status_timesheet" id="approve_status_timesheet" {{ in_array('approve_status_timesheet',$visibility) ? 'checked' : '' }}/>
                                                        <label for="approve_status_timesheet">Approve</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="decline_status_timesheet" id="decline_status_timesheet" {{ in_array('decline_status_timesheet',$visibility) ? 'checked' : '' }}/>
                                                        <label for="decline_status_timesheet">Decline</label>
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
                    },
                    messages: {
                        first_name: "Please enter first name",
                        last_name: "Please enter last name",
                        location: "Please enter nurse location",
                        nurse_position: "Please select nurse position",
                        join_date: "Please select date",
                        phone_number: {
                            required: "Please enter nurse contact",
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
                var checkboxes = $('.visibility_parent').find('input[type="checkbox"]');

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
