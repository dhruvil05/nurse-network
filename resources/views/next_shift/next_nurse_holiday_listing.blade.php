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
                        <h3 class="page-title">Next Holidays</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ redirect()->back() }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Next Holidays</li>
                        </ul>
                    </div>
                    {{-- <div class="col-auto float-right ml-auto">
                        <a href="{{ route('add-nurse') }}" class="btn add-btn"><i class="fa fa-plus"></i> Add Nurse</a>
                    </div> --}}
                </div>
            </div>
            <!-- /Page Header -->

            {{-- message --}}
            {!! Toastr::message() !!}

            <!-- /Page Header -->
            <div class="scroll-wrap scroll-data-table">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="table-responsive">
                            <table class="table table-striped custom-table datatable" id="activityDataList" style="width: 100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Holiday Name</th>
                                        <th>Shift Day</th>
                                        <th>Start Holiday Date</th>
                                        <th>End Holiday Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                        @php
                                            $index = 1;
                                        @endphp
                                    @foreach ($upcoming_holidays as $holiday) 
                                        <tr>
                                            <td> {{ $index++ }} </td>
                                            <td>
                                                <h2>{{ $holiday->name_holiday ?? "" }}</h2>
                                            </td>
                                            <td> {{ date('l',strtotime($holiday->start_holiday)) ?? "" }} </td>
                                            <td>{{ date('m/d/Y',strtotime($holiday->start_holiday)) ?? "" }} </td>                                        
                                            {{-- <td> <button class="btn btn-primary view-description" data-description="{{$holiday->description}}" data-toggle="modal" data-target="#showDescription"> View </button> </td> --}}
                                            <td> {{ date('m/d/Y',strtotime($holiday->end_holiday ?? "")) }}  </td>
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

        <!-- Add User Modal -->
        <div id="add_user" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add New User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('user/add/save') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Full Name</label>
                                        <input class="form-control @error('name') is-invalid @enderror" type="text"
                                            id="" name="name" value="{{ old('name') }}"
                                            placeholder="Enter Name">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Emaill Address</label>
                                    <input class="form-control" type="email" id="" name="email"
                                        placeholder="Enter Email">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Role Name</label>
                                    <select class="select" name="role_name" id="role_name">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($role_name as $role)
                                        <option value="{{ $role->role_type }}">{{ $role->role_type }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Position</label>
                                    <select class="select" name="position" id="position">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($position as $positions)
                                        <option value="{{ $positions->position }}">{{ $positions->position }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input class="form-control" type="tel" id="" name="phone"
                                            placeholder="Enter Phone">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Department</label>
                                    <select class="select" name="department" id="department">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($department as $departments)
                                        <option value="{{ $departments->department }}">{{ $departments->department }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Status</label>
                                    <select class="select" name="status" id="status">
                                        <option selected disabled> --Select --</option>
                                        {{-- @foreach ($status_user as $status)
                                        <option value="{{ $status->type_name }}">{{ $status->type_name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Photo</label>
                                    <input class="form-control" type="file" id="image" name="image">
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Password</label>
                                        <input type="password" class="form-control" name="password"
                                            placeholder="Enter Password">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Repeat Password</label>
                                    <input type="password" class="form-control" name="password_confirmation"
                                        placeholder="Choose Repeat Password">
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
        <!-- /Add User Modal -->

        <!-- Edit User Modal -->
        <div id="edit_user" class="modal custom-modal fade" role="dialog">
            <div class="modal-dialog modal-dialog-centered modal-md" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <br>
                    <div class="modal-body">
                        <form action="{{ route('update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="user_id" id="e_id" value="">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input class="form-control" type="text" name="name" id="e_name"
                                            value="" />
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Email</label>
                                    <input class="form-control" type="text" name="email" id="e_email"
                                        value="" />
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Role Name</label>
                                    <select class="select" name="role_name" id="e_role_name">
                                        {{-- @foreach ($role_name as $role)
                                        <option value="{{ $role->role_type }}">{{ $role->role_type }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Position</label>
                                    <select class="select" name="position" id="e_position">
                                        {{-- @foreach ($position as $positions)
                                        <option value="{{ $positions->position }}">{{ $positions->position }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <br>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input class="form-control" type="text" id="e_phone_number" name="phone"
                                            placeholder="Enter Phone">
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Department</label>
                                    <select class="select" name="department" id="e_department">
                                        {{-- @foreach ($department as $departments)
                                        <option value="{{ $departments->department }}">{{ $departments->department }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label>Status</label>
                                    <select class="select" name="status" id="e_status">
                                        {{-- @foreach ($status_user as $status)
                                        <option value="{{ $status->type_name }}">{{ $status->type_name }}</option>
                                        @endforeach --}}
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label>Photo</label>
                                    <input class="form-control" type="file" id="image" name="images">
                                    <input type="hidden" name="hidden_image" id="e_image" value="">
                                    <div class="form-text">Allowed file types: png, jpg, jpeg.</div>
                                </div>

                            </div>
                            <br>
                            <div class="submit-section">
                                <button type="submit" class="btn btn-primary submit-btn">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Edit Salary Modal -->

        <!-- view description Modal -->
        <div class="modal custom-modal fade" id="showDescription" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-body">
                        <div class="form-header">
                            <h3>Activity Description</h3>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-btn delete-action">
                            <div class="descriptionPeragraph text-break"></div>                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- / view description Modal -->
    </div>
    <!-- /Page Wrapper -->
@section('script')
    {{-- update js --}}
    <script>
        // $(document).on('click','.userUpdate',function()
        // {
        //     var _this = $(this).parents('tr');
        //     $('#e_id').val(_this.find('.user_id').text());
        //     $('#e_name').val(_this.find('.name').text());
        //     $('#e_email').val(_this.find('.email').text());
        //     $('#e_role_name').val(_this.find('.role_name').text()).change();
        //     $('#e_position').val(_this.find('.position').text()).change();
        //     $('#e_phone_number').val(_this.find('.phone_number').text());
        //     $('#e_department').val(_this.find('.department').text());
        //     $('#e_status').val(_this.find('.status_s').text()).change();
        //     $('#e_image').val(_this.find('.avatar').data('avatar'));
        // });
    </script>

    {{-- delete js --}}
    <script>
        $(document).on('click', '.view-description', function() {
            var _this = $(this);
            console.log(_this);
            $('.descriptionPeragraph').text(_this.attr("data-description"));
            // $('#e_avatar').val(_this.find('.avatar').data('avatar'));
        });
        
        $(".clear_search").on('click', function(){
            $('#search').val('');
            window.location.reload();  
        });
    </script>
@endsection

@endsection
