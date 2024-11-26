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
                        <h1 class="page-title">Timesheet</h1>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Timesheet</li>
                        </ul>
                    </div>
                        <div class="col-auto float-right ml-auto">
                            @if (in_array('add_timesheet', $visibility) || empty($parent_id))
                                <a href="#" class="btn add-btn" data-toggle="modal" data-target="#add_todaywork"><i class="fa fa-plus"></i> Add Shifts</a>
                            @endif
                        </div>
                </div>
            </div>
            <!-- /Page Header -->

            {!! Toastr::message() !!}
            <div class="scroll-wrap scroll-data-table">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="table-responsive">
                            <table class="table datatable table-striped custom-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Shift Date</th>
                                        <th>Shift Type</th>
                                        <th>Client</th>
                                        <th>Arrived</th>
                                        <th>Departed</th>
                                        <th>Break</th>
                                        <th class="text-center">Working Hours</th>
                                        <th>Status</th>
                                        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                            <th class="text-right action-head">Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="">
                                    @foreach ($sheet as $data)
                                    {{-- {{dd($data['position'][0])}} --}}
                                    @php
                                        $color = '';
                                        if($data['status'] == "Approve"){
                                            $color = 'green';
                                        }else if($data['status'] == "Decline"){
                                            $color = 'red';
                                        }else{
                                            $color = 'orange';
                                        }
                                    @endphp
                                    
                                    <tr>
                                        
                                        <td><h2 class='table-avatar'>
                                            <a href='javascript:void(0)' class='avatar'><img alt='' src="{{ $data['nurse']->avatar ?? '' }}"></a>
                                            <a href='javascript:void(0)'>{{ $data['nurse']->name ?? '' }} <span>{{ $data['position'][0] ?? '' }}</span></a>
                                        </h2></td>

                                        <td>{{ $data['shift_date'] ?? '' }}</td>
                                        <td>{{ $data['shift_type'] ?? '' }}</td>
                                        <td>
                                            <h2 class='table-avatar'>
                                                <a href='javascript:void(0)' class='avatar'><img alt='' src="{{ $data['client']->avatar ?? '' }}"></a>
                                                <a href='javascript:void(0)'>{{ $data['client']->name ?? '' }}</a>
                                            </h2>
                                        </td>
                                        <td>
                                            <h2>{{ $data['arrived'] ?? '-' }}</h2>
                                        </td>
                                        <td class="text-center">
                                            <h2>{{ $data['departed'] ?? '-' }}</h2>
                                        </td>
                                        <td>30 min</td>
                                        <td class="text-center">
                                            <h2>{{ $data['total_hours'] ?? '-' }}</h2>
                                        </td>
                                        <td class="text-center">
                                            <h2 style="color:{{ $color }}">{{ $data['status'] ?? '-' }}</h2>
                                        </td>
                                        
                                        @if ($data['user_role'] != 3) 
                                            <td class="text-right action-wrap">
                                                <div class="dropdown dropdown-action">
                                                    <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                                    <div class="dropdown-menu dropdown-menu-right">

                                                    @if ($data['user_role'] == 1)
                                                        @if (in_array('edit_timesheet', $visibility)|| empty($parent_id))
                                                            <a class="dropdown-item edit-shift" href="#" title="Edit" data-toggle="modal" data-target="#edit_todaywork" data-id="{{ $data['id'] }}" data-shift-type="{{ $data['shift_type'] }}" data-shift-date="{{ $data['shift_date'] }}" data-nurse="{{ $data['nurse']->id }}" data-client="{{ $data['client']->id }}" data-arrived="{{ $data['arrived'] }}" data-departed="{{ $data['departed'] }}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                            
                                                            <!--
                                                            <a class="dropdown-item delete-shift" href="#" title="Delete" data-toggle="modal" data-target="#delete_workdetail" data-id="${ele.id}"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                            -->
                                                        @endif

                                                    @endif
                                                    @if ($data['user_role'] == 1 || $data['user_role'] == 2)
                                                        @if (in_array('approve_status_timesheet', $visibility) || empty($parent_id))
                                                            @if ($data['status'] != 'Approve')
                                                            <a class="dropdown-item status-change" data-id="{{ $data['id'] }}" data-status="Approve" title="Mark as Approve">
                                                                <i class="fa fa-check-square-o" style="color: <?php echo '#1eb53a'; ?>; --box-bg-color:<?php echo '#1eb53a'; ?>10;"></i>
                                                            </a>
                                                            @endif
                                                        @endif
                                                        @if (in_array('decline_status_timesheet', $visibility) || empty($parent_id))

                                                            @if ($data['status'] != 'Decline')
                                                            <a class="dropdown-item status-change" data-id="{{ $data['id'] }}" data-status="Decline" title="Mark as Decline">
                                                                <i class="fa fa-close" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>
                                                            </a>
                                                            @endif
                                                        @endif
                                                    @endif
                                                    </div>
                                                </div>
                                            </td>
                                        
                                        @endif
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            {{-- <table class="table datatable table-striped custom-table mb-0">
                                <thead>
                                    <tr>
                                        <th>Employee</th>
                                        <th>Shift Date</th>
                                        <th>Shift Type</th>
                                        <th>Client</th>
                                        <th>Arrived</th>
                                        <th>Departed</th>
                                        <th>Break</th>
                                        <th class="text-center">Working Hours</th>
                                        <th>Status</th>
                                        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                            <th class="text-right action-head">Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="timesheet_data">
                                </tbody>
                            </table> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Content -->
        
        <!-- Add Today Work Modal -->
        <div id="add_todaywork" class="modal custom-modal fade timesheet_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Shifts</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('form/timesheet/add-shift') }}" method="POST" id="shif-form" autocomplete="off">
                        @csrf
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label>Shift Type <span class="text-danger">*</span></label>
                                    <select class="select" name="shift_type" id="shift_type">
                                        <option  value="" selected disabled>Select Shift Type</option>
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                        <option value="NOC">NOC</option>
                                    </select>
                                </div>
                                <div class="form-group col-sm-6">
                                    <label>Shift Date <span class="text-danger">*</span></label>
                                        <input class="form-control" name="shift_date" id="shift_date" type="date">
                                </div>
                            </div>
                            <div class="row">
                                
                                @if(\Auth::user()->role_id == 1 || \Auth::user()->role_id == 2)
                                <div class="form-group col-sm-6">
                                    <label>Nurse <span class="text-danger">*</span></label>
                                    <select class="select" name="nurse_name" id="nurse_name">
                                        <option value="" selected disabled>Select Nurse</option>
                                        @foreach($nurses as $nurse)
                                        <option value="{{ $nurse->nurse_id }}">{{ $nurse->nurse_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif

                                @if(\Auth::user()->role_id == 1 || \Auth::user()->role_id == 3)
                                <div class="form-group col-sm-6">
                                    <label>Client <span class="text-danger">*</span></label>
                                    <select class="select" name="client_name" id="client_name">
                                        <option value="" selected disabled>Select Client</option>
                                        @foreach($clients as $client)
                                        <option value="{{ $client->client_id }}">{{ $client->client_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label>Arrived Time <span class="text-danger">*</span></label>
                                    <div class="input-group time timepicker">
                                        <input class="form-control datetimepicker-input" name="arrived_time" id="arrived_time" type="text" data-toggle="datetimepicker" data-target="#arrived_time">
                                        <span class="input-group-append input-group-addon"><span
                                            class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                                <div class="form-group col-sm-6">
                                    <label>Departed Time <span class="text-danger">*</span></label>
                                    <div class="input-group time timepicker">
                                    <input class="form-control" name="departed_time" id="departed_time" type="text" data-toggle="datetimepicker" data-target="#departed_time">
                                    <span class="input-group-append input-group-addon"><span
                                        class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="submit-section">
                                <button class="btn btn-primary submit-btn" id="submit-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Add Today Work Modal -->
        
        <!-- Edit Today Work Modal -->
        <div id="edit_todaywork" class="modal custom-modal fade timesheet_modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Shifts</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('form/timesheet/update-shift') }}" method="POST" id="update-shif-form">
                        @csrf
                        <input type="hidden" name="id" id="edit_id" value="">
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label>Shift Type <span class="text-danger">*</span></label>
                                    <select class="select" name="shift_type" id="edit_shift_type">
                                        <option  value="" selected disabled>Select Shift Type</option>
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                        <option value="NOC">NOC</option>
                                    </select>
                                </div>
                                <div class="form-group col-sm-6">
                                    <label>Shift Date <span class="text-danger">*</span></label>
                                        <input class="form-control" name="shift_date" id="edit_shift_date" value="" type="date">
                                </div>
                            </div>
                            <div class="row">
                                @if(\Auth::user()->role_id == 1 || \Auth::user()->role_id == 2)
                                <div class="form-group col-sm-6">
                                    <label>Nurse <span class="text-danger">*</span></label>
                                    <select class="select" name="nurse" id="edit_nurse">
                                        <option value="" selected disabled>Select Nurse</option>
                                        @foreach($nurses as $nurse)
                                        <option value="{{ $nurse->nurse_id }}">{{ $nurse->nurse_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                                @if(\Auth::user()->role_id == 1 || \Auth::user()->role_id == 3)
                                <div class="form-group col-sm-6">
                                    <label>Client <span class="text-danger">*</span></label>
                                    <select class="select" name="client" id="edit_client">
                                        <option value="" selected disabled>Select Client</option>
                                        @foreach($clients as $client)
                                        <option value="{{ $client->client_id }}">{{ $client->client_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @endif
                            </div>
                            <div class="row">
                                <div class="form-group col-sm-6">
                                    <label>Arrived Time <span class="text-danger">*</span></label>
                                    <div class="input-group time timepicker">
                                        <input class="form-control datetimepicker-input" name="arrived_time" id="edit_arrived_time" value="" type="text" data-toggle="datetimepicker" data-target="#edit_arrived_time">
                                        <span class="input-group-append input-group-addon"><span
                                            class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                                <div class="form-group col-sm-6">
                                    <label>Departed Time <span class="text-danger">*</span></label>
                                    <div class="input-group time timepicker">
                                    <input class="form-control" name="departed_time" id="edit_departed_time" value="" type="text" data-toggle="datetimepicker" data-target="#edit_departed_time">
                                    <span class="input-group-append input-group-addon"><span
                                        class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                            </div>
                            <div class="submit-section">
                                <button class="btn btn-primary update-btn" id="update-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Edit Today Work Modal -->
        
        <!-- Delete Today Work Modal -->
        <div class="modal custom-modal fade timesheet_modal" id="delete_workdetail" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="form-header">
                            <h3>Delete Shift Details</h3>
                            <p>Are you sure want to delete?</p>
                        </div>
                        <div class="modal-btn delete-action">
                        <form action="{{ route('form/timesheet/delete-shift') }}" method="POST">
                        @csrf
                            <input type="hidden" name="nurse_timer_id" id="nurse_timer_id">
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit" class="btn btn-custom w-100 submit-btn">Delete</button>
                                </div>
                                <div class="col-6">
                                    <a href="javascript:void(0);" data-dismiss="modal" class="btn btn-custom w-100 cancel-btn">Cancel</a>
                                </div>
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Delete Today Work Modal -->
    </div>
    <!-- /Page Wrapper -->

    @section('script')
        <script>
            $(document).ready(function() {
                let editPermit = "{{in_array('edit_timesheet', $visibility) || empty($parent_id)}}";
                let approvePermit = "{{in_array('approve_status_timesheet', $visibility) || empty($parent_id)}}";
                let declinePermit = "{{in_array('decline_status_timesheet', $visibility) || empty($parent_id)}}";
                // console.log(editPermit, approvePermit, declinePermit);
                function formatDateToMMDDYYYY(date) {
                var month = date.getMonth() + 1; // Months are zero-based
                var day = date.getDate();
                var year = date.getFullYear();

                // Ensure two digits for month and day
                if (month < 10) {
                    month = '0' + month;
                }
                if (day < 10) {
                    day = '0' + day;
                }

                return year + '-' + month + '-' + day;
                }

                $('#arrived_time').datetimepicker({
                    format: 'hh:mm a'
                });
                $('#departed_time').datetimepicker({
                    format: 'hh:mm a'
                });

                $('#edit_arrived_time').datetimepicker({
                    format: 'hh:mm a'
                });

                $('#edit_departed_time').datetimepicker({
                    format: 'hh:mm a'
                });

                $('#submit-btn').click(function() {

                    $.validator.addMethod("timeOrder", function(value, element, params) {
                        var arrivedTime = $(params[0]).val();
                        var departedTime = $(params[1]).val();

                        if (!arrivedTime || !departedTime) {
                            return true; // No time to compare, validation passes
                        }

                        var arrived = new Date("1970-01-01 " + arrivedTime);
                        var departed = new Date("1970-01-01 " + departedTime);

                        return arrived < departed;
                    }, "Departed time must be after Arrived time.");

                    $('#shif-form').validate({
                        rules: {
                            shift_type: 'required',
                            shift_date: 'required',
                            nurse_name: 'required',
                            client_name: 'required',
                            arrived_time: {
                                required: true,
                            },
                            departed_time: {
                                required: true,
                                timeOrder: ['#arrived_time', '#departed_time']
                            },
                        },
                        messages: {
                            shift_type: 'Please select your shift type',
                            shift_date: 'Please select your shift date',
                            nurse_name: 'Please select your nurse name',
                            client_name: 'Please select your client name',
                            arrived_time: {
                                required: 'Please select your arrived time',
                                // remote: "Select arrived valid time",
                            },
                            departed_time: {
                                required: 'Please select your departed time',
                                timeOrder: 'Departed time must be after Arrived time',
                                // remote: "Select departed valid time",
                            },

                        },
                        submitHandler: function(form) {
                            form.submit();
                        }
                    });
                });

                $('#update-btn').click(function() {

                    $.validator.addMethod("timeOrder", function(value, element, params) {
                        var arrivedTime = $(params[0]).val();
                        var departedTime = $(params[1]).val();

                        if (!arrivedTime || !departedTime) {
                            return true; // No time to compare, validation passes
                        }

                        var arrived = new Date("1970-01-01 " + arrivedTime);
                        var departed = new Date("1970-01-01 " + departedTime);

                        return arrived < departed;
                    }, "Departed time must be after Arrived time.");

                    $('#update-shif-form').validate({
                        rules: {
                            shift_type: 'required',
                            shift_date: 'required',
                            nurse: 'required',
                            client: 'required',
                            arrived_time: {
                                required: true,
                            },
                            departed_time: {
                                required: true,
                                timeOrder: ['#edit_arrived_time', '#edit_departed_time']
                            },
                        },
                        messages: {
                            shift_type: 'Please select your shift type',
                            shift_date: 'Please select your shift date',
                            nurse: 'Please select your nurse name',
                            client: 'Please select your client name',
                            arrived_time: {
                                required: 'Please select your arrived time',
                                // remote: "Select arrived valid time",
                            },
                            departed_time: {
                                required: 'Please select your departed time',
                                timeOrder: 'Departed time must be after Arrived time',
                                // remote: "Select departed valid time",
                            },

                        },
                        submitHandler: function(form) {
                            form.submit();
                        }
                    });
                });

                let formdata = new FormData();
                formdata.append('_token', "{{ csrf_token() }}")

                $.ajax({
                    type: 'POST',
                    url: "{{ route('timesheet-data') }}",
                    processData: false,
                    contentType: false,
                    data: formdata,
                    success: function(res) {

                        if (res.status == 1) {
                            let data = res.data;
                            let html = ''
                            data.forEach(ele => {
                                let color = '';
                                if(ele.status == "Approve"){
                                    color = 'green';
                                }else if(ele.status == "Decline"){
                                    color = 'red';
                                }else{
                                    color = 'orange';
                                }
                                
                                html += `<tr>
                                            <td>
                                                <h2 class='table-avatar'>
                                                    <a href='javascript:void(0)' class='avatar'><img alt='' src="${ele.nurse.avatar}"></a>
                                                    <a href='javascript:void(0)'>${ele.nurse.name} <span>${ele.position}</span></a>
                                                </h2>
                                            </td>`;
                                            
                                html += `<td>${ele.shift_date}</td>`;
                                html += `<td>${ele.shift_type}</td>`;
                                html += `<td>
                                            <h2 class='table-avatar'>
                                                <a href='javascript:void(0)' class='avatar'><img alt='' src="${ele.client.avatar}"></a>
                                                <a href='javascript:void(0)'>${ele.client.name}</a>
                                            </h2>
                                        </td>`;

                                html += `<td>
                                            <h2>${ele.arrived}</h2>
                                        </td>`;

                                html += `<td class="text-center">
                                            <h2>${ele.departed ?? '-'}</h2>
                                        </td>`;

                                html += `<td>30 min</td>`;

                                html += `<td class="text-center">
                                            <h2>${ele.total_hours ?? '-'}</h2>
                                        </td>`;

                                html += `<td class="text-center">
                                            <h2 style="color:${color}">${ele.status ?? '-'}</h2>
                                        </td>`;

                                if (ele.user_role != 3) {
                                    html += `<td class="text-right action-wrap">
                                                <div class="dropdown dropdown-action">
                                                    <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                                    <div class="dropdown-menu dropdown-menu-right">`;

                                                    if (ele.user_role == 1) {
                                                        if (editPermit) {
                                                            html += `<a class="dropdown-item edit-shift" href="#" title="Edit" data-toggle="modal" data-target="#edit_todaywork" data-id="${ele.id}" data-shift-type="${ele.shift_type}" data-shift-date="${ele.shift_date}" data-nurse="${ele.nurse.id}" data-client="${ele.client.id}" data-arrived="${ele.arrived}" data-departed="${ele.departed}"><i class="fa fa-pencil m-r-5"></i> Edit</a>
                                                            
                                                            <!--
                                                            <a class="dropdown-item delete-shift" href="#" title="Delete" data-toggle="modal" data-target="#delete_workdetail" data-id="${ele.id}"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                            -->`;
                                                        }

                                                    }
                                                    
                                                        if (ele.user_role == 1 || ele.user_role == 2) {
                                                            if (approvePermit) {
                                                                if (ele.status != 'Approve') {
                                                                html += `<a class="dropdown-item status-change" data-id="${ele.id}" data-status="Approve" title="Mark as Approve">
                                                                    <i class="fa fa-check-square-o" style="color: <?php echo '#1eb53a'; ?>; --box-bg-color:<?php echo '#1eb53a'; ?>10;"></i>
                                                                </a>`;
                                                                }
                                                            }
                                                            if (declinePermit) {

                                                                if (ele.status != 'Decline') {
                                                                html += `<a class="dropdown-item status-change" data-id="${ele.id}" data-status="Decline" title="Mark as Decline">
                                                                    <i class="fa fa-close" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>
                                                                </a>`;
                                                                }
                                                            }
                                                        }
                                                 html += `</div>
                                                </div>
                                            </td>`;
                                }

                                html += `</tr>`;
                            });

                            $(".timesheet_data").html(html);

                            // toastr.success(res.message);
                            
                        } else {
                            toastr.error(res.message);

                        }
                    }
                });

                $(document).on('click', '.edit-shift', function() {
                    let id = $(this).attr("data-id");
                    let shift_type = $(this).attr("data-shift-type");
                    let shift_date = formatDateToMMDDYYYY(new Date($(this).attr("data-shift-date")));
                    let nurse = $(this).attr("data-nurse");
                    let client = $(this).attr("data-client");
                    let arrived_time = $(this).attr("data-arrived");
                    let departed_time = $(this).attr("data-departed");

                    $('#edit_id').val(id);
                    $('#edit_shift_type').val(shift_type).change();
                    $('#edit_shift_date').val(shift_date);
                    $('#edit_nurse').val(nurse).change();
                    $('#edit_client').val(client).change();
                    $('#edit_arrived_time').val(arrived_time);
                    $('#edit_departed_time').val(departed_time);
                });

                $(document).on('click', '.delete-shift', function() {
                    let nurse_timer_id = $(this).attr("data-id");
                    $('#nurse_timer_id').val(nurse_timer_id);
                });

                $(document).on('click','.status-change',function()
                {
                    var id = $(this).data('id');
                    var status = $(this).data('status');
                    let statuschange = new FormData();
                    statuschange.append('id',id);
                    statuschange.append('status',status);
                    statuschange.append( "_token", "{{ csrf_token() }}" );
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
                                type: "POST",
                                url: "{{route('update-nurse-time-status')}}",
                                data : statuschange,
                                processData: false,
                                contentType: false,
                                success: function( res ) {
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
            });
            
            $(document).ready(function() {
                $("#add_todaywork").on("hidden.bs.modal", function() {
                    $("#shift_type").val("").change();
                    $("#shift_date").val("").change();  
                    $("#nurse_name").val("").change();                    
                    $("#client_name").val("").change();
                    $("#arrived_time").val("").change();
                    $("#departed_time").val("").change();
                });
            });
        </script>
    @endsection
@endsection
