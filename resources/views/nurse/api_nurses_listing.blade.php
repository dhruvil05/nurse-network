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
                        <h3 class="page-title">API Nurses</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active"><a href="{{ route('nurses') }}">Nurses</a></li>
                            <li class="breadcrumb-item active">API Nurses</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        @if (in_array('add_nurse',$visibility) || empty($parent_id))
                            <a href="{{ route('company-add-nurse') }}" class="btn add-btn"><i class="fa fa-plus"></i> Add Nurse</a>
                        @endif
                    </div>
                </div>
            </div>
            <!-- /Page Header -->


            {{-- message --}}
            {!! Toastr::message() !!}
            <!-- /Page Header -->
            
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-12 scroll-table">
                        <div class="card-wrap">
                            <div class="row">
                                <div class="col-md-12 scroll-table">
                                    <div class="table-responsive">
                                        <table class="table table-striped custom-table datatable" id="clientDataList" style="width: 100%">
                                            <thead>
                                                <tr>
                                                    <th>No</th>
                                                    <th>FullName</th>
                                                    <th>FirstName</th>
                                                    <th>LastName</th>
                                                    <th>Email</th>
                                                    <th>City</th>
                                                    <th>Hire Date</th>
                                                    <th>Status</th>
                                                    <th class="action-head">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if (count($nurses) > 0)
                                                    @foreach ($nurses as $key => $item)
                                                    <tr>
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $item['FullName'] ?? '-' }}</td>
                                                        <td>{{ $item['FirstName'] ?? '-' }}</td>
                                                        <td>{{ $item['LastName'] ?? '-' }}</td>
                                                        <td>{{ $item['EmailAddress'] ?? '-' }}</td>
                                                        <td>{{ $item['City'] ?? '-' }}</td>
                                                        <td><?php echo date("m/d/Y", strtotime($item['EmpAddedDate'])) ?></td>
                                                        <td>
                                                            @if ($item['Status'] == 0)
                                                                <span class="position" style="color:  #ffa500">Pending</span>
                                                            @elseif ($item['Status'] == 1)
                                                                <span class="position" style="color:  #1eb53a">Active</span>
                                                            @elseif ($item['Status'] == 2)
                                                                <span class="position" style="color:  #fb0303">Inactive</span>
                                                            @else
                                                                <span class="position" style="color:  #fb0303">-</span>
                                                            @endif
                                                            
                                                        </td>
                                                        <td class="action-wrap">
                                                            <div class="dropdown dropdown-action">
                                                                <a href="#" class="action-icon dropdown-toggle"
                                                                data-toggle="dropdown" aria-expanded="false"><i
                                                                    class="material-icons">more_vert</i></a>
                                                                <div class="dropdown-menu dropdown-menu-center">
                                                                    @if (in_array('update_nurse_status',$visibility) || empty($parent_id))
                                                                    
                                                                        @if ($item['Status'] == '1')
                                                                            <a href="#" class="dropdown-item change-user-status" data-url="{{route('company-nurses-inactive', ['id'=> $item['EmployeeId']])}}" data-id="{{ $item['EmployeeId'] }}" title="Mark as Inactive">
                                                                                <i class="fa-solid fa-user-xmark" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>Mark as Inactive</a>
                                                                        @else
                                                                            <a href="#" class="dropdown-item change-user-status" data-url="{{route('company-nurses-inactive', ['id'=> $item['EmployeeId']])}}" data-id="{{ $item['EmployeeId'] }}" title="Mark as Active">
                                                                                <i class="fa-solid fa-user-check" style="color: <?php echo '#38AF00'; ?>; --box-bg-color:<?php echo '#38AF00'; ?>10;"></i> Mark as Active</a>
                                                                        @endif
                                                                    @endif
                                                                    @if (in_array('edit_nurse',$visibility) || empty($parent_id))
                                                                            
                                                                        <a href="{{ route('company-edit-nurses', ['id' => $item['EmployeeId']]) }}" class="dropdown-item userUpdate card-btn" data-id="{{ $item['EmployeeId'] }}" title="Edit">
                                                                            <i class="fa fa-pencil m-r-5" style="color: <?php echo '#107BBF'; ?>; --box-bg-color:<?php echo '#107BBF'; ?>10;"></i>Edit</a>
                                                                    @endif
                                                                    @if (auth()->user()->role_id == 1 && (in_array('change_nurse_password', $visibility) || empty($parent_id)))

                                                                        <a class="dropdown-item change_password card-btn" data-user_id="{{ $item['EmployeeId'] }}" title="Reset Password">
                                                                        <i class="fa fa-key" style="color: <?php echo '#107BBF'; ?>; --box-bg-color:<?php echo '#107BBF'; ?>10;"></i>Reset Password</a>
                                                                    @endif
                                                                    @if (in_array('delete_nurse',$visibility) || empty($parent_id))

                                                                        <a class="dropdown-item userDelete card-btn" href="#" data-id="{{ $item['EmployeeId'] }}"
                                                                            data-toggle="modal" data-target="#delete_user" title="Delete">
                                                                            <i class="fa fa-trash-o m-r-5" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>Delete</a>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    @endforeach
                                                @else
                                                    <tr>
                                                        <h4> Data Not Found </h4>
                                                    </tr>
                                                @endif

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Content -->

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
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit"
                                            class="btn btn-primary continue-btn submit-passwd-btn">Submit</button>
                                    </div>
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
                            <form action="{{ route('company-nurses-delete') }}" method="POST">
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
