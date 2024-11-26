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
        <div class="content container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col">
                        <h3 class="page-title">Shift Type</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('form/shiftlist/page') }}">Nurses</a></li>
                            <li class="breadcrumb-item active">Shift Type</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        @if (Auth::user()->role_id == 1 && (in_array('add_shift_type', $visibility) || empty($parent_id)))
                            <a href="#" class="btn add-btn m-r-5" data-toggle="modal" data-target="#add_shift">
                            <i class="fa fa-plus"></i>
                            Add Shifts</a>
                        @endif
                        {{-- <a href="#" class="btn add-btn m-r-5" data-toggle="modal" data-target="#add_schedule"> Assign
                            Shifts</a> --}}
                    </div>
                </div>
            </div>
            <!-- /Page Header -->
            {{-- message --}}
            {!! Toastr::message() !!}
            <!-- Content Starts -->
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="table-responsive shift-table top-border-table">
                            <table class="table table-striped custom-table">
                                <thead>
                                    <tr>
                                        <th>Sr.No</th>
                                        <th>Nurse Position</th>
                                        <th>Shift Name</th>
                                        <th>Start Time</th>
                                        <th>End Time</th>
                                        <!--<th>Break Time</th>-->
                                        {{-- <th class="text-center">Status</th> --}}
                                        @if (Auth::user()->role_id == 1)<th class="action-head no-sort">Action</th>@endif
                                    </tr>
                                </thead>
                                <tbody>
                                    @if ($shifts)
                                        @php
                                            $shiftpositions = [];
                                            $samePosition = '';
                                            foreach ($shifts as $shift) {
                                                $position = $shift->position_name;                           
                                                    if($position != $samePosition){
                                                        $samePosition = $position;
                                                        array_push($shiftpositions, $position);
                                                    }
                                                // unset($shift->position_name); // Remove the position key from the shift array
                                            }
                                            $newshifts = [];
                                            foreach ($shiftpositions as $shiftposition) {
                                                // dump($shiftposition);
                                                $newshifts[$shiftposition] = [];
                                                foreach ($shifts as $shift) {
                                                    if($shiftposition == $shift->position_name){
                                                        array_push($newshifts[$shiftposition], $shift);
                                                    }   
                                                }
                                            }
                                            $index = 1;

                                        @endphp
                                        @foreach ($newshifts as $position => $shiftlist)
                                            @php
                                                $rowspan = count($shiftlist);
                                                $samePosition = '';
                                            @endphp
                                            @foreach ($shiftlist as $item)
                                            <tr>
                                                @if ($samePosition != $item->position_name)
                                                    @php
                                                        $samePosition = $position;
                                                    @endphp
                                                    <td rowspan="{{$rowspan}}">{{ $index++ }}</td>

                                                    <td rowspan="{{$rowspan}}">{{ $item->position_name }}</td>
                                                @endif
                                                <td>{{ $item->shift_type }}</td>
                                                <td>{{ $item->start_time }}</td>
                                                <td>{{ $item->end_time }}</td>
                                                @if (Auth::user()->role_id == 1)
                                                <td class="action-wrap">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="#" class="action-icon dropdown-toggle"
                                                            data-toggle="dropdown" aria-expanded="false"><i
                                                                class="material-icons">more_vert</i></a>
                                                        <div class="dropdown-menu dropdown-menu-center">
                                                            
                                                            @if (in_array('edit_shift_type', $visibility) || empty($parent_id))

                                                                <a title="Edit" class="dropdown-item shiftEdit" data-id="{{ $item->id }}" data-name="{{ $item->shift_type }}" data-position="{{ $item->position_name }}" data-start-time="{{ $item->start_time }}" data-endtime="{{ $item->end_time }}" data-break="{{ $item->break_time ?? '00' }}"><i class="fa fa-pencil m-r-5"></i>Edit</a>

                                                            @else
                                                                <span class="text-danger">*No Permit</span>
                                                            @endif

                                                            <!--<a class="dropdown-item shiftDelete" href="#"
                                                                data-id="{{ $item->id }}" data-toggle="modal"
                                                                data-target="#delete_employee"><i
                                                                    class="fa fa-trash-o m-r-5"></i>
                                                                Delete</a>-->
                                                        </div>
                                                    </div>
                                                </td>
                                                @endif
                                            </tr>
                                            @endforeach
                                        @endforeach
                                        {{-- @foreach ($shifts as $item)
                                            <tr>
                                                <td>{{ $loop->index + 1 }}</td>
                                                <td>{{ $item->shift_type }}</td>
                                                <td>{{ $item->position_name }}</td>
                                                <td>{{ $item->start_time }}</td>
                                                <td>{{ $item->end_time }}</td>
                                                <td>$item->break_time ?? '00'</td>
                                                <td class="text-center">
                                            <div class="action-label">
                                                <a class="btn btn-white btn-sm btn-rounded" href="javascript:void(0);">
                                                    <i class="fa fa-dot-circle-o text-success"></i> Active
                                                </a>
                                            </div>
                                        </td>
                                                @if (Auth::user()->role_id == 1)
                                                <td class="text-right">
                                                    <div class="dropdown dropdown-action">
                                                        <a href="#" class="action-icon dropdown-toggle"
                                                            data-toggle="dropdown" aria-expanded="false"><i
                                                                class="material-icons">more_vert</i></a>
                                                        <div class="dropdown-menu dropdown-menu-right">
                                                            <a class="dropdown-item shiftEdit" data-id="{{ $item->id }}" data-name="{{ $item->shift_type }}" data-position="{{ $item->position_name }}" data-start-time="{{ $item->start_time }}" data-endtime="{{ $item->end_time }}" data-break="{{ $item->break_time ?? '00' }}"><i class="fa fa-pencil m-r-5"></i>Edit</a>
                                                            <a class="dropdown-item shiftDelete" href="#"
                                                                data-id="{{ $item->id }}" data-toggle="modal"
                                                                data-target="#delete_employee"><i
                                                                    class="fa fa-trash-o m-r-5"></i>
                                                                Delete</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                @endif
                                            </tr>
                                        @endforeach --}}
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Content End -->


        </div>
        <!-- /Page Content -->

        <!-- Add Shift Modal -->
        <div id="add_shift" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Shifts</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('add-shift-post') }}" method="POST" id="shif-form" autocomplete="off">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Shift Name <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text"
                                                class="form-control datetimepicker-input @error('shift_position') is-invalid @enderror" 
                                                id="shiftType-a" name="shift_position" />
                                            @error('shift_position')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                       
                                        <label class="col-form-label">Nurse Position <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time">
                                            
                                            <select class="form-control" id="nursePosition" name="nurse_position">
                                                @if (count($nurse_positions) > 0)
                                                    <option value="">Select</option>

                                                    @foreach ($nurse_positions as $item)
                                                    <option value="{{$item->id}}">{{$item->position_name}}</option>
                                                    @endforeach
                                                @else
                                                    <option selected>No position available</option>
                                                @endif
                                            </select>
                                            @error('nurse_position')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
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
                                <div class="col-sm-6">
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
                                {{-- <div class="col-md-4">
                                    <div class="form-group">
                                        <label>Break Time (In Minutes) </label>
                                        <input type="number"
                                            class="form-control datetimepicker-input @error('break_time') is-invalid @enderror" 
                                            name="break_time" id="breakTime-a" min="0" />
                                        @error('break_time')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        <input type="text" class="form-control" id="breakTime">
                                    </div>
                                </div> --}}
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

        <!-- Edit Shift Modal -->
        <div id="edit_shift" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Shift</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('edit-shift-post') }}" class="edit_shift" method="POST"
                            id="edit-shift-form">
                            @csrf
                            <input type="hidden" name="id" class="e_id" value="">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Shift Name <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" value=""
                                                class="form-control datetimepicker-input @error('shift_position') is-invalid @enderror"
                                                id="shiftType" name="shift_position" readonly/>
                                            @error('shift_position')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Nurse Position <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" value=""
                                                class="form-control datetimepicker-input @error('nurse_position') is-invalid @enderror"
                                                id="nurse_position" name="nurse_position" readonly/>
                                            @error('nurse_position')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Start Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" 
                                                class="form-control datetimepicker-input @error('start_time') is-invalid @enderror"
                                                name="start_time" id="startTimeEdit" data-toggle="datetimepicker"
                                                data-target="#startTimeEdit" />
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
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>End Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input type="text" 
                                                class="form-control datetimepicker-input @error('end_time') is-invalid @enderror"
                                                name="end_time" id="endTimeEdit" data-toggle="datetimepicker"
                                                data-target="#endTimeEdit" />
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
                                {{--<div class="col-md-4">
                                    <div class="form-group">
                                        <label>Break Time (In Minutes) </label>
                                        <input type="number" value=""
                                            class="form-control datetimepicker-input @error('break_time') is-invalid @enderror"
                                            name="break_time" id="breakTimeEdit" />
                                        @error('break_time')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                        
                                    </div>
                                </div> --}}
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
                                <button class="btn btn-primary submit-btn" id="submit-update-btn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Edit Shift Modal -->

        <!-- Add Schedule Modal -->
        <div id="add_schedule" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Schedule</h5>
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
                                            <option value="">Development</option>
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
                                            <option value="1">Richard Miles </option>
                                            <option value="2">John Smith</option>
                                            <option value="3">Mike Litorus </option>
                                            <option value="4">Wilmer Deluna</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label class="col-form-label">Date</label>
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
                                            <option value="4">New Shift</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Min Start Time <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input class="form-control"><span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Start Time <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input class="form-control"><span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Max Start Time <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input class="form-control"><span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Min End Time <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input class="form-control"><span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">End Time <span class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input class="form-control"><span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Max End Time <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group time timepicker">
                                            <input class="form-control"><span
                                                class="input-group-append input-group-addon"><span
                                                    class="input-group-text"><i class="fa fa-clock-o"></i></span></span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <label class="col-form-label">Break Time <span
                                                class="text-danger">*</span></label>
                                        <input class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Accept Extra Hours </label>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="customSwitch1"
                                                checked="">
                                            <label class="custom-control-label" for="customSwitch1"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label class="col-form-label">Publish </label>
                                        <div class="custom-control custom-switch">
                                            <input type="checkbox" class="custom-control-input" id="customSwitch2"
                                                checked="">
                                            <label class="custom-control-label" for="customSwitch2"></label>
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
        <!-- /Add Schedule Modal -->

        <!-- Delete Shift Modal -->
        <form action="{{ route('delete-shift') }}" method="POST">
            @csrf
            <div class="modal custom-modal fade" id="delete_employee" role="dialog">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-body">
                            <div class="form-header">
                                <h3>Delete Shift</h3>
                                <p>Are you sure want to delete?</p>
                            </div>
                            <input type="hidden" name="id" class="e_id" value="">
                            <div class="modal-btn delete-action">
                                <div class="row">
                                    <div class="col-6">
                                        <button type="submit"
                                            class="btn btn-primary continue-btn submit-btn">Delete</button>
                                    </div>
                                    <div class="col-6">
                                        <a href="javascript:void(0);" data-dismiss="modal"
                                            class="btn btn-primary cancel-btn">Cancel</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <!-- /Delete Employee Modal -->

    </div>
    <!-- Page Wrapper -->
