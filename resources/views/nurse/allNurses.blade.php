@extends('layouts.master')
@section('content')

    <?php
        $user_id = Auth::user()->id;
        $client_users_rules =  DB::select("select * from client_users_rules where user_id = '$user_id' ");
        $visibility = !empty($client_users_rules) ? unserialize($client_users_rules[0]->visibility) : [];
        $parent_id = session('parent_id');
    ?>
    <!-- Page Wrapper -->
    <div class="page-wrapper nurse_page_wrapper">
        <!-- Page Content -->
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Nurse</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="{{ route('nurses') }}">Nurses</a></li>
                            <li class="breadcrumb-item active">All Nurses</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        @if (in_array('add_nurse',$visibility) || empty($parent_id))
                            <a href="{{ route('add-nurse') }}" class="btn add-btn"><i class="fa fa-plus"></i> Add Nurse</a>
                        @endif
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <!-- Search Filter -->
            <form class="card-top-wrap" action="{{ route('nurses-search') }}" method="GET" id="searchForm" autocomplete="off">
                <div class="row card-row">
                    <div class="col-12 col-md-5 col-xl-4">
                        <div class="user-search">
                            {{-- <input type="search" class="form-control floating with-clear_search" id="search" name="search" value="{{$search??''}}" placeholder="Nurse Name"> --}}
                            <input type="search" class="form-control floating with-clear_search" id="search" name="search" 
                            value="{{ $search ?? '' }}" placeholder="Nurse Name">
                            @if (!empty($search) || !empty($selected_pos))
                            <button type="submit" class="btn clear_search"><i class="fa fa-times"></i></button>
                            @endif
                            {{-- <label class="focus-label">Nurse Name</label> --}}
                        </div>
                        
                    </div>
                    <div class="col-12 col-sm-9 col-md-5 col-xl-4">
                        <div class="form-group mb-0">
                            {{-- <label for="position">position</label> --}}
                            <select class="form-control nurse_position_selection js-states" id="states" name="states[]">
                                <option value="" selected disabled>Select Position</option>
                                @foreach ($nurse_positions as $item)
                                    <option value="{{$item->id}}" {{in_array( $item->id, $selected_pos)? 'selected': ''}}>{{$item->position_name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- <div class="col-sm-6 col-md-3"> 
                        <div class="form-group form-focus select-focus">
                            <select class="select floating" id="type_role"> 
                                <option selected disabled>-- Select Role Name --</option>
                                @foreach ($role_name as $name)
                                    <option value="{{ $name->role_type }}">{{ $name->role_type }}</option>
                                @endforeach
                            </select>
                            <label class="focus-label">Role Name</label>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-3"> 
                        <div class="form-group form-focus select-focus">
                            <select class="select floating" id="type_status"> 
                                <option selected disabled> --Select --</option>
                                @foreach ($status_user as $status)
                                <option value="{{ $status->type_name }}">{{ $status->type_name }}</option>
                                @endforeach
                            </select>
                            <label class="focus-label">Status</label>
                        </div>
                    </div> --}}

                    <div class="col-12 col-sm-3 col-md-2">
                        <button type="submit" class="btn btn-custom btn_search">Search</button>
                    </div>
                    {{-- @if (!empty($search) || !empty($selected_pos))
                        <div class="col-sm-6 col-md-3 ml-3">
                            <button class="btn btn-primary btn-block clear_search" style="width: fit-content; padding: 0 20px;"> Clear </button>
                        </div>
                    @endif --}}
                </div>
            </form>

            {{-- message --}}
            {!! Toastr::message() !!}
            <!-- /Page Header -->
            
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-12 scroll-table">
                        <div class="card-wrap">
                            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-3 card-row">
                                @foreach ($nurses as $item)
                                    <div class="col">
                                        {{-- {{dd($item)}} --}}
                                        <div class="card" style="width: 18rem;">
                                            <div class="card-body">
                                                @if ($item['user']['status'] == 'Active')
                                                <a href="javascript:void(0)" class="btn btn-sm btn-success nurse-status">{{ $item['user']['status'] }}</a>
                                                @elseif ($item['user']['status'] == 'Pending')
                                                <a href="javascript:void(0)" class="btn btn-sm btn-warning nurse-status">{{ $item['user']['status'] }}</a>
                                                @else
                                                <a href="javascript:void(0)" class="btn btn-sm btn-danger nurse-status">{{ $item['user']['status'] }}</a>
                                                @endif

                                                <span class="d-flex justify-content-between align-items-center mb-4 nurse-avatar">
                                                    <img src="{{ asset('public/' . $item['user']['avatar']) }}" style="border-radius: 50%;"
                                                        alt="image" height="50px;">
                                                    <span class="user-title">
                                                        <h5 class="card-title mb-0">{{ $item['user']['name'] }}</h5>
                                                        <p class="mb-0 nurse-mail">{{ $item['user']['email'] }}</p>
                                                    </span>
                                                    
                                                    <!-- <div class="dropdown dropdown-action">
                                                        <a class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                                                            <i class="material-icons">more_vert</i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-right" x-placement="bottom-end" style="position: absolute; will-change: transform; top: 0px; left: 0px; transform: translate3d(-96px, 33px, 0px);">
                                                            @if ($item['user']['status'] == 'Active')
                                                                <a href="{{route('update-nurse-status', ['id'=> $item['user']['id']])}}" class="dropdown-item rounded-icon" title="Mark as Inactive"><i class="fa-solid fa-user-xmark"></i></a>
                                                            @else
                                                                <a href="{{route('update-nurse-status', ['id'=> $item['user']['id']])}}" class="dropdown-item rounded-icon" title="Mark as Active"><i class="fa-solid fa-user-check"></i></a>
                                                            @endif
                                                        </div>
                                                    </div> -->
                                                </span>
                                                <div class="nurse_info_main">
                                                    <div class="d-flex align-items-center nurse-info-detail">
                                                        <?php
                                                        $date = new DateTime($item['user']['join_date']);
                                                        $result = $date->format('m/d/Y');
                                                        ?>
                                                        <i class="fa fa-calendar m-r-5"></i>
                                                        <p class="card-text">{{ $result }}</p>
                                                    </div>
                                                    <div class="d-flex align-items-center nurse-info-detail">
                                                        <i class="fa fa-phone m-r-5"></i>
                                                        <p class="card-text" pattern="[7-9]{1}[0-9]{9}">{{ $item['user']['phone_number'] }}</p>
                                                    </div>
                                                    <div class="d-flex align-items-center nurse-info-detail">
                                                        <i class="fa fa-map-marker m-r-5"></i>
                                                        <p class="card-text">{{ $item['location'] ?? 'location' }}</p>
                                                    </div>
                                                    <div class="d-flex align-items-center nurse-info-detail">
                                                        <i class="fa fa-solid fa-tag m-r-5"></i>
                                                        <p class="card-text">{{ $item['position_name'] ?? 'position' }}</p>
                                                    </div>
                                                </div>
                                                <span class="card-btn-wrap">
                                                    @if (in_array('update_nurse_status',$visibility) || empty($parent_id))
                                                        
                                                        @if ($item['user']['status'] == 'Active')
                                                            <a href="#" class="dropdown-item change-user-status rounded-icon" data-url="{{route('update-nurse-status', ['id'=> $item['user']['id']])}}" data-id="{{ $item['user']['id'] }}" title="Mark as Inactive">
                                                                <i class="fa-solid fa-user-xmark" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>Mark as Inactive</a>
                                                        @else
                                                            <a href="#" class="dropdown-item change-user-status rounded-icon" data-url="{{route('update-nurse-status', ['id'=> $item['user']['id']])}}" data-id="{{ $item['user']['id'] }}" title="Mark as Active">
                                                                <i class="fa-solid fa-user-check" style="color: <?php echo '#38AF00'; ?>; --box-bg-color:<?php echo '#38AF00'; ?>10;"></i> Mark as Active</a>
                                                        @endif
                                                    @endif
                                                    @if (in_array('edit_nurse',$visibility) || empty($parent_id))
                                                                
                                                        <a href="{{ route('edit-nurse', ['id' => $item['user']['id']]) }}" class="dropdown-item userUpdate rounded-icon card-btn" data-id="{{ $item['user']['id'] }}" title="Edit">
                                                            <i class="fa fa-pencil m-r-5" style="color: <?php echo '#107BBF'; ?>; --box-bg-color:<?php echo '#107BBF'; ?>10;"></i>Edit</a>
                                                    @endif
                                                    @if (auth()->user()->role_id == 1 && (in_array('change_nurse_password', $visibility) || empty($parent_id)))

                                                        <a class="dropdown-item change_password rounded-icon card-btn" data-user_id="{{ $item['user']['id'] }}" title="Reset Password">
                                                        <i class="fa fa-key" style="color: <?php echo '#107BBF'; ?>; --box-bg-color:<?php echo '#107BBF'; ?>10;"></i>Reset Password</a>
                                                    @endif
                                                    @if (in_array('delete_nurse',$visibility) || empty($parent_id))

                                                        <a class="dropdown-item userDelete rounded-icon card-btn" href="#" data-id="{{ $item['user']['id'] }}"
                                                            data-toggle="modal" data-target="#delete_user" title="Delete">
                                                            <i class="fa fa-trash-o m-r-5" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>Delete</a>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Content -->

        <!-- Add User Modal -->
        <div id="add_user" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('user/add/save') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input class="form-control @error('name') is-invalid @enderror" type="text"
                                            id="" name="name" value="{{ old('name') }}"
                                            placeholder="Enter Name">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Emaill Address</label>
                                    <input class="form-control" type="email" id="" name="email"
                                        placeholder="Enter Email">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Role Name</label>
                                    <select class="select" name="role_name" id="role_name">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($role_name as $role)
                                        <option value="{{ $role->role_type }}">{{ $role->role_type }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Position</label>
                                    <select class="select" name="position" id="position">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($position as $positions)
                                        <option value="{{ $positions->position }}">{{ $positions->position }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input class="form-control" type="tel" id="" name="phone"
                                            placeholder="Enter Phone">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Department</label>
                                    <select class="select" name="department" id="department">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($department as $departments)
                                        <option value="{{ $departments->department }}">{{ $departments->department }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Status</label>
                                    <select class="select" name="status" id="status">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($status_user as $status)
                                        <option value="{{ $status->type_name }}">{{ $status->type_name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Photo</label>
                                    <input class="form-control" type="file" id="image" name="image">
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" class="form-control" name="password"
                                            placeholder="Enter Password">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Repeat Password</label>
                                    <input type="password" class="form-control" name="password_confirmation"
                                        placeholder="Choose Repeat Password">
                                </div>
                            </div>
                            <div class="submit-section">
                                <button type="submit" class="btn btn-primary submit-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Add User Modal -->

        <!-- Edit User Modal -->
        <div id="edit_user" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <br>
                    <div class="modal-body">
                        <form action="{{ route('update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_id" id="e_id" value="">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input class="form-control" type="text" name="name" id="e_name"
                                            value="" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Email</label>
                                    <input class="form-control" type="text" name="email" id="e_email"
                                        value="" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Role Name</label>
                                    <select class="select" name="role_name" id="e_role_name">
                                        {{-- @foreach ($role_name as $role)
                                        <option value="{{ $role->role_type }}">{{ $role->role_type }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Position</label>
                                    <select class="select" name="position" id="e_position">
                                        {{-- @foreach ($position as $positions)
                                        <option value="{{ $positions->position }}">{{ $positions->position }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input class="form-control" type="text" id="e_phone_number" name="phone"
                                            placeholder="Enter Phone">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Department</label>
                                    <select class="select" name="department" id="e_department">
                                        {{-- @foreach ($department as $departments)
                                        <option value="{{ $departments->department }}">{{ $departments->department }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Status</label>
                                    <select class="select" name="status" id="e_status">
                                        {{-- @foreach ($status_user as $status)
                                        <option value="{{ $status->type_name }}">{{ $status->type_name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Photo</label>
                                    <input class="form-control" type="file" id="image" name="images">
                                    <input type="hidden" name="hidden_image" id="e_image" value="">
                                    <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                                </div>

                            </div>
                            <br>
                            <div class="submit-section">
                                <button type="submit" class="btn btn-primary submit-btn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Edit Salary Modal -->
        <!-- Change User Password Modal -->
        <div class="modal custom-modal fade" id="change_user_password" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="modal-body">
                        <div class="form-header">
                            <h3>Reset Password</h3>
                        </div>
                        <div class="modal-btn delete-action">
                            <form method="POST" id="changePasswordForm">
                                <div class="row mb-4">
                                    <input type="hidden" class="change_passwd_user_id" value="" name="user_id">
                                    <div class="col">
                                        <input type="password" class="form-control reset_password mb-2"
                                            name="reset_password" value="" placeholder="Password">
                                        
                                        <input type="password" class="form-control reset_confirm_password mb-2"
                                            name="reset_confirm_password" value="" placeholder="Confirm Password">
                                    </div>
                                    {{-- <div class="col">
                                        <input type="password" class="form-control reset_confirm_password"
                                            name="confirm_password" value="" placeholder="Confirm Password">
                                    </div> --}}
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit"
                                            class="btn btn-primary continue-btn submit-passwd-btn">Submit</button>
                                    </div>
                                    {{-- <div class="col-6">
                                        <a href="javascript:void(0);" data-dismiss="modal"
                                            class="btn btn-primary cancel-btn checkCancel">No</a>
                                    </div> --}}
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Change User Password Modal -->
        <!-- Delete User Modal -->
        <div class="modal custom-modal fade" id="delete_user" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="form-header">
                            <h3>Delete Nurse</h3>
                            <p>Are you sure want to delete?</p>
                        </div>
                        <div class="modal-btn delete-action">
                            <form action="{{ route('delete-nurse') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" class="e_id" value="">
                                <input type="hidden" name="avatar" id="e_avatar" value="">
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit"
                                            class="btn btn-primary continue-btn submit-btn">Delete</button>
                                    </div>
                                    <div class="col-6">
                                        <a href="javascript:void(0);" data-dismiss="modal"
                                            class="btn btn-primary cancel-btn">Cancel</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Delete User Modal -->
    </div>
    <!-- /Page Wrapper -->
@section('script')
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
        $(document).ready(function() {
            $('.nurse_position_selection').select2({
                placeholder: "Select Position"
            });

            $('.select2-search').css({'position':'relative', 'bottom':'36px'});

        });
        $(document).on('click', '.userDelete', function() {
            var _this = $(this);

            $('.e_id').val(_this.attr("data-id"));
            // $('#e_avatar').val(_this.find('.avatar').data('avatar'));
        });

        $(".clear_search").on('click', function(){
            $('.with-clear_search').val('');
            $('#states').val([]);
            // $('#searchForm').submit();
            window.location.reload();  
        });

        $(document).on('click','.change-user-status',function()
        {
            let url = $(this).attr('data-url');
            swal({
                title: '',
                text: "Are you sure you want to change status?",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
            }).then(function (res) {
                if (res.value == true) {
                    $.ajax({
                        type: 'GET',
                        url: url,
                        processData: false,
                        contentType: false,
                        success: function(res) {
                            if(res.status == 1){
                                toastr.success(res.message);
                                setInterval(() => {
                                    location.reload(true);
                                }, 1500);
                            }else{
                                toastr.error(res.message);
                            }
                        }
                    });
                }
            }).catch(swal.noop);
        });

        $(document).on('click','.change_password',function()
        {
            var user_id = $(this).data('user_id');

            $(".change_passwd_user_id").val(user_id);
            $('#change_user_password').modal('show');

            console.log(user_id);
        });

        $(".submit-passwd-btn").click(function() {
            $('#changePasswordForm').validate({
                rules: {
                    reset_password: {
                    minlength: 6,
                    maxlength: 30,
                    required: true,
                    
                    },
                    reset_confirm_password: {
                    equalTo: ".reset_password",
                    },
                },
                messages: {
                    reset_password:{
                        required: "Please, Enter the password."
                    },
                    reset_confirm_password:{
                        equalTo: "please, enter the same password"
                    }
                },
                submitHandler: function (form) {
                    $('.submit-passwd-btn').prop('disabled', true);
                    let password = $('.reset_password').val();
                    let confirm_password = $('.reset_confirm_password').val();
                    let user_id = $(".change_passwd_user_id").val();

                    if(password == confirm_password){
                        let formdata = new FormData();
                            formdata.append('_token', "{{ csrf_token() }}")
                            formdata.append('password', password);
                            formdata.append('confirm_password', confirm_password);
                            formdata.append('user_id', user_id);

                        $.ajax({
                            type: 'POST',
                            url: "{{ route('users_password_change') }}",
                            processData: false,
                            contentType: false,
                            data: formdata,
                            success: function(res) {
                                if (res.status == 1) {
                                    $('#change_user_password').modal('hide');
                                    toastr.success(res.message);
                                    $('.reset_password').val('');
                                    $('.reset_confirm_password').val('');
                                    $('.change_passwd_user_id').val('')
                                    $('.submit-passwd-btn').prop('disabled', false);
                                } else {
                                    toastr.error(res.message);
                                    password.val('');
                                    confirm_password.val('');
                                }
                            }
                        });
                    }

                }

            });
        });
        $(document).ready(function() {
            $("#change_user_password").on("hidden.bs.modal", function() {
                $(".reset_password").val("");
                $(".reset_confirm_password").val("");  
            });
        });
    </script>
@endsection

@endsection
