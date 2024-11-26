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
                        if($name == "home"){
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
                        <a href="{{route('home.filter', ['filterBy'=>'Day'])}}" class="btn btn-primary {{$day_af}}" >Day</a>
                        <a href="{{route('home')}}" class="btn btn-primary {{$week_af}}" >Week</a>
                        <a href="{{route('home.filter', ['filterBy'=>'Month'])}}" class="btn btn-primary {{$month_af}}" >Month</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="scroll-wrap dash-scroll">
            <div class="row">
                <div class="col-12 scroll-table">
                    <div class="card-wrap dash-card-wrap">
                        <!-- /Page Header -->
                        {{--
                            <div class="row">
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
                            </div>
                            --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        @php                                    
                                            $total_scheduled_shifts = $total_shift + $total_cancel_nurses;                    
                                            if($total_scheduled_shifts > 0 && $total_nurses > 0){
                                                $per_shifts = round(($total_scheduled_shifts/$total_nurses)*100);
                                            }
                                        @endphp
                                        <div class="d-flex justify-content-between mb-3">
                                            <div> <span class="d-block">Total no of staff</span> </div>
                                            {{-- <div> <span class="text-success">{{ $per_shifts ?? 0 }}%</span> </div> --}}
                                        </div>
                                        @php
                                            $openOrders = abs($total_nurses - $total_shift - $total_cancel_nurses);
                                            $total_staff = $openOrders + $confirmed_shifts + $inProgress_shifts +$notConfirmed_shifts + $total_cancel_nurses + $cancel_shifts ?? 0 ;                                                            
                                        @endphp                    
                                        <h3 class="mb-3"><?php echo $total_staff ?? '0'; ?>{{-- $total_staff --}}</h3>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-primary" role="progressbar"
                                                style="width: {{ $per_shifts ?? 0 }}%;" aria-valuenow="40" aria-valuemin="0"
                                                aria-valuemax="100"></div>
                                        </div>
                                        <p class="mb-0">Scheduled Staff {{ $confirmed_shifts + $inProgress_shifts +$notConfirmed_shifts + $total_cancel_nurses + $cancel_shifts ?? '0' }}{{-- $total_shifts --}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between mb-3">
                                            <div> <span class="d-block">Hours Worked</span> </div>
                                            {{-- <div> <span class="text-success">+12.5%</span> </div> --}}
                                        </div>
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
                            <div class="col-md-12 col-lg-6 col-xl-4 d-flex">
                                <div class="card flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Next <?php echo $shift_type ?> Shifts<span class="badge bg-inverse-danger ml-2">{{ count($shiftData[$shift_type]) ?? "" }}</span></h3>
                                    </div>
                                    <div class="card-body">
                                        @foreach ($shiftData[$shift_type] as $shift) 
                                            @php
                                                $date = new DateTime($shift->shift_date);
                                                $result = $date->format('m/d/Y');
                                            @endphp 
                                            <div class="leave-info-box">
                                                @if ($shift->status === "Active")
                                                    <span class="badge bg-inverse-success nurse-status">{{ $shift->status ?? "" }}</span>
                                                @elseif($shift->status === "Inactive")
                                                    <span class="badge bg-inverse-danger nurse-status">{{ $shift->status ?? "" }}</span>
                                                @else
                                                    <span class="badge bg-inverse-warning nurse-status">Padding</span>
                                                @endif
                                                <div class="media align-items-center">
                                                    <a href="profile.html" class="avatar"><img alt=""
                                                            src="{{ asset('public/' .$shift->avatar ?? 'images/admin_profile/photo_defaults.jpg') }}"></a>
                                                    <div class="media-body">
                                                        <div class="text-sm my-0">{{ $shift->user_name ?? "" }}</div>
                                                    </div>
                                                </div>
                                                <div class="row align-items-center mt-3">
                                                    <div class="col-12 leave-info-text">
                                                        <h6><b>Shift Date : </b>  {{ $result ?? "" }}</h6> 
                                                        <h6><b>Nurse Position : </b>  {{$shift->nurses_position_name ?? ""}}</h6> 
                                                        <h6><b>Shift Time : </b> {{ $shift->shift_id ?? "" }}</h6> 
                                                        {{-- <span class="badge bg-inverse-danger ml-2"></span> --}}
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        @if(count($shiftData[$shift_type]) >= 3)
                                            <div class="load-more text-center"> <a href="{{route('next-shift', ['shift'=>$shift_type])}}" class="text-dark" href="javascript:void(0);">Load More...</a> </div>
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
                        <!-- /Statistics Widget -->
                        <!-- Statistics Widget -->
                        <div class="row">
                            {{-- <div class="col-md-12 col-lg-12 col-xl-4 d-flex">
                                    <div class="card flex-fill dash-statistics">
                                        <div class="card-header">
                                            <h3 class="card-title mb-0">Statistics</h3>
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
                                                        <p>Total Staff</p>
                                                        @php
                                                            $openOrders = abs($total_nurses - $total_shift - $total_cancel_nurses);
                                                            $total_staff = $openOrders + $confirmed_shifts + $inProgress_shifts +$notConfirmed_shifts + $total_cancel_nurses + $cancel_shifts ?? 0 ;                                                            
                                                        @endphp
                                                        <h3><?php echo $total_staff; ?></h3>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-6 text-center">
                                                    <div class="stats-box mb-4">
                                                        <p>Cancelled Staff</p>
                                                        <h3>{{ $total_cancel_nurses + $cancel_shifts ?? 0 }}</h3>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @php
                                            $confirmedShifts = $confirmed_shifts;
                                            $inprogressShifts = $inProgress_shifts;
                                            $cancelledShifts = $total_cancel_nurses + $cancel_shifts;
                                            $notConfirmedShifts = $notConfirmed_shifts;
                                            $openOrders = abs($total_nurses - $total_shift - $total_cancel_nurses);                                        
                                            // Calculate the percentages
                                            $confirmedPercentage = 0 ;
                                            $inprogressPercentage = 0 ;
                                            $cancelledPercentage = 0 ;
                                            $notConfirmedPercentage = 0 ;
                                            $openPercentage = 0 ;
                                            $total_shift = $total_nurses;
                                            $totalPercentage =  $confirmedShifts +$cancelledShifts+$inprogressShifts+$notConfirmedShifts+$openOrders;
                                            if($total_shift > 0){
                                                if($confirmedShifts > 0){
                                                    $confirmedPercentage = round(($confirmedShifts / $totalPercentage) * 100,2);
                                                } 
                                                if($inprogressShifts > 0){
                                                    $inprogressPercentage = round(($inprogressShifts / $totalPercentage) * 100,2);
                                                } 
                                                if($cancelledShifts > 0){
                                                    $cancelledPercentage = round(($cancelledShifts / $totalPercentage) * 100,2);
                                                } 
                                                if($notConfirmedShifts > 0){
                                                    $notConfirmedPercentage = round(($notConfirmedShifts / $totalPercentage) * 100,2);
                                                }
                                                if($openOrders > 0){
                                                    $openPercentage = round(($openOrders / $totalPercentage) * 100,2);
                                                }
                                            }
                                        @endphp
                                        <div class="progress mb-4">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: {{$confirmedPercentage ?? 0}}%" aria-valuenow="40"
                                                aria-valuemin="0" aria-valuemax="100">
                                                {{ $confirmedPercentage  ?? 0}}%</div>
                                            <div class="progress-bar bg-warning" role="progressbar" style="width: {{$inprogressPercentage ?? 0}}%"
                                                aria-valuenow="22" aria-valuemin="0" aria-valuemax="100">
                                                {{$inprogressPercentage ?? 0}}%</div>
                                            <div class="progress-bar bg-purple" role="progressbar" style="width: {{$notConfirmedPercentage ?? 0}}%"
                                                aria-valuenow="24" aria-valuemin="0" aria-valuemax="100">{{$notConfirmedPercentage ?? 0}}%</div>
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{$cancelledPercentage ?? 0}}%" aria-valuenow="21"
                                                aria-valuemin="0" aria-valuemax="100">{{$cancelledPercentage ?? 0}}%</div>
                                             <div class="progress-bar" role="progressbar" style="width: {{$openPercentage ?? 0}}%;background-color: #FF69B4"
                                                    aria-valuenow="14" aria-valuemin="0" aria-valuemax="100">{{$openPercentage ?? 0}}%</div>
                                        </div>
                                        <div>
                                            <p><i class="fa fa-dot-circle-o text-success mr-2"></i>Confirmed Staff <span
                                                    class="float-right">{{$confirmedShifts}}</span></p>
                                            <p><i class="fa fa-dot-circle-o text-warning mr-2"></i>Inprogress Staff <span
                                                    class="float-right">{{$inprogressShifts}}</span></p>
                                            <p><i class="fa fa-dot-circle-o text-purple mr-2"></i>Not Confirmed Staff <span
                                                    class="float-right">{{$notConfirmedShifts}}</span></p>
                                            <p><i class="fa fa-dot-circle-o text-danger mr-2"></i>Cancelled Staff <span
                                                    class="float-right">{{$cancelledShifts}}</span></p>
                                            <p class="mb-0"><i class="fa fa-dot-circle-o mr-2" style="color: #FF69B4;"></i>Open Orders <span
                                                        class="float-right">{{$openOrders}}</span></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-12 col-lg-6 col-xl-6 d-flex">
                                <div class="card flex-fill">
                                    <div class="card-header">
                                        <h3 class="card-title mb-0">Activity Logs <span class="badge bg-inverse-danger ml-2">{{count($activityLogs) ?? 0}}</span></h3>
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
                                                                <h4 class="timeline-title">{{$log->user_name ?? 'Unknown'}}</h4>
                                                                <p>{{$log->message}}, at <b class="text-primary">{{date('m/d/Y H:i:s', strtotime($log->created_at))}}</b>
                                                                </p>
                                                                <span class="vertical-timeline-element-date">{{date('H:i A', strtotime($log->created_at))}}</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            @endif
                                        </div>
                                        <div class="load-more text-center"> <a class="text-dark" href="{{route('activity-logs')}}">Show All</a> </div>
                                    </div>
                                </div>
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
</div>
@endsection
@section('script')
<script type="text/javascript">
    $(document).ready(function() {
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