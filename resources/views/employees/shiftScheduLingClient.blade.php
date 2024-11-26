@extends('layouts.master')
@section('content')
<!--<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />-->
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

    .status-section {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .username-info {
        font-weight: 600 !important;
        color: #3F4951 !important;
    }

    .datepicker {
        padding: 4px;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        border-radius: 4px;
        direction: ltr;
    }

    .datepicker td,
    .datepicker th {
        text-align: center;
        width: 20px;
        height: 20px;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        border-radius: 4px;
        border: none;
        padding: 5px;
    }

    .datepicker table tr td.old,
    .datepicker table tr td.new {
        color: #999999;
    }

    .datepicker table tr td.day:hover,
    .datepicker table tr td.day.focused {
        background: #eeeeee;
        cursor: pointer;
    }

    .datepicker table tr td.active,
    .datepicker table tr td.active:hover,
    .datepicker table tr td.active.disabled,
    .datepicker table tr td.active.disabled:hover {
        background-color: #006dcc;
        background-image: -moz-linear-gradient(to bottom, #0088cc, #0044cc);
        background-image: -ms-linear-gradient(to bottom, #0088cc, #0044cc);
        background-image: -webkit-gradient(linear, 0 0, 0 100%, from(#0088cc), to(#0044cc));
        background-image: -webkit-linear-gradient(to bottom, #0088cc, #0044cc);
        background-image: -o-linear-gradient(to bottom, #0088cc, #0044cc);
        background-image: linear-gradient(to bottom, #0088cc, #0044cc);
        background-repeat: repeat-x;
        filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#0088cc', endColorstr='#0044cc', GradientType=0);
        border-color: #0044cc #0044cc #002a80;
        border-color: rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.1) rgba(0, 0, 0, 0.25);
        filter: progid:DXImageTransform.Microsoft.gradient(enabled=false);
        color: #fff;
        text-shadow: 0 -1px 0 rgba(0, 0, 0, 0.25);
    }

    .datepicker table tr td.disabled,
    .datepicker table tr td.disabled:hover {
        color: #dad7d7 !important;
    }
</style>
<?php
$shift_filters = [];
if (!empty($_GET['shift'])) {
    $shift_filters = explode('|', $_GET['shift']);
}
?>
<?php
$statuses = [];
if (!empty($_GET['status'])) {
    $statuses = explode('|', $_GET['status']);
} else {
    $statuses = explode('|', '1|3');
    $_GET['status'] = '1|3';
}
?>
<?php
$position_filters = [];
if (!empty($_GET['position'])) {
    $position_filters = explode('|', $_GET['position']);
}
?>

<?php
$filter = isset($_REQUEST['filter']) || !empty($_REQUEST['filter']) ? $_REQUEST['filter'] : '';
$client_id = Session::get('client_id');
if (!empty($shift_filters)) {
    $shift_filter = str_replace("|", "','", $_GET['shift']);
    $shifts = DB::select("select * from shifts where client_id = '$client_id' AND is_deleted = 0 AND shift_type IN ('" . $shift_filter . "') GROUP BY shift_type");
} else {
    $shifts = DB::select("select * from shifts where client_id = '$client_id' AND is_deleted = 0 GROUP BY shift_type");
}
if (!empty($position_filters)) {
    $position_filter = str_replace("|", "','", $_GET['position']);
    $positions = DB::select("select * from nurses_position where is_delete = 0 AND id IN ('" . $position_filter . "')");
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
{!! Toastr::message() !!}
<!-- Page Wrapper -->
<div class="page-wrapper">
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-6 col-xl-auto">
                    <h3 class="page-title">Daily Scheduling</h3>
                    <!-- <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Shift Scheduling</li>
                        </ul> -->
                </div>
                <div class="col-6 col-xl-auto ml-auto">
                    <!-- <a class="btn add-btn" shift_date="" data-shift=""> Late Call </a>  -->
                    @if (in_array('add_shift_schedule', $visibility) || empty($parent_id))
                    <a href="{{ route('form/shiftscheduling/client/create') }}" class="btn add-btn"><i class="fa fa-plus"></i>Add Shifts</a>
                    @endif

                    @if (in_array('add_late_call', $visibility) || empty($parent_id))
                    <a class="btn add-btn late_call"> Late Call </a>
                    @endif
                </div>
                <div class="col-12 ml-auto shift-status-btn">
                    <div class="position-cst-filter">
                        <input type="hidden" id="current-position" value="<?php echo $_GET['position'] ?? '' ?>">
                        <a class="btn btn-outline-info position_filter <?php echo (in_array('1', $position_filters)) ? 'active' : '' ?>" data-val="1">RN</a>
                        <a class="btn btn-outline-info position_filter <?php echo (in_array('2', $position_filters)) ? 'active' : '' ?>" data-val="2">LPN</a>
                        <a class="btn btn-outline-info position_filter <?php echo (in_array('3', $position_filters)) ? 'active' : '' ?>" data-val="3">CNA</a>
                    </div>
                    <div class="shift-cst-filter">
                        <input type="hidden" id="current-shift" value="<?php echo $_GET['shift'] ?? '' ?>">
                        <a class="btn btn-outline-pink shift_filter <?php echo (in_array('AM', $shift_filters)) ? 'active' : '' ?>" data-val="AM">AM</a>
                        <a class="btn btn-outline-pink shift_filter <?php echo (in_array('PM', $shift_filters)) ? 'active' : '' ?>" data-val="PM">PM</a>
                        <a class="btn btn-outline-pink shift_filter <?php echo (in_array('NOC', $shift_filters)) ? 'active' : '' ?>" data-val="NOC">NOC</a>
                    </div>
                    <div class="shift-cst-status">
                        <input type="hidden" id="current-status" value="<?php echo $_GET['status'] ?? '' ?>">
                        <a class="btn btn-outline-success status-cst-filter <?php echo (in_array(1, $statuses)) ? 'active' : '' ?>" data-val="1">Confirmed Nurses</a>
                        <a class="btn btn-outline-danger status-cst-filter <?php echo (in_array(4, $statuses)) ? 'active' : '' ?>" data-val="4">Cancelled Nurses</a>
                        <!--<a class="btn btn-outline-success status-cst-filter <?php echo (in_array(0, $statuses)) ? 'active' : '' ?>"
                                data-val="0">Open Shift</a> -->
                        <a class="btn btn-outline-warning status-cst-filter <?php echo (in_array(3, $statuses)) ? 'active' : '' ?>" data-val="3">In Progress</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Header -->
        <!-- Content Starts -->
        <!-- Search Filter -->
        <div class="row filter-row daily-schedule-filter-row">
            <!-- <div class="col-sm-6 col-md-3">
                            {{ date('01 F') }} to {{ date('t F') }}
                        </div>
                        <div class="col-sm-6 col-md">
                            <div class="form-group form-focus focused">
                                {{-- <div class="cal-icon">
                            <input class="form-control floating datetimepicker" type="text">
                        </div>
                        <label class="focus-label">From</label> --}}
                            </div>
                        </div>
                        <div class="col-sm-6 col-md">
                            <div class="form-group form-focus focused">
                                {{-- <div class="cal-icon">
                            <input class="form-control floating datetimepicker" type="text">
                        </div>
                        <label class="focus-label">To</label> --}}
                            </div>
                        </div> -->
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
                <div class="form-group mb-2">
                    <input type="search" id="search" name="search" class="form-control floating" placeholder="Employee">
                    <!-- <label class="focus-label">Employee</label> -->
                </div>
            </div>
            <div class="col-12">
                <div class="status-section">
                    {{-- <a href="#" class="btn btn-success btn-block"> Search </a> --}}
                    <div class="right-sight-content">
                        <a class="prev-next" style="color: inherit;" data-val="{{ $previous }}"><button type="button" id="previous" class="btn arrow-btn"><img src="../../assets/images/left-arrow-icon.png"></button></a>
                        <div class="form-group mb-0 d-none d-sm-block">
                            <input type="search" name="search" id="search" class="form-control floating" placeholder="Employee">
                            <!-- <label class="focus-label">Employee</label> -->
                        </div>
                    </div>
                    <div class="date d-none d-sm-block">
                        <?php
                        if ($filter == 'day') {
                            echo '<b>' . date("d M Y", $startdate) . '</b>';
                        } else if ($filter == 'month') {
                            echo '<b>' . date("M", $startdate) . '</b>';
                        } else {
                            echo '<b>' . date("d M Y", $startdate) . ' to ' . date('d M Y', $enddate) . '</b>';
                        }
                        ?>
                    </div>
                    <div class="right-sight-content">
                        <div class="btn-group calendar-filter-btn" role="group" aria-label="Basic example">
                            <a class="btn btn-primary cst-filter <?php echo (!isset($_GET['filter']) || empty($_GET['filter']) || $_GET['filter'] == 'week') ? 'active' : ''  ?>" data-val="week">Week</a>
                            <a class="btn btn-primary cst-filter <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'month') ? 'active' : ''  ?>" data-val="month">Month</a>
                            <a class="btn btn-primary cst-filter <?php echo (isset($_GET['filter']) && $_GET['filter'] == 'day') ? 'active' : ''  ?>" data-val="day">Day</a>
                        </div>
                        <a class="prev-next" style="color: inherit;" data-val="{{ $next }}"><button type="button" id="next" class="btn arrow-btn"><img src="../../assets/images/right-arrow-icon.png"></button></a>
                    </div>
                </div>
            </div>
            <div class="col-12 mt-2 date d-block d-sm-none">
                <?php
                if ($filter == 'day') {
                    echo '<b>' . date("d M Y", $startdate) . '</b>';
                } else if ($filter == 'month') {
                    echo '<b>' . date("M", $startdate) . '</b>';
                } else {
                    echo '<b>' . date("d M Y", $startdate) . ' to ' . date('d M Y', $enddate) . '</b>';
                }
                ?>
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
                                        $val = $year . '-' . $month . '-' . $day;
                                        $value = date('Y-m-d', strtotime($val));
                                        $holidays = DB::select("select * from holidays where is_deleted = 0 AND  ('$value' BETWEEN start_holiday AND end_holiday)");
                                        if (!empty($statuses)) {
                                            $filter_status = str_replace("|", "','", $_GET['status']);
                                            $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.position_id, ssd.shift_id, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND shift_date = '$value' AND ssd.status IN ('" . $filter_status . "') ");
                                        } else {
                                            $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.position_id, ssd.shift_id, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND shift_date = '$value' AND ssd.status = '1' ");
                                        }
                                        $check = DB::select("select SUM(no_of_nurse) as no_of_nurse, SUM(cancel_no_of_nurse) as cancel_no_of_nurse from client_nurse_request where client_id = '$client_id' AND shift_date = '$value'");
                                        $no_of_nurse = isset($check[0]->no_of_nurse) || !empty($check[0]->no_of_nurse) ? $check[0]->no_of_nurse : '';
                                        $cancel_no_of_nurse = isset($check[0]->cancel_no_of_nurse) || !empty($check[0]->cancel_no_of_nurse) ? $check[0]->cancel_no_of_nurse : '';
                                        $num = $dayOfWeek;
                                    ?>
                                        <td class="{{ (!empty($holidays)) ? 'holiday-cell' : '' }}">
                                            <div class="schedule-main-wrap">
                                                <div class="name_date"><span class="text-red">@if(!empty($holidays)) {{$holidays[0]->name_holiday}} @endif</span><a class="schedule-date" href="{{ route('form/shiftscheduling/client') }}?filter=day&date=<?php echo $value ?>"><?php echo $day; ?></a></div>
                                                <div class="user-add-shedule-list-main">
                                                    @foreach ($shiftScheduleData as $key => $data)
                                                    <?php
                                                    $position = DB::select("select position_name from nurses_position where id = '$data->position_id'");
                                                    if ($data->status == 1) {
                                                        $color = '#1eb53a';
                                                        $class = 'confirm-schedule';
                                                    } elseif ($data->status == 2) {
                                                        $color = '#BF40BF';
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
                                                                <div class="user-shedule-tooltip-wrap">
                                                                    <div class="user-shedule-tooltip">
                                                                        <div class="user-shedule-info">
                                                                            <img class="user-profile" alt="user-profile" src="{{ URL::to('/public/' . $data->avatar) }}" alt="{{ $data->name }}" width="30" height="30">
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
                                                            @if(($data->status == 2 || $data->status == 1) && strtotime($value) >= strtotime(date("Y-m-d")) )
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
                                                    <a class="show-all-btn" href="#" data-toggle="modal" data-target="#show_all-{{ $value }}">+<?php echo count($shiftScheduleData) - 2; ?>
                                                        more...</a>
                                                    <div id="show_all-{{ $value }}" class="modal custom-modal shift-modal fade" role="dialog">
                                                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-header p-0">
                                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                        <span aria-hidden="true">×</span>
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
                                                                            <div class="profile-view nurse-shift-view" style="border:2px solid <?php echo $color; ?>">
                                                                                <div class="profile-img-wrap">
                                                                                    <div class="profile-img">
                                                                                        <a href="#">
                                                                                            <img class="user-profile" src="{{ URL::to('/public/' . $data->avatar) }}" alt="{{ $data->name }}">
                                                                                        </a>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="profile-info-left">
                                                                                    <div class="staff-id">
                                                                                        {{ $data->name }}
                                                                                    </div>
                                                                                    <div class="staff-id">{{ $data->shift_id }} - {{ $position[0]->position_name ?? ''}}</div>
                                                                                    <div class="staff-id">
                                                                                        {{ $data->location }}
                                                                                    </div>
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
                                                    <?php if (!empty($no_of_nurse)) { ?>
                                                        <div class="circle-singleline" style="color: <?php echo '#FF69B4'; ?>; --box-bg-color:<?php echo '#FF69B4'; ?>22;" data-toggle="tooltip" title="Open Shift">{{abs($no_of_nurse - $cancel_no_of_nurse);}}</div>
                                                    <?php } ?>
                                                    <?php if (!empty($cancel_no_of_nurse)) { ?>
                                                        <div class="circle-singleline" style="color: <?php echo '#EE4B2B'; ?>; --box-bg-color:<?php echo '#EE4B2B'; ?>22;" data-toggle="tooltip" title="Cancelled Shift">{{$cancel_no_of_nurse}}</div>
                                                    <?php } ?>
                                                    <?php if (!empty($shiftScheduleData)) {
                                                        $cstfilterData = array_filter($shiftScheduleData, function ($cstfilter) {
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
                                    <a href="{{ route('form/shiftscheduling/client') }}?filter=day&date=<?php echo $value ?>" style="color: #333339;"><?php echo date('d M (D)', strtotime($value)); ?></a><br>
                                    <div class="text-red holiday-small">@if(!empty($holidays)) {{$holidays[0]->name_holiday}} @endif</div>
                                </th>
                                @endif
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($shifts as $shift)
                            <tr>
                                <td class="schedule-day-type" rowspan="{{ count($positions) }}">
                                    <h2 class="table-avatar">
                                        <a href="#">{{ $shift->shift_type }}
                                            <!-- <span>{{ date('h:i', strtotime($shift->start_time)) }} to
                                                    {{ date('h:i', strtotime($shift->end_time)) }}</span> -->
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
                                if (!empty($statuses)) {
                                    $filter_status = str_replace("|", "','", $_GET['status']);
                                    $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND ssd.shift_id = '$shift->shift_type' AND ssd.position_id = '$position->id' AND shift_date = '$value' AND ssd.status IN ('" . $filter_status . "') ");
                                } else {
                                    $shiftScheduleData = DB::select("select n.location, u.name, u.phone_number, u.avatar, ssd.status, ssd.id as ssd_id from scheduled_shift_data ssd LEFT JOIN nurses n ON n.id = ssd.nurse_id LEFT JOIN users u ON u.id = n.user_id where ssd.client_id = '$client_id' AND ssd.is_deleted = 0 AND ssd.shift_id = '$shift->shift_type' AND ssd.position_id = '$position->id' AND shift_date = '$value' AND ssd.status = '1'");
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
                                                $color = '#BF40BF';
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
                                                        <div class="user-shedule-tooltip-wrap">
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
                                            <a class="show-all-btn" href="#" data-toggle="modal" data-target="#show_all-{{$value}}-{{ $shift->shift_type }}-{{ $position->id }}">+<?php echo count($shiftScheduleData) - 2; ?>
                                                more...</a>
                                            <div id="show_all-{{$value}}-{{ $shift->shift_type }}-{{ $position->id }}" class="modal custom-modal shift-modal fade" role="dialog">
                                                <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                                    <div class="modal-content">
                                                        <div class="modal-header p-0">
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">×</span>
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
                                                                    <div class="profile-view nurse-shift-view" style="border:2px solid <?php echo $color; ?>">
                                                                        <div class="profile-img-wrap">
                                                                            <div class="profile-img">
                                                                                <a href="#">
                                                                                    <img class="user-profile" src="{{ URL::to('/public/' . $data->avatar) }}" alt="{{ $data->name }}">
                                                                                </a>
                                                                            </div>
                                                                        </div>
                                                                        <div class="profile-info-left">
                                                                            <div class="staff-id">
                                                                                {{ $data->name }}
                                                                            </div>
                                                                            <div class="staff-id">
                                                                                {{ $data->location }}
                                                                            </div>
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
                                            <?php if (!empty($no_of_nurse)) { ?>
                                                <div class="circle-singleline" style="color: <?php echo '#FF69B4'; ?>; --box-bg-color:<?php echo '#FF69B4'; ?>22;" data-toggle="tooltip" title="Open Shift">{{abs($no_of_nurse - $cancel_no_of_nurse);}}</div>
                                            <?php } ?>
                                            <?php if (!empty($cancel_no_of_nurse)) { ?>
                                                <div class="circle-singleline" style="color: <?php echo '#EE4B2B'; ?>; --box-bg-color:<?php echo '#EE4B2B'; ?>22;" data-toggle="tooltip" title="Cancelled Shift">{{$cancel_no_of_nurse}}</div>
                                            <?php } ?>
                                            <?php if (!empty($shiftScheduleData)) {
                                                $cstfilterData = array_filter($shiftScheduleData, function ($cstfilter) {
                                                    return ($cstfilter->status == 1 || $cstfilter->status == 3);
                                                });
                                            ?>
                                                <div class="circle-singleline" style="color: <?php echo '#28a745'; ?>; --box-bg-color:<?php echo '#28a745'; ?>22;" data-toggle="tooltip" title="Confirmed Shift">{{count($cstfilterData)}}</div>
                                            <?php } ?>
                                            <div class="user-add-shedule-list user-add-shedule-list-btn">
                                                @if (in_array('edit_shift_schedule', $visibility) || empty($parent_id))
                                                <a class="edit_shift" data-id="{{ $position->id }}" data-date="{{ $value }}" data-shift="{{ $shift->shift_type }}" data-position="{{ $position->id }}" data-no_of_nurse="{{ $no_of_nurse }}" data-cancel_no_of_nurse="{{ $cancel_no_of_nurse }}" title="Shift Request">
                                                    <span><i class="fa fa-plus"></i></span>
                                                </a>
                                                
                                                @if(!empty($no_of_nurse))
                                                    <a class="cancel_shift_request" data-id="{{ $position->id }}" data-date="{{ $value }}" data-shift="{{ $shift->shift_type }}" data-position="{{ $position->id }}" data-no_of_nurse="{{ $no_of_nurse }}" data-cancel_no_of_nurse="{{ $cancel_no_of_nurse }}" title="Cancel Request">
                                                        <span><i class="fa fa-close" style="color: #fb0303; --box-bg-color:#fb030310;"></i></span>
                                                    </a>
                                                @endif
                                                @endif

                                            </div>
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
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Shift</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/shiftscheduling/add_client_nurse_request') }}" method="POST" id="shif_request_form">
                    @csrf
                    <div class="row justify-content-around">
                        <div class="col-6">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="form-group select-focus">
                                        <label>Shift Type <span class="text-danger">*</span></label>
                                        <select class="form-select  custom-select-box" id="shift_type" name="shift_type" required>
                                            <option value="">Select Shift Type</option>
                                            <option value="AM">AM</option>
                                            <option value="PM">PM</option>
                                            <option value="NOC">NOC</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group select-focus">
                                        <label>Position Type <span class="text-danger">*</span></label>
                                        <select class="form-select  custom-select-box" id="nurse_position" name="nurse_position" required>
                                            <option value="">Select Nurse Position</option>
                                            @foreach ($positions as $position)
                                            <option value="{{ $position->id }}" data-position="{{ $position->position_name }}">
                                                {{ $position->position_name }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>No Of Nurse </label>
                                        <div class="input-group ">
                                            <input type="number" class="form-control " name="no_of_nurse" id="no_of_nurse" required min="1" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Shift Date <span class="text-danger">*</span></label>
                                        <div class="input-group ">
                                            <input type="text" class="form-control date" id="shift_date" name="shift_date" required autocomplete="off">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-6 border-left">
                            <div>
                                <table class="table table-striped custom-table">
                                    <tbody class="shift_div">
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="submit-section">
                        <button class="btn btn-primary submit-btn" id="submit-btn" disabled>Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- /Add Shift Modal -->
<!-- Edit Shift Modal -->
<div id="edit_shift" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Shift Request</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/shiftscheduling/edit_client_nurse_request') }}" method="POST" id="edit-shif-form">
                    @csrf
                    <input type="hidden" name="f_date" id="f_date" value="<?php echo $_GET['date'] ?? '' ?>">
                    <input type="hidden" name="f_filter" id="f_filter" value="<?php echo $_GET['filter'] ?? '' ?>">
                    <div class="row">
                        <div class="col-6">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Shift Date <span class="text-danger">*</span></label>
                                    <div class="input-group ">
                                        <input type="text" class="form-control" id="shift_date1" name="shift_date" readonly required autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group select-focus">
                                    <label>Shift Type <span class="text-danger">*</span></label>
                                    <input type="hidden" id="edit_shift_type" name="shift_type">
                                    <select class="form-select  custom-select-box" id="shift_type1" name="shift_type1" disabled readonly required>
                                        <option value="">Select Shift Type</option>
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                        <option value="NOC">NOC</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group select-focus">
                                    <label>Position Type <span class="text-danger">*</span></label>
                                    <input type="hidden" id="edit_nurse_position" name="nurse_position">
                                    <select class="form-select  custom-select-box" id="nurse_position1" name="nurse_position1" disabled readonly required>
                                        <option value="">Select Nurse Position</option>
                                        @foreach ($positions as $position)
                                        <option value="{{ $position->id }}">{{ $position->position_name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="col-12">
                                <div class="col-12 mt-2 ">
                                    <p class="selected_nurse"></p>
                                    <p class="cancelled_nurse"></p>
                                    <p class="total_shift"></p>
                                </div>
                                
                                <div class="form-group select-focus">
                                    <label>Select no of shift which you want to add more to the currently open shifts<span class="text-danger">*</span></label>
                                    <select class="form-select  custom-select-box" name="no_of_nurse" id="no_of_nurse1" required autocomplete="off">
                                        <option value="" selected>Select Nurse</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- <div class="row cancel_div border-top">
                        <div class="col-12 mt-3 ">
                            <h5 class="modal-title text-center">Cancel Request</h5>
                            <p class="cancelled_nurse mt-2"></p>
                        </div>
                        <div class="col-6">
                            <div class="form-group">
                                <label>Cancel Nurse </label>
                                <div class="input-group ">
                                    <input type="number" class="form-control " name="cancel_no_of_nurse" id="cancel_no_of_nurse" min="1" max="{{ $check[0]->no_of_nurse ?? '' }}" />
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <div class="submit-section">
                        <button type="submit" class="btn btn-primary submit-btn edit_shift_submit_btn" id="submit-btn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Cancel Shift Request Modal -->
<div id="cancel_shift_request" class="modal custom-modal fade" role="dialog">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cancel Request</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('form/shiftscheduling/edit_client_nurse_request') }}" method="POST" id="cancel_shift_request_data">
                    @csrf
                    <input type="hidden" name="f_date" id="cancel_f_date" value="<?php echo $_GET['date'] ?? '' ?>">
                    <input type="hidden" name="f_filter" id="cancel_f_filter" value="<?php echo $_GET['filter'] ?? '' ?>">
                    {{-- <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label>Shift Date <span class="text-danger">*</span></label>
                                <div class="input-group ">
                                    <input type="text" class="form-control" id="shift_date1" name="shift_date" readonly required autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group select-focus">
                                <label>Shift Type <span class="text-danger">*</span></label>
                                <input type="hidden" id="edit_shift_type" name="shift_type">
                                <select class="form-select  custom-select-box" id="shift_type1" name="shift_type1" disabled readonly required>
                                    <option value="">Select Shift Type</option>
                                    <option value="AM">AM</option>
                                    <option value="PM">PM</option>
                                    <option value="NOC">NOC</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group select-focus">
                                <label>Position Type <span class="text-danger">*</span></label>
                                <input type="hidden" id="edit_nurse_position" name="nurse_position">
                                <select class="form-select  custom-select-box" id="nurse_position1" name="nurse_position1" disabled readonly required>
                                    <option value="">Select Nurse Position</option>
                                    @foreach ($positions as $position)
                                    <option value="{{ $position->id }}">{{ $position->position_name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group select-focus">
                                <label>No Of Nurse<span class="text-danger">*</span></label>
                                <select class="form-select  custom-select-box" name="no_of_nurse" id="no_of_nurse1" required autocomplete="off">
                                    <option value="" selected>Select Nurse</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                    <option value="5">5</option>
                                    <option value="6">6</option>
                                    <option value="7">7</option>
                                    <option value="8">8</option>
                                    <option value="9">9</option>
                                    <option value="10">10</option>
                                </select>
                            </div>
                        </div>
                    </div> --}}
                    <div class="row cancel_div border-top">
                        <div class="col-12 mt-3 ">
                            {{-- <h5 class="modal-title text-center">Cancel Request</h5> --}}
                            {{-- @if(!empty($no_of_nurse))
                            <p class="mt-2">{{abs($no_of_nurse - $cancel_no_of_nurse);}}</p>
                            @endif --}}
                            <p class="selected_nurse mt-2"></p>
                            <p class="cancelled_nurse mt-2"></p>
                        </div>
                        <div class="col-6">
                            <input type="hidden" name="shift_date" id="cancel_shift_date">
                            <input type="hidden" name="shift_type" id="shift_type1">
                            <input type="hidden" name="nurse_position" id="nurse_position1">
                            <div class="form-group">
                                <label>Cancel Nurse </label>
                                <div class="input-group ">
                                    <input type="number" class="form-control " name="cancel_no_of_nurse" id="cancel_no_of_nurse" min="1" max="{{ $check[0]->no_of_nurse ?? '' }}" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="submit-section">
                        <button type="submit" class="btn btn-primary submit-btn cancel_shift_request_submit_btn" id="submit-btn">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- /Edit Shift Modal -->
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
                <form action="{{ route('form/shiftscheduling/cancel_nurse_request') }}" id="cancel_nurse_request_reason" method="POST" enctype="multipart/form-data">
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

<!--Late call Model-->
<div id="late_call" class="modal custom-modal fade" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Late Call</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('form/shiftscheduling/request_late_call') }}" method="POST"
                        id="edit-shif-form">
                        @csrf
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Shift Date <span class="text-danger">*</span></label>
                                    <div class="input-group ">
                                        <input type="text" class="form-control" id="shift_date1" name="shift_date" value="<?php echo date('Y-m-d') ?>"
                                            readonly required autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group select-focus">
                                    <label>Shift Type <span class="text-danger">*</span></label>
                                    <select class="form-select  custom-select-box" id="latecall_shift_type" name="shift_type" required>
                                        <option value="">Select Shift Type</option>
                                        <option value="AM">AM</option>
                                        <option value="PM">PM</option>
                                        <option value="NOC">NOC</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group select-focus">
                                    <label>Position Type <span class="text-danger">*</span></label>
                                    <?php
                                    $positions = DB::select('select * from nurses_position where is_delete = 0');
                                    ?>
                                    <select class="form-select  custom-select-box" id="latecall_nurse_position"
                                        name="nurse_position1" required>
                                        <option value="">Select Nurse Position</option>
                                        @foreach ($positions as $position)
                                            <option value="{{ $position->id }}">{{ $position->position_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group select-focus">
                                    <label>No Of Nurse<span class="text-danger">*</span></label>
                                        <select class="form-select  custom-select-box" name="no_of_nurses" id="no_of_nurses" required autocomplete="off">
                                            <option value="">Select Nurse</option>
                                            <option value="1">1</option>
                                            <option value="2">2</option>
                                            <option value="3">3</option>
                                            <option value="4">4</option>
                                            <option value="5">5</option>
                                            <option value="6">6</option>
                                            <option value="7">7</option>
                                            <option value="8">8</option>
                                            <option value="9">9</option>
                                            <option value="10">10</option>
                                        </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group select-focus">
                                    @php
                                        use Carbon\Carbon;
                                        $times = [];
                                        $current_time = Carbon::now();
                                        $start = $current_time->copy()->addMinutes(30 - $current_time->minute % 30)->second(0);

                                        for($i = 0; $i < 12; $i++){
                                            $formatted_time = $start->format('g:i A');
                                            $times[$formatted_time] = $formatted_time;
                                            $start->addMinutes(30);
                                        }
                                    @endphp
                                    <label>Latest Time Arrival  <span class="text-danger">*</span></label>
                                        <select class="form-select  custom-select-box" name="arrive_time" id="arrive_time" required autocomplete="off">
                                        <option value="" selected disabled>Select Arrival Time</option>
                                            @foreach($times as $value => $time)
                                                <option value="{{ $value }}" {{ $current_time->format('g:i A') == $value ? 'selected' : '' }}>{{ $time }}</option>
                                            @endforeach
                                            <!-- <option value="">Select Arrival Time</option>
                                            <option value="30 Minute">30 Minute</option>
                                            <option value="1 Hours">1 Hours</option>
                                            <option value="1:30 Hours">1:30 Hours</option>
                                            <option value="2 Hours">2 Hours</option>
                                            <option value="2:30 Hours">2:30 Hours</option>
                                            <option value="3 Hours">3 Hours</option>
                                            <option value="3:30 Hours">3:30 Hours</option>
                                            <option value="4 Hours">4 Hours</option>
                                            <option value="4:30 Hours">4:30 Hours</option>
                                            <option value="5 Hours">5 Hours</option>
                                            <option value="5:30 Hours">5:30 Hours</option>
                                            <option value="6 Hours">6 Hours</option> -->
                                        </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Stat Pay / Bonus Pay</label>
                                    <div class="checkbox-wrap">
                                        <div class="checkbox-group">
                                            <input type="checkbox" class="checkbox-input" id="stat_pay" name="pay[]" value="Stat Pay" autocomplete="off">
                                            <label for="stat_pay">Stat Pay</label>
                                        </div>
                                        <div class="checkbox-group">
                                            <input type="checkbox" class="checkbox-input" id="bonus_pay" name="pay[]" value="Bonus Pay" autocomplete="off" >
                                            <label for="bonus_pay">Bonus Pay</label>
                                        </div>
                                    </div>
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
    <!--Late call Model-->
</div>
<!-- Page Wrapper -->
@endsection
<!-- /Page Wrapper -->
@section('script')
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
<script type="text/javascript">
    // $(document).ready(function() {
    //     var theadHeight = $('.daily-schedule-week thead').outerHeight();
    //     var scheduleDayTypeHeight = $('.daily-schedule-week .schedule-day-type').outerHeight(true);
    //     $('.scroll-table').height(theadHeight + scheduleDayTypeHeight);
    // });

    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    // Function to format the date
    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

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
    $(document).ready(function() {
        $('body').on('click', '.prev-next', function() {
            var value = $(this).data('val');
            var url = changeUrl(window.location.href, 'date');
            window.location.href = url + value;
        });
        $('body').on('click', '.cst-filter', function() {
            var value = $(this).data('val');
            var url = changeUrl(window.location.href, 'filter');
            window.location.href = url + value;
        });
        $('.shift_filter').click(function() {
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
        $('.position_filter').click(function() {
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
        $(".cancel_request").on("click", function() {
            var ssd_id = $(this).attr("ssd_id");
            var ssd_date = $(this).attr("ssd_date");
            var currentDate = new Date();
            var currentDate = formatDate(currentDate);
            var title = (ssd_date > currentDate) ? 'Are you sure you want to cancel request?' : 'As per policy you will still charged for the shift, Are you sure you want to cancel';
            swal({
                title: '',
                text: title,
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes',
            }).then(function(res) {
                if (res.value == true) {
                    $('#cancel_request').modal('show');
                    $('#ssd_id').val(ssd_id);
                    $('#ssd_date').val(ssd_date);
                } else if (res.dismiss == 'cancel') {
                    $(".callback_status").prop("checked", false);
                }
            }).catch(swal.noop);
        });
        $('body').on('click', '.status-cst-filter', function() {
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
        $(".add_shift").click(function() {
            $('#add_shift').modal('show');
        });

        $('.edit_shift_submit_btn').click(function() {
            // alert('123');
            $('#edit-shif-form').validate({
                rules: {
                    no_of_nurse: 'required',
                },
                messages: {
                    no_of_nurse: 'Please select your required no of nurses',
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        });

        $(".edit_shift").click(function() {
            var shift_date1 = $(this).attr("data-date");
            var shift_type1 = $(this).attr("data-shift");
            var nurse_position1 = $(this).attr("data-position");
            var no_of_nurse1 = $(this).attr("data-no_of_nurse");
            var cancel_no_of_nurse = $(this).attr("data-cancel_no_of_nurse");
            var max_cancel = no_of_nurse1 - cancel_no_of_nurse;
            if (isDateEqualOrGreater(shift_date1)) {
                toastr.error('you can not add or edit shift to past date');
            } else {
                $('#shift_date1').val(shift_date1);
                $('#shift_type1, #edit_shift_type').val(shift_type1);
                $('#nurse_position1, #edit_nurse_position').val(nurse_position1);
                $('#cancel_no_of_nurse').attr('max', max_cancel)

                if(no_of_nurse1 != ''){
                    $('.selected_nurse').text('Currently Open Shifts: ' + max_cancel);
                    $('.cancelled_nurse').text('Total Cancelled Shifts: ' + cancel_no_of_nurse);
                    $('.total_shift').text('Total Requested Shifts: ' + no_of_nurse1);
                }
                // if (no_of_nurse1 == '') {
                //     // $('#no_of_nurse1').removeAttr('readonly');
                //     $('.cancel_div').hide();
                // } else {
                //     // jQuery('#no_of_nurse1').prop('readonly', 'true');
                //     if (cancel_no_of_nurse != '') {
                //         $('.cancelled_nurse').text('Cancelled Nurse: ' + cancel_no_of_nurse);
                //     }
                //     $('.cancel_div').show();
                // }
                // $('#no_of_nurse1 option[value="'+no_of_nurse1+'"]').prop('selected', true);
                // $('#no_of_nurse1').val(max_cancel);
                $('#edit_shift').modal('show');
            }
        });

        $('#edit_shift').on('hidden.bs.modal', function (e) {
            $('#f_date').val('');
            $('#f_filter').val('');
            $('#shift_date1').val('');
            $('#edit_shift_type').val('');
            $('#shift_type1').val('');
            $('#edit_nurse_position').val('');
            $('#nurse_position1').val('');
            $('#no_of_nurse1').val('');
            $('.selected_nurse').text('');
            $('.cancelled_nurse').text('');
            $('.total_shift').text('');
        });

        $('.cancel_shift_request_submit_btn').click(function() {
            // alert('123');
            $('#cancel_shift_request_data').validate({
                rules: {
                    cancel_no_of_nurse: 'required',
                },
                messages: {
                    cancel_no_of_nurse: 'Please enter your cancel no of nurses',
                },
                submitHandler: function(form) {
                    form.submit();
                }
            });
        });

        $(".cancel_shift_request").click(function() {
            var shift_date1 = $(this).attr("data-date");
            var shift_type1 = $(this).attr("data-shift");
            var nurse_position1 = $(this).attr("data-position");
            var no_of_nurse1 = $(this).attr("data-no_of_nurse");
            var cancel_no_of_nurse = $(this).attr("data-cancel_no_of_nurse");
            var max_cancel = no_of_nurse1 - cancel_no_of_nurse;
            if (isDateEqualOrGreater(shift_date1)) {
                toastr.error('you can not cancel shift to past date');
            } else {
                $('#cancel_shift_date').val(shift_date1);
                $('#shift_type1, #edit_shift_type').val(shift_type1);
                $('#nurse_position1, #edit_nurse_position').val(nurse_position1);
                $('#cancel_no_of_nurse').attr('max', max_cancel)
                if (no_of_nurse1 == '') {
                    // $('#no_of_nurse1').removeAttr('readonly');
                    $('.cancel_div').hide();
                } else {
                    // jQuery('#no_of_nurse1').prop('readonly', 'true');
                    if (cancel_no_of_nurse != '') {
                        $('.selected_nurse').text('Currently Open Shifts: ' + max_cancel);
                        $('.cancelled_nurse').text('Total Cancelled Shifts: ' + cancel_no_of_nurse);
                    }
                    $('.cancel_div').show();
                }
                // $('#no_of_nurse1 option[value="'+no_of_nurse1+'"]').prop('selected', true);
                // $('#no_of_nurse1').val(no_of_nurse1);
                $('#cancel_shift_request').modal('show');
            }
        });

        $('#cancel_shift_request').on('hidden.bs.modal', function (e) {
            $('#cancel_f_date').val('');
            $('#cancel_f_filter').val('');
            $('.selected_nurse').text('');
            $('.cancelled_nurse').text('');
            $('#cancel_shift_date').val('');
            $('#shift_type1').val('');
            $('#nurse_position1').val('');
            $('#cancel_no_of_nurse').val('');
        });

        $('.late_call').click(function(){
            $('#late_call').modal('show');
        });

        $('#late_call').on('hidden.bs.modal', function (e) {
            $('#latecall_shift_type').val('');
            $('#latecall_nurse_position').val('');
            $('#no_of_nurses').val('');
            $('#arrive_time').val('');
            $('.checkbox-wrap .checkbox-input').prop('checked', false);
        });
    });
    // $('#shift_type').change(function(){
    //   var shift_type = $(this).val();     
    // });
    // $('#shift_date').daterangepicker({
    //     singleDatePicker: true,
    //     opens: 'center',
    //     multidate: true,
    //     locale: {
    //         format: 'DD-MM-YYYY'
    //     }
    // });
    $(".all-schadule").hover(function() {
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

    document.getElementById('no_of_nurse1').addEventListener('change', function() {
        var selectedValue = this.value;
        var cancelInput = document.getElementById('cancel_no_of_nurse');
        cancelInput.max = selectedValue;
    });
</script>
@endsection