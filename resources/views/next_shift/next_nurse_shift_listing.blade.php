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
                        <h3 class="page-title">Next Shifts</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ redirect()->back() }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Next Shifts</li>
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
                                        <th>User Name</th>
                                        <th>Shift Type</th>
                                        <th>Nurse Position Name</th>
                                        {{-- <th>Description</th> --}}
                                        <th>Status</th>
                                        <th>Shift Date</th>

                                    </tr>
                                </thead>
                                <tbody>
                                        @php
                                            $index = 1;
                                        @endphp
                                    @foreach ($next_nurse_shift as $shift) 
                                        @php
                                            $date = new DateTime($shift->shift_date);
                                            $result = $date->format('m/d/Y');    
                                        @endphp
                                        <tr>
                                            <td> {{ $index++ }} </td>
                                            <td>
                                                <h2>{{ $shift->user_name ?? "" }} </h2>
                                            </td>
                                            <td>{{ $shift->shift_id ?? "" }}</td>                                        
                                            {{-- <td> <button class="btn btn-primary view-description" data-description="{{$shift->description}}" data-toggle="modal" data-target="#showDescription"> View </button> </td> --}}
                                            <td>  {{$shift->nurses_position_name ?? ""}} </td>
                                            <td>{{ $shift->status ?? "" }} </td>
                                            <td> {{ $result ?? "" }} </td>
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
