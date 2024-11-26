@extends('layouts.master')
@section('content')
@section('style')
    <style>
        
    </style>
@endsection
<?php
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
    ?>

    <div class="page-wrapper">
        <!-- Page Content -->
        <div class="content container-fluid pb-0">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h1 class="page-title">{{ $greet }} Welcome, {{ Session::get('name') }}!</h1>
                        {{-- <ul class="breadcrumb">
                            <li class="breadcrumb-item active">Dashboard</li>
                        </ul> --}}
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
                            {{-- <div class="row">
                                <div class="col-md-12">
                                    <div class="card-group"> --}}
                                        {{-- <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between mb-3">
                                                    <div> <span class="d-block">Shifts Worked</span> </div>
                                                    <div> <span class="text-success">+10%</span> </div>
                                                </div>
                                                <h3 class="mb-3">{{ $client_count }}</h3>
                                                <div class="progress mb-2" style="height: 5px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 70%;"
                                                        aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <p class="mb-0">Total Clients 218</p>
                                            </div>
                                        </div> --}}
                                        {{-- <div class="card">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between mb-3">
                                                    <div> <span class="d-block">Hours Worked</span> </div>
                                                    <div> <span class="text-success">+12.5%</span> </div>
                                                </div>
                                                <h3 class="mb-3">{{ $nurse_count }}</h3>
                                                <div class="progress mb-2" style="height: 5px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 70%;"
                                                        aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <p class="mb-0">Previous Month <span class="text-muted">128</span></p>
                                            </div>
                                        </div> --}}
                                        {{-- <div class="card">
                                            <div class="card-body">
                                                @if (Auth::user()->role_id == 3)
                                                    <div class="col-md-12 text-right">
                                                        <div class="card">
                                                            <div class="card-header">
                                                                <h3 class="card-title mb-0">My Timming</h3>
                                                            </div>
                                                            <div class="card-body">
                                                                <div id="timer">00:00:00</div>
                                                                <br>
                                                                <button id="clock-in" name="clock_in"
                                                                    class="btn btn-outline-primary">clock-in</button>
                                                                <button id="clock-out" name="clock_out" class="btn btn-outline-warning"
                                                                    data-toggle="modal" data-target="#clockOutNurse">clock-out</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div> --}}
                                    {{-- </div>
                                </div>
                            </div> --}}
                            {{-- <div class="row">
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6 text-center">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h3 class="card-title mb-0">Total Hours Worked</h3>
                                                    <div id="bar-charts"></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 text-center">
                                            <div class="card">
                                                <div class="card-body">
                                                    <h3 class="card-title mb-0">Shifts Overview</h3>
                                                    <div id="line-charts"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            {{-- message --}}
                            {!! Toastr::message() !!}
                            <!-- Statistics Widget -->
                            <div class="row dash-row">
                                <div class="col-xl-8 col-md-7">
                                    <section>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title mb-0">Time Tracker</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="time-list">
                                                    <div class="dash-stats-list">
                                                        <h4 id="timer">00:00:00</h4>
                                                        <p class="mb-0">Total Time</p>
                                                    </div>
                                                </div>
                                                @php
                                                    if(isset($nurse_timer_status)){
                                                        if($nurse_timer_status == 1 && $ontime_status == 1){
                                                            $checkInBtn = "disabled";
                                                            $checkOutBtn = "";
                                                            $breakInBtn = "";
                                                            $breakOutBtn = "disabled";
                                                        }elseif($nurse_timer_status == 2){
                                                            $checkInBtn = "disabled";
                                                            $checkOutBtn = "disabled";
                                                            $breakInBtn = "disabled";
                                                            $breakOutBtn = "";
                                                        }elseif($nurse_timer_status == 3){
                                                            $checkInBtn = "disabled";
                                                            $checkOutBtn = "";
                                                            $breakInBtn = "";
                                                            $breakOutBtn = "disabled";
                                                        }elseif($nurse_timer_status == 4){
                                                            $checkInBtn = "";
                                                            $checkOutBtn = "disabled";
                                                            $breakInBtn = "disabled";
                                                            $breakOutBtn = "disabled";
                                                        }else{
                                                            $checkInBtn = "disabled";
                                                            $checkOutBtn = "disabled";
                                                            $breakInBtn = "disabled";
                                                            $breakOutBtn = "disabled";
                                                        }
                                                    }

                                                    function canClockInEarly($currentTime, $shiftStartTime) {
                                                        $earlyTime = date('H:i a', strtotime('-15 minutes', strtotime($shiftStartTime)));
                                                        $lateTime = date('H:i a', strtotime('+15 minutes', strtotime($shiftStartTime)));
                                                        return ($currentTime >= $earlyTime || $currentTime <= $lateTime);
                                                    }

                                                    $shift_start_time = '';
                                                    $shift_end_time = '';
                                                    $shift_type_id = '';
                                                    $shift_position_id = '';
                                                    $shift_client_id = '';

                                                    if(!empty($shift_data)){
                                                        
                                                        $shift_start_time = $shift_data->start_time;
                                                        $shift_end_time = $shift_data->end_time;
                                                        $shift_type_id = $current_shift->shift_id;
                                                        $shift_position_id = $current_shift->position_id;
                                                        $shift_client_id = $current_shift->client_id;

                                                        $currentTime = date('H:i a');
                                                        
                                                        if (canClockInEarly($currentTime, $shift_start_time) && $ontime_status == 0) {
                                                            $checkInBtn = "";
                                                        }
                                                    }
                                                @endphp
                                                <div class="row time-list request-btn time-list-btn">
                                                    <div class="col-6">
                                                        {{-- <input type="hidden" class="validateEarlyAndLateTime" data-scheduled_shift_id = {{$scheduled_shift_id}} data-client_id={{$client_id}} data-position_id={{$position_id}} data-shift_id={{$shift_id}} data-shift_date={{$shift_date}} id="validateEarlyAndLateTime"> --}}

                                                        <input type="hidden" class="earlyAndLateClockInStatus" data-status='0' id="earlyAndLateClockInStatus">

                                                        {{-- @if ($nurse_break_status == 0 && $nurse_timer_status == 1)
                                                            <button id="break-in" name="break_in" class="btn btn-warning" {{$breakInBtn ?? ''}}>Break (30 Min)</button> 
                                                        @else --}}
                                                            <button id="clock-in" name="clock_in" class="btn btn-success" {{$checkInBtn ?? ''}}>Clock In</button>
                                                        {{-- @endif --}}
                                                    </div>
                                                    <div class="col-6">
                                                        <button id="clock-out" name="clock_out" class="btn btn-danger"
                                                            data-toggle="modal" data-target="#clockOutNurse" {{$checkOutBtn ?? ''}}>Clock Out</button>
                                                    </div>
                                                </div>
                                                <hr class="mb-0">
                                                <div class="row leave-info-row">
                                                    @php
                                                        if($next_nurse_shift->isNotEmpty() && count($next_nurse_shift) == 1){
                                                            $col_class = "col-12";
                                                        }
                                                        elseif ($next_nurse_shift->isNotEmpty() && count($next_nurse_shift) == 2){
                                                            $col_class = "col-12 col-sm-6 col-lg-12 col-xl-6";
                                                        }
                                                        elseif ($next_nurse_shift->isNotEmpty() && count($next_nurse_shift) == 3){
                                                            $col_class = "col-12 col-sm-6 col-lg-12 col-xl-4";
                                                        }else {
                                                            $col_class = "col";
                                                        }
                                                        
                                                    @endphp
                                                    @foreach ($next_nurse_shift as $shift)   
                                                        @php
                                                            $date = new DateTime($shift->shift_date);
                                                            $result = $date->format('m/d/Y');
                                                        @endphp 
                                                        <div class="{{$col_class}}"> 
                                                            <!-- <div class="card"> -->
                                                                <div class="leave-info-box">
                                                                    {{-- <span class="badge bg-inverse-info nurse-status">Confirmed</span> --}}
                                                                    @if ($shift->status === "Active")
                                                                        <span class="badge bg-inverse-success nurse-status">{{ $shift->status ?? "" }}</span>
                                                                    @elseif($shift->status === "Inactive")
                                                                        <span class="badge bg-inverse-danger nurse-status">{{ $shift->status ?? "" }}</span>
                                                                    @else
                                                                        <span class="badge bg-inverse-warning nurse-status">Padding</span>
                                                                    @endif
                                                                    <div class="media align-items-center">
                                                                        <a href="profile.html" class="avatar"><img alt="" src="{{ asset('public/' .$shift->avatar ?? 'images/admin_profile/photo_defaults.jpg') }}"></a>
                                                                        <div class="media-body">
                                                                            <div class="text-sm my-0">{{ $shift->user_name ?? "" }}</div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="row align-items-center mt-3">
                                                                        <div class="col-12 leave-info-text">
                                                                            <h6><b>Shift Date : </b> {{ $result ?? "" }}</h6>
                                                                            <h6><b>Nurse Position : </b> {{$shift->nurses_position_name ?? ""}}</h6> 
                                                                            <h6><b>Shift Time : </b> {{ $shift->shift_id ?? "" }}</h6> 
                                                                            {{-- <span class="text-sm text-muted">Leave
                                                                                    Date</span> --}}
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            <!-- </div> -->
                                                        </div>
                                                    @endforeach
                                                </div>
                                                @if(count($next_nurse_shift) >= 3)
                                                {{-- {{route('next-client-shift')}} --}}
                                                <div class="load-more text-center load-more-space"> <a href="{{ route('next-nurse-shift') }}" class="text-dark" href="javascript:void(0);">Load More</a> </div>
                                                @endif

                                                @if($next_nurse_shift->isEmpty())
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="not-found-wrap mt-3 h-auto">
                                                                <img class="not-found-img" src="{{ URL::to('assets/images/no-shift.svg') }}" alt="no-shift" />
                                                                <h5 class="mb-0">No Shift Available...</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </section>
                                </div>
                                <div class="col-xl-4 col-md-5 dash-sidebar">
                                    <section>
                                        {{-- {{ dd($upcoming_holidays) }} --}}
                                        <div class="card holiday-card">
                                            <div class="card-header">
                                                <h3 class="card-title mb-0">Upcoming Holiday</h3>
                                            </div>
                                            @if ($upcoming_holidays->isNotEmpty())
                                                @foreach ($upcoming_holidays as $holiday)
                                                    <div class="card-body text-center">
                                                        <h4 class="holiday-title" style="color: #107BBF;">{{ $holiday->name_holiday ?? "" }}</h4>
                                                        <p class="holiday-title">{{date('l',strtotime($holiday->start_holiday)) }} {{ date('m/d/Y',strtotime($holiday->start_holiday ?? "")) }} to {{ date('m/d/Y',strtotime($holiday->end_holiday ?? "")) }}</p>
                                                        {{-- <b class="holiday-title">{{ date('d F, Y',strtotime($holiday->start_holiday ?? "")) }} / {{ date('d F, Y',strtotime($holiday->end_holiday ?? "")) }}</b><br>
                                                        <b class="holiday-title">{{ $holiday->name_holiday ?? "" }}</b> --}}
                                                    </div>
                                                    <hr>
                                                @endforeach
                                                @if($upcoming_holidays->isNotEmpty())
                                                    <div class="load-more text-center load-more-space"> <a href="{{ route('next-nurse-holidays') }}" class="text-dark" href="javascript:void(0);">Load More</a></div><br>
                                                @else
                                                   <div class="load-more text-center"> <a href="#" class="text-dark" href="javascript:void(0);">No Data Available</a> </div>
                                                @endif
                                            @else
                                                <div class="card-body text-center">
                                                    <h4 class="holiday-title mb-0"  style="padding-top:40%;">No upcoming holiday...</h4>
                                                </div>
                                            @endif
                                        </div>                            
                                    </section>
                                    {{-- <section>
                                        <div class="card">
                                            <div class="card-header">
                                                <h3 class="card-title mb-0">Your Leave</h3>
                                            </div>
                                            <div class="card-body">
                                                <div class="time-list">
                                                    <div class="dash-stats-list">
                                                        <h4>4.5</h4>
                                                        <p>Leave Taken</p>
                                                    </div>
                                                    <div class="dash-stats-list">
                                                        <h4>12</h4>
                                                        <p>Remaining</p>
                                                    </div>
                                                </div>
                                                <div class="request-btn">
                                                    <a class="btn btn-custom" href="#">Apply Leave</a>
                                                </div>
                                            </div>
                                        </div>
                                    </section> --}}
                                </div>
                            </div>
                            <!-- /Statistics Widget -->
                            <!-- Statistics Widget -->
                            <div class="row">
                                <div class="col-12">
                                    <section class="dash-section mt-2">
                                        <h3 class="dash-sec-title">My Timelogs</h3>
                                        <div class="dash-sec-content">
                                            <div class="dash-info-list">
                                                {{-- <a href="#" class="dash-card text-danger"> --}}
                                                <div class="dash-card-container">
                                                    <div class="card">
                                                        <div class="card-header">
                                                            <h3 class="card-title mb-0">Total Hours Worked</h3>
                                                        </div>
                                                        <div class="card-body">
                                                            <div id="">
                                                                <div class="u_dashboard-row-body u_h-full">
                                                                    <div data-highcharts-chart="0" style="overflow: hidden;">
                                                                        <div id="highcharts-xes0u1h-0" dir="ltr"
                                                                            class="highcharts-container "
                                                                            style="position: relative; overflow: hidden; width: 864px; height: 295px; text-align: left; line-height: normal; z-index: 0; -webkit-tap-highlight-color: rgba(0, 0, 0, 0); user-select: none; touch-action: manipulation; outline: none;">
                                                                            <svg version="1.1" class="highcharts-root"
                                                                                style="font-family:&quot;Lucida Grande&quot;, &quot;Lucida Sans Unicode&quot;, Arial, Helvetica, sans-serif;font-size:12px;"
                                                                                xmlns="http://www.w3.org/2000/svg" width="100%"
                                                                                height="295" viewBox="0 0 864 295">
                                                                                <desc>Created with Highcharts 9.3.3</desc>
                                                                                <defs>
                                                                                    <clipPath id="highcharts-xes0u1h-1-">
                                                                                        <rect x="0" y="0" width="805" height="199"
                                                                                            fill="none"></rect>
                                                                                    </clipPath>
                                                                                    <clipPath id="highcharts-xes0u1h-2-">
                                                                                        <rect x="0" y="0" width="805" height="199"
                                                                                            fill="none"></rect>
                                                                                    </clipPath>
                                                                                </defs>
                                                                                <rect fill="#ffffff" class="highcharts-background" x="0"
                                                                                    y="0" width="864" height="295" rx="0"
                                                                                    ry="0"></rect>
                                                                                <rect fill="none" class="highcharts-plot-background"
                                                                                    x="44" y="58" width="805" height="199"></rect>
                                                                                <rect fill="none" class="highcharts-plot-border"
                                                                                    data-z-index="1" x="44" y="58" width="805"
                                                                                    height="199"></rect>
                                                                                <g class="highcharts-grid highcharts-xaxis-grid"
                                                                                    data-z-index="1">
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 97.5 58 L 97.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 150.5 58 L 150.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 204.5 58 L 204.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 258.5 58 L 258.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 311.5 58 L 311.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 365.5 58 L 365.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 419.5 58 L 419.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 472.5 58 L 472.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 526.5 58 L 526.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 580.5 58 L 580.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 633.5 58 L 633.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 687.5 58 L 687.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 741.5 58 L 741.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 794.5 58 L 794.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 848.5 58 L 848.5 257" opacity="1"></path>
                                                                                    <path fill="none" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 43.5 58 L 43.5 257" opacity="1"></path>
                                                                                </g>
                                                                                <g class="highcharts-grid highcharts-yaxis-grid"
                                                                                    data-z-index="1">
                                                                                    <path fill="none" stroke="#e6e6e6"
                                                                                        stroke-width="1" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 44 257.5 L 849 257.5" opacity="1"></path>
                                                                                    <path fill="none" stroke="#e6e6e6"
                                                                                        stroke-width="1" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 44 191.5 L 849 191.5" opacity="1"></path>
                                                                                    <path fill="none" stroke="#e6e6e6"
                                                                                        stroke-width="1" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 44 124.5 L 849 124.5" opacity="1"></path>
                                                                                    <path fill="none" stroke="#e6e6e6"
                                                                                        stroke-width="1" stroke-dasharray="none"
                                                                                        data-z-index="1" class="highcharts-grid-line"
                                                                                        d="M 44 57.5 L 849 57.5" opacity="1"></path>
                                                                                </g>
                                                                                <g class="highcharts-axis highcharts-xaxis"
                                                                                    data-z-index="2">
                                                                                    <path fill="none" class="highcharts-axis-line"
                                                                                        stroke="#ccd6eb" stroke-width="1"
                                                                                        data-z-index="7" d="M 44 257.5 L 849 257.5"></path>
                                                                                </g>
                                                                                <g class="highcharts-axis highcharts-yaxis"
                                                                                    data-z-index="2">
                                                                                    <path fill="none" class="highcharts-axis-line"
                                                                                        data-z-index="7" d="M 44 58 L 44 257"></path>
                                                                                </g>
                                                                                <g class="highcharts-series-group" data-z-index="3">
                                                                                    <g class="highcharts-series highcharts-series-0 highcharts-column-series highcharts-tracker"
                                                                                        data-z-index="0.1" opacity="1"
                                                                                        transform="translate(44,58) scale(1 1)"
                                                                                        clip-path="url(#highcharts-xes0u1h-2-)">
                                                                                        <rect x="13.5" y="61.5" width="26"
                                                                                            height="89" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="67.5" y="55.5" width="26"
                                                                                            height="97" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="120.5" y="69.5" width="26"
                                                                                            height="85" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="174.5" y="89.5" width="26"
                                                                                            height="110" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="228.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="281.5" y="65.5" width="26"
                                                                                            height="81" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="335.5" y="73.5" width="26"
                                                                                            height="75" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="389.5" y="65.5" width="26"
                                                                                            height="87" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="442.5" y="63.5" width="26"
                                                                                            height="87" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="496.5" y="52.5" width="26"
                                                                                            height="96" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="550.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="603.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="657.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="711.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="764.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                    </g>
                                                                                    <g class="highcharts-markers highcharts-series-0 highcharts-column-series"
                                                                                        data-z-index="0.1" opacity="1"
                                                                                        transform="translate(44,58) scale(1 1)"
                                                                                        clip-path="none"></g>
                                                                                    <g class="highcharts-series highcharts-series-1 highcharts-column-series highcharts-tracker"
                                                                                        data-z-index="0.1" opacity="1"
                                                                                        transform="translate(44,58) scale(1 1)"
                                                                                        clip-path="url(#highcharts-xes0u1h-2-)">
                                                                                        <rect x="13.5" y="150.5" width="26"
                                                                                            height="5" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="67.5" y="152.5" width="26"
                                                                                            height="12" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="120.5" y="154.5" width="26"
                                                                                            height="9" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="174.5" y="199.5" width="26"
                                                                                            height="0" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="228.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="281.5" y="146.5" width="26"
                                                                                            height="8" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="335.5" y="148.5" width="26"
                                                                                            height="9" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="389.5" y="152.5" width="26"
                                                                                            height="7" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="442.5" y="150.5" width="26"
                                                                                            height="8" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="496.5" y="148.5" width="26"
                                                                                            height="9" fill="#FFA700" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="550.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="603.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="657.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="711.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="764.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                    </g>
                                                                                    <g class="highcharts-markers highcharts-series-1 highcharts-column-series"
                                                                                        data-z-index="0.1" opacity="1"
                                                                                        transform="translate(44,58) scale(1 1)"
                                                                                        clip-path="none"></g>
                                                                                    <g class="highcharts-series highcharts-series-2 highcharts-column-series highcharts-tracker"
                                                                                        data-z-index="0.1" opacity="1"
                                                                                        transform="translate(44,58) scale(1 1)"
                                                                                        clip-path="url(#highcharts-xes0u1h-2-)">
                                                                                        <rect x="13.5" y="155.5" width="26"
                                                                                            height="44" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="67.5" y="164.5" width="26"
                                                                                            height="35" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="120.5" y="163.5" width="26"
                                                                                            height="36" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="174.5" y="199.5" width="26"
                                                                                            height="0" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="228.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="281.5" y="154.5" width="26"
                                                                                            height="45" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="335.5" y="157.5" width="26"
                                                                                            height="42" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="389.5" y="159.5" width="26"
                                                                                            height="40" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="442.5" y="158.5" width="26"
                                                                                            height="41" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="496.5" y="157.5" width="26"
                                                                                            height="42" fill="#60B158" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="550.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="603.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="657.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="711.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                        <rect x="764.5" y="199.5" width="26"
                                                                                            height="0" fill="#FF6961" rx="5"
                                                                                            ry="5" stroke="#ffffff"
                                                                                            stroke-width="1" opacity="1"
                                                                                            class="highcharts-point"></rect>
                                                                                    </g>
                                                                                    <g class="highcharts-markers highcharts-series-2 highcharts-column-series"
                                                                                        data-z-index="0.1" opacity="1"
                                                                                        transform="translate(44,58) scale(1 1)"
                                                                                        clip-path="none"></g>
                                                                                </g><text x="15" text-anchor="start"
                                                                                    class="highcharts-title" data-z-index="4"
                                                                                    style="color:#1E2538;font-size:14px;font-weight:700;font-family:'CircularStd', sans-serif;fill:#1E2538;"
                                                                                    y="31"></text><text x="432"
                                                                                    text-anchor="middle" class="highcharts-subtitle"
                                                                                    data-z-index="4" style="color:#666666;fill:#666666;"
                                                                                    y="52"></text><text x="15" text-anchor="start"
                                                                                    class="highcharts-caption" data-z-index="4"
                                                                                    style="color:#666666;fill:#666666;" y="292"></text>
                                                                                <g class="highcharts-legend highcharts-no-tooltip"
                                                                                    data-z-index="7" transform="translate(557,20)">
                                                                                    <rect fill="none" class="highcharts-legend-box"
                                                                                        rx="0" ry="0" x="0" y="0"
                                                                                        width="291" height="26"
                                                                                        visibility="visible"></rect>
                                                                                    <g data-z-index="1">
                                                                                        <g>
                                                                                            <g class="highcharts-legend-item highcharts-column-series highcharts-color-undefined highcharts-series-2"
                                                                                                data-z-index="1"
                                                                                                transform="translate(8,3)"><text x="21"
                                                                                                    y="15"
                                                                                                    style="color:undefined;cursor:pointer;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:undefined;"
                                                                                                    text-anchor="start"
                                                                                                    data-z-index="2">Before Break</text>
                                                                                                <rect x="2" y="4" width="12"
                                                                                                    height="12" fill="#60B158"
                                                                                                    rx="6" ry="6"
                                                                                                    class="highcharts-point"
                                                                                                    data-z-index="3"></rect>
                                                                                            </g>
                                                                                            <g class="highcharts-legend-item highcharts-column-series highcharts-color-undefined highcharts-series-1"
                                                                                                data-z-index="1"
                                                                                                transform="translate(122.50419616699219,3)">
                                                                                                <text x="21" y="15"
                                                                                                    style="color:undefined;cursor:pointer;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;"
                                                                                                    text-anchor="start"
                                                                                                    data-z-index="2">Break</text>
                                                                                                <rect x="2" y="4" width="12"
                                                                                                    height="12" fill="#FFA700"
                                                                                                    rx="6" ry="6"
                                                                                                    class="highcharts-point"
                                                                                                    data-z-index="3"></rect>
                                                                                            </g>
                                                                                            <g class="highcharts-legend-item highcharts-column-series highcharts-color-undefined highcharts-series-0"
                                                                                                data-z-index="1"
                                                                                                transform="translate(197.02256774902344,3)">
                                                                                                <text x="21" y="15"
                                                                                                    style="color:undefined;cursor:pointer;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;"
                                                                                                    text-anchor="start"
                                                                                                    data-z-index="2">After Break</text>
                                                                                                <rect x="2" y="4" width="12"
                                                                                                    height="12" fill="#60B158"
                                                                                                    rx="6" ry="6"
                                                                                                    class="highcharts-point"
                                                                                                    data-z-index="3"></rect>
                                                                                            </g>
                                                                                        </g>
                                                                                    </g>
                                                                                </g>
                                                                                <g class="highcharts-axis-labels highcharts-xaxis-labels"
                                                                                    data-z-index="7"><text x="70.83333333333367"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">1</text><text
                                                                                        x="124.49999999999666"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">2</text><text
                                                                                        x="178.16666666666666"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">3</text><text
                                                                                        x="231.83333333333664"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">4</text><text
                                                                                        x="285.4999999999967"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">5</text><text
                                                                                        x="339.1666666666667"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">6</text><text
                                                                                        x="392.83333333333667"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">7</text><text
                                                                                        x="446.4999999999967"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">8</text><text
                                                                                        x="500.1666666666667"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">9</text><text
                                                                                        x="553.8333333333367"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">10</text><text
                                                                                        x="607.4999999999966"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">11</text><text
                                                                                        x="661.1666666666666"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">12</text><text
                                                                                        x="714.8333333333367"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">13</text><text
                                                                                        x="768.4999999999966"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">14</text><text
                                                                                        x="822.1666666666666"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="middle" transform="translate(0,0)"
                                                                                        y="277" opacity="1">15</text></g>
                                                                                <g class="highcharts-axis-labels highcharts-yaxis-labels"
                                                                                    data-z-index="7"><text x="29"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="end" transform="translate(0,0)"
                                                                                        y="262" opacity="1">0</text><text x="29"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="end" transform="translate(0,0)"
                                                                                        y="195" opacity="1">5</text><text x="29"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="end" transform="translate(0,0)"
                                                                                        y="129" opacity="1">10</text><text x="29"
                                                                                        style="color:#73788B;cursor:default;font-size:12px;font-weight:600;font-family:'CircularStd', sans-serif;fill:#73788B;"
                                                                                        text-anchor="end" transform="translate(0,0)"
                                                                                        y="63" opacity="1">15</text></g>
                                                                                <g class="highcharts-label highcharts-tooltip highcharts-color-undefined"
                                                                                    style="cursor:default;white-space:nowrap;pointer-events:none;"
                                                                                    data-z-index="8" transform="translate(219,-9999)"
                                                                                    opacity="0" visibility="hidden">
                                                                                    <path fill="rgba(247,247,247,0.85)"
                                                                                        class="highcharts-label-box highcharts-tooltip-box"
                                                                                        d="M 0 0 L 241 0 C 241 0 241 0 241 0 L 241 84 C 241 84 241 84 241 84 L 126 84 L 120 90 L 114 84 L 0 84 C 0 84 0 84 0 84 L 0 0 C 0 0 0 0 0 0">
                                                                                    </path>
                                                                                </g>
                                                                            </svg>
                                                                            <div class="highcharts-label highcharts-tooltip highcharts-color-undefined"
                                                                                style="position: absolute; left: 219px; top: -9999px; opacity: 0; cursor: default; pointer-events: none; visibility: hidden;">
                                                                                <span data-z-index="1"
                                                                                    style="position: absolute; font-family: &quot;Lucida Grande&quot;, &quot;Lucida Sans Unicode&quot;, Arial, Helvetica, sans-serif; font-size: 12px; white-space: nowrap; color: rgb(51, 51, 51); margin-left: 0px; margin-top: 0px; left: 0px; top: 0px;">
                                                                                    <div
                                                                                        class="u_dashboard-time-chart-tooltip u_tooltip-content">
                                                                                        <ul>
                                                                                            <li><span>Final Out Time: 08:11 PM</span></li>
                                                                                            <li><span>After Break Hours: 06 H : 07 M : 36
                                                                                                    S</span></li>
                                                                                            <li><span>Total Working Hours: 09 H : 30 M : 37
                                                                                                    S</span></li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </span></div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                {{-- </a> --}}
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </div>
                            <!-- /Statistics Widget -->
                            {{-- <div class="row">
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
                                                            <th>Status</th>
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
                                                            <td> <span class="badge bg-inverse-warning">Partially Paid</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><a href="invoice-view.html">#INV-0002</a></td>
                                                            <td>
                                                                <h2><a href="#">Delta Infotech</a></h2>
                                                            </td>
                                                            <td>8 Feb 2019</td>
                                                            <td>$500</td>
                                                            <td>
                                                                <span class="badge bg-inverse-success">Paid</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td><a href="invoice-view.html">#INV-0003</a></td>
                                                            <td>
                                                                <h2><a href="#">Cream Inc</a></h2>
                                                            </td>
                                                            <td>23 Jan 2019</td>
                                                            <td>$60</td>
                                                            <td>
                                                                <span class="badge bg-inverse-danger">Unpaid</span>
                                                            </td>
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
                        {{-- <div class="form-header">
                            <h3>Reason</h3>
                        </div> --}}
                        <div class="modal-btn delete-action">
                            <form method="POST" id="checkOutForm">
                                @csrf
                                <div class="row mb-4">
                                    <div class="col">
                                        <input type="hidden" class="form-control checkOutReason"
                                            name="checkOutReason" value="" placeholder="Reason">
                                        <p>Are you sure want to Clock-out?.</p>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit"
                                            class="btn btn-primary continue-btn submit-btn">Yes</button>
                                    </div>
                                    <div class="col-6">
                                        <a href="javascript:void(0);" data-dismiss="modal"
                                            class="btn btn-primary cancel-btn checkCancel">No</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Clock out User Modal -->
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {

            let totaltime = '00:00:00';
            let breaktime = '';
            let start_shift_time = '<?php echo $shift_start_time; ?>';
            let end_shift_time = '<?php echo $shift_end_time; ?>';
            let shift_client_id = '<?php echo $shift_client_id; ?>';
            let shift_position_id = '<?php echo $shift_position_id; ?>';
            let shift_type_id = '<?php echo $shift_type_id; ?>';

            console.log('current shift data: ',start_shift_time, end_shift_time, shift_client_id, shift_position_id, shift_type_id);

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

            $('#break-in').on('click', function() {
                let status = 1;
                console.log("Break: "+ status);

                enterBreak(status);
            })

            function enterBreak(status) {
                let formdata = new FormData();
                formdata.append('_token', "{{ csrf_token() }}")
                formdata.append('break_status', status);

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
                            location.reload(true);

                            $('#clock-out').prop('disabled', res.disabled_check_out);
                            $('#clock-in').prop('disabled', res.disabled_check_in);
                            
                            console.log("Check out Ajax: "+ res.totalTime)
                        } else {
                            toastr.error(res.message);
                            $('.checkOutReason').val('');
                            $('#clockOutNurse').modal('hide');
                            $('#clock-out').prop('disabled', res.disabled_check_out);
                            $('#clock-in').prop('disabled', res.disabled_check_in);
                            
                            location.reload(true);

                        }
                    }
                });
            }

            function startClockIn(time) {
                let formdata = new FormData();
                formdata.append('check_in', time);
                formdata.append('start_shift_time', start_shift_time);
                formdata.append('end_shift_time', end_shift_time);
                formdata.append('shift_client_id', shift_client_id);
                formdata.append('shift_position_id', shift_position_id);
                formdata.append('shift_type_id', shift_type_id);
                formdata.append('timer_status', 0);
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
                            $('#clock-out').prop('disabled', response.disabled_check_out);
                            $('#clock-in').prop('disabled', response.disabled_check_in);

                            console.log("Check in Ajax: "+ response.totalTime)
                            totaltime = response.totalTime;
                            location.reload(true);
                        } else {
                            toastr.error(response.message);

                        }
                    }
                });
            }

            function endClockIn(time, reason) {
                let formdata = new FormData();
                formdata.append('check_out', time);
                formdata.append('shift_client_id', shift_client_id);
                formdata.append('shift_type_id', shift_type_id);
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
                            location.reload(true);

                            $('#clock-out').prop('disabled', res.disabled_check_out);
                            $('#clock-in').prop('disabled', res.disabled_check_in);
                            
                            console.log("Check out Ajax: "+ res.totalTime)
                        } else {
                            toastr.error(res.message);
                            $('.checkOutReason').val('');
                            $('#clockOutNurse').modal('hide');
                            $('#clock-out').prop('disabled', res.disabled_check_out);
                            $('#clock-in').prop('disabled', res.disabled_check_in);
                            
                            location.reload(true);

                        }
                    }
                });
            }

            startTimer();
            function startTimer() {

                // let session_totaltime = "{{session('total_time')}}";
                // let session_counted_total = "{{session('counted_total_time')}}";

                // if (session_totaltime != "" && session_counted_total != "") {
                //     totaltime = session_totaltime ?? "00:00:00";
                //     let counted_total = session_counted_total;

                //     totaltime = handleTimeDifference(counted_total, totaltime);
                    
                //     $('#timer').text(totaltime);

                //     console.log("Session check in: "+ totaltime, counted_total,);
                // }else if(session_counted_total == '' && session_totaltime != ''){
                //     totaltime = session_totaltime ?? '00:00:00' ;
                    
                //     $('#timer').text(totaltime);
                //     console.log("Session checkout: "+ totaltime);
                // }else{
                    let formdata = new FormData();
                    formdata.append('timer_status', 1);
                    formdata.append('shift_client_id', shift_client_id);
                    formdata.append('shift_type_id', shift_type_id);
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
                                
                                console.log("Refresh Ajax: "+ response.totalTime)
                                $('#timer').text(response.totalTime) ;

                                totaltime = response.totalTime;
                                console.log(totaltime);
                                setInterval(runTimerContinuous, 1000);
                                // runClock(totaltime);
                                // runTimerContinuous(totaltime);


                            } else {
                                toastr.error(response.message);
                            }
                        }
                    });
                // }

            }

            function runTimerContinuous(tt) {
                let session_totaltime = "{{session('total_time')}}";
                let session_counted_total = "{{session('counted_total_time')}}";
                
                if (session_totaltime != "" && session_counted_total != "") {
                    totaltime = session_totaltime ?? "00:00:00";
                    let counted_total = session_counted_total;

                    totaltime = handleTimeDifference(counted_total, totaltime);
                    
                    $('#timer').text(totaltime);

                    console.log("Session check in: "+ totaltime, counted_total,);
                }else if(session_counted_total == '' && session_totaltime != ''){
                    totaltime = session_totaltime ?? '00:00:00' ;
                    
                    $('#timer').text(totaltime);
                    console.log("Session checkout: "+ totaltime);
                }else{
                    $('#timer').text(totaltime);
                    console.log("continuous else: "+ totaltime);

                }
            }

            function handleTimeDifference(st, adt){
                let startTime = st;
                let endTime = getCurrentTime();
                let addTime = adt;

                let startDate = new Date("{{date('Y-m-d')}} " + startTime); // Just a dummy date for formatting
                let endDate = new Date("{{date('Y-m-d')}} " + endTime); // Just a dummy date for formatting
                
                let difference = endDate.getTime() - startDate.getTime(); // Difference in milliseconds
                difference = difference + timeToMilliseconds(addTime);
                // Convert milliseconds to hours, minutes, seconds
                let hours = addZero(Math.floor(difference / 3600000));
                let minutes = addZero(Math.floor((difference % 3600000) / 60000));
                let seconds = addZero(Math.floor(((difference % 3600000) % 60000) / 1000));

                let time = hours + ":" + minutes + ":" + seconds;

                return time;
            }

            function runClock(startTimeStr){
                let [hours, minutes, seconds] = startTimeStr.split(':').map(Number);

                updateTime(hours, minutes, seconds);

                setInterval(() => {
                    seconds++;
                    if (seconds >= 60) {
                        seconds = 0;
                        minutes++;
                        if (minutes >= 60) {
                            minutes = 0;
                            hours++;
                            if (hours >= 24) {
                                hours = 0;
                            }
                        }
                    }
                    updateTime(hours, minutes, seconds);
                }, 1000);

            }

            function updateTime(hours, minutes, seconds) {
                // Format hours, minutes, and seconds to two digits if needed
                let formattedTime = `${addZero(hours)}:${addZero(minutes)}:${addZero(seconds)}`;
                console.log(formattedTime); // Replace with your display logic
                $('#timer').text(formattedTime);

            }

            function timeToMilliseconds(time) {
                var parts = time.split(":");
                var hours = parseInt(parts[0], 10);
                var minutes = parseInt(parts[1], 10);
                var seconds = parseInt(parts[2], 10);
                
                var totalMilliseconds = (hours * 3600 + minutes * 60 + seconds) * 1000;
                return totalMilliseconds;
            }
            
            getCurrentShiftData();
            function getCurrentShiftData() {
                var currentDate = new Date();
                var startTimeString = start_shift_time;
                var startTime = new Date(currentDate.toDateString() + " " + startTimeString);
                var durationInMinutes = 30; // Example: 30 minutes
                var endTime = new Date((startTime.getTime() - (15 * 60000)) + durationInMinutes * 60000); // Convert minutes to milliseconds
                var timeDifference = endTime - new Date(startTime.getTime() - (15 * 60000));
                // console.log('shiftData: ', currentDate, startTimeString, startTime, durationInMinutes, endTime, timeDifference);
                if(startTime - currentDate > 0){
                    setTimeout(function() {
                        var interval = setInterval(function(){handleEarlyClockIn(startTimeString)}, 1000); // 1000 milliseconds = 1 second
                        
                        setTimeout(function() {
                            clearInterval(interval);
                        }, timeDifference);
                    }, startTime - currentDate);
                }
            }

            function handleEarlyClockIn(startTime) {
                let start_time = startTime;
                let earlyAndLateCheckInStatus = $('#earlyAndLateClockInStatus').attr('data-status');

                if(earlyAndLateCheckInStatus == 0){
                    if (!isCurrentTimeGreaterThan(start_time)) {
                        $('#clock-in').prop('disabled', true);
                    }else{
                        $('#clock-in').prop('disabled', false);
                        $('#earlyAndLateClockInStatus').attr('data-status', '1');

                    }
                }else{
                    if (isCurrentTimeGreaterThanOrEqual(start_time)) {
                        $('#clock-in').prop('disabled', true);
                    }
                }
                console.log(earlyAndLateCheckInStatus, start_time);
            }

            function isCurrentTimeGreaterThan(givenTime) {
                var currentTime = new Date();

                var givenTimeDate = new Date(currentTime.toDateString() + " " + givenTime);
                var earlyTime = new Date(givenTimeDate.getTime() - 15 * 60000);

                return currentTime >= earlyTime;
            }

            function isCurrentTimeGreaterThanOrEqual(givenTime) {
                var currentTime = new Date();

                var givenTimeDate = new Date(currentTime.toDateString() + " " + givenTime);
                var afterTime = new Date(givenTimeDate.getTime() + 15 * 60000);

                return currentTime >= afterTime;
            }

        });
    </script>
@endsection
