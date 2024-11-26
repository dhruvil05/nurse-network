@extends('layouts.master')
@section('content')
    <!--<link rel="stylesheet" type="text/css" href="//cdn.jsdelivr.net/bootstrap.daterangepicker/2/daterangepicker.css" />-->
    <style>
        .nurse-shift-view {
            text-align: center;
            border: 1px solid #D7D7D7;
            border-radius: 4px;
            overflow: hidden;
            padding: 35px;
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
            width: 80px;
            height: 80px;
        }
        .nurse-shift-row {
            margin: 0 -12px;
            row-gap: 24px;
        }
        .nurse-shift-row>* {
            padding: 0 12px;
        }
        @media only screen and (min-width: 992px) {
            .shift-modal .modal-lg {
                max-width: 1200px;
            }
        }
        .btn-outline-custom {
            color: #ad6cff;
            border-color: #ad6cff;
        }
        .btn-outline-custom:hover {
            color: #212529;
            background-color: #ad6cff;
            border-color: #ad6cff;
        }
        .status-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        a.all-schadule {
            background-color: var(--box-bg-color);
            border: unset !important;
            border-left: 7px solid var(--box-clr) !important;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 3px;
        }
        .username-info {
            font-weight: 600 !important;
            color: #3F4951 !important;
        }
        .not-editable-row td input,
        .not-editable-row td select,
        .shift-main-wrap td input[readonly],
        .shift-main-wrap td select[readonly] {
            padding: 0 !important;
            border: 0 !important;
        }
        .not-editable-row select {
            border-color: transparent !important;
            box-shadow: unset !important;
            background: unset !important;
            pointer-events: none !important;
            -webkit-appearance: none;
            appearance: none;
        }
        .shift_div td select {
            min-width: 85px;
        }
        /*.shift_div td input {
            width: 100%;
        }*/
        .table.custom-table > tbody > tr > td, 
        .table.custom-table > tbody > tr > th, 
        .table.custom-table > tfoot > tr > td, 
        .table.custom-table > tfoot > tr > th, 
        .table.custom-table > thead > tr > td, 
        .table.custom-table > thead > tr > th {
            padding: 10px 8px !important;
        }
        .table.custom-table > tbody > tr > td:first-child, 
        .table.custom-table > tbody > tr > th:first-child, 
        .table.custom-table > tfoot > tr > td:first-child, 
        .table.custom-table > tfoot > tr > th:first-child, 
        .table.custom-table > thead > tr > td:first-child, 
        .table.custom-table > thead > tr > th:first-child {
            padding-left: 16px !important;
        }
        .hidden {
            display: none;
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
    $client_id = Session::get('client_id');
    $shifts = DB::select("select * from shifts where client_id = '$client_id' AND is_deleted = 0 ");
    $positions = DB::select('select * from nurses_position where  is_delete = 0 ');
    ?>
    <!-- Page Wrapper -->
    <div class="page-wrapper">
        <div class="content container-fluid">
            <!-- Page Header -->
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title">Scheduling Nurse Request</h3>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->
                
            <!-- Content Starts -->
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-12 scroll-table">
                        <div class="form-main-wrap">
                            <form action="{{ route('form/shiftscheduling/add_client_nurse_request') }}" method="POST"
                                id="shif_request_form">
                                @csrf
                                <div class="row justify-content-around">
                                    <div class="col-md-6 col-12">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="form-group select-focus">
                                                    <label class="col-form-label"> Shift Type <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-select  custom-select-box" id="shift_type"
                                                        name="shift_type" required>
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
                                                    <select class="form-select  custom-select-box" id="nurse_position"
                                                        name="nurse_position" required>
                                                        <option value="">Select Nurse Position</option>
                                                        @foreach ($positions as $position)
                                                            <option value="{{ $position->id }}"
                                                                data-position="{{ $position->position_name }}">
                                                                {{ $position->position_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>                                        
                                            <div class="col-12">
                                                <div class="form-group select-focus">
                                                    <label>No Of Nurse<span class="text-danger">*</span></label>
                                                        <select class="form-select  custom-select-box" name="no_of_nurse" id="no_of_nurse" required autocomplete="off">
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
                                            {{--<div class="col-12">
                                                    <div class="form-group">
                                                        <label>No Of Nurse </label>
                                                        <div class="input-group ">
                                                            <input type="number" class="form-control " name="no_of_nurse"
                                                                id="no_of_nurse" min="0" max="10" required />
                                                        </div> 
                                                    </div>
                                                </div> --}}
                                            <div class="col-12">
                                                <div class="form-group">
                                                    <label>Shift Date <span class="text-danger">*</span></label>
                                                    <div class="input-group ">
                                                        <input type="text" class="form-control date" id="shift_date"
                                                            name="shift_date" required autocomplete="off">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12 border-left">
                                        <div class="table-responsive shift-main-wrap">
                                            <table class="table table-striped custom-table">
                                                <tbody class="shift_div">
                                                </tbody>
                                                <!-- <tr><td colspan="3" align="right"><button type="button" class="btn btn-primary verify_btn mt-3" style="display: none">Verify</button></td></tr> -->
                                            </table>
                                        </div>
                                    </div>
                                </div>
                                <div class="submit-section">
                                    <input type="hidden" name="AM_shift_date" id="AM_shift_date" value=""/>
                                    <input type="hidden" name="PM_shift_date" id="PM_shift_date" value=""/>
                                    <input type="hidden" name="NOC_shift_date" id="NOC_shift_date" value=""/>
                                    <input type="hidden" name="previos_shift" id="previos_shift" value=""/>
                                    <div class="btn-group-inner">
                                        <button type="button" class="btn btn-primary submit-btn" id="submit-btn" disabled>Submit</button>
                                        <button type="button" class="btn btn-primary submit-btn verify_btn" style="display: none">Verify</button>    
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Content End -->
        </div>
        <!-- /Page Content -->
    </div>
    <!-- Page Wrapper -->
@endsection
<!-- /Page Wrapper -->
@section('script')
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.3.0/js/bootstrap-datepicker.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('#shift_date').attr('disabled', true);
            var allDates = previousDates = [];
            $("#shift_type").change(function() {
                var shift_type = $('#shift_type').val();
                var old_shift = $('#previos_shift').val();
                $('#'+old_shift+'_shift_date').val($('#shift_date').val());
                $('.not-editable-row').addClass('fixed-rows');
                $('.not-editable-row').removeClass('unfixed-rows');
                $('.'+shift_type).removeClass('fixed-rows');
                $('.'+shift_type).addClass('unfixed-rows');
                if($('#'+shift_type+'_shift_date').val()){
                    var shiftDate = $('#'+shift_type+'_shift_date').val().split(',');
                    allDates = previousDates = shiftDate;
                } else {
                    var shiftDate = '';
                    allDates = previousDates = [];
                }
                $('#shift_date').datepicker("setDate", shiftDate);
                var nurse_position = $('#nurse_position').val();
                var no_of_nurse = $('#no_of_nurse').val();
                if(shift_type && nurse_position && no_of_nurse){
                    $('#shift_date').attr('disabled', false);
                } else {
                    $('#shift_date').attr('disabled', true);
                }
                $('#previos_shift').val(shift_type);
            });
            $("#nurse_position").change(function() {
                var shift_type = $('#shift_type').val();
                var nurse_position = $('#nurse_position').val();
                var no_of_nurse = $('#no_of_nurse').val();
                if(shift_type && nurse_position && no_of_nurse){
                    $('#shift_date').attr('disabled', false);
                } else {
                    $('#shift_date').attr('disabled', true);
                }
            });
            $('#no_of_nurse').on('input', function() {
                var shift_type = $('#shift_type').val();
                var nurse_position = $('#nurse_position').val();
                var no_of_nurse = $('#no_of_nurse').val();
                if(shift_type && nurse_position && no_of_nurse){
                    $('#shift_date').attr('disabled', false);
                } else {
                    $('#shift_date').attr('disabled', true);
                }
            });
            $('#shift_date').datepicker({
                startDate: new Date(),
                multidate: true,
                opens: 'center',
                minDate: 0,
                format: 'dd-mm-yyyy'
            }).on('changeDate', function(e) {
                if($(this).val()){
                    allDates = $(this).val().split(',');
                } else{
                    allDates = $('#shift_date').val();

                }
                // if($('.shift_div').html()){
                //     $('.verify_btn').css('display', 'inline-block');
                // }
                var shift_type = $('#shift_type').val();
                var nurse_position = $('#nurse_position').val();
                var no_of_nurse = $('#no_of_nurse').val();
                var position_name = $('#nurse_position option:selected').attr('data-position');
                var arr = [];
                // $.each( e.date, function( key, value ) {
                //     var i = key+1;
                // //   arr['d'] = moment(value).format('DD-MM-YYYY');
                //   arr[key] = '<tr class="not-editable-row list_row'+i+'" ><td class="small-cell"><input type="text" name="shift_date[]" value="'+ moment(value).format('YYYY-MM-DD') +'" readonly></td> <td><select class="form-select  custom-select-box edit_shift_type edit-select" id="edit_shift_type'+i+'" name="shift_type[]" ><option value="">Select Shift Type</option><option value="AM">AM</option><option value="PM">PM</option><option value="NOC">NOC</option></select></td> <td><select class="form-select  edit-select edit_nurse_position custom-select-box" id="edit_nurse_position'+i+'" name="nurse_position[]" ><option value="">Select Nurse Position</option><option value="1">RN</option><option value="2">LPN</option><option value="3">CNA</option></select></td> <td><input type="text" name="no_of_nurse[]" value="'+no_of_nurse+'" style="width: 60px;"></td><td><button type="button" class="btn btn-sm p-0 editBtn" data-id="'+i+'" dataDate="'+value+'" style="background-color: transparent; "><i class="fa fa-pencil" style="color:#26c281;"></i></button></td></tr>';
                //         // <td><i class="fa fa-trash-o" style="color:#fb0303;"></i></td>
                // });
                // $('.shift_div').html(arr);
                if(allDates.length > previousDates.length && $('.list_row'+moment(e.date).format("YYYY-MM-DD")+shift_type).length == 0){
                html = `<tr class="not-editable-row unfixed-rows list_row`+moment(e.date).format('YYYY-MM-DD')+` list_row`+moment(e.date).format('YYYY-MM-DD')+shift_type+` `+shift_type+`" data-date="`+moment(e.date).format('DD-MM-YYYY')+`" data-shift-date="`+moment(e.date).format('DD-MM-YYYY')+shift_type+`">
                            <td class="small-cell">
                                <input type="text" name="shift_date[]" value="`+ moment(e.date).format('YYYY-MM-DD') +`" style="min-width: 90px; width: 100%;" readonly />
                            </td>
                            <td>
                                <select class="form-select custom-select-box edit_shift_type edit-select"
                                    id="edit_shift_type`+moment(e.date).format('YYYY-MM-DD')+`" name="shift_type[]">
                                    <option value="">Select Shift Type</option>
                                    <option value="AM" `+((shift_type == 'AM') ? 'selected' : '')+`>AM</option>
                                    <option value="PM" `+((shift_type == 'PM') ? 'selected' : '')+`>PM</option>
                                    <option value="NOC" `+((shift_type == 'NOC') ? 'selected' : '')+`>NOC</option>
                                </select>
                            </td>
                            <td>
                                <select class="form-select edit-select edit_nurse_position custom-select-box"
                                    id="edit_nurse_position`+moment(e.date).format('YYYY-MM-DD')+`" name="nurse_position[]">
                                    <option value="">Select Nurse Position</option>
                                    <option value="1" `+((position_name == 'RN') ? 'selected' : '')+`>RN</option>
                                    <option value="2" `+((position_name == 'LPN') ? 'selected' : '')+`>LPN</option>
                                    <option value="3" `+((position_name == 'CNA') ? 'selected' : '')+`>CNA</option>
                                </select>
                            </td>
                            <td>
                                <input class="form-control" type="text" name="no_of_nurse[]" value="`+no_of_nurse+`" style="width: 60px;" />
                            </td>
                            <td>
                                <button type="button" class="btn rounded-icon-hover editBtn" data-id="`+moment(e.date).format('YYYY-MM-DD')+`"
                                    dataDate="`+moment(e.date).format('YYYY-MM-DD')+`" style="background-color: transparent">
                                    <i class="fa fa-pencil" style="color: <?php echo '#26c281'; ?>; --box-bg-color:<?php echo '#26c281'; ?>10;"></i>
                                </button>
                            </td>
                            <td>
                                <button type="button" class="btn rounded-icon-hover delete-btn" data-formatted-date="`+moment(e.date).format('DD-MM-YYYY')+`"
                                            data-date="`+moment(e.date).format('YYYY-MM-DD')+shift_type+`" style="background-color: transparent">
                                    <i class="fa fa-trash-o" style="color: <?php echo '#fb0303'; ?>; --box-bg-color:<?php echo '#fb0303'; ?>10;"></i>
                                </button>
                            </td>
                        </tr>`;
                $('.shift_div').append(html);
                } else {
                    if(allDates.length > 0){
                        $(".unfixed-rows").each(function(){
                            var value = $(this).attr('data-date');
                            if((allDates.find(item => {return item == value}) || []).length == 0){
                                $(this).remove();
                            }
                        });
                    } else {
                        $('.'+shift_type).remove();
                        $('#'+shift_type+'_shift_date').val('');
                    }
                }
                // $(".edit_shift_type option[value=" + shift_type + "]").attr('selected', true);
                // $(".edit_nurse_position option[value=" + nurse_position + "]").attr('selected', true);
                // var shift_div = $('.shift_div').html();
                // if(shift_div != ''){
                //    $('.shift_div').append('<tr><td colspan="3" align="right"><button type="button" class="btn btn-primary verify_btn mt-3">Verify</button></td></tr>'); 
                // }
                if($(this).val()){
                    previousDates = $(this).val().split(',');
                } else {
                    previousDates = [];
                }
                if(allDates.length > 0){
                    $('#submit-btn').removeAttr('disabled');
                } else {
                    $('#submit-btn').attr('disabled', true);
                }
            });
            $('#add_shift').on('hidden', function() {
                // $('#shif_request_form')[0].reset();
                $('#shif_request_form').get(0).reset();
            });
            $(document).on('click', '.editBtn', function() {
                var id = $(this).attr('data-id');
                $('.list_row' + id).removeClass('not-editable-row');
                // $('#edit_shift_type'+id).removeClass('hidden');
                // $('#edit_nurse_position'+id).removeClass('hidden');
            });
            $(document).on('click', '.delete-btn', function() {
                if($(this).closest('tr').hasClass('fixed-rows')){
                    $(this).closest('tr').remove();
                } else {
                    var datesArray = $('#shift_date').val().split(',');
                    var date = $(this).attr('data-date');
                    var formattedDate = $(this).attr('data-formatted-date');
                    datesArray = jQuery.grep(datesArray, function(value) {
                        return value != formattedDate;
                    });
                    $('#shift_date').val(datesArray);
                    $("#shift_date").datepicker("setDate", datesArray);
                }
                if(datesArray.length == 0){
                    $('#submit-btn').attr('disabled', true);
                }
            });
            $(document).on('click', '.submit-btn', function() {
                $('.editBtn').attr('disabled', true);
                swal({
                    title: '',
                    text: "Are you sure you want to submit?",
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ok',
                }).then(function(res) {
                    if (res.value == true) {
                        $('#shif_request_form').submit();
                    }
                });
            });
        });
        
    </script>
@endsection