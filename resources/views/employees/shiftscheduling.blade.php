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
$shift_filters = [];
if(!empty($_GET['shift'])) {
    $shift_filters = explode('|', $_GET['shift']);
}
?>
<?php 
$statuses = [];
if(!empty($_GET['status'])) {
    $statuses = explode('|', $_GET['status']);
}
?>
<?php 
$position_filters = [];
if(!empty($_GET['position'])) {
$position_filters = explode('|', $_GET['position']);
}
?>
<?php
$filter = isset($_REQUEST['filter']) || !empty($_REQUEST['filter']) ? $_REQUEST['filter'] : '';
$client_id = Session::get('client_id');
if(!empty($shift_filters)) {
    $shift_filter = str_replace("|", "','", $_GET['shift']);
    $shifts = DB::select("select * from shifts where client_id = '$client_id' AND is_deleted = 0 AND shift_type IN ('".$shift_filter."') GROUP BY shift_type");
}else{
    $shifts = DB::select("select * from shifts where client_id = '$client_id' AND is_deleted = 0 GROUP BY shift_type");
}
if(!empty($position_filters)) {
    $position_filter = str_replace("|", "','", $_GET['position']);
    $positions = DB::select("select * from nurses_position where is_delete = 0 AND id IN ('".$position_filter."')");
} else {
    $positions = DB::select('select * from nurses_position where is_delete = 0 ');
}
?>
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
                <div class="row align-items-center">
                    <div class="col-md-6 col-xl-auto order-xxl-1">
                        <h3 class="page-title">Daily Scheduling</h3>
                        {{-- <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Shift Scheduling</li>
                        </ul> --}}
                    </div>
                    <div class="col-md-6 col-xl-auto ml-auto shift-status-btn order-xxl-2">
                        <div class="position-cst-filter">
                            <input type="hidden" id="current-position" value="<?php echo $_GET['position'] ?? '' ?>">
                            <a class="btn btn-outline-info position_filter <?php echo (in_array('1', $position_filters)) ? 'active' : '' ?>"
                                data-val="1">RN</a>
                            <a class="btn btn-outline-info position_filter <?php echo (in_array('2', $position_filters)) ? 'active' : '' ?>"
                                data-val="2">LPN</a>
                            <a class="btn btn-outline-info position_filter <?php echo (in_array('3', $position_filters)) ? 'active' : '' ?>"
                                data-val="3">CNA</a>
                        </div>
                        <div class="shift-cst-filter">
                            <input type="hidden" id="current-shift" value="<?php echo $_GET['shift'] ?? '' ?>">
                            <a class="btn btn-outline-pink shift_filter <?php echo (in_array('AM', $shift_filters)) ? 'active' : '' ?>"
                                data-val="AM">AM</a>
                            <a class="btn btn-outline-pink shift_filter <?php echo (in_array('PM', $shift_filters)) ? 'active' : '' ?>"
                                data-val="PM">PM</a>
                            <a class="btn btn-outline-pink shift_filter <?php echo (in_array('NOC', $shift_filters)) ? 'active' : '' ?>"
                                data-val="NOC">NOC</a>
                        </div>
                        <div class="shift-cst-status">
                            <input type="hidden" id="current-status" value="<?php echo $_GET['status'] ?? '' ?>">
                            <a class="btn btn-outline-success status-cst-filter <?php echo (in_array(1, $statuses)) ? 'active' : '' ?>"
                                data-val="1">Confirmed Nurses</a>
                            <a class="btn btn-outline-danger status-cst-filter <?php echo (in_array(4, $statuses)) ? 'active' : '' ?>"
                                data-val="4">Cancelled Nurses</a>
                            <!--<a class="btn btn-outline-success status-cst-filter <?php echo (in_array(0, $statuses)) ? 'active' : '' ?>"
                                data-val="0">Open Shift</a> -->
                            <a class="btn btn-outline-warning status-cst-filter <?php echo (in_array(3, $statuses)) ? 'active' : '' ?>" data-val="3">In Progress</a>
                                <a class="btn btn-outline-custom status-cst-filter <?php echo (in_array(2, $statuses)) ? 'active' : '' ?>" data-val="2">Not Confirmed</a>
                        </div>
                    </div>
                    <!-- <div class="col-3">
                                <div class="form-group form-focus">
                                    <input type="text" class="form-control floating">
                                    <label class="focus-label">Employee</label>
                                </div>
                            </div> -->
                    <!--<div class="col-auto float-right ml-auto">
                                <a href="#" class="btn add-btn m-r-5 add_shift"><i class="fa fa-plus"></i>Add Shifts</a>
                            </div> -->
                </div>
            </div>
            <!-- /Page Header -->
            <!-- Content Starts -->
            <!-- Search Filter -->
            <div class="row filter-row daily-schedule-filter-row">
                <?php
                if ($filter == 'day') {
                    $Date1 = !empty(request()->get('date')) ? date('Y-m-d', strtotime(request()->get('date'))) : date('Y-m-d');
                    $Date2 = $Date1;
                    $previous = date('Y-m-d', strtotime($Date1 . '-1 days'));
                    $next = date('Y-m-d', strtotime($Date1 . '+1 days'));
                } else if ($filter == 'month') {
                    $Date1 = !empty(request()->get('date')) ? date('Y-m-d', strtotime(request()->get('date'))) : date('Y-m-d');
                    $Date2 = $Date1;
                    $previous = date('Y-m-d', strtotime($Date1 . '-30 days'));
                    $next = date('Y-m-d', strtotime($Date1 . '+30 days'));
                } else {
                    $Date1 = !empty(request()->get('date')) ? date('Y-m-d', strtotime(request()->get('date'))) : date('Y-m-d', strtotime('monday this week'));
                    $Date2 = date('Y-m-d', strtotime($Date1 . '+6 days'));
                    $previous = date('Y-m-d', strtotime($Date1 . '-7 days'));
                    $next = date('Y-m-d', strtotime($Date2 . '+1 days'));
                }
                $array = [];
                $startdate = strtotime($Date1);
                $enddate = strtotime($Date2);
                for ($currentDate = $startdate; $currentDate <= $enddate; $currentDate += 86400) {
                    $Store = date('Y-m-d', $currentDate);
                    $array[] = $Store;
                }
                ?>
                <div class="col-12 d-block d-sm-none">
                    <div class="form-group form-focus mb-2">
                        <input type="text" class="form-control floating">
                        <label class="focus-label">Employee</label>
                    </div>
                </div>
                <div class="col-12">
                    <div class="status-section">
                        {{-- <a href="#" class="btn btn-success btn-block"> Search </a> --}}
                        <div class="right-sight-content">
                            <a class="prev-next" style="color: inherit;" data-val="{{ $previous }}"><button type="button"
                            id="previous" class="btn arrow-btn"><img
                                src="../../assets/images/left-arrow-icon.png"></button></a>
                            <div class="form-group mb-0 d-none d-sm-block">
                                <input type="search" name="search" id="search" class="form-control floating" placeholder="Employee">
                                <!-- <label class="focus-label">Employee</label> -->
                            </div>
                        </div>
                        <div class="date d-none d-sm-block">
                            <?php
                            if ($filter == 'day') {
                                echo '<b>'.date("d M Y", $startdate).'</b>';
                            } else if ($filter == 'month') {
                                echo '<b>'.date("M", $startdate).'</b>';
                            } else {
                                echo '<b>'.date("d M Y", $startdate).' to '.date('d M Y', $enddate).'</b>';
                            }
                            ?>
                        </div>
                        <div class="right-sight-content">
                            <div class="btn-group calendar-filter-btn" role="group" aria-label="Basic example">
                                <a class="btn btn-primary cst-filter <?php echo (!isset($_GET['filter']) || empty($_GET['filter']) || $_GET['filter'] == 'week') ? 'active' : ''  ?>" data-val="week">Week</a>
                                <a class="btn btn-primary cst-filter <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'month') ? 'active' : ''  ?>" data-val="month">Month</a>
                                <a class="btn btn-primary cst-filter <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'day') ? 'active' : ''  ?>" data-val="day">Day</a>
                            </div>
                            <a class="prev-next" style="color: inherit;" data-val="{{ $next }}"><button
                                type="button" id="next" class="btn arrow-btn"><img
                                    src="../../assets/images/right-arrow-icon.png"></button></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Search Filter -->
            @if ($filter == 'month')
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-md-12 scroll-table shift-table">
                        <div class="table-responsive">
                            <table class="table custom-table daily-schedule-table daily-schedule-month">
                                <thead>
                                    <tr>
                                        <th>Sun</th>
                                        <th>Mon</th>
                                        <th>Tue</th>
                                        <th>Wed</th>
                                        <th>Thu</th>
                                        <th>Fri</th>
                                        <th>Sat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $month = !empty(request()->get('date')) ? date('m', strtotime(request()->get('date'))) : date('m');
                                    $year = !empty(request()->get('date')) ? date('Y', strtotime(request()->get('date'))) : date('Y');
                                    // Get the first day of the month
                                    $firstDayOfMonth = mktime(0, 0, 0, $month, 1, $year);
                                    // Get the number of days in the month
                                    $daysInMonth = date('t', $firstDayOfMonth);
                                    // Get the starting day of the week (0 for Sunday, 6 for Saturday)
                                    $startDayOfWeek = date('w', $firstDayOfMonth);
                                    // Print the days in the calendar
                                    $currentDay = 1;
                                    $dayOfWeek = $startDayOfWeek;
                                    ?>
                                    <tr>
                                        <?php
                                    // Print empty cells until the first day of the month
                                    for ($i = 0; $i < $startDayOfWeek; $i++) {
                                        echo "<td></td>";
                                    }
                                    // Print the days of the month
                                    for ($day = 1; $day <= $daysInMonth; $day++) {
                                        if ($dayOfWeek == 7) {
                                            // Start a new row
                                            echo "</tr><tr>";
                                            $dayOfWeek = 0;
                                        }
                                        $val = $year.'-'.$month.'-'.$day;
                                        $value = date('Y-m-d',strtotime($val));
                                        $holidays = DB::select("select * from holidays where is_deleted = 0 AND  ('$value' BETWEEN start_holiday AND end_holiday)");
                                        if(!empty($statuses)){
                                            $filter_status = str_replace("|", "','", $_GET['status']);
                                            $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.position_id, ssd.shift_id, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND shift_date = '$value' AND ssd.status IN ('".$filter_status."') ");
                                        }else{
                                            $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.position_id, ssd.shift_id, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND shift_date = '$value'  ");
                                        }
                                        $check = DB::select("select SUM(no_of_nurse) as no_of_nurse, SUM(cancel_no_of_nurse) as cancel_no_of_nurse from client_nurse_request where client_id = '$client_id' AND shift_date = '$value'");
                                        $no_of_nurse = isset($check[0]->no_of_nurse) || !empty($check[0]->no_of_nurse) ? $check[0]->no_of_nurse : '';
                                        $cancel_no_of_nurse = isset($check[0]->cancel_no_of_nurse) || !empty($check[0]->cancel_no_of_nurse) ? $check[0]->cancel_no_of_nurse : '';
                                        $num = $dayOfWeek;
                                    ?>
                                        <td class="{{ (!empty($holidays)) ? 'holiday-cell' : '' }}">
                                            <div class="schedule-main-wrap">
                                                <div class="name_date"><span class="text-red">@if(!empty($holidays)) {{$holidays[0]->name_holiday}} @endif</span><a class="schedule-date" href="{{ route('form/shiftscheduling/page') }}?filter=day&date=<?php echo $value ?>"><?php echo $day; ?></a></div>
                                                <div class="user-add-shedule-list-main">
                                                    @foreach ($shiftScheduleData as $key => $data)
                                                        <?php
                                                        $position = DB::select("select position_name from nurses_position where id = '$data->position_id'");
                                                        if ($data->status == 1) {
                                                            $color = '#1eb53a';
                                                            $class = 'confirm-schedule';
                                                        } elseif ($data->status == 2) {
                                                            $color = '#ad6cff';
                                                            $class = 'not-confirm-schedule';
                                                        } elseif ($data->status == 3) {
                                                            $color = '#FFA500';
                                                            $class = 'progress-shift-schedule';
                                                        } elseif ($data->status == 4) {
                                                            $color = '#EE4B2B';
                                                            $class = 'cancle-schedule';
                                                        } else {
                                                            $color = '#FF69B4';
                                                            $class = 'open-shift-schedule';
                                                        }
                                                        ?>
                                                        <div class="user-add-shedule-list">
                                                            <h2>
                                                                <a class="all-schadule <?php echo $class; ?>" style="--box-clr: <?php echo $color; ?>; --box-bg-color:<?php echo $color; ?>22; ">
                                                                    <!-- <img class="user-profile" alt="user-profile" src="{{ URL::to('/public/' . $data->avatar) }}" alt="{{ $data->name }}" width="30" height="30"> -->
                                                                    <div class="user-info">
                                                                        <span class="username-info">{{ $data->name }}</span>
                                                                    </div>
                                                                    <div class="user-shedule-tooltip-wrap">
                                                                        <div class="user-shedule-tooltip">
                                                                            <div class="user-shedule-info">
                                                                                <img class="user-profile" alt="" src="{{ URL::to('/public/' . $data->avatar) }}" alt="{{ $data->name }}" width="30" height="30">
                                                                                <div class="user-info">
                                                                                    <span class="username-info">{{ $data->name }}</span>
                                                                                    <span class="userrole-info">{{ $data->phone_number }}</span>
                                                                                    <span class="userrole-info">{{ $data->location }}</span>
                                                                                    <span class="userrole-info">{{ $position[0]->position_name ?? ''}}</span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </a>
                                                                @if(($data->status == 2 || $data->status == 1) && strtotime($value) >= strtotime(date("Y-m-d")))
                                                                <button class="btn btn-sm p-0 cancel_request" title="Cancel {{ $data->name }}" ssd_id="{{ $data->ssd_id }}" ssd_date="{{$value}}" style="background-color: transparent; ">
                                                                    <i class="fa fa-close" style="color:#000000;"></i>
                                                                </button>
                                                                @endif
                                                            </h2>
                                                        </div>                                                        
                                                        <?php if ($key == 1) {
                                                            break;
                                                        } ?>
                                                    @endforeach
                                                    @if (count($shiftScheduleData) > 2)
                                                        <a class="show-all-btn" href="#" data-toggle="modal"
                                                            data-target="#show_all-{{ $value }}">+<?php echo count($shiftScheduleData) - 2; ?>
                                                            more...</a>
                                                        <div id="show_all-{{ $value }}"
                                                            class="modal custom-modal shift-modal fade" role="dialog">
                                                            <div class="modal-dialog modal-dialog-centered modal-lg"
                                                                role="document">
                                                                <div class="modal-content">
                                                                    <div class="modal-header p-0">
                                                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                            <span aria-hidden="true">&times;</span>
                                                                        </button>
                                                                    </div>
                                                                    <div class="modal-body">
                                                                        <div class="row modal-row">
                                                                            @foreach ($shiftScheduleData as $key => $data)
                                                                                <?php
                                                                                $position = DB::select("select position_name from nurses_position where id = '$data->position_id'");
                                                                                if ($data->status == 1) {
                                                                                    $color = '#1eb53a';
                                                                                    $class = 'confirm-schedule';
                                                                                    $statusData = 'Confirmed';
                                                                                } elseif ($data->status == 2) {
                                                                                    $color = '#BF40BF';
                                                                                    $class = 'not-confirm-schedule';
                                                                                    $statusData = 'Not Confirmed';
                                                                                } elseif ($data->status == 3) {
                                                                                    $color = '#FFA500';
                                                                                    $class = 'progress-shift-schedule';
                                                                                    $statusData = 'In Progress';
                                                                                } elseif ($data->status == 4) {
                                                                                    $color = '#EE4B2B';
                                                                                    $class = 'cancle-schedule';
                                                                                    $statusData = 'Cancelled';
                                                                                } else {
                                                                                    $color = '#FF69B4';
                                                                                    $class = 'open-shift-schedule';
                                                                                    $statusData = 'Open';
                                                                                }
                                                                                ?>
                                                                                <div class="col-sm-6 col-md-3 ">
                                                                                    <div class="profile-view nurse-shift-view"
                                                                                        style="border:2px solid <?php echo $color; ?>">
                                                                                        <div class="profile-img-wrap">
                                                                                            <div class="profile-img">
                                                                                                <a href="#">
                                                                                                    <img class="user-profile"
                                                                                                        src="{{ URL::to('/public/' . $data->avatar) }}"
                                                                                                        alt="{{ $data->name }}">
                                                                                                </a>
                                                                                            </div>
                                                                                        </div>
                                                                                        <div class="profile-info-left">
                                                                                            <div class="staff-id">
                                                                                                {{ $data->name }}</div>
                                                                                                <div
                                                                            class="staff-id">{{ $data->shift_id }} - {{ $position[0]->position_name ?? ''}}</div>
                                                                                            <div class="staff-id shift-status-val" style="color: <?php echo $color; ?>; --box-bg-color:<?php echo $color; ?>22;"><?php echo $statusData ?></div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="singleline-wrap">
                                                    <?php if(!empty($no_of_nurse)) { ?>
                                                    <div class="circle-singleline" style="color: <?php echo '#FF69B4'; ?>; --box-bg-color:<?php echo '#FF69B4'; ?>22;" data-toggle="tooltip" title="Open Shift">{{$no_of_nurse - $cancel_no_of_nurse;}}</div> 
                                                    <?php } ?>
                                                    <?php if(!empty($cancel_no_of_nurse)) { ?>
                                                    <div class="circle-singleline" style="color: <?php echo '#EE4B2B'; ?>; --box-bg-color:<?php echo '#EE4B2B'; ?>22;" data-toggle="tooltip" title="Cancelled Shift">{{$cancel_no_of_nurse}}</div> 
                                                    <?php } ?>
                                                    <?php if(!empty($shiftScheduleData)) { 
                                                        $cstfilterData = array_filter($shiftScheduleData, function($cstfilter) {
                                                            return ($cstfilter->status == 1 || $cstfilter->status == 3);
                                                        });
                                                    ?>
                                                    <div class="circle-singleline" style="color: <?php echo '#28a745'; ?>; --box-bg-color:<?php echo '#28a745'; ?>22;" data-toggle="tooltip" title="Confirmed Shift">{{count($cstfilterData)}}</div> 
                                                    <?php } ?>
                                                    {{-- <div class="user-add-shedule-list user-add-shedule-list-btn">
                                                        <a class="edit_shift" data-id=""
                                                            data-date="{{ $value }}"
                                                            data-shift=""
                                                            data-position=""
                                                            data-no_of_nurse=""
                                                            data-cancel_no_of_nurse="">
                                                            <span><i class="fa fa-pencil-square-o"></i></span>
                                                        </a>
                                                    </div> --}}
                                                </div>
                                            </div>
                                        </td>
                                        <?php
                                        $dayOfWeek++;
                                    }
                                    // Print empty cells after the last day of the month
                                    if ($dayOfWeek != 7) {
                                        for ($i = $dayOfWeek; $i < 7; $i++) {
                                            echo "<td></td>";
                                        }
                                    }
                                    ?>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
