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
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Shift Request</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('form/shiftlist/page') }}">Shift</a></li>
                            <li class="breadcrumb-item active">Shift Request</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                    </div>
                </div>
            </div>
            <!-- /Page Header -->
            {{-- message --}}
            {!! Toastr::message() !!}
            <!-- Content Starts -->
            <div class="scroll-wrap scroll-data-table">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="table-responsive top-border-table">
                            <table class="table table-striped custom-table datatable no-footer dataTable">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Nurse</th>
                                        <th>Nurse Position</th>
                                        <th>Shift Date</th>
                                        <th>Shift Name</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($schedule_shift_data as $key => $shift)
                                    <?php
                                    $shift_data = DB::select("select * from shifts where shift_type = '$shift->shift_id' AND nurse_position = '$shift->position_id'");
                                    ?>
                                    <tr>
                                        <td>{{$key+1}}</td>
                                        <td>{{$shift->name}}</td>
                                        <td>{{$shift->position_name}}</td>
                                        <td>{{date('m/d/Y', strtotime($shift->shift_date))}}</td>
                                        <td>{{$shift_data[0]->shift_type}}</td>
                                        <td>{{$shift_data[0]->start_time}}</td>
                                        <td>{{$shift_data[0]->end_time}}</td>
                                        <td>
                                            @if(strtotime($shift->shift_date) >= strtotime(date("Y-m-d")))
                                                @if (in_array('approve_shift_request',$visibility) || empty($parent_id))
                                                    
                                                    <a class="btn rounded-icon-hover confirm_request" title="Confirm {{ $shift->name }}"   ssd_id="{{ $shift->id }}"  style="background-color: transparent; ">
                                                        <i class="fa fa-check-square-o" style="color: <?php echo '#1eb53a'; ?>; --box-bg-color:<?php echo '#1eb53a'; ?>10;"></i>
                                                    </a>
                                                @endif
                                                @if (in_array('decline_shift_request',$visibility) || empty($parent_id))
                                                        
                                                    <a class="btn rounded-icon-hover cancel_request" title="Cancel {{ $shift->name }}"   ssd_id="{{ $shift->id }}"  style="background-color: transparent; ">
                                                        <i class="fa fa-close" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>
                                                    </a>
                                                @endif
                                                @if (!in_array('approve_shift_request',$visibility) && !in_array('decline_shift_request',$visibility) && !empty($parent_id))
                                                    <span class="text-danger">*No Permit</span>
                                                @endif
                                            @else
                                            <span style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;">Expired</span>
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
            <!-- /Content End -->
        </div>
        <!-- /Page Content -->
        <!-- Cancel Request Modal -->
        <div id="cancel_request" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Cancel Request</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('form/shiftscheduling/cancel_nurse_request') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="ssd_id" id="ssd_id" value="">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group mb-0">
                                        <label>Reason</label>
                                        <textarea class="form-control" name="reason" id="reason" rows="5" required></textarea>
                                    </div>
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
        <!-- Cancel Request Modal -->
    </div>
    <!-- Page Wrapper -->
@section('script')
    <script>
        $(".confirm_request").on("click", function(){
            var ssd_id =$(this).attr("ssd_id");
            swal({
                title: '',
                text: "Are you sure you want to confirm request?",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
            }).then(function (res) {
                if (res.value == true) {
                    $.ajax({
                       url: "{{route('form/shiftscheduling/confirm_nurse_request')}}",
                       type: "POST",
                       data: "ssd_id=" + ssd_id, 
                       success: function( result ) {
                            var obj = $.parseJSON(result);
                            if(obj.status == '1'){
                                toastr.success(obj.msg, '', {
                                    positionClass: 'toast-top-right',
                                    timeOut: 2000,
                                    closeButton: true,
                                    progressBar: true
                                });
                                setTimeout(function() {
                                    window.location.reload();
                                }, 3000);
                                // swal({
                                //     position: 'top-right',
                                //     type: 'success',
                                //     title: obj.msg,
                                //     showConfirmButton: false,
                                //     timer: 2000
                                // });
                                // setTimeout(function() {
                                //     window.location.reload();
                                // }, 3000);
                            }
                       }
                    });
                }
            }).catch(swal.noop);
        });
        $(".cancel_request").on("click", function(){
            var ssd_id =$(this).attr("ssd_id");
            swal({
                title: '',
                text: "Are you sure you want to cancel request?",
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
            }).then(function (res) {
                if (res.value == true) {
                    $('#cancel_request').modal('show');
                    $('#ssd_id').val(ssd_id);
                }
            }).catch(swal.noop);
        });
    </script>
@endsection
@endsection
