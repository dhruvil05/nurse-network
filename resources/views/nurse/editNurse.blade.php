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
                        <h3 class="page-title">Edit Nurse</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('nurses') }}">Nurses</a></li>
                            <li class="breadcrumb-item active">Edit Nurse</li>
                        </ul>
                    </div>
                    <div class="col-auto float-right ml-auto">
                        <a href="{{route('nurses')}}" class="btn back-btn btn-primary"><i class="fa fa-arrow-left"></i> Back </a>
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
                    <li class="nav-item">
                        <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab"
                            aria-controls="profile" aria-selected="false">Document</a>
                    </li>
                </ul>
            </div>
            <div class="scroll-wrap">
                <div class="row">
                    <div class="col-md-12 scroll-table">
                        <div class="card-wrap">
                            <form action="{{ route('edit-nurse-post', ['id' => $nurse['user']['id']]) }}" method="POST"
                                id="editNurseForm" enctype="multipart/form-data" autocomplete="off">
                                @csrf
                                <div class="tab-content" id="myTabContent">
                                    <div class="tab-pane fade show active" id="home" role="tabpanel"
                                        aria-labelledby="home-tab">
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="name">Name<span style="color: red">*</span></label>
                                                <input type="text" class="form-control" placeholder="Enter Name"
                                                    value="{{ $nurse['user']['name'] ?? '' }}" id="userName" name="name">
                                                @error('name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                            {{-- <div class="form-group col-md-6">
                                                <label for="policy number">Insurance Policy Number</label>
                                                <input type="number" class="form-control" id="insurance_policy_number"
                                                    name="insurance_policy_number" placeholder="Enter Policy Number"
                                                    value="{{ $nurse['insurance_policy_number'] ?? '' }}">
                                            </div> --}}
                                            <div class="form-group col-md-6">
                                                <label for="Email">Email<span style="color: red">*</span></label>
                                                <input type="email" class="form-control" placeholder="Enter Email" name="email"
                                                    value="{{ $nurse['user']['email'] ?? '' }}" readonly>
                                                @error('email')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="form-row">                                            
                                            <div class="form-group col-md-6">
                                                <label for="agreement">Agreement</label>
                                                <input type="text" class="form-control" id="agreement" name="agreement"
                                                    placeholder="Enter Agreement" value="{{ $nurse['agreement'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label for="Contact">Contact<span style="color: red">*</span></label>
                                                <input type="text" class="form-control" id="userContact" name="phone_number"
                                                    placeholder="Enter Contact" value="{{ $nurse['user']['phone_number'] ?? '' }}">
                                            </div>
                                            <div class="form-group col-md-3">
                                                @php
                                                    $getDate = new DateTime($nurse['user']['join_date']);
                                                    $date = date_format($getDate, 'Y-m-d');

                                                    $DateOfBirth = new \DateTime($nurse['user']['date_of_birth']);
                                                    $DOB = $DateOfBirth->format('Y-m-d');
                                                @endphp
                                                <label for="date">Date<span style="color: red">*</span></label>
                                                <input type="date" class="form-control" id="joinDate" name="join_date"
                                                    placeholder="Enter Date" value="{{ $date ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="form-row">                                            
                                            <div class="form-group col-md-6">
                                                <label for="Location">Location<span style="color: red">*</span></label>
                                                <input type="text" class="form-control" id="userLocation" name="location"
                                                    placeholder="Enter Address" value="{{ $nurse['location'] ?? '' }}">
                                            </div>

                                            {{-- <div class="form-group col-md-6">
                                                <label for="Gender">Gender<span style="color: red">*</span></label>
                                                <select name="gender" id="gender" class="form-control">
                                                    <option disabled="disabled" selected>Select Gender</option>
                                                    <option value="Male" {{ $nurse['user']['gender'] == "Male" ? 'selected' : '' }}>Male</option>
                                                    <option value="Female" {{ $nurse['user']['gender'] == "Female" ? 'selected' : '' }}>Female</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="date">Date Of Birth<span style="color: red">*</span></label>
                                                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                                    placeholder="Enter Date Of Birth" value="{{ $DOB ?? '' }}">
                                            </div> --}}
                                            <div class="form-group col-md-6">
                                                <label for="policy number">Nurse Position<span style="color: red">*</span></label>
                                                <select class="form-control" name="nurse_position" id="nursePosition">
                                                    <option value="">Select</option>
                                                    @foreach ($positions as $key => $position)
                                                        <option value="{{ $position->id }}"
                                                            @php
                                                            if ($nurse['position_id'] == $position->id) {
                                                                        echo 'selected';
                                                                    }else{
                                                                        echo '';
                                                                    } @endphp>
                                                            {{ $position->position_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row align-items-end">                                            
                                            <div class="form-group col-md-6">
                                                <label for="Profile Image" class="d-none d-md-block" style="opacity: 0;">Profile Image</label>
                                                <div class="input-group">
                                                    <div class="input-group-prepend">
                                                        <span class="input-group-text">Profile Image</span>
                                                        <img src="{{ asset('public/' . $nurse['user']['avatar']) }}" alt=""
                                                            height="44px;">
                                                    </div>
                                                    <div class="custom-file">
                                                        <input type="file" class="custom-file-input" id="ProfileImage"
                                                            name="image">
                                                        <label class="custom-file-label" for="Profile Image">Choose File</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="policy number">Lorem Ipsum</label>
                                                <input type="text" class="form-control" id="" name=""
                                                    placeholder="Lorem Ipsum" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="policy number">Lorem Ipsum</label>
                                                <input type="text" class="form-control" id="" name=""
                                                    placeholder="Lorem Ipsum" readonly>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-6">
                                                <label for="policy number">Lorem Ipsum</label>
                                                <input type="text" class="form-control" id="" name=""
                                                    placeholder="Lorem Ipsum" readonly>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label for="policy number">Lorem Ipsum</label>
                                                <input type="text" class="form-control" id="" name=""
                                                    placeholder="Lorem Ipsum" readonly>
                                            </div>
                                        </div> --}}
                                    </div>
                                    <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                                        <div class="document-input">
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Certificate from nursing school</span>
                                                    <!-- <img src="{{ asset('public/' . $nurse['certificates_from_nursing_schools']) ?? '' }}" alt="" height="40px;"> -->
                                                </div>
                                                <div class="custom-file">
                                                    @if(isset($nurse['certificates_from_nursing_schools']))
                                                    <img class="NursingCertificate" src="{{ isset($nurse['certificates_from_nursing_schools']) ? asset('public/' . $nurse['certificates_from_nursing_schools']) : '' }}" alt="" height="40px;">
                                                    @else
                                                    <img  class="NursingCertificate" height="40px;">
                                                    @endif
                                                    <input type="file" class="custom-file-input" id="NursingCertificate" name="certificates_from_nursing_schools" onchange="loadFile(event,'NursingCertificate')">
                                                    <label class="custom-file-label" for="NursingCertificate"><img src="../../assets/images/attech-pin-icon.svg" alt=""></label>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Professional Certification Document</span>
                                                    
                                                </div>
                                                <div class="custom-file">
                                                    @if(isset($nurse['professional_certification_document']))
                                                    <img class="ProfessionCertificate" src="{{ isset($nurse['professional_certification_document']) ? asset('public/' . $nurse['professional_certification_document']) : '' }}" alt="" height="40px;">
                                                    @else
                                                    <img  class="ProfessionCertificate" height="40px;">
                                                    @endif
                                                   <input type="file" class="custom-file-input" id="ProfessionCertificate" name="professional_certification_document" onchange="loadFile(event,'ProfessionCertificate')">
                                                    <label class="custom-file-label" for="ProfessionCertificate"><img src="../../assets/images/attech-pin-icon.svg" alt=""></label>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Nursing license certification</span>
                                                    
                                                </div>
                                                <div class="custom-file">
                                                    @if(isset($nurse['nursing_license_certification']))
                                                    <img class="NursingLicenseCertificate" src="{{ isset($nurse['nursing_license_certification']) ? asset('public/' . $nurse['nursing_license_certification']) : '' }}" alt="" height="40px;">
                                                    @else
                                                    <img  class="NursingLicenseCertificate" height="40px;">
                                                    @endif
                                                    <input type="file" class="custom-file-input" id="NursingLicenseCertificate" name="nursing_license_certification" onchange="loadFile(event,'NursingLicenseCertificate')">
                                                    <label class="custom-file-label" for="NursingLicenseCertificate"><img src="../../assets/images/attech-pin-icon.svg" alt=""></label>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Driving License</span>
                                                    
                                                </div>
                                                <div class="custom-file">
                                                    @if(isset($nurse['driving_licence']))
                                                    <img class="DrivingLicense" src="{{ isset($nurse['driving_licence']) ? asset('public/' . $nurse['driving_licence']) : '' }}" alt="" height="40px;">
                                                    @else
                                                    <img  class="DrivingLicense" height="40px;">
                                                    @endif
                                                    <input type="file" class="custom-file-input" id="DrivingLicense" name="driving_licence" onchange="loadFile(event,'DrivingLicense')">
                                                    <label class="custom-file-label" for="DrivingLicense"><img src="../../assets/images/attech-pin-icon.svg" alt=""></label>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Passport</span>
                                                    
                                                </div>
                                                <div class="custom-file">
                                                    @if(isset($nurse['passport']))
                                                    <img class="Passport" src="{{ isset($nurse['passport']) ? asset('public/' . $nurse['passport']) : '' }}" alt="" height="40px;">
                                                    @else
                                                    <img  class="Passport" height="40px;">
                                                    @endif
                                                    <input type="file" class="custom-file-input" id="Passport" name="passport" onchange="loadFile(event,'Passport')">
                                                    <label class="custom-file-label" for="Passport"><img src="../../assets/images/attech-pin-icon.svg" alt=""></label>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Immunization Record</span>
                                                    
                                                </div>
                                                <div class="custom-file">
                                                    @if(isset($nurse['immunization_records']))
                                                    <img class="ImmunizationRecord" src="{{ isset($nurse['immunization_records']) ? asset('public/' . $nurse['immunization_records']) : '' }}" alt="" height="40px;">
                                                    @else
                                                    <img  class="ImmunizationRecord" height="40px;">
                                                    @endif
                                                    <input type="file" class="custom-file-input" id="ImmunizationRecord" name="immunization_records" onchange="loadFile(event,'ImmunizationRecord')">
                                                    <label class="custom-file-label" for="ImmunizationRecord"><img src="../../assets/images/attech-pin-icon.svg" alt=""></label>
                                                </div>
                                            </div>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text">Work Contract Agreement</span>
                                                    
                                                </div>
                                                <div class="custom-file">
                                                    @if(isset($nurse['work_contract_aggrement']))
                                                    <img class="WorkContractAgreement" src="{{ isset($nurse['work_contract_aggrement']) ? asset('public/' . $nurse['work_contract_aggrement']) : '' }}" alt="" height="40px;">
                                                    @else
                                                    <img  class="WorkContractAgreement" height="40px;">
                                                    @endif
                                                    <input type="file" class="custom-file-input" id="WorkContractAgreement" name="work_contract_aggrement" onchange="loadFile(event,'WorkContractAgreement')">
                                                    <label class="custom-file-label" for="WorkContractAgreement"><img src="../../assets/images/attech-pin-icon.svg" alt=""></label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" id="changetabbutton" class="btn btn-custom">Next</button>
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
    <script type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/3.1.62/jquery.inputmask.bundle.js"></script>

    <script type="text/javascript">

        // display image preview
       function loadFile (e,cls) {
            file = e.target.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function (event) {
                    $("."+cls)
                        .attr("src", event.target.result);
                };
                reader.readAsDataURL(file);
            }
        }
        $(document).ready(function() {

            // var today = new Date();
            // var maxDate = new Date(today.getFullYear() - 15, today.getMonth(), today.getDate());
            // var formattedMaxDate = maxDate.toISOString().split('T')[0];
            // document.getElementById('date_of_birth').setAttribute('max', formattedMaxDate);

            jQuery("#userContact").keyup(function(e) {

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

            jQuery('#userContact').inputmask({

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
            
            $('#changetabbutton').click(function() {
                
                $.validator.addMethod("birthdateValidation", function(value, element) {
                    var selectedDate = new Date(value);
                    var maxDate = new Date();
                    maxDate.setFullYear(maxDate.getFullYear() - 15);
                    return selectedDate <= maxDate;

                }, "Please select a date from at least 15 years ago.");

                var basicstep = false;
                $('#editNurseForm').validate({ 
                    rules: {
                        name: {
                            required: true,
                        },
                        phone_number: {
                            required: true,
                            matches: true,
                        },
                        location: {
                            required: true,
                        },
                        nurse_position: {
                            required: true,
                        },
                        join_date: {
                            required: true,
                        }
                    },
                    messages: {
                        name: "Please enter nurse name",
                        location: "Please enter nurse location",
                        nurse_position: "Please select nurse position",
                        join_date: "Please select date",
                        phone_number: {
                            required: "Please enter nurse contact"
                        }
                    },
                    submitHandler: function() {
                        if ($('#myTab #profile-tab').hasClass("active")) {
                            if (basicstep === true) {

                                form.submit();
                            } else {

                                $('#myTab a[href="#home"]').tab('show');
                                $('#changetabbutton').text('Next');
                                toastr.error('Please fill all required fields')
                            }
                        } else {

                            $('#myTab a[href="#profile"]').tab('show');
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
