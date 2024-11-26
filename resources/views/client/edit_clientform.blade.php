@extends('layouts.master')
@section('content')

<!-- Page Wrapper -->
<div class="page-wrapper">
    <!-- Page Content -->
    <div class="content container-fluid">
        <!-- Page Header -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title">Client Basic Information</h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('clientManagement') }}">Client</a></li>
                        <li class="breadcrumb-item active">Edit Client</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="{{ route('clientManagement') }}" class="btn add-btn"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
        <div class="card-top-wrap client-form-top">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Basic Inforamation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="advance-tab" data-toggle="tab" href="#advance" role="tab" aria-controls="advance" aria-selected="false">Advance Inforamation</a>
                </li>
            </ul>
        </div>
        <div class="scroll-wrap">
            <div class="row">
                <div class="col-12 scroll-table">
                    <div class="card-wrap">
                        <form action="{{ route('client/update',['id' => $client->user_id]) }}" method="POST" enctype="multipart/form-data" id="client_form">
                            @csrf
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Client Name <span style="color: red">*</span></label>
                                                <input class="form-control @error('client_name') is-invalid @enderror" type="text" id="" name="client_name" value="{{ $client->name ?? '' }}" placeholder="Enter Client Name">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Email Id <span style="color: red">*</span></label>
                                                <input class="form-control" type="email" id="" name="email_id" value="{{ $client->email ?? '' }}" placeholder="Enter Email Id" readonly>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-row">
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label>Contact <span style="color: red">*</span></label>
                                                        <input class="form-control @error('contact') is-invalid @enderror" type="text" id="contact" name="contact" value="{{ $client->phone_number ?? '' }}" placeholder="Enter contact">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label>Cell Number <span style="color: red">*</span></label>
                                                        <input class="form-control @error('contact2') is-invalid @enderror" type="text" id="contact2" name="contact2" value="{{ $client->cell_number ?? '' }}" placeholder="Enter Cell Number">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-sm-6"> 
                                            @php
                                                $date = new DateTime($client->join_date);
                                                $result = $date->format('Y-m-d');

                                                $DateOfBirth = new \DateTime($client->date_of_birth);
                                                $DOB = $DateOfBirth->format('Y-m-d');
                                            @endphp
                                            <div class="form-group">
                                                <label>Date <span style="color: red">*</span></label>
                                                <input class="form-control @error('date') is-invalid @enderror" type="date" id="" name="date" value="{{ $result ?? '' }}" placeholder="Enter date">
                                            </div>
                                        </div>

                                        <?php /*
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="Gender">Gender<span style="color: red">*</span></label>
                                                <select name="gender" id="gender" class="form-control">
                                                    <option disabled="disabled" selected>Select Gender</option>
                                                    <option value="Male" {{ $client->gender == "Male" ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{ $client->gender == "Female" ? 'selected' : '' }}>Female</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="date">Date Of Birth<span style="color: red">*</span></label>
                                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                                    placeholder="Enter Date Of Birth" value="{{ $DOB ?? '' }}">
                                            </div>
                                        </div>
                                        */ ?>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Location <span style="color: red">*</span></label>
                                                <input class="form-control" type="text" id="" value="{{ $client->location ?? '' }}" name="location" placeholder="Enter location">
                                            </div>
                                        </div>
                                    </div>
                                    <?php /*
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Licence No.</label>
                                                <input class="form-control @error('licence_no') is-invalid @enderror" type="text" id="" name="licence_no" value="{{ $client->licence_no ?? '' }}" placeholder="Enter licence no">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Professional Certifications</label>
                                                <input class="form-control" type="text" id="" name="professional_certifications" value="{{ $client->professional_certifications ?? '' }}" placeholder="Enter professional certifications">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Client Registration No.</label>
                                                <input class="form-control @error('client_registration_no') is-invalid @enderror" type="text" id="" name="client_registration_no" value="{{ $client->client_registration_no ?? '' }}" placeholder="Enter client registration no">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Healthcare registration No.</label>
                                                <input class="form-control" type="text" id="" name="healthcare_registration_no" value="{{ $client->healthcare_registration_no ?? '' }}" placeholder="Enter healthcare registration no">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Taxation ID.</label>
                                                <input class="form-control @error('taxation_id') is-invalid @enderror" type="text" id="" name="taxation_id" value="{{ $client->taxation_id ?? '' }}" placeholder="Enter taxation id">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Facility Certifications No.</label>
                                                <input class="form-control" type="text" id="" name="facility_certifications_no" value="{{ $client->facility_certifications_no ?? '' }}" placeholder="Enter facility certifications no">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Contractual Agreements No.</label>
                                                <input class="form-control @error('contractual_agreements_no') is-invalid @enderror" type="text" id="" name="contractual_agreements_no" value="{{ $client->contractual_agreements_no ?? '' }}" placeholder="Enter contractual agreements no">
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Radiation Safety Licenses</label>
                                                <input class="form-control" type="text" id="" name="radiation_safety_licenses" value="{{ $client->radiation_safety_licenses ?? '' }}" placeholder="Enter radiation safety licenses">
                                            </div>
                                        </div>
                                    </div>
                                    */ ?>
                                    
                                    <div class="form-row">
                                        <div class="form-group input-group mb-3 col-md-6">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Profile Image</span>
                                            </div>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="client_avatar" name="client_avatar">
                                                <label class="custom-file-label" for="client_avatar">Choose file</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="advance" role="tabpanel" aria-labelledby="advance-tab">
                                    <div class="row">
                                        <div class="col-12">
                                            <div class="row">
                                                <div class="col-12 mb-3">
                                                    <div class="advance-field-box" style="--main-color: #CBEAFF; --bg-color: #F3FAFF;">
                                                        <h3>Start/Stop</h3>
                                                        <div class="advance-content-box">
                                                            <div class="row align-items-center">
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Week begins</label>
                                                                        <select name="week_begin_day" id="" class="form-control">
                                                                            <option value="" selected disabled>select your week start day</option>
                                                                            <option value="Monday" {{ ($client->week_begin_day == "Monday")? "selected" : "" }}>Monday</option>
                                                                            <option value="Tuesday" {{ ($client->week_begin_day == "Tuesday")? "selected" : "" }}>Tuesday</option>
                                                                            <option value="Wednesday" {{ ($client->week_begin_day == "Wednesday")? "selected" : "" }}>Wednesday</option>
                                                                            <option value="Thursday" {{ ($client->week_begin_day == "Thursday")? "selected" : "" }}>Thursday</option>
                                                                            <option value="Friday" {{ ($client->week_begin_day == "Friday")? "selected" : "" }}>Friday</option>
                                                                            <option value="Saturday" {{ ($client->week_begin_day == "Saturday")? "selected" : "" }}>Saturday</option>
                                                                            <option value="Sunday" {{ ($client->week_begin_day == "Sunday")? "selected" : "" }}>Sunday</option>
                                                                        </select>
                                                                        <!-- <label>Time</label> -->
                                                                        <div class="input-group time timepicker">
                                                                            <input type="text" name="week_begin_time" value="{{$client->week_begin_time}}" class="form-control datetimepicker-input" id="week_begin_time" data-toggle="datetimepicker" data-target="#week_begin_time" />
                                                                            <span class="input-group-append input-group-addon"><span
                                                                            class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>and ends</label>
                                                                        <select name="week_end_day" id="" class="form-control">
                                                                            <option value="" selected disabled>select your week end day</option>
                                                                            <option value="Monday" {{ ($client->week_end_day == "Monday")? "selected" : "" }}>Monday</option>
                                                                            <option value="Tuesday" {{ ($client->week_end_day == "Tuesday")? "selected" : "" }}>Tuesday</option>
                                                                            <option value="Wednesday" {{ ($client->week_end_day == "Wednesday")? "selected" : "" }}>Wednesday</option>
                                                                            <option value="Thursday" {{ ($client->week_end_day == "Thursday")? "selected" : "" }}>Thursday</option>
                                                                            <option value="Friday" {{ ($client->week_end_day == "Friday")? "selected" : "" }}>Friday</option>
                                                                            <option value="Saturday" {{ ($client->week_end_day == "Saturday")? "selected" : "" }}>Saturday</option>
                                                                            <option value="Sunday" {{ ($client->week_end_day == "Sunday")? "selected" : "" }}>Sunday</option>
                                                                        </select>
                                                                        <!-- <label>Time</label> -->
                                                                        <div class="input-group time timepicker">
                                                                            <input type="text" name="week_end_time" value="{{$client->week_end_time}}" class="form-control datetimepicker-input" id="week_end_time" data-toggle="datetimepicker" data-target="#week_end_time" />
                                                                            <span class="input-group-append input-group-addon"><span
                                                                            class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Weekend begins</label>
                                                                        <select name="weekend_begin_day" id="" class="form-control">
                                                                            <option value="" selected disabled>select your weekend start day</option>
                                                                            <option value="Monday" {{ ($client->weekend_begin_day == "Monday")? "selected" : "" }}>Monday</option>
                                                                            <option value="Tuesday" {{ ($client->weekend_begin_day == "Tuesday")? "selected" : "" }}>Tuesday</option>
                                                                            <option value="Wednesday" {{ ($client->weekend_begin_day == "Wednesday")? "selected" : "" }}>Wednesday</option>
                                                                            <option value="Thursday" {{ ($client->weekend_begin_day == "Thursday")? "selected" : "" }}>Thursday</option>
                                                                            <option value="Friday" {{ ($client->weekend_begin_day == "Friday")? "selected" : "" }}>Friday</option>
                                                                            <option value="Saturday" {{ ($client->weekend_begin_day == "Saturday")? "selected" : "" }}>Saturday</option>
                                                                            <option value="Sunday" {{ ($client->weekend_begin_day == "Sunday")? "selected" : "" }}>Sunday</option>
                                                                        </select>
                                                                        <!-- <label>Time</label> -->
                                                                        <div class="input-group time timepicker">
                                                                            <input type="text" name="weekend_begin_time" value="{{$client->weekend_begin_time}}" class="form-control datetimepicker-input" id="weekend_begin_time" data-toggle="datetimepicker" data-target="#weekend_begin_time" />
                                                                            <span class="input-group-append input-group-addon"><span
                                                                            class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>and ends</label>
                                                                        <select name="weekend_end_day" id="" class="form-control">
                                                                            <option value="" selected disabled>select your weekend end day</option>
                                                                            <option value="Monday" {{ ($client->weekend_end_day == "Monday")? "selected" : "" }}>Monday</option>
                                                                            <option value="Tuesday" {{ ($client->weekend_end_day == "Tuesday")? "selected" : "" }}>Tuesday</option>
                                                                            <option value="Wednesday" {{ ($client->weekend_end_day == "Wednesday")? "selected" : "" }}>Wednesday</option>
                                                                            <option value="Thursday" {{ ($client->weekend_end_day == "Thursday")? "selected" : "" }}>Thursday</option>
                                                                            <option value="Friday" {{ ($client->weekend_end_day == "Friday")? "selected" : "" }}>Friday</option>
                                                                            <option value="Saturday" {{ ($client->weekend_end_day == "Saturday")? "selected" : "" }}>Saturday</option>
                                                                            <option value="Sunday" {{ ($client->weekend_end_day == "Sunday")? "selected" : "" }}>Sunday</option>
                                                                        </select>
                                                                        <!-- <label>Time</label> -->
                                                                        <div class="input-group time timepicker">
                                                                            <input type="text" name="weekend_end_time" value="{{$client->weekend_end_time}}" class="form-control datetimepicker-input" id="weekend_end_time" data-toggle="datetimepicker" data-target="#weekend_end_time" />
                                                                            <span class="input-group-append input-group-addon"><span
                                                                                class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 col-12 mb-3">
                                                    <div class="advance-field-box" style="--main-color: #CBEAFF; --bg-color: #F3FAFF;">
                                                        <h3>Overtime Rates</h3>
                                                        <div class="advance-content-box">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Pay</label>
                                                                        <input type="number" name="overtime_pay" value="{{ $client->overtime_pay ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Bill</label>
                                                                        <input type="number" name="overtime_bill" value="{{ $client->overtime_bill ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                            </div>                                               
                                                        </div>                                               
                                                    </div>
                                                </div>
                                                <div class="col-md-6 col-12 mb-3">
                                                    <div class="advance-field-box"  style="--main-color: #CBEAFF; --bg-color: #F3FAFF;">
                                                        <h3>Holiday Rates</h3>
                                                        <div class="advance-content-box">
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Pay</label>
                                                                        <input type="number" name="holiday_pay" value="{{ $client->holiday_pay ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                        <label>Bill</label>
                                                                        <input type="number" name="holiday_bill" value="{{ $client->holiday_bill ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                            </div>                                                
                                                        </div>                                                
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-3 col-12 mb-3">
                                                    <div class="advance-field-box"  style="--main-color: #DBCEFF; --bg-color: #F7F4FF;">
                                                        <h3>Stat pay</h3>
                                                        <div class="advance-content-box"> 
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                    <label>Pay (%)</label>
                                                                    <input type="number" name="stat_pay" value="{{ $client->stat_pay ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                    <label>Bill (%)</label>
                                                                    <input type="number" name="stat_bill" value="{{ $client->stat_bill ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                            </div>                                      
                                                        </div>                                        
                                                    </div>                                        
                                                </div>
                                                <div class="col-md-3 col-12 mb-3">
                                                    <div class="advance-field-box"  style="--main-color: #DBCEFF; --bg-color: #F7F4FF;">
                                                        <h3>Bonus pay</h3>
                                                        <div class="advance-content-box"> 
                                                            <div class="row">
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                    <label>Pay (%)</label>
                                                                    <input type="number" name="bonus_pay" value="{{ $client->bonus_pay ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                                <div class="col-6">
                                                                    <div class="form-group">
                                                                    <label>Bill (%)</label>
                                                                    <input type="number" name="bonus_bill" value="{{ $client->bonus_bill ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                            </div>                                      
                                                        </div>                                        
                                                    </div>                                        
                                                </div>
                                                <div class="col-md-6 col-12 mb-3">
                                                    <div class="advance-field-box"  style="--main-color: #CBEAFF; --bg-color: #F3FAFF;">
                                                        <h3>Lunch Adjustment</h3>
                                                        <div class="advance-content-box">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="form-group flex-column align-items-start">
                                                                        <label>Lunch Adjustment (In Minutes) <span style="color: red">*</span></label>
                                                                        <input type="number" name="lunch_time" value="{{ $client->lunch_time ?? '' }}" class="form-control" min="0">
                                                                    </div>
                                                                </div>
                                                            </div>                                        
                                                        </div>                                        
                                                    </div>                                        
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12 col-12 mb-3">
                                                    <div class="advance-field-box"  style="--main-color: #CBEAFF; --bg-color: #F3FAFF;">
                                                        <h3>Cancellation</h3>
                                                        <div class="advance-content-box">
                                                            <div class="row">
                                                                <div class="col-12">
                                                                    <div class="form-group flex-row flex-wrap">
                                                                        <label style="width: fit-content;">If shift cancelled witin </label>
                                                                        <select name="cancellation_hour" id="" class="form-control" style="width: 100px;">
                                                                            <option value="" selected disabled>select cancellation hour</option>
                                                                            <option value="72 hour" {{ ($client->cancellation_hour == "72 hour")? "selected" : "" }}>72 hour</option>
                                                                            <option value="48 hour" {{ ($client->cancellation_hour == "48 hour")? "selected" : "" }}>48 hour</option>
                                                                            <option value="24 hour" {{ ($client->cancellation_hour == "24 hour")? "selected" : "" }}>24 hour</option>
                                                                            <option value="12 hour" {{ ($client->cancellation_hour == "12 hour")? "selected" : "" }}>12 hour</option>
                                                                            <option value="8 hour" {{ ($client->cancellation_hour == "8 hour")? "selected" : "" }}>8 hour</option>
                                                                            <option value="4 hour" {{ ($client->cancellation_hour == "4 hour")? "selected" : "" }}>4 hour</option>
                                                                        </select>
                                                                        <!-- <input type="text" name="cancellation_hour" class="datetimepicker-input form-control" id="cancellation_hour" data-toggle="datetimepicker" data-target="#cancellation_hour" value="{{$client->cancellation_hour}}"  style="width: 160px;"/>  -->
                                                                        <label style="width: fit-content;">hours of start</label>
                                                                    </div>
                                                                    <div class="row mt-1">
                                                                        <div class="col-md-4 col-sm-6 col-12">
                                                                            <div class="form-group checkbox-group">
                                                                                <input type="radio" id="payRegularaRate" name="cancellation_rate" value="Pay Regular Rate" {{ ($client->cancellation_rate == "Pay Regular Rate") ? "checked" : "" }}><label class="mb-0" for="payRegularaRate">Bill Regular Rate</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-6 col-12">
                                                                            <div class="form-group checkbox-group">
                                                                                <input type="radio" id="PayWkDayRate" name="cancellation_rate" value="Pay Wk/Day Rate" {{ ($client->cancellation_rate == "Pay Wk/Day Rate") ? "checked" : "" }}><label class="mb-0" for="PayWkDayRate">Bill Wk/Day Rate</label>
                                                                            </div>
                                                                        </div>
                                                                        <div class="col-md-4 col-sm-6 col-12">
                                                                            <div class="form-group checkbox-group">
                                                                                <input type="radio" id="PayFlatRate" name="cancellation_rate" value="Pay Flat Rate" {{ ($client->cancellation_rate == "Pay Flat Rate") ? "checked" : "" }}><label class="mb-0" for="PayFlatRate">Bill Flat Rate</label>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>                        
                                    {{--<div class="submit-section">
                                        <button type="submit" class="btn btn-custom">Submit</button>
                                    </div>--}}
                                </div>
                            </div>
                            <button type="submit" id="changetabbutton" class="btn btn-custom">Next</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Page Wrapper -->
