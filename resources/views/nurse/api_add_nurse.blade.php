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
                        <h3 class="page-title">Add Nurse</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('company-nurses') }}">API Nurses</a></li>
                            <li class="breadcrumb-item active">Add Nurse</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        <a href="{{route('company-nurses')}}" class="btn back-btn btn-primary"><i class="fa fa-arrow-left"></i> Back </a>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->

            {{-- message --}}
            {!! Toastr::message() !!}

            <!-- /Page Header -->
            <div class="card-top-wrap client-form-top">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab"
                            aria-controls="home" aria-selected="true">Basic Inforamation</a>
                    </li>
                </ul>
            </div>
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="card-wrap">
                            <form method="POST" id="apiAddNurse" enctype="multipart/form-data" autocomplete="off">
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel"
                                        aria-labelledby="home-tab">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="firstname">FirstName<span style="color: red">*</span></label>
                                                <input type="text" class="form-control firstname"
                                                    id="firstname" name="firstname" placeholder="Enter FirstName" value="{{old('firstname')}}">
                                                
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="lastname">LastName<span style="color: red">*</span></label>
                                                <input type="text" class="form-control lastname"
                                                    id="lastName" name="lastname" placeholder="Enter LastName" value="{{old('lastname')}}">
                                            </div>
                                            
                                        </div>
                                        <div class="form-row">                                    
                                            <div class="form-group col-md-6">
                                                <label for="Email">Email<span style="color: red">*</span></label>
                                                <input type="email" class="form-control email"
                                                    id="userEmail" name="email" placeholder="Enter Email" value="{{old('email')}}">
                                                
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="hiredate">Hire Date<span style="color: red">*</span></label>
                                                <input type="date" class="form-control hiredate" id="hireDate" name="hireDate"
                                                    placeholder="Select Date" value="{{old('hireDate')}}">
                                            </div>
                                        </div>
                                        <div class="form-row">                                            
                                            <div class="form-group col-md-6">
                                                <label for="city">City<span style="color: red">*</span></label>
                                                <input type="text" class="form-control city" id="userCity" name="city"
                                                    placeholder="Enter City" value="{{old('city')}}">
                                            </div>
                                            
                                        </div>

                                    </div>
                                    
                                </div>
                                <button id="changetabbutton" class="btn btn-custom">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Page Content -->

    </div>
    <!-- /Page Wrapper -->
@section('script')
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.1.62/jquery.inputmask.bundle.js"></script>
    <script type="text/javascript">

        $(document).ready(function() {

            $('#changetabbutton').click(function() {

                $('#apiAddNurse').validate({
                    rules: {
                        firstname: {
                            required: true,
                        },
                        lastname: {
                            required: true,
                        },
                        email: {
                            required: true,
                            email: true
                        },
                        city: {
                            required: true,
                        },
                        hireDate: {
                            required: true,
                        }
                    },
                    messages: {
                        firstname: "Please enter nurse firstname",
                        lastname: "Please enter nurse lastname",
                        city: "Please enter nurse City",
                        hireDate: "Please select date",
                        email: {
                            required: "Please enter nurse email",
                            email: 'Please enter valid email',
                        }
                    },
                    submitHandler: function() {
                        $('#changetabbutton').prop('disabled', true);
                        
                        let firstname = $(".firstname").val();
                        let lastname = $(".lastname").val();
                        let email = $(".email").val();
                        let city = $(".city").val();
                        let hiredate = handleHireDateFormat($(".hiredate").val());
                        let company = 'training';

                        let formdata = new FormData();
                        formdata.append('_token', "{{ csrf_token() }}");
                        formdata.append('firstname', firstname);
                        formdata.append('lastname', lastname);
                        formdata.append('email', email);
                        formdata.append('city', city);
                        formdata.append('hiredate', hiredate);
                        formdata.append('company', company);
                        
                        $.ajax({
                            type: 'POST',
                            url: "{{ route('company-nurses-create') }}",
                            processData: false,
                            contentType: false,
                            data: formdata,
                            success: function(res) {
                                console.log(res);
                                if (res.status == 1) {
                                    toastr.success(res.message);
                                    $('.firstname').val('');
                                    $('.lastname').val('');
                                    $('.email').val('');
                                    $('.city').val('');
                                    $('.hiredate').val('');
                                    $('#changetabbutton').prop('disabled', false);
                                } else {
                                    toastr.error(res.message);
                                }
                            }
                        });
                    }
                });
            });

            function handleHireDateFormat(date) {
                const dateObject = new Date(date);

                // Set time to midnight (00:00:00.000)
                dateObject.setUTCHours(0);
                dateObject.setUTCMinutes(0);
                dateObject.setUTCSeconds(0);
                dateObject.setUTCMilliseconds(0);

                // Convert to ISO 8601 format
                const isoDateString = dateObject.toISOString();

                return isoDateString;
            }
        });
    </script>

@endsection
@endsection
