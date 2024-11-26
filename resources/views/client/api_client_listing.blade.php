@extends('layouts.master')
@section('content')
    <?php
        $user_id = Auth::user()->id;
        $client_users_rules =  DB::select("select * from client_users_rules where user_id = '$user_id' ");
        $visibility = !empty($client_users_rules) ? unserialize($client_users_rules[0]->visibility) : [];

        $parent_id = session('parent_id');
    ?>
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <!-- Page Content -->
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Client Management</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Client</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        @if (in_array('add_client', $visibility) || empty($parent_id))
                            <a href="{{ route('company/client/create') }}" class="btn add-btn"><i class="fa fa-plus"></i> Add Client</a>
                        @endif
                    </div>
                </div>
            </div>
			<!-- /Page Header -->

            {{-- message --}}
            {!! Toastr::message() !!}

            <!-- /Page Header -->
            <div class="scroll-wrap scroll-data-table">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="table-responsive">
                            <table class="table table-striped datatable custom-table" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Code</th>
                                        <th>Name</th>
                                        <th>City</th>
                                        <th>ClientAddedDate</th>
                                        <th>ClientStatus</th>
                                        <th class="action-head">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($clients as $key => $client )
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $client['Code'] ?? "" }}</td>
                                            <td>{{ $client['Name'] ?? "" }}</td>
                                            <td>{{ $client['City'] ?? "" }}</td>
                                            <td>{{ $client['ClientAddedDate'] ?? "" }}</td>
                                            <td>{{ $client['ClientStatus']['Description'] ?? "" }}</td>
                                            <td class="action-wrap">
                                                <div class="dropdown dropdown-action">
                                                    <a class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                                                        <i class="material-icons">more_vert</i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                            <a title="Edit" href="{{ route("company/client/edit", ['id' => $client['ClientID']]) }}" class="dropdown-item userUpdate" data-id="{{ $client['ClientID'] }}">
                                                                <i class="fa fa-pencil m-r-5"></i>
                                                            </a>

                                                            <a title="Delete" href="{{route("company/client", ['id' => $client['ClientID']])}}" class="dropdown-item userDelete" data-id="{{ $client['ClientID'] }}" data-toggle="modal" data-target="#delete_client">
                                                                <i class="fa fa-trash-o m-r-5" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>
                                                            </a>

                                                            <a class="dropdown-item status-change" data-url="{{ route("company/client/status", ['id' => $client['ClientID']]) }}" title="{{ $client['ClientStatusID'] == '1' ? 'Mark as Inactive' : 'Mark as Active' }}">
                                                                {!! $client['ClientStatusID'] == '1' ? '<i class="fa-solid fa-user-xmark"></i>' : '<i class="fa-solid fa-user-check"></i>' !!}
                                                            </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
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
                                        <input class="form-control @error('name') is-invalid @enderror" type="text" id="" name="name" value="{{ old('name') }}" placeholder="Enter Name">
                                    </div>
                                </div>
                                <div class="col-sm-6"> 
                                    <label>Emaill Address</label>
                                    <input class="form-control" type="email" id="" name="email" placeholder="Enter Email">
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-sm-6"> 
                                    <label>Role Name</label>
                                    {{--<select class="select" name="role_name" id="role_name">
                                        <option selected disabled> --Select --</option>
                                        @foreach ($role_name as $role )
                                        <option value="{{ $role->role_type }}">{{ $role->role_type }}</option>
                                        @endforeach
                                    </select>--}}
                                </div>
                                <div class="col-sm-6"> 
                                    <label>Position</label>
                                    {{--<select class="select" name="position" id="position">
                                        <option selected disabled> --Select --</option>
                                        @foreach ($position as $positions )
                                        <option value="{{ $positions->position }}">{{ $positions->position }}</option>
                                        @endforeach
                                    </select>--}}
                                </div>
                            </div>
                            <br>
                            <div class="row"> 
                                <div class="col-sm-6"> 
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input class="form-control" type="tel" id="" name="phone" placeholder="Enter Phone">
                                    </div>
                                </div>
                                <div class="col-sm-6"> 
                                    <label>Department</label>
                                    {{--<select class="select" name="department" id="department">
                                        <option selected disabled> --Select --</option>
                                        @foreach ($department as $departments )
                                        <option value="{{ $departments->department }}">{{ $departments->department }}</option>
                                        @endforeach
                                    </select>--}}
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-sm-6"> 
                                    <label>Status</label>
                                    {{--<select class="select" name="status" id="status">
                                        <option selected disabled> --Select --</option>
                                        @foreach ($status_user as $status )
                                        <option value="{{ $status->type_name }}">{{ $status->type_name }}</option>
                                        @endforeach
                                    </select>--}}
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
                                        <input type="password" class="form-control" name="password" placeholder="Enter Password">
                                    </div>
                                </div>
                                <div class="col-sm-6"> 
                                    <label>Repeat Password</label>
                                    <input type="password" class="form-control" name="password_confirmation" placeholder="Choose Repeat Password">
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
                    <div class="modal-body">
                        <form action="{{ route('update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_id" id="e_id" value="">
                            <div class="row"> 
                                <div class="col-sm-6"> 
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input class="form-control" type="text" name="name" id="e_name" value="" />
                                    </div>
                                </div>
                                <div class="col-sm-6"> 
                                    <label>Email</label>
                                    <input class="form-control" type="text" name="email" id="e_email" value=""/>
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-sm-6"> 
                                    <label>Role Name</label>
                                    {{--<select class="select" name="role_name" id="e_role_name">
                                        @foreach ($role_name as $role )
                                        <option value="{{ $role->role_type }}">{{ $role->role_type }}</option>
                                        @endforeach
                                    </select>--}}
                                </div>
                                <div class="col-sm-6"> 
                                    <label>Position</label>
                                    {{--<select class="select" name="position" id="e_position">
                                        @foreach ($position as $positions )
                                        <option value="{{ $positions->position }}">{{ $positions->position }}</option>
                                        @endforeach
                                    </select>--}}
                                </div>
                            </div>
                            <br>
                            <div class="row"> 
                                <div class="col-sm-6"> 
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input class="form-control" type="text" id="e_phone_number" name="phone" placeholder="Enter Phone">
                                    </div>
                                </div>
                                <div class="col-sm-6"> 
                                    <label>Department</label>
                                    {{--<select class="select" name="department" id="e_department">
                                        @foreach ($department as $departments )
                                        <option value="{{ $departments->department }}">{{ $departments->department }}</option>
                                        @endforeach
                                    </select>--}}
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-sm-6"> 
                                    <label>Status</label>
                                    {{--<select class="select" name="status" id="e_status">
                                        @foreach ($status_user as $status )
                                        <option value="{{ $status->type_name }}">{{ $status->type_name }}</option>
                                        @endforeach
                                    </select>--}}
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
        <div class="modal custom-modal fade" id="delete_client" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="form-header">
                            <h3>Delete Client</h3>
                            <p>Are you sure want to delete?</p>
                        </div>
                        <div class="modal-btn delete-action">
                            <form action="{{ route('company/client/delete') }}" method="POST">
                                @csrf
                                <input type="hidden" name="client_id" class="client_delete" value="">
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit" class="btn btn-primary continue-btn submit-btn">Delete</button>
                                    </div>
                                    <div class="col-6">
                                        <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-primary cancel-btn">Cancel</a>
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
        $(document).on('click','.userUpdate',function()
        {
            var _this = $(this).parents('tr');
            $('#e_id').val(_this.find('.user_id').text());
            $('#e_name').val(_this.find('.name').text());
            $('#e_email').val(_this.find('.email').text());
            $('#e_role_name').val(_this.find('.role_name').text()).change();
            $('#e_position').val(_this.find('.position').text()).change();
            $('#e_phone_number').val(_this.find('.phone_number').text());
            $('#e_department').val(_this.find('.department').text());
            $('#e_status').val(_this.find('.status_s').text()).change();
            $('#e_image').val(_this.find('.avatar').data('avatar'));
        });
    </script>

    {{-- delete js --}}
    <script>
        $(document).on('click','.userDelete',function()
        {
            var _this = $(this).parents('tr');
            $('.client_delete').val(_this.find('.userDelete').data('id'));
        });

        $(document).on('click','.status-change',function()
        {
            var url = $(this).data('url');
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
                       url: url,
                       type: "GET",
                       success: function( res ) {
                            if(res.status == 1){
                                toastr.success(res.message);
                                setTimeout(() => {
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
