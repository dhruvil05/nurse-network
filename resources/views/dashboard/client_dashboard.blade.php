@extends('layouts.master')
@section('content')
@section('style')
    <style>
        .vertical-timeline {
            width: 100%;
            position: relative;
            padding: 1.5rem 0 1rem;
        }
        .vertical-timeline::before {
            content: '';
            position: absolute;
            top: 0;
            left: 67px;
            height: 100%;
            width: 4px;
            background: #e9ecef;
            border-radius: .25rem;
        }
        .vertical-timeline-element {
            position: relative;
            margin: 0 0 1rem;
        }
        .vertical-timeline--animate .vertical-timeline-element-icon.bounce-in {
            visibility: visible;
            animation: cd-bounce-1 .8s;
        }
        .vertical-timeline-element-icon {
            position: absolute;
            top: 0;
            left: 60px;
        }
        .vertical-timeline-element-icon .badge-dot-xl {
            box-shadow: 0 0 0 5px #fff;
        }
        .badge-dot-xl {
            width: 18px;
            height: 18px;
            position: relative;
        }
        .badge:empty {
            display: none;
        }
        .badge-dot-xl::before {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: .25rem;
            position: absolute;
            left: 50%;
            top: 50%;
            margin: -5px 0 0 -5px;
            background: #fff;
        }
        .vertical-timeline-element-content {
            position: relative;
            margin-left: 90px;
            font-size: .8rem;
        }
        .vertical-timeline-element-content .timeline-title {
            font-size: .8rem;
            text-transform: uppercase;
            margin: 0 0 .5rem;
            padding: 2px 0 0;
            font-weight: bold;
        }
        .vertical-timeline-element-content .vertical-timeline-element-date {
            display: block;
            position: absolute;
            left: -90px;
            top: 0;
            padding-right: 10px;
            text-align: right;
            color: #adb5bd;
            font-size: .7619rem;
            white-space: nowrap;
            line-height: 1.7;
        }
        .vertical-timeline-element-content:after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
@endsection
<?php
$today_date = date('Y-m-d');
$client_id = session('client_id');
$hour = date('G');
$minute = date('i');
$second = date('s');
$msg = ' Today is ' . date('l, M. d, Y.');
if ($hour == 00 && $hour <= 9 && $minute <= 59 && $second <= 59) {
    $greet = 'Good Morning,';
} elseif ($hour >= 10 && $hour <= 11 && $minute <= 59 && $second <= 59) {
    $greet = 'Good Day,';
} elseif ($hour >= 12 && $hour <= 15 && $minute <= 59 && $second <= 59) {
    $greet = 'Good Afternoon,';
} elseif ($hour >= 16 && $hour <= 23 && $minute <= 59 && $second <= 59) {
    $greet = 'Good Evening,';
} else {
    $greet = 'Welcome,';
}
$client_data = DB::select("select * from clients where user_id = '$client_id' ");

