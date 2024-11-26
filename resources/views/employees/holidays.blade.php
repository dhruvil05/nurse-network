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
                @if(Auth::user()->role_id == 1)
                    <h3 class="page-title">Holidays <span id="year"></span></h3>
                @endif
                @if(Auth::user()->role_id == 2)
                    @if ($status === "approved")
                        <h3 class="page-title">Holidays <span>Approve</span></h3>
                    @else
                        <h3 class="page-title">Holidays <span>Pending</span></h3>
                    @endif
                @endif
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Holidays</li>
                        @if(Auth::user()->role_id == 2)
                            @if ($status === "approved")
                                <li class="breadcrumb-item active">Holidays Approve</li>
                            @else
                                <li class="breadcrumb-item active">Holidays Pending</li>
                            @endif
                        @endif
                    </ul>
                </div>
                @if(Auth::user()->role_id == 1)
                <div class="col-auto float-right ml-auto">
                    @if (in_array('add_admin_holidays', $visibility) || empty($parent_id))
                        <a href="#" class="btn add-btn" data-toggle="modal" data-target="#add_holiday"><i class="fa fa-plus"></i> Add Holiday</a>
                    @endif
                </div>
                @endif
            </div>
        </div>
        <!-- /Page Header -->
        {{-- message --}}
        {!! Toastr::message() !!}

        @php
        use Carbon\Carbon;
        $today_date = Carbon::today()->format('d-m-Y');
        @endphp
        <div class="scroll-wrap scroll-data-table">
            <div class="row">
                <div class="col-md-12 scroll-table">
                    <div class="table-responsive">
                        <table class="table table-striped custom-table datatable" id="holidayDataList">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Holiday Name</th>
                                    <th>Day</th>
                                    <th>Holiday Start Date</th>
                                    <!-- <th>Holiday Start Time</th> -->
                                    <th>Holiday End Date</th>
                                    <th>Shift Name</th>
                                    @if(Auth::user()->role_id == 2)
                                    <th>Action</th>
                                    @endif
                                    <!-- <th>Holiday End Time</th> -->
                                    @if(Auth::user()->role_id == 1)
                                    <th class="action-head">Action</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                {{-- @foreach ($holiday as $key=>$items )
                                @if(($today_date > $items->start_holiday))
                                <tr class="holiday-completed">
                                    <td>{{ ++$key }}</td>
                                    <td>{{ $items->name_holiday }}</td>
                                    <td>{{date('d F, Y',strtotime($items->start_holiday)) }}</td>
                                    <!-- <td>{{ $items->holiday_startTime ?? '-' }}</td> -->
                                    <td>{{date('d F, Y',strtotime($items->end_holiday)) }}</td>
                                    <!-- <td>{{ $items->holiday_endTime ?? '-' }}</td> -->
                                    <td>{{date('l',strtotime($items->start_holiday)) }}</td>
                                    <td></td>
                                </tr>
                                @endif
                                @endforeach --}}                    
                                @foreach ($holiday as $key=>$items)
                                {{-- @if(($today_date <= $items->start_holiday)) --}}
                                    <tr class="holiday-upcoming" id="holiday-{{ $items->id }}">
                                        {{--<td hidden class="id">{{ $items->id }}</td>--}}
                                        <td>{{ ++$key }}</td>
                                        <td class="holidayName">{{ $items->name_holiday ?? '' }}</td>
                                        <td>@if(!empty($items->start_holiday)){{date('l',strtotime($items->start_holiday)) }}@endif</td>
                                        {{--<td hidden class="holidayDate">{{$items->start_holiday }}</td>--}}
                                        <td>@if(!empty($items->start_holiday)){{date('m/d/Y',strtotime($items->start_holiday)) }}@endif</td>
                                        <!-- <td>{{ $items->holiday_startTime ?? '-' }}</td> -->
                                        <td>@if(!empty($items->end_holiday)){{date('m/d/Y',strtotime($items->end_holiday)) }}@endif</td>
                                        <td>{{ $items->shift_name ?? '-' }}</td>
                                        {{-- <td>{{ $items->approved_by ?? '-' }}</td> --}}
                                        @if(Auth::user()->role_id == 2)                                        
                                            <td>     
                                                @if ($status === "approved")
                                                    <a class="btn rounded-icon-hover cancel_request status-change" title="Decline Holiday" style="background-color: transparent;" data-id="{{ $items->id }}" data-status="Decline">
                                                        <i class="fa fa-close" style="color: #fb0303; --box-bg-color:#fb030310;"></i>
                                                    </a>
                                                @else                                                   
                                                    @if(strtotime($items->end_holiday) >= strtotime(date("m/d/Y")))
                                                        <a class="btn rounded-icon-hover confirm_request status-change" title="Approve Holiday" style="background-color: transparent;" data-id="{{ $items->id }}" data-status="Approve">
                                                            <i class="fa fa-check-square-o" style="color: #1eb53a; --box-bg-color:#1eb53a10;"></i>
                                                        </a>
                                                        <a class="btn rounded-icon-hover cancel_request status-change" title="Decline Holiday" style="background-color: transparent;" data-id="{{ $items->id }}" data-status="Decline">
                                                            <i class="fa fa-close" style="color: #fb0303; --box-bg-color:#fb030310;"></i>
                                                        </a>                                                        
                                                    @else
                                                        <span style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;">Expired</span>
                                                    @endif     
                                                @endif
                                            </td>
                                        @endif
                                        <!-- <td>{{ $items->holiday_endTime ?? '-' }}</td> -->
                                        @if(Auth::user()->role_id == 1)
                                        <td class="action-wrap">
                                            
                                            <div class="dropdown dropdown-action">
                                                <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                                <div class="dropdown-menu dropdown-menu-right">
                                                    @if (in_array('edit_admin_holidays', $visibility) || empty($parent_id))
                                                        <a title="Edit" class="dropdown-item userUpdate" data-id="{{ $items->id }}" data-name="{{ $items->name_holiday }}" data-start-date="{{ $items->start_holiday }}" data-shift-name="{{ $items->shift_name }}" data-end-date="{{ $items->end_holiday }}"><i class="fa fa-pencil m-r-5"></i>Edit</a>
                                                    @endif
                                                    @if (in_array('delete_admin_holidays', $visibility) || empty($parent_id))
                                                        <a title="Delete" class="dropdown-item userDelete" href="#" data-id="{{ $items->id }}" data-toggle="modal" data-target="#delete_holiday"><i class="fa fa-trash-o m-r-5"></i> Delete</a>
                                                    @endif

                                                    @if (!in_array('delete_admin_holidays', $visibility) && !in_array('edit_admin_holidays', $visibility) && !empty($parent_id))
                                                        <span class="text-danger">*No Permit</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        @endif
                                    </tr>
                                    {{-- @endif --}}
                                    @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Content -->
    <!-- Add Holiday Modal -->
    <div class="modal custom-modal fade" id="add_holiday" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add Holiday</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('form/holidays/save') }}" method="POST" id="holiday_add" autocomplete="off">
                        @csrf
                        <div class="form-group">
                            <label>Holiday Name <span class="text-danger">*</span></label>
                            <input class="form-control" type="text" id="nameHoliday" name="nameHoliday">
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday Start Date <span class="text-danger">*</span></label>
                                    <div class="">
                                        <input class="form-control holiday-endDate" type="date" id="holiday_startDate" name="holiday_startDate">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday End Date <span class="text-danger">*</span></label>
                                    <div class="">
                                        <input class="form-control holiday-endDate" type="date" id="holiday_endDate" name="holiday_endDate">
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday Start Time</label>
                                    <div class="input-group time timepicker">
                                        <input type="text" name="holiday_startTime" class="form-control datetimepicker-input" id="holiday_startTime" data-toggle="datetimepicker" data-target="#holiday_startTime" />
                                        <span class="input-group-append input-group-addon"><span class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                            </div> -->
                            <!-- <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday End Time</label>
                                    <div class="input-group time timepicker">
                                        <input type="text" name="holiday_endTime" class="form-control datetimepicker-input" id="holiday_endTime" data-toggle="datetimepicker" data-target="#holiday_endTime" />
                                        <span class="input-group-append input-group-addon"><span class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                            </div> -->
                        </div>

                        <div id="show_date_shift"></div>

                        <!-- <div class="form-group">
                            <label>Shift Name :</label><br>
                            <input class="" type="checkbox" id="shift_name" name="shift_name[]" value="AM"> AM
                            <input class="ml-3" type="checkbox" id="shift_name" name="shift_name[]" value="PM"> PM
                            <input class="ml-3" type="checkbox" id="shift_name" name="shift_name[]" value="NOC"> NOC
                        </div> -->
                        <input type="hidden" value='' class="set_shifts" id="set_shifts" name="set_shifts">
                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn" id="submit-btn">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Add Holiday Modal -->

    <!-- Edit Holiday Modal -->
    <div class="modal custom-modal fade" id="edit_holiday" role="dialog">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Holiday</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('form/holidays/update') }}" method="POST" id="holiday_edit" autocomplete="off">
                        @csrf
                        <input type="hidden" name="id" id="e_id" value="">
                        <div class="form-group">
                            <label>Holiday Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="holidayName_edit" name="holidayName" value="">
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday Start Date <span class="text-danger">*</span></label>
                                    <div class="">
                                        <input class="form-control" type="date" id="holidayStartDate_edit" name="holidayStartDate" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday End Date <span class="text-danger">*</span></label>
                                    <div class="">
                                        <input class="form-control" type="date" id="holidayEndDate_edit" name="holidayEndDate" value="">
                                    </div>
                                </div>
                            </div>
                            <!-- <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday Start Time</label>
                                    <div class="input-group time timepicker">
                                        <input type="text" name="holidayStartTime" class="form-control datetimepicker-input" id="holidayStartTime_edit" data-toggle="datetimepicker" data-target="#holidayStartTime_edit" />
                                        <span class="input-group-append input-group-addon"><span class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                            </div> -->
                            <!-- <div class="col-sm-6">
                                <div class="form-group">
                                    <label>Holiday End Time</label>
                                    <div class="input-group time timepicker">
                                        <input type="text" name="holidayEndTime" class="form-control datetimepicker-input" id="holidayEndTime_edit" data-toggle="datetimepicker" data-target="#holidayEndTime_edit" />
                                        <span class="input-group-append input-group-addon"><span class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                    </div>
                                </div>
                            </div> -->
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Shift Name :</label>
                                    <div class="checkbox-wrap">
                                        <div class="checkbox-group">
                                            <input type="checkbox" class="checkbox-input" id="shift_am" name="shiftName[]" value="AM">
                                            <label for="shift_am">AM</label>
                                        </div>
                                        <div class="checkbox-group">
                                            <input type="checkbox" class="checkbox-input" id="shift_pm" name="shiftName[]" value="PM">
                                            <label for="shift_pm">PM</label>
                                        </div>
                                        <div class="checkbox-group">
                                            <input type="checkbox" class="checkbox-input" id="shift_noc" name="shiftName[]" value="NOC">
                                            <label for="shift_noc">NOC</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="submit-section">
                            <button type="submit" class="btn btn-primary submit-btn" id="submit-update-btn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- /Edit Holiday Modal -->

    <!-- Delete Holiday Modal -->
    <div class="modal custom-modal fade" id="delete_holiday" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <div class="modal-body">
                    <div class="form-header">
                        <h3>Delete Holiday</h3>
                        <p>Are you sure want to delete?</p>
                    </div>
                    <div class="modal-btn delete-action">
                        <form action="{{ route('form/holidays/delete') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" id="user_id" class="client_delete" value="">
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
    <!-- /Delete Holiday Modal -->

