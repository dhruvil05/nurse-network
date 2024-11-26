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
                        <h3 class="page-title">Add Clients User</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('listing_admin_client_users', ['client_id'=>$client_id]) }}">Clients Users</a></li>
                            <li class="breadcrumb-item active">Add User</li>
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
                <ul class="nav nav-tabs" id="myTab" role="tablist">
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
                            <form action="{{ route('add_admin_client_user_post', ['client_id'=>$client_id]) }}" method="POST" id="addClientUser"
                                enctype="multipart/form-data" autocomplete="off">
                                @csrf
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel"
                                        aria-labelledby="home-tab">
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
                    							<select name="client_id"  class="form-control @error('client_id') is-invalid @enderror">
                    							    <option value="" disabled="disabled" selected>Select Client</option>
                    								@foreach($clients as $user)
                    									<option value="{{$user->id}}" >{{$user->name}}</option>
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
                                                    id="first_name" name="first_name" placeholder="Enter First Name" value="{{old('first_name')}}">
                                                @error('name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="last_name">Last Name<span style="color: red">*</span></label>
                                                <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                                    id="last_name" name="last_name" placeholder="Enter Last Name" value="{{old('last_name')}}">
                                                @error('last_name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Email">Work Email<span style="color: red">*</span></label>
                                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                                    id="userEmail" name="email" placeholder="Enter Email" value="{{old('email')}}">
                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label for="Contact">Contact<span style="color: red">*</span></label>
                                                <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="userContact" name="phone_number"
                                                    placeholder="Enter Contact" value="{{old('phone_number')}}">
                                                <label for="phone_number" class="errer" style="display: none;">Please enter valid
                                                    number</label>
                                                @error('phone_number')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror

                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="date">Joining Date</label>
                                                <input type="date" class="form-control @error('join_date') is-invalid @enderror" id="joinDate" name="join_date"
                                                    placeholder="Enter Date" value="{{old('join_date')}}">
                                                @error('join_date')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="Location">Location<span style="color: red">*</span></label>
                                                <input type="text" class="form-control @error('location') is-invalid @enderror"  id="userLocation" name="location" placeholder="Enter Address" value="{{old('location')}}">
                                                @error('location')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        {{-- <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="job_title">Job Title<span style="color: red">*</span></label>
                                                <input type="text" class="form-control" id="job_title" name="job_title"
                                                    placeholder="Enter Job Title" value="{{old('job_title')}}">
                                            </div>
                                        </div> --}}
                                        <div class="form-row">
                                            {{-- <div class="form-group col-md-3">
                                                <label for="Gender">Gender</label>
                                                <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror" >
                                                    <option disabled="disabled" selected>Select Gender</option>
                                                    <option value="Male">Male</option>
                                                    <option value="Female">Female</option>
                                                </select>
                                                @error('gender')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="date">Date Of Birth</label>
                                                <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror"  id="date_of_birth" name="date_of_birth"
                                                    placeholder="Enter Date Of Birth" value="{{old('date_of_birth')}}">
                                                @error('date_of_birth')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div> --}}
                                            <div class="form-group col-md-6">
                                                <label for="Profile Image" class="d-none d-md-block" style="opacity: 0;">Profile Image</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Profile Image</span>
                                                    </div>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="ProfileImage"
                                                            name="image">
                                                        <label class="custom-file-label" for="Profile Image"><img src="../assets/images/attech-pin-icon.svg"></label>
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
                                                        <input type="checkbox" name="Users[]" value="show_client_users" id="show_client_users" />
                                                        <label for="show_client_users">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Users[]" value="add_client_users" id="add_client_users" />
                                                        <label for="add_client_users">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Users[]" value="edit_client_users" id="edit_client_users" />
                                                        <label for="edit_client_users">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Users[]" value="status_change" id="status_change" />
                                                        <label for="status_change">Status Change</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Shift_Schedule">Shift Schedule</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Schedule[]" value="show_shift_schedule" id="show_shift_schedule" />
                                                        <label for="show_shift_schedule">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Schedule[]" value="add_shift_schedule" id="add_shift_schedule" />
                                                        <label for="add_shift_schedule">Add</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Schedule[]" value="edit_shift_schedule" id="edit_shift_schedule" />
                                                        <label for="edit_shift_schedule">Edit</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Late_Call">Late Call</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Late_Call[]" value="show_late_call" id="show_late_call" />
                                                        <label for="show_late_call">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Late_Call[]" value="add_late_call" id="add_late_call" />
                                                        <label for="add_late_call">Add</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Timesheet">Timesheet</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="show_timesheet" id="show_timesheet" />
                                                        <label for="show_timesheet">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="edit_timesheet" id="edit_timesheet" />
                                                        <label for="edit_timesheet">Edit</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="approve_status_timesheet" id="approve_status_timesheet" />
                                                        <label for="approve_status_timesheet">Approve</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Timesheet[]" value="decline_status_timesheet" id="decline_status_timesheet"/>
                                                        <label for="decline_status_timesheet">Decline</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Holiday">Holiday</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Holiday[]" value="show_holiday" id="show_holiday" />
                                                        <label for="show_holiday">Show</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Holiday[]" value="approve_holiday" id="approve_holiday" />
                                                        <label for="approve_holiday">Approve</label>
                                                    </div>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Holiday[]" value="pending_holiday" id="pending_holiday" />
                                                        <label for="pending_holiday">Pending</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-12 col-sm-6 col-xl-4 form-group">
                                                <div class="checkbox-wrap">
                                                    <label class="form-label" for="Shift_Type">Shift Type</label>
                                                    <div class="checkbox-group">
                                                        <input type="checkbox" name="Shift_Type[]" value="show_shift_type" id="show_shift_type" />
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
                $('#addClientUser').validate({
                    rules: {
                        first_name: {
                            required: true,
                        },
                        last_name: {
                            required: true,
                        },
                        email: {
                            required: true,
                            email: true,
                            remote: {
                                url: "{{route('check.unique.email')}}",
                                type: "post",
                                data: {
                                    email: function() {
                                        return $("#userEmail").val();
                                    },
                                    _token: "{{ csrf_token() }}",
                                }
                            }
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
                        // client_id: {
                        //     required: true,
                        // },
                    },
                    messages: {
                        first_name: "Please enter first name",
                        last_name: "Please enter last name",
                        location: "Please enter nurse location",
                        nurse_position: "Please select nurse position",
                        join_date: "Please select date",
                        // client_id: "Please select client",
                        // date_of_birth:{
                        //     max: "You must be at least 15 years old to register.",
                        // },
                        email: {
                            required: "Please enter nurse email",
                            remote: "Email has been already used",
                            email: 'Please enter valid email',
                        },
                        phone_number: {
                            required: "Please enter nurse contact",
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
            
            // $('#addClientUser').validate({ // initialize the plugin
            //     rules: {
            //         name: {
            //             required: true,
            //         },
            //         email: {
            //             required: true,
            //             email: true,
            //             remote: {
            //                 url: "{{route('check.unique.email')}}",
            //                 type: "post",
            //                 data: {
            //                     email: function() {
            //                         return $("#userEmail").val();
            //                     },
            //                     _token: "{{ csrf_token() }}",
            //                 }
            //             }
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
            //         date_of_birth:{
            //             required: true,
            //             max: maxDate,                     
            //         },
            //         gender:{
            //             required: true,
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
            //         email: {
            //             required: "Please enter nurse email",
            //             remote: "Email has been already used",
            //             email: 'Please enter valid email',
            //         },
            //         phone_number: {
            //             required: "Please enter nurse contact",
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