@else
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-md-12 scroll-table shift-table">
                        <div class="table-responsive">
                            <table class="table custom-table daily-schedule-table {{ $filter == 'day' ?  'daily-schedule-day' : 'daily-schedule-week' }}">
                                <thead>
                                    <tr>
                                        <th>Shift Type</th>
                                        <th>Nurse Position</th>
                                        @foreach ($array as $value)
                                            <?php
                                            $holidays = DB::select("select * from holidays where is_deleted = 0 AND  ('$value' BETWEEN start_holiday AND end_holiday)");
                                            ?>
                                                @if($filter == 'day')
                                                    <th class="{{ (!empty($holidays)) ? 'holiday-cell' : '' }}">
                                                        <?php echo date('d M (D)', strtotime($value)); ?><br>
                                                        <div class="text-red holiday-small">@if(!empty($holidays)) {{$holidays[0]->name_holiday}} @endif </div>
                                                    </th>
                                                @else
                                                    <th class="{{ (!empty($holidays)) ? 'holiday-cell' : '' }}">
                                                        <a href="{{ route('form/shiftscheduling/page') }}?filter=day&date=<?php echo $value ?>" style="color: #333339;"><?php echo date('d M (D)', strtotime($value)); ?></a><br>
                                                        <div class="text-red holiday-small">@if(!empty($holidays)) {{$holidays[0]->name_holiday}} @endif</div>
                                                    </th>
                                                @endif
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($shifts as $key => $shift)
                                    <?php
                                    $index = array_search($key, array_keys($shifts));
                                    ?>
                                        <tr>
                                            <td class="schedule-day-type" rowspan="{{ count($positions) }}">
                                                <h2 class="table-avatar">
                                                    <a href="#">{{ $shift->shift_type }}
                                                        </a>
                                                </h2>
                                            </td>
                                            @foreach ($positions as $position)
                                            <?php
                                            $shift_times = DB::select("select * from shifts where shift_type = '$shift->shift_type' AND nurse_position = '$position->id' AND client_id = '$client_id' AND is_deleted = 0  ");
                                            ?>
                                            <td class="schedule-day-position">
                                                @if(isset($shift_times[0]->start_time) && isset($shift_times[0]->end_time))
                                                    {{ $position->position_name }}<span>{{ date('h:i', strtotime($shift_times[0]->start_time)) }} to
                                                        {{ date('h:i', strtotime($shift_times[0]->end_time)) }}</span>
                                                @endif
                                            </td>
                                            @foreach ($array as $num => $value)
                                                <?php
                                                $holidays = DB::select("select * from holidays where is_deleted = 0 AND  ('$value' BETWEEN start_holiday AND end_holiday)");
                                                ?>
                                                <?php
                                                if(!empty($statuses)){
                                                    $filter_status = str_replace("|", "','", $_GET['status']);
                                                    $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND ssd.shift_id = '$shift->shift_type' AND ssd.position_id = '$position->id' AND shift_date = '$value' AND ssd.status IN ('".$filter_status."') ");
                                                }else{
                                                    $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND ssd.shift_id = '$shift->shift_type' AND ssd.position_id = '$position->id' AND shift_date = '$value'");
                                                }
                                                $check = DB::select("select * from client_nurse_request where client_id = '$client_id' AND shift_date = '$value' AND shift_type = '$shift->shift_type' AND nurse_position = '$position->id' ");
                                                $no_of_nurse = isset($check[0]->no_of_nurse) || !empty($check[0]->no_of_nurse) ? $check[0]->no_of_nurse : '';
                                                $cancel_no_of_nurse = isset($check[0]->cancel_no_of_nurse) || !empty($check[0]->cancel_no_of_nurse) ? $check[0]->cancel_no_of_nurse : '';
                                                ?>
                                                <td class="{{ (!empty($holidays)) ? 'holiday-cell' : '' }}">
                                                    <div class="schedule-main-wrap">
                                                        <div class="user-add-shedule-list-main">
                                                            @foreach ($shiftScheduleData as $key => $data)
                                                                <?php
                                                                if ($data->status == 1) {
                                                                    $color = '#1eb53a';
                                                                    $class = 'confirm-schedule';
                                                                } elseif ($data->status == 2) {
                                                                    $color = '#ad6cff';
                                                                    $class = 'not-confirm-schedule';
                                                                } elseif ($data->status == 3) {
                                                                    $color = '#FFA500';
                                                                    $class = 'progress-shift-schedule';
                                                                } elseif ($data->status == 4) {
                                                                    $color = '#EE4B2B';
                                                                    $class = 'cancle-schedule';
                                                                } else {
                                                                    $color = '#FF69B4';
                                                                    $class = 'open-shift-schedule';
                                                                }
                                                                ?>
                                                                <div class="user-add-shedule-list">
                                                                    <h2>
                                                                        <a class="all-schadule <?php echo $class; ?>" style="--box-clr: <?php echo $color; ?>; --box-bg-color:<?php echo $color; ?>22; ">
                                                                            <div class="user-info">
                                                                                <span class="username-info">{{ $data->name }}</span>
                                                                            </div>
                                                                            <div class="user-shedule-tooltip-wrap {{ ($index  ==  0) ? 'tooltip-bottom' : (($index  ==  count($shifts) - 1) ? 'tooltip-top' : '')    }}">
                                                                                <div class="user-shedule-tooltip">
                                                                                    <div class="user-shedule-info">
                                                                                        <img class="user-profile" alt="user-profile" src="{{ URL::to('/public/' . $data->avatar) }}" alt="{{ $data->name }}" width="30" height="30">
                                                                                        <div class="user-info">
                                                                                            <span class="username-info">{{ $data->name }}</span>
                                                                                            <span class="userrole-info">{{ $data->phone_number }}</span>
                                                                                            <span class="userrole-info">{{ $data->location }}</span>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                            @if(($data->status == 2 || $data->status == 1) && strtotime($value) >= strtotime(date("Y-m-d")))
                                                                            <button class="btn btn-sm p-0 cancel_request" title="Cancel {{ $data->name }}" ssd_id="{{ $data->ssd_id }}" ssd_date="{{$value}}" style="background-color: transparent; ">
                                                                                <i class="fa fa-close" style="color:#000000;"></i>
                                                                            </button>
                                                                            @endif
                                                                        </a>
                                                                    </h2>
                                                                </div>
                                                                <?php if ($key == 1) {
                                                                    break;
                                                                } ?>
                                                            @endforeach
                                                            @if (count($shiftScheduleData) > 2)
                                                                <a class="show-all-btn" href="#" data-toggle="modal"
                                                                    data-target="#show_all-{{$value}}-{{ $shift->shift_type }}-{{ $position->id }}">+<?php echo count($shiftScheduleData) - 2; ?>
                                                                    more...</a>
                                                                <div id="show_all-{{$value}}-{{ $shift->shift_type }}-{{ $position->id }}"
                                                                    class="modal custom-modal shift-modal fade" role="dialog">
                                                                    <div class="modal-dialog modal-dialog-centered modal-lg"
                                                                        role="document">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header p-0">
                                                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                                    <span aria-hidden="true">&times;</span>
                                                                                </button>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <div class="row modal-row">
                                                                                    @foreach ($shiftScheduleData as $key => $data)
                                                                                        <?php
                                                                                        if ($data->status == 1) {
                                                                                    $color = '#1eb53a';
                                                                                    $class = 'confirm-schedule';
                                                                                    $statusData = 'Confirmed';
                                                                                } elseif ($data->status == 2) {
                                                                                    $color = '#BF40BF';
                                                                                    $class = 'not-confirm-schedule';
                                                                                    $statusData = 'Not Confirmed';
                                                                                } elseif ($data->status == 3) {
                                                                                    $color = '#FFA500';
                                                                                    $class = 'progress-shift-schedule';
                                                                                    $statusData = 'In Progress';
                                                                                } elseif ($data->status == 4) {
                                                                                    $color = '#EE4B2B';
                                                                                    $class = 'cancle-schedule';
                                                                                    $statusData = 'Cancelled';
                                                                                } else {
                                                                                    $color = '#FF69B4';
                                                                                    $class = 'open-shift-schedule';
                                                                                    $statusData = 'Open';
                                                                                }
                                                                                        ?>
                                                                                        <div class="col-sm-6 col-md-3 ">
                                                                                            <div class="profile-view nurse-shift-view"
                                                                                                style="border:2px solid <?php echo $color; ?>">
                                                                                                <div class="profile-img-wrap">
                                                                                                    <div class="profile-img">
                                                                                                        <a href="#">
                                                                                                            <img class="user-profile"
                                                                                                                src="{{ URL::to('/public/' . $data->avatar) }}"
                                                                                                                alt="{{ $data->name }}">
                                                                                                        </a>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="profile-info-left">
                                                                                                    <div class="staff-id">
                                                                                                        {{ $data->name }}</div>
                                                                                                    <div class="staff-id">
                                                                                                        {{ $data->location }}</div>
                                                                                                        <div class="staff-id shift-status-val" style="color: <?php echo $color; ?>; --box-bg-color:<?php echo $color; ?>22;"><?php echo $statusData ?></div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div class="singleline-wrap">
                                                            <?php if(!empty($no_of_nurse)) { ?>
                                                            <div class="circle-singleline" style="color: <?php echo '#FF69B4'; ?>; --box-bg-color:<?php echo '#FF69B4'; ?>22;" data-toggle="tooltip" title="Open Shift">{{$no_of_nurse - $cancel_no_of_nurse;}}</div> 
                                                            <?php } ?>
                                                            <?php if(!empty($cancel_no_of_nurse)) { ?>
                                                            <div class="circle-singleline" style="color: <?php echo '#EE4B2B'; ?>; --box-bg-color:<?php echo '#EE4B2B'; ?>22;" data-toggle="tooltip" title="Cancelled Shift">{{$cancel_no_of_nurse}}</div> 
                                                            <?php } ?>
                                                            <?php if(!empty($shiftScheduleData)) { 
                                                                $cstfilterData = array_filter($shiftScheduleData, function($cstfilter) {
                                                                    return ($cstfilter->status == 1 || $cstfilter->status == 3);
                                                                });
                                                            ?>
                                                            <div class="circle-singleline" style="color: <?php echo '#28a745'; ?>; --box-bg-color:<?php echo '#28a745'; ?>22;" data-toggle="tooltip" title="Confirmed Shift">{{count($cstfilterData)}}</div> 
                                                            <?php } ?>
                                                            @if (in_array('edit_shift_schedule', $visibility) || empty($parent_id))
                                                                
                                                            <div class="user-add-shedule-list user-add-shedule-list-btn"
                                                                data-id="{{ $position->id }}" data-date="{{ $value }}"
                                                                data-shift="{{ $shift->shift_type }}">
                                                                <a class="schedule_now">
                                                                    <span><i class="fa fa-plus"></i></span>
                                                                </a>
                                                            </div>
                                                            @endif

                                                        </div>
                                                    </div>
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            <!-- /Content End -->
        </div>
        <!-- /Page Content -->
        <!-- Add Shift Modal -->
        <div id="add_shift" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Shift</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('add-shift-post') }}" method="POST" id="shif-form">
                            @csrf
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Shift Name <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text"
                                                class="form-control datetimepicker-input @error('shift_position') is-invalid @enderror"
                                                id="shiftType" name="shift_position" />
                                            @error('shift_position')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Start Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text"
                                                class="form-control datetimepicker-input @error('start_time') is-invalid @enderror"
                                                name="start_time" id="startTime" data-toggle="datetimepicker"
                                                data-target="#startTime" />
                                            <span class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                            @error('start_time')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>End Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text"
                                                class="form-control datetimepicker-input @error('end_time') is-invalid @enderror"
                                                name="end_time" id="endTime" data-toggle="datetimepicker"
                                                data-target="#endTime" />
                                            <span class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                            @error('end_time')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Break Time (In Minutes) </label>
                                        <input type="number"
                                            class="form-control datetimepicker-input @error('break_time') is-invalid @enderror"
                                            name="break_time" id="breakTime" />
                                        @error('break_time')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        {{-- <input type="text" class="form-control" id="breakTime"> --}}
                                    </div>
                                </div>
                                {{-- <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Shift Position <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <select class="form-control" id="shiftPosition" name="shift_position">
                                                <option value="RN">RN</option>
                                                <option value="LPN">LPN</option>
                                                <option value="CNA">CNA</option>
                                            </select>
                                        </div>
                                    </div>
                                </div> --}}
                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Min Start Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" class="form-control datetimepicker-input" id="minStart" data-toggle="datetimepicker" data-target="#minStart" />
                                            <span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div> --}}
                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Shift Date <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="date" class="form-control datetimepicker-input" id="shiftDate" name="shift_date" />
                                        </div>
                                    </div>
                                </div> --}}
                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Max Start Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" class="form-control datetimepicker-input" id="maxStart" data-toggle="datetimepicker" data-target="#maxStart" />
                                            <span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Min End Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" class="form-control datetimepicker-input" id="minEnd" data-toggle="datetimepicker" data-target="#minEnd" />
                                            <span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div> --}}
                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Max End Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" class="form-control datetimepicker-input" id="maxEnd" data-toggle="datetimepicker" data-target="#maxEnd" />
                                            <span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div> --}}
                                {{-- <div class="col-sm-12">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="customCheck1">
                                        <label class="custom-control-label" for="customCheck1">Recurring Shift</label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Repeat Every</label>
                                        <select class="select">
                                            <option value="">1 </option>
                                            <option value="1">2</option>
                                            <option value="2">3</option>
                                            <option value="3">4</option>
                                            <option selected value="4">5</option>
                                            <option value="3">6</option>
                                        </select>
                                        <label class="col-form-label">Week(s)</label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group wday-box">
                                        <label class="checkbox-inline"><input type="checkbox" value="monday"
                                                class="days recurring" checked=""><span
                                                class="checkmark">M</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" value="tuesday"
                                                class="days recurring" checked=""><span
                                                class="checkmark">T</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" value="wednesday"
                                                class="days recurring" checked=""><span
                                                class="checkmark">W</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" value="thursday"
                                                class="days recurring" checked=""><span
                                                class="checkmark">T</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" value="friday"
                                                class="days recurring" checked=""><span
                                                class="checkmark">F</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" value="saturday"
                                                class="days recurring"><span class="checkmark">S</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" value="sunday"
                                                class="days recurring"><span class="checkmark">S</span></label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">End On <span class="text-danger">*</span></label>
                                        <div class="cal-icon"><input class="form-control datetimepicker" type="text">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="customCheck2">
                                        <label class="custom-control-label" for="customCheck2">Indefinite</label>
                                    </div>
                                </div> --}}
                                {{-- <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Location </label>
                                        <input type="text" name="shift_location" id="Location" class="form-control">
                                    </div>
                                </div> --}}
                                {{-- <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Add Note </label>
                                        <textarea class="form-control"></textarea>
                                    </div>
                                </div> --}}
                            </div>
                            <div class="submit-section">
                                <button class="btn btn-primary submit-btn" id="submit-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Add Shift Modal -->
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
                            <input type="hidden" name="f_date" value="<?php echo $_GET['date'] ?? '' ?>">
                            <input type="hidden" name="f_filter" value="<?php echo $_GET['filter'] ?? '' ?>">
                            <div class="row nurse-shift-row justify-content-center">
                                <div class="col-sm-6 col-md-3 ">
                                    <div class="profile-view nurse-shift-view">
                                        <div class="profile-img-wrap">
                                            <div class="profile-img">
                                                <a href="#">
                                                    <img class="user-profile" alt=""
                                                        src="{{ URL::to('/assets/images/' . Auth::user()->avatar) }}"
                                                        alt="{{ Auth::user()->name }}">
                                                </a>
                                            </div>
                                        </div>
                                        <div class="profile-info-left">
                                            <div class="staff-id">User ID : {{ Session::get('user_id') }}</div>
                                            <div class="small doj text-muted">Date of Join :
                                                {{ Session::get('join_date') }}</div>
                                            <div class="staff-msg"><a class="btn btn-custom" href="chat.html">Send Request</a></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Add Schedule Modal -->
        <!-- Edit Schedule Modal -->
        <div id="edit_schedule" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Schedule</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Department <span
                                                class="text-danger">*</span></label>
                                        <select class="select">
                                            <option value="">Select</option>
                                            <option selected value="">Development</option>
                                            <option value="1">Finance</option>
                                            <option value="2">Finance and Management</option>
                                            <option value="3">Hr & Finance</option>
                                            <option value="4">ITech</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Employee Name <span
                                                class="text-danger">*</span></label>
                                        <select class="select">
                                            <option value="">Select </option>
                                            <option selected value="1">Richard Miles </option>
                                            <option value="2">John Smith</option>
                                            <option value="3">Mike Litorus </option>
                                            <option value="4">Wilmer Deluna</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Date <span class="text-danger">*</span></label>
                                        <div class="cal-icon"><input class="form-control datetimepicker" type="text">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Shifts <span class="text-danger">*</span></label>
                                        <select class="select">
                                            <option value="">Select </option>
                                            <option value="1">10'o clock Shift</option>
                                            <option value="2">10:30 shift</option>
                                            <option value="3">Daily Shift </option>
                                            <option selected value="4">New Shift</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Min Start Time <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="06:11 am">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Start Time <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="06:30 am">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Max Start Time <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="08:12 am">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Min End Time <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="09:12 pm">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">End Time <span class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="09:30 pm">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Max End Time <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="09:45 pm">
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Break Time <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text" value="45">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="customCheck1">
                                        <label class="custom-control-label" for="customCheck1">Recurring Shift</label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Repeat Every</label>
                                        <select class="select">
                                            <option value="">1 </option>
                                            <option value="1">2</option>
                                            <option value="2">3</option>
                                            <option value="3">4</option>
                                            <option selected value="4">5</option>
                                            <option value="3">6</option>
                                        </select>
                                        <label class="col-form-label">Week(s)</label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group wday-box">
                                        <label class="checkbox-inline"><input type="checkbox" name="week_days[]"
                                                value="monday" class="days recurring" checked=""
                                                onclick="return false;"><span class="checkmark">M</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" name="week_days[]"
                                                value="tuesday" class="days recurring" checked=""
                                                onclick="return false;"><span class="checkmark">T</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" name="week_days[]"
                                                value="wednesday" class="days recurring" checked=""
                                                onclick="return false;"><span class="checkmark">W</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" name="week_days[]"
                                                value="thursday" class="days recurring" checked=""
                                                onclick="return false;"><span class="checkmark">T</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" name="week_days[]"
                                                value="friday" class="days recurring" checked=""
                                                onclick="return false;"><span class="checkmark">F</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" name="week_days[]"
                                                value="saturday" class="days recurring" onclick="return false;"><span
                                                class="checkmark">S</span></label>
                                        <label class="checkbox-inline"><input type="checkbox" name="week_days[]"
                                                value="sunday" class="days recurring" onclick="return false;"><span
                                                class="checkmark">S</span></label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">End On <span class="text-danger">*</span></label>
                                        <div class="cal-icon"><input class="form-control datetimepicker" type="text">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="custom-control custom-checkbox">
                                        <input type="checkbox" class="custom-control-input" id="customCheck2">
                                        <label class="custom-control-label" for="customCheck2">Indefinite</label>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Accept Extra Hours </label>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="customSwitch3"
                                                checked="">
                                            <label class="custom-control-label" for="customSwitch3"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Publish </label>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="customSwitch4"
                                                checked="">
                                            <label class="custom-control-label" for="customSwitch4"></label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="submit-section">
                                <button class="btn btn-primary submit-btn">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Edit Schedule Modal -->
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
                    <br>
                    <div class="modal-body">
                        <form action="{{ route('form/shiftscheduling/cancel_nurse_request') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="ssd_id" id="ssd_id" value="">
                            <input type="hidden" name="ssd_date" id="ssd_date" value="">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group">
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
@endsection
<!-- /Page Wrapper -->
@section('script')
    <script type="text/javascript">
        // $(document).ready(function() {
        // var theadHeight = $('.daily-schedule-week thead').outerHeight();
        // var scheduleDayTypeHeight = $('.daily-schedule-week .schedule-day-type').outerHeight(true);
        // $('.scroll-table').height(theadHeight + scheduleDayTypeHeight);
        // });

        // $('.custom-table').on('scroll', function() {
        //     var container = $(this);
        //     var rows = container.find('tbody tr');
        //     var containerTop = container.offset().top;
        //     var containerBottom = containerTop + container.height();
        //     var firstVisibleRow, lastVisibleRow;
        //     rows.each(function() {
        //         var row = $(this);
        //         var rowTop = row.offset().top;
        //         var rowBottom = rowTop + row.height();
        //         if (rowBottom > containerTop && !firstVisibleRow) {
        //             firstVisibleRow = row;
        //         }
        //         if (rowTop < containerBottom) {
        //             lastVisibleRow = row;
        //         } else {
        //             return false; // Break out of the loop
        //         }
        //     });
        //     if (firstVisibleRow && lastVisibleRow) {
        //         console.log('First visible row index:', firstVisibleRow.index());
        //         console.log('Last visible row index:', lastVisibleRow.index());
        //     }
        // });
        $(function () {
          $('[data-toggle="tooltip"]').tooltip()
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
        $(".cancel_request").on("click", function(){
            var ssd_id =$(this).attr("ssd_id");
            var ssd_date = $(this).attr("ssd_date");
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
                    $('#ssd_date').val(ssd_date);
                }else if(res.dismiss == 'cancel'){
                    $(".callback_status"). prop("checked", false);
                }
            }).catch(swal.noop);
        });
        $(document).ready(function() {
            $('body').on('click', '.prev-next', function() {
                jQuery(this).addClass('active')
                var value = $(this).data('val');
                var url = changeUrl(window.location.href, 'date');
                window.location.href = url + value;
            });
            $('body').on('click', '.cst-filter', function() {
                var value = $(this).data('val');
                var url = changeUrl(window.location.href, 'filter');
                window.location.href = url + value;
            });
            $('.shift_filter').change(function(){
                var value = $(this).val();
                var url = changeUrl(window.location.href, 'shift_filter');
                window.location.href = url + value;
            });
            $('.shift_filter').click(function(){
                var value = $(this).data('val');
                var url = changeUrl(window.location.href, 'shift');
                if (jQuery('#current-shift').val()) {
                    if (jQuery(this).hasClass('active'))
                        window.location.href = url + jQuery('#current-shift').val().replace('|' + value, '').replace(value, '');
                    else
                        window.location.href = url + jQuery('#current-shift').val() + '|' + value;
                } else {
                        window.location.href = url + value;
                }
            });
            $('.position_filter').click(function(){
                var value = $(this).data('val');
                var url = changeUrl(window.location.href, 'position');
                if (jQuery('#current-position').val()) {
                    if (jQuery(this).hasClass('active'))
                        window.location.href = url + jQuery('#current-position').val().replace('|' + value, '').replace(value, '');
                    else
                        window.location.href = url + jQuery('#current-position').val() + '|' + value;
                } else {
                        window.location.href = url + value;
                }
            });
            $('body').on('click', '.status-cst-filter', function() {
                jQuery(this).toggleClass('active');
                var value = $(this).data('val');
                var url = changeUrl(window.location.href, 'status');
                if (jQuery('#current-status').val()) {
                    if (jQuery(this).hasClass('active'))
                        window.location.href = url + jQuery('#current-status').val() + '|' + value;
                    else
                        window.location.href = url + jQuery('#current-status').val().replace('|' + value, '').replace(value, '');
                } else {
                        window.location.href = url + value;
                }
            });
            // $(".select_clients").change(function() {
            //     var client_id = $(this).val();
            //     console.log(client_id);
            // });
            $('.add_shift').click(function() {
                $('#add_shift').modal('show');
            });
            $('body').on('click', '.user-add-shedule-list-btn', function() {
                var position = $(this).data('id');
                var shift = $(this).data('shift');
                var date = $(this).data('date');
                // if(isDateEqualOrGreater(date)){
                //     toastr.error('Can not add nurses for privious date');
                // }else{
                jQuery.ajax({
                    type: "post",
                    url: "{{ route('form/shiftscheduling/nursedata') }}",
                    data: {
                        position: position,
                        date: date,
                        shift: shift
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
                        }
                    }
                });
                // }
            });
            $('body').on('click', '.schedule-request', function() {
                var nurseid = $(this).data('nurseid');
                var position = $(this).data('position');
                var shift = $(this).data('shift');
                var date = $(this).data('date');
                jQuery.ajax({
                    type: "post",
                    url: "{{ route('form/shiftscheduling/schedule_shift') }}",
                    data: {
                        nurseid: nurseid,
                        position: position,
                        shift: shift,
                        date: date
                    },
                    beforeSend: function() {
                        $('#loader-wrapper').css('display', 'block');
                        $('#loader').css('display', 'block');
                    },
                    success: function(data) {
                        $('#loader-wrapper').css('display', 'none');
                        $('#loader').css('display', 'none');
                        toastr.success('Schedule request successfully sent');
                        window.location.reload();
                    }
                });
            });
        });
        //validation
        $('#submit-btn').click(function() {
            // alert('123');
            $('#shif-form').validate({
                rules: {
                    shift_position: 'required',
                    start_time: 'required',
                    end_time: 'required',
                    // break_time: 'required',
                },
                messages: {
                    shift_position: 'Please enter your shift positon',
                    start_time: 'Please enter your start time',
                    end_time: 'Please enter your end time',
                    // break_time: 'Please enter your break time',
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        });
        $('#startTime').datetimepicker({
            format: 'hh:mm a'
        });
        $('#endTime').datetimepicker({
            format: 'hh:mm a'
        });
        $(".all-schadule").hover(function(){
          $(this).find(".user-shedule-tooltip-wrap").toggleClass("tooltip-active");
        });
        function isDateEqualOrGreater(dateString) {
            var givenDate = new Date(dateString);
            givenDate.setHours(0, 0, 0, 0);
            var currentDate = new Date();
            currentDate.setHours(0, 0, 0, 0);
            console.log(givenDate, currentDate);
            if (givenDate >= currentDate) {
                return false; // Given date is equal to or greater than current date
            } else {
                return true; // Given date is less than current date
            }
        }
    </script>
@endsection