</div>
<!-- /Page Wrapper -->
@section('script')
<script>
    document.getElementById("year").innerHTML = new Date().getFullYear();
</script>
{{-- update js --}}
<script>
    // $('#holiday_startTime').datetimepicker({
    //     format: 'hh:mm:a'
    // });

    // $('#holiday_endTime').datetimepicker({
    //     format: 'hh:mm:a'
    // });

    // $('#holidayStartTime_edit').datetimepicker({
    //     format: 'hh:mm:a'
    // });

    // $('#holidayEndTime_edit').datetimepicker({
    //     format: 'hh:mm:a'
    // });
    $('#add_holiday').on('hidden.bs.modal', function (e) {
        $('#nameHoliday').val('');
        $('#holiday_startDate').val('');
        $('#holiday_endDate').val('');
        $('#show_date_shift').html('');

    });

    $('#edit_holiday').on('hidden.bs.modal', function (e) {
        $('#holidayName_edit').val('');
        $('#holidayStartDate_edit').val('');
        $('#holidayEndDate_edit').val('');
        $('.checkbox-wrap .checkbox-input').prop('checked', false);
    });

    $(document).ready(function() {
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

            return month + '/' + day + '/' + year;
        }

        

        $('.holiday-endDate').on('change', function(){
            let start_date = $('#holiday_startDate').val();
            let end_date = $('#holiday_endDate').val();
            $('#show_date_shift').html('');

            if(start_date == end_date){
                let template = `<div class="form-group holiday-shift" data-date="${formatDateToMMDDYYYY(new Date(start_date))}" data-start_date="${start_date}" data-end_date="${end_date}">
                                    <input class="mr-3 border-0" type="text" value="${formatDateToMMDDYYYY(new Date(start_date))}" readonly>
                                    <input class="ml-3" type="checkbox" name="shift_name[]" value="AM"> AM
                                    <input class="ml-3" type="checkbox" name="shift_name[]" value="PM"> PM
                                    <input class="ml-3" type="checkbox" name="shift_name[]" value="NOC"> NOC
                                </div>`;

                $('#show_date_shift').append(template);

            }else{

                for(var date = new Date(start_date); date <= new Date(end_date); date.setDate(date.getDate() + 1)){

                    let template = `<div class="form-group holiday-shift" data-date="${formatDateToMMDDYYYY(date)}" data-start_date="${start_date}" data-end_date="${end_date}">
                                        <input class="mr-3 border-0" type="text" value="${formatDateToMMDDYYYY(date)}" readonly>
                                        <input class="ml-3" type="checkbox" name="shift_name[]" value="AM"> AM
                                        <input class="ml-3" type="checkbox" name="shift_name[]" value="PM"> PM
                                        <input class="ml-3" type="checkbox" name="shift_name[]" value="NOC"> NOC
                                    </div>`;
                    $('#show_date_shift').append(template);
                }
            }

            let keyValueArray = {};

            $('input[type="checkbox"]').on('change', function() {
                // if ($(this).is(':checked')) {
                    let formGroup = $(this).closest('.form-group');

                    let date  = formGroup.attr('data-date')
                    let startDate = formGroup.attr('data-start_date');
                    let endDate = formGroup.attr('data-end_date');

                    // console.log('Selected date:', startDate);

                    let selectedShifts = [];

                    formGroup.find('input[type="checkbox"]:checked').each(function() {
                        selectedShifts.push($(this).val()); // Push the value of each checked checkbox
                    });

                    keyValueArray[date] = selectedShifts;
                    
                    $("#set_shifts").val(JSON.stringify(keyValueArray));
                    // console.log('Key-Value Array:', keyValueArray);
                    
                // }
            });
        });

        

    //    });

        //add holiday startTime and endTime
        // var startTime = $('#holiday_startTime').val();
        // console.log(startTime);
        

        //add holiday startdate and enddate
        var dtToday = new Date();
        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();
        
        if (month < 10) {
            month = '0' + month.toString();
        }
        if (day < 10) {
            day = '0' + day.toString();
        }
        
        var todayDate = year + '-' + month + '-' + day;

        $('#holiday_startDate').attr('min', todayDate);
        $('#holiday_endDate').attr('disabled',true);
        // console.log(data);
        $('#holiday_startDate').on('change', function() {
            var startDate = $(this).val();
            // console.log(startDate);
            $('#holiday_endDate').attr('min', startDate);
            $('#holiday_endDate').attr('disabled', false);
        });

        // $('#holiday_startTime').attr('min');
        // $('#holiday_endTime').attr('disable',true);

        // var currentTime = new Date();
        // var hours = currentTime.getHours();
        // var minutes = currentTime.getMinutes();
        
        // Format the time in 'hh:mm a' format
        // var formattedTime = (hours % 12 || 12) + ':' + (minutes < 10 ? '0' + minutes : minutes) + ' ' + (hours < 12 ? 'am' : 'pm');
        
        // $('#holiday_startTime').attr('minTime', formattedTime);
        // $('#holiday_endTime').attr('disabled',true);
        
        // $('#holiday_startTime').on('click', function() {
        //     var startTime = $(this).val();
        //     // console.log(startDate);
        //     $('#holiday_endTime').attr('minTime', startTime);
        //     $('#holiday_endTime').attr('disabled', false);
        // });

        // $('#holiday_startTime').datetimepicker({ 
        //     datepicker: false,
        // format: 'h:i A',
        // minTime: formattedTime,
        //         });

        table = $('#holidayDataList').DataTable({
            "bDestroy": true,});

            // $.validator.addMethod("notPastTime", function(value, element) {
            //     var selectedTime = moment(value, 'h:mm A');
            //     console.log(selectedTime);
            //     var currentDate = moment();
            //     var start_date = $('#holiday_startDate').val();
            //     // console.log(start_date);
                
            //     var dtToday = new Date();
            //     var month = dtToday.getMonth() + 1;
            //     var day = dtToday.getDate();
            //     var year = dtToday.getFullYear();
                
            //     if (month < 10) {
            //         month = '0' + month.toString();
            //     }
            //     if (day < 10) {
            //         day = '0' + day.toString();
            //     }
                
            //     var todayDate = year + '-' + month + '-' + day;
            //     // console.log(todayDate);
            //     // if(start_date == todayDate){
            //     return selectedTime.isSameOrAfter(currentDate);
            //     // }
            // }, "The selected time cannot be in the past.");

        $('#submit-btn').click(function() {
            $('#holiday_add').validate({
                rules: {
                    nameHoliday: 'required',
                    holiday_startDate:{
                        required: true,
                        min: todayDate
                    },
                    holiday_endDate: {
                        required: true,
                        greaterThanOrEqualToStartDate: true,
                    },
                    // holiday_startTime:{
                    //     required : true,
                    //     // notPastTime: true
                    // },
                    // holiday_endTime:{
                    //     required: true,
                    // },
                },
                messages: {
                    nameHoliday: 'Please enter your holiday name',
                    holiday_startDate:{
                        required: 'Please enter your holiday start date',       
                        min: "Start date cannot be in the past."
                    },
                    holiday_endDate: {
                        required: 'Please enter your holiday end date',
                        greaterThanOrEqualToStartDate: "End date must be on or after the start date.",
                    },   
                    // holiday_startTime :{
                    //     required: 'Please enter your holiday start time',     
                    //     // notPastTime: "The selected time cannot be in the past."  
                    // },
                    // holiday_endTime:{
                    //     required: 'Please enter your holiday end time',       
                    // },
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
            $.validator.addMethod("greaterThanOrEqualToStartDate", function(value, element) {
                var startDate = $('#holiday_startDate').val();
                return Date.parse(value) >= Date.parse(startDate);
            });
        });

        //edit holiday startdate and enddate
        var dtToday = new Date();
        var month = dtToday.getMonth() + 1;
        var day = dtToday.getDate();
        var year = dtToday.getFullYear();

        if (month < 10) {
            month = '0' + month.toString();
        }
        if (day < 10) {
            day = '0' + day.toString();
        }

        var todayDate = year + '-' + month + '-' + day;
        
        $('#holidayStartDate_edit').attr('min', todayDate);
        // $('#holidayEndDate_edit').attr('disabled',true);
        // console.log(data);
        $('#holidayStartDate_edit').on('change', function() {
                var startDate = $(this).val();
                // console.log(startDate);
                $('#holidayEndDate_edit').attr('min', startDate);
                // $('#holidayEndDate_edit').attr('disabled', false);
        });

        $('#submit-update-btn').click(function() {

            $('#holiday_edit').validate({
                rules: {
                    holidayName: 'required',
                    holidayStartDate: {
                        required: true,
                        min: todayDate
                    },
                    holidayEndDate:{
                        required: true,
                        greaterThanOrEqualToStartDate: true,
                    },
                },
                messages: {
                    holidayName: 'Please enter your holiday name',
                    holidayStartDate: {
                        required: 'Please enter your holiday start date',       
                        min: "Start date cannot be in the past."
                    },
                    holidayEndDate: {
                        required: 'Please enter your holiday end date',
                        greaterThanOrEqualToStartDate: "End date must be on or after the start date.",
                    },               
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
            $.validator.addMethod("greaterThanOrEqualToStartDate", function(value, element) {
                var startDate = $('#holidayStartDate_edit').val();
                return Date.parse(value) >= Date.parse(startDate);
            });
        });
    });

    $(document).on('click', '.userUpdate', function() {
        let id = $(this).attr("data-id");
        let name = $(this).attr("data-name");
        let startdate = $(this).attr("data-start-date");
        let enddate = $(this).attr("data-end-date");
        let shiftname = $(this).attr("data-shift-name");
        let shiftarray = shiftname.split(',');

        shiftarray.forEach(function(shiftType){
            $('#shift_' + shiftType.toLowerCase()).prop('checked', true);
        });
        // let starttime = $(this).attr("data-start-time");
        // let endtime = $(this).attr("data-end-time");

        $('#e_id').val(id);
        $('#holidayName_edit').val(name);
        $('#holidayStartDate_edit').val(startdate);
        // $('#holidayStartTime_edit').val(starttime);
        $('#holidayEndDate_edit').val(enddate);
        // $('#holidayEndTime_edit').val(endtime);
        $('#edit_holiday').modal('show');
    });

    $(document).on('click', '.userDelete', function() {
        let user_id = $(this).attr("data-id");
        $('#user_id').val(user_id);
        // var _this = $(this).parents('tr');
        // $('#user_id').val(_this.find('.id').text());
    });

    $(document).on('click','.status-change',function()
    {
		// var client_id = $(this).find('i').attr('data-id');
		let id = $(this).data('id');
		let status = $(this).attr('data-status');
        let confirmMessage = status === 'Approve' ? 'Are you sure you want to approve this holiday?' : 'Are you sure you want to decline this holiday?';
        // console.log(status);
        swal({
            title: '',
            text: confirmMessage,
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
        }).then(function (res) {
            if (res.value == true) {
                $.ajax({
                    type: "POST",
                    url: "{{route('update-holiday-status')}}",
					data: {
						'_token': '{{ csrf_token() }}',
						'id': id,
                        'status':status,
					},
                    success: function( res ) {
                        if(res.status == 1){
                            toastr.success(res.message);
                            setInterval(() => {
                                location.reload(true);
                            }, 1500);
                        }else{
                            toastr.error(res.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        toastr.error('Error :) ' + error);
                    }
                });
            }
        }).catch(swal.noop);
    });
</script>
@endsection

@endsection 