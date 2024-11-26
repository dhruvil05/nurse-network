@extends('layouts.master')
@section('content')
<style>
    .nurse-shift-view {
        text-align: center;
        border: 1px solid #D7D7D7;
        border-radius: 4px;
        overflow: hidden;
        padding: 20px;
        z-index: 9;
    }
    .nurse-shift-view .profile-info-left {
        border: 0;
    }
    .nurse-shift-view .profile-img-wrap {
        position: inherit;
        margin: 0 auto 15px;
    }
    .nurse-shift-view .staff-msg {
        margin-top: 15px;
    }
    .nurse-shift-view .profile-img-wrap,
    .nurse-shift-view .profile-img,
    .nurse-shift-view .profile-img-wrap img {
        width: 60px;
        height: 60px;
    }
    @media only screen and (min-width: 992px) {
        .shift-modal .modal-lg {
            max-width: 880px;
        }
    }
    .custom-table tr {
        box-shadow: none;
    }
    .btn-outline-custom {
        color: #ad6cff;
        border-color: #ad6cff;
    }
    .btn-outline-custom:hover {
        color: #FFFFFF;
        background-color: #ad6cff;
        border-color: #ad6cff;
    }
    .status-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .username-info {
        font-weight: 600 !important;
        color: #3F4951 !important;
    }
    .nurseid-checkbox-wrap {
        position: relative;
    }
    .nurseid-checkbox {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 99;
    }
    .nurseid-checkbox:checked + .nurse-shift-view {
        border-color: #107bbf;
    }