@section('script')
<!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.22.2/moment.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/tempusdominus-bootstrap-4/5.0.1/js/tempusdominus-bootstrap-4.min.js"></script> -->
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.1.62/jquery.inputmask.bundle.js"></script>

<script type="text/javascript">

    $('#week_begin_time').datetimepicker({
        format: 'hh:mm:a'
    });
    $('#week_end_time').datetimepicker({
        format: 'hh:mm:a'
    });
    $('#weekend_begin_time').datetimepicker({
        format: 'hh:mm:a'
    });
    $('#weekend_end_time').datetimepicker({
        format: 'hh:mm:a'
    });

    // $('#cancellation_hour').datetimepicker({
    //     format: 'hh:mm:a'
    // });


    jQuery("#contact").keyup(function(e) {

var ln = ($(this).val().length) - 1;

if (jQuery(this).val().substr(3, 1) == "1") {

	let a = jQuery(this).val();

	a = a.replaceAt(3, "_");

	jQuery(this).val(a);

	jQuery(this).focus();

	return false;

}

});

var phones = [{
"mask": "+1(###) ###-####"
}, {
"mask": "(###) ###-##############"
}];

jQuery('#contact').inputmask({

mask: phones,

greedy: false,

definitions: {
	'#': {
		validator: "[0-9]",
		cardinality: 1
	}
}

});