$user_id = Auth::user()->id;
$client_users_rules =  DB::select("select * from client_users_rules where user_id = '$user_id' ");
$visibility = !empty($client_users_rules) ? unserialize($client_users_rules[0]->visibility) : [];
$parent_id = session('parent_id');
?>
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid pb-0">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-sm-7">
                    <h1 class="page-title">{{ $greet }} Welcome, {{ Session::get('name') }}!</h1>
                    {{-- <ul class="breadcrumb">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ul> --}}
                </div>
                <div class="col-sm-5 d-flex justify-content-sm-end">
                    @php
                        $name = Route::currentRouteName();
                        $day_af = '';
                        $week_af = '';
                        $month_af = '';
                        if($name == "dashboard.client_dashboard"){
                            $week_af = "active";
                        }else{
                            if(request()->filterBy == 'Day'){
                                $day_af = 'active';
                            }elseif(request()->filterBy == 'Month'){
                                $month_af = 'active';
                            }else{
                                $week_af = "active";
                            }
                        }
                    @endphp
                    <div class="btn-group calendar-filter-btn" role="group" aria-label="Basic example">
                        <a href="{{route('dashboard.client_dashboard.filter', ['filterBy'=>'Day'])}}" class="btn btn-primary {{$day_af}}" >Day</a>
                        <a href="{{route('dashboard.client_dashboard')}}" class="btn btn-primary {{$week_af}}" >Week</a>
                        <a href="{{route('dashboard.client_dashboard.filter', ['filterBy'=>'Month'])}}" class="btn btn-primary {{$month_af}}" >Month</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="scroll-wrap dash-scroll">
            <div class="row">
                <div class="col-12 scroll-table">
                    <div class="card-wrap dash-card-wrap">
                        <!-- /Page Header -->
                        {{-- <div class="row">
                                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                                    <div class="card dash-widget">
                                        <div class="card-body"> <span class="dash-widget-icon"><i class="fa fa-cubes"></i></span>
                                            <div class="dash-widget-info">
                                                <h3>112</h3> <span>Projects</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                                    <div class="card dash-widget">
                                        <div class="card-body"> <span class="dash-widget-icon"><i class="fa fa-usd"></i></span>
                                            <div class="dash-widget-info">
                                                <h3>44</h3> <span>Clients</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                                    <div class="card dash-widget">
                                        <div class="card-body"> <span class="dash-widget-icon"><i class="fa fa-diamond"></i></span>
                                            <div class="dash-widget-info">
                                                <h3>37</h3> <span>Tasks</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 col-sm-6 col-lg-6 col-xl-3">
                                    <div class="card dash-widget">
                                        <div class="card-body"> <span class="dash-widget-icon"><i class="fa fa-user"></i></span>
                                            <div class="dash-widget-info">
                                                <h3>218</h3> <span>Employees</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Total No Of Staff</h3>
                                        {{-- <div> <span class="text-success">+{{ $per_total_no_of_nurses ?? '0' }}%</span> </div> --}}
                                    </div>
                                    <div class="card-body">
                                        @php
                                            if($total_nurses > 0 && $total_shift >= 0){
                                                $per_total_no_of_nurses = round(((($total_shift + $total_cancel_nurses)- $notConfirmed_shifts)/($total_nurses - $notConfirmed_shifts ))*100, 2);
                                            }            
                                                    
                                        @endphp
                                        @php
                                            $openShifts = abs($total_nurses - $total_shift - $total_cancel_nurses);
                                            $total_staff = $openShifts + $confirmed_shifts + $inProgress_shifts + $total_cancel_nurses + $cancel_shifts ?? 0 ; 
                                        @endphp
                                        <h3 class="mb-3"><?php echo $total_staff ?? 0; ?></h3>
                                        {{-- <h3 class="mb-3">{{ $total_nurses - $notConfirmed_shifts ?? '0' }}</h3> --}}
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: {{ $per_total_no_of_nurses ?? '0' }}%;" aria-valuenow="40" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                        <p class="mb-0">Scheduled Staff {{ $confirmed_shifts + $inProgress_shifts + $total_cancel_nurses + $cancel_shifts ?? 0 }} {{-- ($total_shift + $total_cancel_nurses) - $notConfirmed_shifts  ?? '0' --}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Hours Worked</h3>
                                        {{-- <div> <span class="text-success">+12.5%</span> </div> --}}
                                    </div>
                                    <div class="card-body">
                                        <h3 class="mb-3">{{ $nurse_count ?? '0' }}</h3>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: {{ $nurse_count ?? '0' }}%;" aria-valuenow="40" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                        <!-- <p class="mb-0">Previous Month <span class="text-muted">128</span></p> -->
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6 text-center">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title mb-0">Total Hours Worked</h3>
                                                </div>
                                                <div class="card-body">
                                                    <div id="bar-charts"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 text-center">
                                            <div class="card">
                                                <div class="card-header">
                                                    <h3 class="card-title mb-0">Shifts Overview</h3>
                                                </div>
                                                <div class="card-body">
                                                    <div id="line-charts"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        {{-- message --}}
                        {!! Toastr::message() !!}
                        <!-- Shift Widget -->
                        <div class="row">
                            @foreach ($shiftSort as $key => $shift_type)
                            <div class="col-md-12 col-lg-12 col-xl-4 d-flex">
                                <div class="card flex-fill dash-statistics">
                                    <div class="card-header card-late-call">
                                        {{-- @foreach ($next_client_shift_count as $NextShift) --}}
                                        <h3 class="card-title mb-0">Next <?php echo $shift_type ?> Shifts <span class="badge bg-inverse-danger ml-2">{{ count($shiftData[$shift_type]) ?? "" }}</span> 
                                        </h3>
                                        @if (in_array('add_late_call', $visibility) || empty($parent_id))
                                            <a class="btn add-btn late_call" shift_date="<?php echo $CodDate[$shift_type] ?>" data-shift="{{ $shift_type }}" <?php if($key == 0){ echo 'style="background-color:red; border: 1px solid red"'; } ?>> Late Call </a> 
                                        @endif

                                        {{-- @endforeach --}}
                                    </div>
                                    <div class="card-body">
                                        @foreach ($shiftData[$shift_type] as $shift)
                                            @php
                                                $date = new DateTime($shift->shift_date);
                                                $result = $date->format('m/d/Y');
                                            @endphp  
                                                <div class="leave-info-box">
                                                    <div class="status-call">
                                                        {{-- <span class="badge bg-inverse-info nurse-status">Confirmed</span> --}}
                                                        @if ($shift->status === "Active")
                                                            <span class="badge bg-inverse-success nurse-status">{{ $shift->status ?? "" }}</span>
                                                        @elseif($shift->status === "Inactive")
                                                            <span class="badge bg-inverse-danger nurse-status">{{ $shift->status ?? "" }}</span>
                                                        @else
                                                            <span class="badge bg-inverse-warning nurse-status">Padding</span>
                                                        @endif
                                                    </div>
                                                    <div class="media align-items-center">
                                                        <a href="javascript:void(0)" class="avatar"><img alt="" src="{{ asset('public/' .$shift->avatar ?? 'images/admin_profile/photo_defaults.jpg') }}"></a>
                                                        <div class="media-body">
                                                            <div class="text-sm my-0">{{ $shift->user_name ?? "" }}</div>
                                                        </div>
                                                    </div>
                                                    <div class="row align-items-center mt-3">
                                                        <div class="col-12 leave-info-text">
                                                            <h6><b>Shift Date : </b> {{ $result ?? "" }}</h6>
                                                            <h6><b>Nurse Position : </b>  {{$shift->nurses_position_name ?? ""}}</h6> 
                                                            <h6><b>Shift Time : </b> {{ $shift->shift_id ?? "" }}</h6> 
                                                            {{-- <span class="text-sm text-muted">Leave
                                                                    Date</span> --}}
                                                        </div>
                                                    </div>
                                                </div>
                                        @endforeach
                                        @if(count($shiftData[$shift_type]) >= 3)
                                            <div class="load-more text-center"> <a href="{{route('next-client-shift', ['shift'=>$shift_type])}}" class="text-dark" href="javascript:void(0);">Load
                                                More...</a> </div>
                                        @endif
                                        @if(count($shiftData[$shift_type]) == 0)
                                            <div class="not-found-wrap">
                                                <img class="not-found-img" src="{{ URL::to('assets/images/no-shift.svg') }}" alt="no-shift" />
                                                <h5 class="mb-0">No Shift Available...</h5>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <!-- /Shift Widget -->
                        <!-- Statistics Widget -->
                        <div class="row">
                            {{-- <div class="col-md-12 col-lg-12 col-xl-4 d-flex">
                                    <div class="card flex-fill dash-statistics">
                                        <div class="card-header">
                                            <h3 class="card-title mb-0">Statistics</h5>
                                        </div>
                                        <div class="card-body">
                                            <div class="stats-list">
                                                <div class="stats-info">
                                                    <p>Today Leave <strong>4 <small>/ 65</small></strong></p>
                                                    <div class="progress">
                                                        <div class="progress-bar bg-primary" role="progressbar" style="width: 31%"
                                                            aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <div class="stats-info">
                                                    <p>Pending Invoice <strong>15 <small>/ 92</small></strong></p>
                                                    <div class="progress">
                                                        <div class="progress-bar bg-warning" role="progressbar" style="width: 31%"
                                                            aria-valuenow="31" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <div class="stats-info">
                                                    <p>Completed Projects <strong>85 <small>/ 112</small></strong></p>
                                                    <div class="progress">
                                                        <div class="progress-bar bg-success" role="progressbar" style="width: 62%"
                                                            aria-valuenow="62" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <div class="stats-info">
                                                    <p>Open Tickets <strong>190 <small>/ 212</small></strong></p>
                                                    <div class="progress">
                                                        <div class="progress-bar bg-danger" role="progressbar" style="width: 62%"
                                                            aria-valuenow="62" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                                <div class="stats-info">
                                                    <p>Closed Tickets <strong>22 <small>/ 212</small></strong></p>
                                                    <div class="progress">
                                                        <div class="progress-bar bg-info" role="progressbar" style="width: 22%"
                                                            aria-valuenow="22" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}
                            <div class="col-md-12 col-lg-6 col-xl-6 d-flex">
                                <div class="card flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Staff Statistics</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="statistics">
                                            <div class="row">
                                                <div class="col-md-6 col-6 text-center">
                                                    <div class="stats-box mb-4">
                                                        <p>Scheduled Staff</p>
                                                        @php
                                                            $openShifts = abs($total_nurses - $total_shift - $total_cancel_nurses);
                                                            $total_staff = $openShifts + $confirmed_shifts + $inProgress_shifts + $total_cancel_nurses + $cancel_shifts ?? 0 ;
                                                        @endphp
                                                        <h3><?php echo $total_staff ?? '0'; ?>{{-- $total_nurses - $notConfirmed_shifts ?? '0' --}}</h3>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-6 text-center">
                                                    <div class="stats-box mb-4">
                                                        <p>Cancelled Staff</p>
                                                        {{-- <h3>{{ $cancel_shifts ?? '0' }}</h3> --}}
                                                        <h3>{{ $total_cancel_nurses + $cancel_shifts ?? '0' }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $confirmedShifts = $confirmed_shifts;
                                            $inprogressShifts = $inProgress_shifts;
                                            $cancelledShifts = $total_cancel_nurses+$cancel_shifts;
                                            $notConfirmedShifts = $notConfirmed_shifts;
                                            $openShifts = abs($total_nurses - $total_shift - $total_cancel_nurses);
                                            // Calculate the percentages
                                            $confirmedPercentage = 0 ;
                                            $inprogressPercentage = 0 ;
                                            $cancelledPercentage = 0 ;
                                            // $notConfirmedPercentage = 0 ;
                                            $openedPercentage = 0 ;
                                            $total_shift = $total_nurses - $notConfirmed_shifts;
                                            $totalPercentage =  $confirmedShifts + $cancelledShifts + $inprogressShifts + $openShifts;
                                            if($total_shift > 0){
                                                if($confirmedShifts > 0 ){
                                                    $confirmedPercentage = round(($confirmedShifts / (($totalPercentage == 0) ? 1 : $totalPercentage)) * 100, 2);
                                                } 
                                                if($inprogressShifts > 0 ){
                                                    $inprogressPercentage = round(($inprogressShifts / (($totalPercentage == 0) ? 1 : $totalPercentage)) * 100, 2);
                                                } 
                                                if($cancelledShifts > 0 ){
                                                    $cancelledPercentage = round(($cancelledShifts / (($totalPercentage == 0) ? 1 : $totalPercentage)) * 100, 2);
                                                } 
                                                // if($notConfirmedShifts != 0){
                                                //     $notConfirmedPercentage = round(($notConfirmedShifts / $total_shift) * 100);
                                                // } 
                                                if($openShifts > 0 ){
                                                    $openedPercentage = round(($openShifts / (($totalPercentage == 0) ? 1 : $totalPercentage)) * 100, 2);
                                                } 
                                            }
                                        @endphp
                                        <div class="progress mb-4">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $confirmedPercentage ?? 0 }}%;" aria-valuenow="40"
                                                aria-valuemin="0" aria-valuemax="100">
                                                {{ $confirmedPercentage  ?? 0 }}%</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $inprogressPercentage ?? 0 }}%"
                                                aria-valuenow="22" aria-valuemin="0" aria-valuemax="100">
                                                {{ $inprogressPercentage ?? 0 }}%</div>
                                            {{-- <div class="progress-bar bg-purple" role="progressbar" style="width: {{ $notConfirmedPercentage ?? 0 }}%"
                                                aria-valuenow="24" aria-valuemin="0" aria-valuemax="100">{{ $notConfirmedPercentage ?? 0 }}%</div> --}}
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $cancelledPercentage ?? 0 }}%" aria-valuenow="21"
                                                aria-valuemin="0" aria-valuemax="100">{{ $cancelledPercentage ?? 0 }}%</div>
                                             <div class="progress-bar" role="progressbar" style="width: {{ $openedPercentage ?? 0 }}%;background-color: #FF69B4"
                                                    aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{ $openedPercentage ?? 0 }}%</div>
                                        </div>
                                        <div>
                                            <p><i class="fa fa-dot-circle-o text-success mr-2"></i>Confirmed Staff <span
                                                    class="float-right">{{ $confirmedShifts }}</span></p>
                                            <p><i class="fa fa-dot-circle-o text-warning mr-2"></i>Inprogress Staff <span
                                                    class="float-right">{{ $inprogressShifts }}</span></p>
                                            {{-- <p><i class="fa fa-dot-circle-o text-purple mr-2"></i>Not Confirmed Staff <span
                                                    class="float-right">{{ $notConfirmedShifts }}</span></p> --}}
                                            <p><i class="fa fa-dot-circle-o text-danger mr-2"></i>Cancelled Staff <span
                                                    class="float-right">{{ $cancelledShifts }}</span></p>
                                            <p class="mb-0"><i class="fa fa-dot-circle-o mr-2" style="color: #FF69B4"></i>Open Orders <span
                                                        class="float-right">{{ $openShifts }}</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6 col-xl-6 d-flex">
                                <div class="card flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Activity Logs 
                                            <span class="badge bg-inverse-danger ml-2">{{ count($activityLogs) ?? 0 }}</span>
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
                                            @if (count($activityLogs) > 0)
                                                @foreach ($activityLogs as $log)
                                                    <div class="vertical-timeline-item vertical-timeline-element">
                                                        <div>
                                                            <span class="vertical-timeline-element-icon bounce-in">
                                                                <i class="badge badge-dot badge-dot-xl badge-primary"> </i>
                                                            </span>
                                                            <div class="vertical-timeline-element-content bounce-in">
                                                                <h4 class="timeline-title">{{ $log->user_name ?? 'Unknown' }}</h4>
                                                                <p>{{ $log->message }}, at <b
                                                                        class="text-primary">{{ date('m/d/Y H:i:s', strtotime($log->created_at)) }}</b>
                                                                </p>
                                                                <span
                                                                    class="vertical-timeline-element-date">{{ date('H:i:s', strtotime($log->created_at)) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="load-more text-center"> <a class="text-dark" href="{{route('user-activity-logs')}}">Show All</a> </div>
                                    </div>
                                </div>
                            </div>
                            {{-- @php
                                function dateFormat($date){
                                    $date = new DateTime($date);
                                    return $date->format('H:i A');
                                }
                            @endphp
                            <div class="col-md-12 col-lg-6 col-xl-4 d-flex">
                                <div class="card flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Activity Logs 
                                            <span class="badge bg-inverse-danger ml-2">{{ count($activityLogs) ?? 0 }}</span>
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
                                            @if (count($activityLogs) > 0)
                                                @foreach ($activityLogs as $log)
                                                    <div class="vertical-timeline-item vertical-timeline-element">
                                                        <div>
                                                            <span class="vertical-timeline-element-icon bounce-in">
                                                                <i class="badge badge-dot badge-dot-xl badge-primary"> </i>
                                                            </span>
                                                            <div class="vertical-timeline-element-content bounce-in">
                                                                <h4 class="timeline-title">{{ $log->user_name ?? 'Unknown' }}</h4>
                                                                <p>{{ $log->message }}, at <b
                                                                        class="text-primary">{{ $log->created_at }}</b>
                                                                </p>
                                                                <span
                                                                    class="vertical-timeline-element-date">{{ dateFormat($log->created_at) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="load-more text-center"> <a class="text-dark" href="{{route('user-activity-logs')}}">Show All</a> </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                        <!-- /Statistics Widget -->
                        <?php /*
                        <div class="row">
                            <div class="col-md-6 d-flex">
                                <div class="card card-table flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Invoices</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-nowrap custom-table mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Invoice ID</th>
                                                        <th>Client</th>
                                                        <th>Due Date</th>
                                                        <th>Total</th>
                                                        {{-- <th>Status</th> --}}
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><a href="invoice-view.html">#INV-0001</a></td>
                                                        <td>
                                                            <h2><a href="#">Global Technologies</a></h2>
                                                        </td>
                                                        <td>11 Mar 2019</td>
                                                        <td>$380</td>
                                                        {{-- <td> <span class="badge bg-inverse-warning">Partially Paid</span>
                                                            </td> --}}
                                                    </tr>
                                                    <tr>
                                                        <td><a href="invoice-view.html">#INV-0002</a></td>
                                                        <td>
                                                            <h2><a href="#">Delta Infotech</a></h2>
                                                        </td>
                                                        <td>8 Feb 2019</td>
                                                        <td>$500</td>
                                                        {{-- <td>
                                                                <span class="badge bg-inverse-success">Paid</span>
                                                            </td> --}}
                                                    </tr>
                                                    <tr>
                                                        <td><a href="invoice-view.html">#INV-0003</a></td>
                                                        <td>
                                                            <h2><a href="#">Cream Inc</a></h2>
                                                        </td>
                                                        <td>23 Jan 2019</td>
                                                        <td>$60</td>
                                                        {{-- <td>
                                                                <span class="badge bg-inverse-danger">Unpaid</span>
                                                            </td> --}}
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="invoices.html">View all invoices</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 d-flex">
                                <div class="card card-table flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Payments</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table custom-table table-nowrap mb-0">
                                                <thead>
                                                    <tr>
                                                        <th>Invoice ID</th>
                                                        <th>Client</th>
                                                        <th>Payment Type</th>
                                                        <th>Paid Date</th>
                                                        <th>Paid Amount</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td><a href="invoice-view.html">#INV-0001</a></td>
                                                        <td>
                                                            <h2><a href="#">Global Technologies</a></h2>
                                                        </td>
                                                        <td>Paypal</td>
                                                        <td>11 Mar 2019</td>
                                                        <td>$380</td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="invoice-view.html">#INV-0002</a></td>
                                                        <td>
                                                            <h2><a href="#">Delta Infotech</a></h2>
                                                        </td>
                                                        <td>Paypal</td>
                                                        <td>8 Feb 2019</td>
                                                        <td>$500</td>
                                                    </tr>
                                                    <tr>
                                                        <td><a href="invoice-view.html">#INV-0003</a></td>
                                                        <td>
                                                            <h2><a href="#">Cream Inc</a></h2>
                                                        </td>
                                                        <td>Paypal</td>
                                                        <td>23 Jan 2019</td>
                                                        <td>$60</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="payments.html">View all payments</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        */ ?>
                        {{-- <div class="row">
                            <div class="col-md-6 d-flex">
                            </div>
                            <div class="col-md-6 d-flex">
                                @php
                                    function dateFormat($date){
                                        $date = new DateTime($date);
                                        return $date->format('H:i A');
                                    }
                                @endphp
                                <div class="card flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Activity Logs 
                                            <span class="badge bg-inverse-danger ml-2">{{ count($activityLogs) ?? 0 }}</span>
                                        </h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="vertical-timeline vertical-timeline--animate vertical-timeline--one-column">
                                            @if (count($activityLogs) > 0)
                                                @foreach ($activityLogs as $log)
                                                    <div class="vertical-timeline-item vertical-timeline-element">
                                                        <div>
                                                            <span class="vertical-timeline-element-icon bounce-in">
                                                                <i class="badge badge-dot badge-dot-xl badge-primary"> </i>
                                                            </span>
                                                            <div class="vertical-timeline-element-content bounce-in">
                                                                <h4 class="timeline-title">{{ $log->user_name ?? 'Unknown' }}</h4>
                                                                <p>{{ $log->message }}, at <b
                                                                        class="text-primary">{{ $log->created_at }}</b>
                                                                </p>
                                                                <span
                                                                    class="vertical-timeline-element-date">{{ dateFormat($log->created_at) }}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="load-more text-center"> <a class="text-dark" href="{{route('user-activity-logs')}}">Show All</a> </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}
                        <!--<div class="row">
                                <div class="col-md-6 d-flex">
                                    <div class="card card-table flex-fill">
                                        <div class="card-header">
                                            <h3 class="card-title mb-0">Clients</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table custom-table mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Email</th>
                                                            <th>Status</th>
                                                            <th class="text-right">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <h2 class="table-avatar">
                                                                    <a href="#" class="avatar"><img alt=""
                                                                            src="assets/img/profiles/avatar-19.jpg"></a>
                                                                    <a href="client-profile.html">Barry Cuda <span>CEO</span></a>
                                                                </h2>
                                                            </td>
                                                            <td>barrycuda@example.com</td>
                                                            <td>
                                                                <div class="dropdown action-label">
                                                                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle"
                                                                        href="#" data-toggle="dropdown" aria-expanded="false"> <i
                                                                            class="fa fa-dot-circle-o text-success"></i> Active </a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-success"></i> Active
                                                                        </a>
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-danger"></i> Inactive
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action"> <a href="#"
                                                                        class="action-icon dropdown-toggle" data-toggle="dropdown"
                                                                        aria-expanded="false"><i class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2 class="table-avatar">
                                                                    <a href="#" class="avatar"><img alt=""
                                                                            src="assets/img/profiles/avatar-19.jpg"></a>
                                                                    <a href="client-profile.html">Tressa Wexler <span>Manager</span></a>
                                                                </h2>
                                                            </td>
                                                            <td>tressawexler@example.com</td>
                                                            <td>
                                                                <div class="dropdown action-label">
                                                                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle"
                                                                        href="#" data-toggle="dropdown" aria-expanded="false"> <i
                                                                            class="fa fa-dot-circle-o text-danger"></i> Inactive </a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-success"></i> Active
                                                                        </a>
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-danger"></i> Inactive
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2 class="table-avatar">
                                                                    <a href="client-profile.html" class="avatar">
                                                                        <img alt="" src="assets/img/profiles/avatar-07.jpg">
                                                                    </a>
                                                                    <a href="client-profile.html">Ruby Bartlett <span>CEO</span></a>
                                                                </h2>
                                                            </td>
                                                            <td>rubybartlett@example.com</td>
                                                            <td>
                                                                <div class="dropdown action-label">
                                                                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle"
                                                                        href="#" data-toggle="dropdown" aria-expanded="false"> <i
                                                                            class="fa fa-dot-circle-o text-danger"></i> Inactive </a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-success"></i> Active
                                                                        </a>
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-danger"></i> Inactive
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2 class="table-avatar">
                                                                    <a href="client-profile.html" class="avatar">
                                                                        <img alt="" src="assets/img/profiles/avatar-06.jpg">
                                                                    </a>
                                                                    <a href="client-profile.html"> Misty Tison <span>CEO</span></a>
                                                                </h2>
                                                            </td>
                                                            <td>mistytison@example.com</td>
                                                            <td>
                                                                <div class="dropdown action-label">
                                                                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle"
                                                                        href="#" data-toggle="dropdown" aria-expanded="false"> <i
                                                                            class="fa fa-dot-circle-o text-success"></i> Active </a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-success"></i> Active
                                                                        </a> <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-danger"></i> Inactive
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2 class="table-avatar">
                                                                    <a href="client-profile.html" class="avatar">
                                                                        <img alt="" src="assets/img/profiles/avatar-14.jpg">
                                                                    </a>
                                                                    <a href="client-profile.html"> Daniel Deacon <span>CEO</span></a>
                                                                </h2>
                                                            </td>
                                                            <td>danieldeacon@example.com</td>
                                                            <td>
                                                                <div class="dropdown action-label">
                                                                    <a class="btn btn-white btn-sm btn-rounded dropdown-toggle"
                                                                        href="#" data-toggle="dropdown" aria-expanded="false"> <i
                                                                            class="fa fa-dot-circle-o text-danger"></i> Inactive </a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-success"></i> Active
                                                                        </a>
                                                                        <a class="dropdown-item" href="#">
                                                                            <i class="fa fa-dot-circle-o text-danger"></i> Inactive
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="card-footer"> <a href="clients.html">View all clients</a> </div>
                                    </div>
                                </div>
                                <div class="col-md-6 d-flex">
                                    <div class="card card-table flex-fill">
                                        <div class="card-header">
                                            <h3 class="card-title mb-0">Recent Projects</h3>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive">
                                                <table class="table custom-table mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th>Project Name </th>
                                                            <th>Progress</th>
                                                            <th class="text-right">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td>
                                                                <h2>
                                                                    <a href="project-view.html">Office Management</a>
                                                                </h2>
                                                                <small class="block text-ellipsis">
                                                                    <span>1</span> <span class="text-muted">open tasks, </span>
                                                                    <span>9</span> <span class="text-muted">tasks completed</span>
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <div class="progress progress-xs progress-striped">
                                                                    <div class="progress-bar" role="progressbar" data-toggle="tooltip"
                                                                        title="65%" style="width: 65%"></div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2>
                                                                    <a href="project-view.html">Project Management</a>
                                                                </h2>
                                                                <small class="block text-ellipsis">
                                                                    <span>2</span> <span class="text-muted">open tasks, </span>
                                                                    <span>5</span> <span class="text-muted">tasks completed</span>
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <div class="progress progress-xs progress-striped">
                                                                    <div class="progress-bar" role="progressbar" data-toggle="tooltip"
                                                                        title="15%" style="width: 15%"></div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2>
                                                                    <a href="project-view.html">Video Calling App</a>
                                                                </h2>
                                                                <small class="block text-ellipsis">
                                                                    <span>3</span> <span class="text-muted">open tasks, </span>
                                                                    <span>3</span> <span class="text-muted">tasks completed</span>
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <div class="progress progress-xs progress-striped">
                                                                    <div class="progress-bar" role="progressbar" data-toggle="tooltip"
                                                                        title="49%" style="width: 49%"></div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2>
                                                                    <a href="project-view.html">Hospital Administration</a>
                                                                </h2>
                                                                <small class="block text-ellipsis">
                                                                    <span>12</span> <span class="text-muted">open tasks, </span>
                                                                    <span>4</span> <span class="text-muted">tasks completed</span>
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <div class="progress progress-xs progress-striped">
                                                                    <div class="progress-bar" role="progressbar" data-toggle="tooltip"
                                                                        title="88%" style="width: 88%"></div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>
                                                                <h2>
                                                                    <a href="project-view.html">Digital Marketplace</a>
                                                                </h2>
                                                                <small class="block text-ellipsis">
                                                                    <span>7</span> <span class="text-muted">open tasks, </span>
                                                                    <span>14</span> <span class="text-muted">tasks completed</span>
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <div class="progress progress-xs progress-striped">
                                                                    <div class="progress-bar" role="progressbar" data-toggle="tooltip"
                                                                        title="100%" style="width: 100%"></div>
                                                                </div>
                                                            </td>
                                                            <td class="text-right">
                                                                <div class="dropdown dropdown-action">
                                                                    <a href="#" class="action-icon dropdown-toggle"
                                                                        data-toggle="dropdown" aria-expanded="false"><i
                                                                            class="material-icons">more_vert</i></a>
                                                                    <div class="dropdown-menu dropdown-menu-right">
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-pencil m-r-5"></i> Edit
                                                                        </a>
                                                                        <a class="dropdown-item" href="javascript:void(0)">
                                                                            <i class="fa fa-trash-o m-r-5"></i> Delete
                                                                        </a>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="card-footer">
                                            <a href="projects.html">View all projects</a>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Page Content -->
    <!-- Clock out User Modal -->
    <div class="modal custom-modal fade" id="clockOutNurse" role="dialog">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body">
                    <div class="form-header">
                        <h3>Reason</h3>
                    </div>
                    <div class="modal-btn delete-action">
                        <form method="POST" id="checkOutForm">
                            @csrf
                            <div class="row mb-4">
                                <div class="col">
                                    <input type="text" class="form-control checkOutReason" name="checkOutReason"
                                        value="" placeholder="Reason">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <button type="submit"
                                        class="btn btn-primary continue-btn submit-btn">Reason</button>
                                </div>
                                <div class="col-6">
                                    <a href="javascript:void(0);" data-dismiss="modal"
                                        class="btn btn-primary cancel-btn checkCancel">Cancel</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /Clock out User Modal -->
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
                        <input type="hidden" id="ssd_id" name="ssd_id">
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Shift Date <span class="text-danger">*</span></label>
                                    <div class="input-group ">
                                        <input type="text" class="form-control" id="shift_date1" name="shift_date"
                                            readonly required autocomplete="off">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group select-focus">
                                    <label>Shift Type <span class="text-danger">*</span></label>
                                    <input type="hidden" id="edit_shift_type" name="shift_type">
                                    <select class="form-select  custom-select-box" id="shift_type1" name="shift_type1"
                                        disabled readonly required>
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
                                    <?php
                                    $positions = DB::select('select * from nurses_position where is_delete = 0');
                                    ?>
                                    <select class="form-select  custom-select-box" id="nurse_position1"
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
                                        <!-- <input type="text" class="form-control" id="no_of_nurses" name="no_of_nurses" required autocomplete="off"> -->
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
                                            <!-- <option value="30 Minute">30 Minute</option>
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
                                        <!-- <input type="time" class="form-control" id="arrive_time" name="arrive_time"  required autocomplete="off"> -->
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Stat Pay / Bonus Pay</label>
                                    <div class="checkbox-wrap">
                                        <div class="checkbox-group">
                                            <input type="checkbox"  class="checkbox-input" id="stat_pay" name="pay[]" value="Stat Pay" autocomplete="off">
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
@endsection
@section('script')
<script type="text/javascript">
    $(document).ready(function() {
        $('.late_call').click(function(){
            var shift_type1 = $(this).attr("data-shift");
            var nurse_position1 = $(this).attr("data-position");
            $('#ssd_id').val($(this).attr('ssd_id'));
            $('#shift_date1').val($(this).attr('shift_date'));
            $('#shift_type1, #edit_shift_type').val(shift_type1);
            $('#nurse_position1, #edit_nurse_position').val(nurse_position1);
            $('#late_call').modal('show');
        });

        $('#late_call').on('hidden.bs.modal', function (e) {
            $('#edit_nurse_position').val('');
            $('#no_of_nurses').val('');
            $('#arrive_time').val('');
            $('.checkbox-wrap .checkbox-input').prop('checked', false);
        });

        function addZero(i) {
            if (i < 10) {
                i = "0" + i
            }
            return i;
        }
        function getCurrentTime() {
            let currentTime = new Date();
            let h = addZero(currentTime.getHours());
            let m = addZero(currentTime.getMinutes());
            let s = addZero(currentTime.getSeconds());
            let time = h + ":" + m + ":" + s;
            return time;
        }
        $('#clock-in').click(function() {
            $('#clock-in').prop('disabled', true);
            let clock_in = getCurrentTime();
            startClockIn(clock_in);
        });
        function startClockIn(time) {
            let formdata = new FormData();
            formdata.append('check_in', time);
            formdata.append('timer', 0);
            formdata.append('_token', "{{ csrf_token() }}")
            $.ajax({
                type: 'POST',
                url: "{{ route('clockin') }}",
                processData: false,
                contentType: false,
                data: formdata,
                success: function(response) {
                    if (response.status == 1) {
                        toastr.success(response.message);
                        $('#clock-out').prop('disabled', false);
                        $('#clock-in').prop('disabled', true);
                        console.log(response.check_in, response.timer)
                        let timer = response.timer;
                        startTimer();
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
        }
        $('.checkCancel').on('click', function() {
            $('#clock-out').prop('disabled', false);
            $('.checkOutReason').val('');
        });
        $('#clock-out').on('click', function() {
            $('#clock-out').prop('disabled', true);
            $('.checkOutReason').val('');
            $('#clockOutNurse').modal('show');
        });
        $('#checkOutForm').submit(function(e) {
            e.preventDefault();
            let reason = $('.checkOutReason').val();
            let clock_out = getCurrentTime();
            console.log(reason, clock_out);
            endClockIn(clock_out, reason);
        })
        function endClockIn(time, reason) {
            let formdata = new FormData();
            formdata.append('check_out', time);
            formdata.append('reason', reason);
            formdata.append('_token', "{{ csrf_token() }}")
            $.ajax({
                type: 'POST',
                url: "{{ route('clockout') }}",
                processData: false,
                contentType: false,
                data: formdata,
                success: function(res) {
                    if (res.status == 1) {
                        $('.checkOutReason').val('');
                        $('#clockOutNurse').modal('hide');
                        toastr.success(res.message);
                        $('#clock-out').prop('disabled', true);
                        $('#clock-in').prop('disabled', false);
                        console.log(res.check_out, res.timer)
                        let timer = res.timer;
                        startTimer();
                    } else {
                        toastr.error(res.message);
                    }
                }
            });
        }
        function startTimer() {
            // console.log(time);
            // $('#timer').text(time);
            let formdata = new FormData();
            formdata.append('timer', 1);
            formdata.append('_token', "{{ csrf_token() }}")
            $.ajax({
                type: 'POST',
                url: "{{ route('clockin') }}",
                processData: false,
                contentType: false,
                data: formdata,
                success: function(response) {
                    if (response.status == 1) {
                        $('#clock-out').prop('disabled', response.disabled_check_out);
                        $('#clock-in').prop('disabled', response.disabled_check_in);
                        console.log(response.totalTime, response.breakTime)
                        $('#timer').text(response.totalTime + " : " + response.breakTime);
                    } else {
                        toastr.error(response.message);
                    }
                }
            });
        }
    });
</script>
@endsection