</style>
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
                    <div class="col-md-5 col-xl-auto order-xxl-1">
                        <h3 class="page-title">Late Call Requests</h3>
                    </div>
                    <div class="col-md-7 col-xl-auto ml-auto shift-status-btn order-xxl-2">
                        @php                            
                            $status_filters = [];
                            if(!empty($_GET['status']) || (isset($_GET['status']) && $_GET['status'] == 0)) {
                                $status_filters = explode('|', $_GET['status']);
                            }
                        @endphp
                        <div class="shift-cst-filter shift-status-btn mt-0">
                            <div class="shift_date_select">
                            <label for="">Start Date</label>
                            <input class="" type="date" name="startdate_filter" id="startdate_filter" onchange="changeStartDate(this)" value="<?php echo $_GET['startDate'] ?? '' ?>">
                            <label for="">End Date</label>
                            <input class="" type="date" name="endtdate_filter" id="endtdate_filter" onchange="changeEndDate(this)" value="<?php echo $_GET['endDate'] ?? '' ?>">
                            </div>
                            <input type="hidden" id="current-status" value="<?php echo $_GET['status'] ?? '' ?>">
                            <div class="late_call_filter">
                                <a class="btn btn-outline-success status_filter <?php echo (in_array('0', $status_filters)) ? 'active' : '' ?>"
                                    data-val="0">Pending</a>
                                    <a class="btn btn-outline-success status_filter <?php echo (in_array('1', $status_filters)) ? 'active' : '' ?>"
                                    data-val="1">Filled</a>
                                    <a class="btn btn-outline-success status_filter <?php echo (in_array('2', $status_filters)) ? 'active' : '' ?>"
                                    data-val="2">Expired</a>
                                <button class="btn btn-outline-success reset_filter">Reset Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->
            <div class="scroll-wrap scroll-data-table">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="table-responsive">
                            <table class="table datatable table-striped custom-table mb-0" id="late_call_table"> 
                                <thead>
                                    <tr>
                                        <th>Shift Date</th>
                                        <th>Shift Type</th>
                                        <th>Position</th>
                                        <th>Arrival Time</th>
                                        <th>Submitted By</th>
                                        <th>Requested Nurses</th>
                                        <th>Assigned Nurses</th>
                                        <th>Status</th>
                                        <th>Requested At</th>
                                        @if (auth()->user()->role_id == 1)
                                            <th class="text-right action-head">Actions</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="timesheet_data">
                                    @foreach ($late_call_data as $key => $value)
                                    <?php 
                                        $position = DB::select("select position_name from nurses_position where id = '$value->position_id'");
                                        $client = DB::select("select name from users where id = '$value->client_id'");
                                    ?>
                                     <tr>
                                        <td>{{ date("m/d/Y" ,strtotime($value->shift_date))}}</td>
                                        <td>{{ $value->shift_type ?? ''}}</td>
                                        <td>{{ $position[0]->position_name ?? ''}}</td>
                                        <td>{{ $value->arrival_time }}</td>
                                        <td>{{ $client[0]->name ?? ''}}</td>
                                        <td>{{ $value->no_of_nurses ?? ''}}</td>
                                        <td>{{ $value->assigned_nurses ?? ''}}</td>
                                        <td>{{ ($value->status == 1) ? 'Filled' : (($value->status == 2) ? 'Expired' : 'Pending') }}</td>
                                        <td>{{ date("m/d/Y h:i a" ,strtotime($value->created_on)) }}</td>
                                        @if (auth()->user()->role_id == 1)
                                            @if ($value->status != 1 && $value->status != 2)
                                                @if (in_array('edit_late_call', $visibility) || empty($parent_id))
                                                    <td class="text-right action-wrap">
                                                            <div class="user-add-shedule-list user-add-shedule-list-btn"
                                                            data-id="{{ $value->position_id }}" data-date="{{ $value->shift_date }}"
                                                            data-shift="{{ $value->shift_type }}" data-latecall-id="{{ $value->id }}" data-nursecount="{{ $value->no_of_nurses }}" data-assignedcount="{{ $value->assigned_nurses }}">
                                                            <a class="schedule_now">
                                                                <span><i class="fa fa-plus"></i></span>
                                                            </a>
                                                        </div>
                                                    </td>
                                                @else
                                                    <td class="text-right text-danger action-wrap">*No Permit</td>
                                                @endif
                                            @else
                                                <td class="text-right action-wrap"></td>
                                            @endif   
                                        @endif
                                        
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

         <!-- Add Schedule Modal -->
         <div id="add_schedule" class="modal custom-modal shift-modal  fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Shift Schedule</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('form/shiftscheduling/schedule_shift') }}" method="post">
                            @csrf
                            <input type="hidden" name="f_filter" value="late_call">
                            <div class="row nurse-shift-row justify-content-center">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Add Schedule Modal -->
    </div>
    <!-- /Page Wrapper -->
@endsection

