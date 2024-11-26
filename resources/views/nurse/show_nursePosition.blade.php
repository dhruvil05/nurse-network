@extends('layouts.master')
@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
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
                        <h3 class="page-title">Nurse Classification</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Nurse Classification</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        @if (in_array('add_nurse_position',$visibility) || empty($parent_id))

                            <a href="javasctipt:void(0)" class="btn add-btn add_nuresePosition"><i class="fa fa-plus"></i> Add
                                Nurse Classification</a>
                        @endif
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            <!-- Search Filter -->


            {{-- message --}}
            {!! Toastr::message() !!}

            <!-- /Page Header -->
            <div class="scroll-wrap scroll-data-table">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="table-responsive">
                            <table class="table table-striped custom-table datatable" id="clientDataList" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Name</th>
                                        <th>Created At</th>
                                        <th>Edit</th>
                                        <th>Delete</th>
                                    </tr>
                                </thead>
                                
                                <tbody>
                                    @foreach ($positions as $key => $position)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $position->position_name }}</td>
                                            <td>{{ date('m/d/Y', strtotime($position->created_at)) }}</td>
                                            <td>
                                                @if (in_array('edit_nurse_position',$visibility) || empty($parent_id))

                                                    <a class="btn edit_nuresePosition rounded-icon-hover" title="Edit {{ $position->position_name }}"
                                                        np_id="{{ $position->id }}" np_name="{{ $position->position_name }}"
                                                        style="background-color: transparent; ">
                                                        <i class="fa fa-pencil" style="color: <?php echo '#107BBF'; ?>; --box-bg-color:<?php echo '#107BBF'; ?>10;"></i>
                                                    </a>
                                                @else
                                                    <span class="text-red">*No Permit</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if (in_array('delete_nurse_position',$visibility) || empty($parent_id))
                                                    <button class="btn delete_nuresePosition rounded-icon-hover" np_id="{{ $position->id }}"
                                                        np_name="{{ $position->position_name }}" title="Delete {{ $position->position_name }}"
                                                        style="background-color: transparent; ">
                                                        <i class="fa fa-trash-o" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>
                                                    </button>
                                                @else
                                                    <span class="text-red">*No Permit</span>
                                                @endif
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

        <!-- Add Nurse Position Modal -->
        <div id="add_nuresePosition" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered " role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Nurse Classification</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('nurses/add_nuresePosition') }}" method="POST" id="add_nuresePosition-data"
                            enctype="multipart/form-data" autocomplete="off">
                            @csrf
                            <input type="hidden" name="user_id" id="e_id" value="">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-0">
                                        <label>Position <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="nurse_position" id="nurse_position"
                                            value="" />
                                    </div>
                                </div>
                            </div>
                            <div class="submit-section">
                                <button type="submit" id="add_nuresePosition-btn"
                                    class="btn btn-primary submit-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Add User Modal -->

        <!-- Edit User Modal -->
        <div id="edit_nuresePosition" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Nurse Classification</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('nurses/edit_nuresePosition') }}" method="POST"
                            id="editNuresePosition-getdata" enctype="multipart/form-data" autocomplete="off">
                            @csrf
                            <input type="hidden" name="np_id" id="np_id" value="">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-0">
                                        <label>Postion<span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" name="np_name" id="np_name"
                                            value="" />
                                    </div>
                                </div>
                            </div>
                            <div class="submit-section">
                                <button type="submit" id="editNuresePosition-button" class="btn btn-primary submit-btn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Edit Salary Modal -->

        <!-- Delete User Modal -->
        <div class="modal custom-modal fade" id="delete_user" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="modal-body">
                        <div class="form-header">
                            <h3>Delete Nurse Classification</h3>
                            <p>Are you sure want to delete?</p>
                        </div>
                        <div class="modal-btn delete-action">
                            <form action="{{ route('delete-nurse') }}" method="POST">
                                @csrf
                                <input type="hidden" name="id" class="e_id" value="">
                                <input type="hidden" name="id" class="e_name" value="">
                                <input type="hidden" name="avatar" id="e_avatar" value="">
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit"
                                            class="btn btn-custom w-100 nuresePosition-btn">Delete</button>
                                    </div>
                                    <div class="col-6">
                                        <a href="javascript:void(0);" data-dismiss="modal"
                                            class="btn btn-custom w-100 cancel-btn">Cancel</a>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>


    {{-- delete js --}}
    <script>
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).ready(function() {
            $(".add_nuresePosition").click(function() {
                $('#add_nuresePosition').modal('show');
            });

            $(".edit_nuresePosition").click(function() {
                var np_id = $(this).attr("np_id");
                var np_name = $(this).attr("np_name");
                $('#np_id').val(np_id);
                $('#np_name').val(np_name);
                $('#edit_nuresePosition').modal('show');
            });

            $(".delete_nuresePosition").on("click",function () {
                var np_id = $(this).attr("np_id");
                var np_name = $(this).attr("np_name");
                $('.e_id').val(np_id);
                $('.e_name').val(np_name);
                // alert(np_id,np_name);
                $('#delete_user').modal('show');
            });

            $(".nuresePosition-btn").on("click", function() {
                let np_id = $('.e_id').val();
                // var np_name = $(this).attr("np_name");

                // swal({
                //     title: '',
                //     text: "Are you sure you want to delete  " + np_name + " ?",
                //     showCancelButton: true,
                //     confirmButtonColor: '#3085d6',
                //     cancelButtonColor: '#d33',
                //     confirmButtonText: 'Ok',
                // }).then(function(res) {

                    // if (res == true) {
                        console.log(np_id);
                        $.ajax({
                            url: "{{ route('nurses/delete_nuresePosition') }}",
                            type: "POST",
                            data: "id=" + np_id,
                            success: function(result) {
                                var obj = $.parseJSON(result);
                                if (obj.status == '1') {

                                    toastr.success('Nurse Position Deleted Successfully.', 'Success');                                    

                                    // setTimeout(() => {
                                    // }, 2000);
                                    // swal({
                                    //     position: 'top-right',
                                    //     type: 'success',
                                    //     title: obj.msg,
                                    //     showConfirmButton: false,
                                    //     timer: 2000
                                    // });
                                    window.location.reload();
                                }
                            }
                        });
                    // } else if (res.dismiss == 'cancel') {

                    // }
                });
            // });

        });
    </script>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#add_nuresePosition-btn').click(function() {
                // alert('123');
                $('#add_nuresePosition-data').validate({
                    rules: {
                        nurse_position: 'required',
                    },
                    messages: {
                        nurse_position: 'Please enter your shift position',
                    },
                    submitHandler: function(form) {
                        form.submit();
                    }
                });
            });

            $('#editNuresePosition-button').click(function() {
                // alert('123');
                $('#editNuresePosition-getdata').validate({
                    rules: {
                        np_name: 'required',
                    },
                    messages: {
                        np_name: 'Please enter your shift positon',
                    },
                    submitHandler: function(form) {
                        form.submit();
                    }
                });
            });
        });

        $(document).ready(function() {
                $("#add_nuresePosition").on("hidden.bs.modal", function() {
                    $("#nurse_position").val("").change();
                });
            });

    </script>
@endsection

@endsection