jQuery('#contact2').inputmask({

mask: phones,

greedy: false,

definitions: {
	'#': {
		validator: "[0-9]",
		cardinality: 1
	}
}

});

jQuery.validator.addMethod("matches", function(phone, element) {

return phone.match(/^\+?1\(?(\d{3})\)?[- ]?(\d{3})[- ]?(\d{4})$/);

}, "Please enter valid phone number");
</script>
<script>
    $(document).ready(function() {
    
    // var today = new Date();
    // var maxDate = new Date(today.getFullYear() - 15, today.getMonth(), today.getDate());
    // var formattedMaxDate = maxDate.toISOString().split('T')[0];
    // document.getElementById('date_of_birth').setAttribute('max', formattedMaxDate);

    $('#changetabbutton').click(function() {

        // $.validator.addMethod("birthdateValidation", function(value, element) {
        //     var selectedDate = new Date(value);
        //     var maxDate = new Date();
        //     maxDate.setFullYear(maxDate.getFullYear() - 15);
        //     return selectedDate <= maxDate;

        // }, "Please select a date from at least 15 years ago.");

        var basicstep = false;
        $('#client_form').validate({
                rules: {
                    client_name: 'required',
                    email_id: {
                        required: true,
                        email: true,
                    },
                    contact: {
                        required: true,
			            matches: true
                    },
                    contact2: {
                        required: true,
                    },
                    date: 'required',
                    location: 'required',
                    // date_of_birth:{
                    //     required:true,
                    //     date:true,
                    //     birthdateValidation: true
                    // },
                    // gender:'required',
                    // licence_no: 'required',
                    // professional_certifications: 'required',
                    // client_registration_no: 'required',
                    // healthcare_registration_no: 'required',
                    // taxation_id: 'required',
                    // facility_certifications_no: 'required',
                    // contractual_agreements_no: 'required',
                    // radiation_safety_licenses: 'required',
                    lunch_time: 'required',
                },
                messages: {
                    client_name: 'Please enter your client name',
                    email_id: {
                        required: 'Please enter your email address',
                        email: 'Please enter a valid email address'
                    },
                    contact: {
                        required: 'Please enter your office number',
                        // number: "Please enter numbers only"
                    },
                    contact2: {
                        required: 'Please enter your cell number',
                        // number: "Please enter numbers only"
                    },
                    date: 'Please enter your date',
                    location: 'Please enter your location',
                    // date_of_birth:{
                    //     required: "Please select DOB"
                    // },
                    // gender : "Please select gender",
                    // licence_no: 'Please enter your licence no',
                    // professional_certifications: 'Please enter your professional certifications',
                    // client_registration_no: 'Please enter your client registration no',
                    // healthcare_registration_no: 'Please enter your healthcare registration no',
                    // taxation_id: 'Please enter your taxation id',
                    // facility_certifications_no: 'Please enter your facility certifications no',
                    // contractual_agreements_no: 'Please enter your contractual agreements no',
                    // radiation_safety_licenses: 'Please enter your radiation safety licenses',
                    lunch_time: 'Please enter your lunch time',
                },
                submitHandler: function() {
                    if($('#myTab #advance-tab').hasClass("active")){
                        if(basicstep === true){
                            form.submit();
                        } else {
                            $('#myTab a[href="#home"]').tab('show');
                            $('#changetabbutton').text('Next');
                            toastr.error('Please fill all required fields')
                        }
                    } else{
                        $('#myTab a[href="#advance"]').tab('show');
                        $('#changetabbutton').text('Submit');
                        basicstep = true;
                    }
                }
            });
       
    });
});
</script>
@endsection

@endsection