@section('script')
    <!-- Updated JavaScript url -->
    <script type="text/javascript">
        $(document).ready(function() {
            $('#submit-btn').click(function() {

                // $.validator.addMethod("timeOrder", function(value, element, params) {
                //     var startTime = $(params[0]).val();
                //     var endTime = $(params[1]).val();

                //     if (!startTime || !endTime) {
                //         return true; // No time to compare, validation passes
                //     }

                //     var start = new Date("1970-01-01 " + startTime);
                //     var end = new Date("1970-01-01 " + endTime);

                //     return start < end;
                // }, "Shift end time must be after shift start time.");

                $('#shif-form').validate({
                    rules: {
                        shift_position: 'required',
                        nurse_position: 'required',
                        start_time: 'required',
                        // end_time: 'required',
                        end_time: {
                            required: true,
                            // timeOrder: ['#startTime', '#endTime']
                        }
                        // break_time: 'required',
                    },
                    messages: {
                        shift_position: 'Please enter your shift name',
                        nurse_position: 'Please enter nurse positon',
                        start_time: 'Please enter your start time',
                        end_time: {
                            required: 'Please enter your end time',
                            // timeOrder: 'Shift end time must be after shift start time',
                        },
                        // break_time: 'Please enter your break time',

                    },
                    submitHandler: function(form) {
                        form.submit();
                    }
                });
            });

            $('#submit-update-btn').click(function() {

                // $.validator.addMethod("timeOrder", function(value, element, params) {
                //     var startTime = $(params[0]).val();
                //     var endTime = $(params[1]).val();

                //     if (!startTime || !endTime) {
                //         return true; // No time to compare, validation passes
                //     }

                //     var start = new Date("1970-01-01 " + startTime);
                //     var end = new Date("1970-01-01 " + endTime);

                //     return start < end;
                // }, "Shift end time must be after shift start time.");

                $('#edit-shift-form').validate({
                    rules: {
                        shift_position: 'required',
                        nurse_position: 'required',
                        start_time: 'required',
                        // end_time: 'required',
                        end_time: {
                            required: true,
                            // timeOrder: ['#startTimeEdit', '#endTimeEdit']
                        }
                        // break_time: 'required',
                    },
                    messages: {
                        shift_position: 'Please enter your shift name',
                        nurse_position: 'Please enter nurse positon',
                        start_time: 'Please enter your start time',
                        // end_time: 'Please enter your end time',
                        end_time: {
                            required: 'Please enter your end time',
                            // timeOrder: 'Shift end time must be after shift start time',
                        },
                        // break_time: 'Please enter your break time',

                    },
                    submitHandler: function(form) {
                        form.submit();
                    }
                });

            });
        });

        $('#startTimeEdit').datetimepicker({
            format: 'hh:mm a'
        });
        $('#startTime').datetimepicker({
            format: 'hh:mm a'
        });
        $('#endTimeEdit').datetimepicker({
            format: 'hh:mm a'
        });
        $('#endTime').datetimepicker({
            format: 'hh:mm a'
        });
        // $('#breakTimeEdit').datetimepicker({
        //     format: 'hh:mm a'
        // });
        // $('#breakTime').datetimepicker({
        //     format: 'hh:mm:ss a'
        // });
    </script>
    {{-- delete js / Edit js--}}
    <script>
        $(document).on('click', '.shiftDelete', function() {
            var _this = $(this);
            console.log(_this);
            $('.e_id').val(_this.attr("data-id"));
            // $('#e_avatar').val(_this.find('.avatar').data('avatar'));
        });
        
        $(document).on('click', '.shiftEdit', function() {
            var id = $(this).attr("data-id");
            var name = $(this).attr("data-name");
            var starttime = $(this).attr("data-start-time");
            var endtime = $(this).attr("data-endtime");
            var position = $(this).attr("data-position");
            var breakVal = $(this).attr("data-break");
            $('.e_id').val(id);
            $('#shiftType').val(name);
            $('#startTimeEdit').val(starttime);
            $('#endTimeEdit').val(endtime);
            $('#breakTimeEdit').val(breakVal);
            $('#nurse_position').val(position);
            $('#edit_shift').modal('show');
            
        });

        $(document).ready(function() {
                $("#add_shift").on("hidden.bs.modal", function() {
                    $("#shiftType-a").val("").change();
                    $("#nursePosition").val("").change();  
                    $("#startTime").val("").change();                    
                    $("#endTime").val("").change();
                    
                });
            });
    </script>
@endsection
@endsection