@section('script')
    <script type="text/javascript">
        
            $('body').on('click', '.user-add-shedule-list-btn', function() {
                var position = $(this).data('id');
                var shift = $(this).data('shift');
                var date = $(this).data('date');
                var late_call_id = $(this).data('latecall-id');
                var nursecount = $(this).data('nursecount');
                var assignedcount = $(this).data('assignedcount');
                var max_count = nursecount - assignedcount;
                // if(isDateEqualOrGreater(date)){
                //     toastr.error('Can not add nurses for privious date');
                // }else{
                jQuery.ajax({
                    type: "post",
                    url: "{{ route('form/shiftscheduling/nursedata') }}",
                    data: {
                        position: position,
                        date: date,
                        shift: shift,
                        late_call_id: late_call_id
                    },
                    beforeSend: function() {
                        $('#loader-wrapper').css('display', 'block');
                        $('#loader').css('display', 'block');
                    },
                    success: function(data) {
                        if ($.isEmptyObject(data)) {
                            $('#loader-wrapper').css('display', 'none');
                            $('#loader').css('display', 'none');
                            toastr.error('No nurse available');
                            return false;
                        }
                        if (data) {
                            html = '';
                            $.each(data, function(key, val) {
                                html += `<div class="col-sm-6 col-md-3 ">
                                            <div class="nurseid-checkbox-wrap">
                                                <input type="hidden" name="position" value="`+position+`">
                                                <input type="hidden" name="shift" value="`+shift+`">
                                                <input type="hidden" name="date" value="`+date+`">
                                                <input type="hidden" name="max_count" id="max_count" value="`+max_count+`">
                                                <input type="hidden" name="late_call_id" value="`+late_call_id+`">
                                                <input type="checkbox" name="nurseid[]" class="nurseid-checkbox" value="` + val.id + `">
                                                <div class="profile-view nurse-shift-view">
                                                    <div class="profile-img-wrap">
                                                        <div class="profile-img">
                                                            <a href="#">
                                                                <img class="user-profile" alt=""
                                                                    src="{{ asset('public/`+val.avatar+`') }}"
                                                                    alt="` + val.name + `">
                                                            </a>
                                                        </div>
                                                    </div>
                                                    <div class="profile-info-left">
                                                        <div class="staff-id">` + val.name + `</div>
                                                        <div class="staff-id">` + val.email + `</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>`;
                            });
                            html += `<div class="col-12"><div class="staff-msg text-center"><button type="submit" class="btn btn-custom " >Send Request</button></div></div>`;
                            $('.nurse-shift-row').html(html);
                            $('#add_schedule').modal('show');
                            $('#loader-wrapper').css('display', 'none');
                            $('#loader').css('display', 'none');

                            var limit = max_count;
                            $('input.nurseid-checkbox').on('click', function(evt) {
                                if($('.nurseid-checkbox:checked').length > limit) {
                                    toastr.error('You already assigned the required staff');
                                    $(this).prop('checked', true);
                                    return false;
                                }
                            });
                        }
                    }
                });
                // }
            });

            function changeStartDate(obj){
            var value = obj.value;
            var url = changeUrl(window.location.href, 'startDate');
            window.location.href = url + value;
            }

            function changeEndDate(obj){
            var value = obj.value;
            var url = changeUrl(window.location.href, 'endDate');
            window.location.href = url + value;
            }

            $('.reset_filter').click(function(){
                var urlparts = window.location.href.split('?');
                var url = urlparts[0];
                window.location.href = url;
            });

            $('.status_filter').click(function(){
            var value = $(this).data('val');
            var url = changeUrl(window.location.href, 'status');
            if (jQuery('#current-status').val()) {
                if (jQuery(this).hasClass('active'))
                    window.location.href = url + jQuery('#current-status').val().replace('|' + value, '').replace(value, '');
                else
                    window.location.href = url + jQuery('#current-status').val() + '|' + value;
            } else {
                    window.location.href = url + value;
            }
            });

        function changeUrl(url, param) {
            var urlparts = url.split('?');
            var url = urlparts[0];
            var mergeUrl = '';
            if (urlparts[1]) {
                var urlparts2 = urlparts[1].split('&');
                urlNew = urlparts2.filter(function(a) {
                    return !a.match(param);
                });
                mergeUrl = urlNew.join("&");
            }
            if (mergeUrl) {
                return url + '?' + mergeUrl + '&' + param + '=';
            }
            return url + '?' + param + '=';
        }
        
        var ed = '{{ request()->get("endDate") }}';
        var sd = '{{ request()->get("startDate") }}';
        valStartDate(sd)
        valEndDate(ed)
        function valStartDate(obj){
            var dtToday = new Date(obj);
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if(month < 10)
                month = '0' + month.toString();
            if(day < 10)
                day = '0' + day.toString();

            var minDate= year + '-' + month + '-' + day;

            $('#endtdate_filter').attr('min', minDate);            
        };

        function valEndDate(obj){ 
            var dtToday = new Date(obj);
            var month = dtToday.getMonth() + 1;
            var day = dtToday.getDate();
            var year = dtToday.getFullYear();
            if(month < 10)
                month = '0' + month.toString();
            if(day < 10)
                day = '0' + day.toString();

            var maxDate= year + '-' + month + '-' + day;

            $('#startdate_filter').attr('max', maxDate);            
        };

        </script>
@endsection