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
                        <li class="breadcrumb-item"><a href="{{ route('company/client') }}">Client</a></li>
                        <li class="breadcrumb-item active">Edit Client</li>
                    </ul>
                </div>
                <div class="col-auto float-right ml-auto">
                    <a href="{{ route('company/client') }}" class="btn add-btn"><i class="fa fa-arrow-left"></i> Back</a>
                </div>
            </div>
        </div>
        {{-- <div class="card-top-wrap client-form-top">
            <ul class="nav nav-tabs" id="myTab" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">Basic Inforamation</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="advance-tab" data-toggle="tab" href="#advance" role="tab" aria-controls="advance" aria-selected="false">Advance Inforamation</a>
                </li>
            </ul>
        </div> --}}
        <div class="scroll-wrap">
            <div class="row">
                <div class="col-12 scroll-table">
                    <div class="card-wrap">
                        <form action="{{ route('company/client/update',['id' => $client['ClientID']]) }}" method="POST" enctype="multipart/form-data" id="client_form" autocomplete="off">
                            @csrf
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Client Code <span style="color: red">*</span></label>
                                                <input class="form-control @error('Code') is-invalid @enderror" type="text" id="" name="Code" value="{{ $client['Code'] ?? "" }}" placeholder="Enter Client Code">
                                                @error('Code')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>

                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>Client Name <span style="color: red">*</span></label>
                                                <input class="form-control @error('Name') is-invalid @enderror" type="text" id="" name="Name" value="{{ $client['Name'] ?? "" }}" placeholder="Enter Client Name">
                                                @error('Name')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <label>City <span style="color: red">*</span></label>
                                                <input class="form-control @error('City') is-invalid @enderror" type="text" id="City" name="City" value="{{ $client['City'] ?? "" }}" placeholder="Enter City">
                                                @error('City')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-6">
                                            <div class="form-group">
                                                <?php $addedDate = explode('T', $client['ClientAddedDate'])[0]; ?>
                                                <label>Client Added Date <span style="color: red">*</span></label>
                                                <input class="form-control @error('ClientAddedDate') is-invalid @enderror" type="date" id="" name="ClientAddedDate" value="{{ $addedDate ?? "" }}">
                                                @error('ClientAddedDate')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="ClientStatusID" value="{{ $client['ClientStatusID'] ?? "" }}">
                                    <input type="hidden" name="statusCode" value="{{ $client['ClientStatus']['Code'] ?? "" }}">
                                    <input type="hidden" name="statusDescription" value="{{ $client['ClientStatus']['Description'] ?? "" }}">
                                    <input type="hidden" name="statusActive" value="{{ $client['ClientStatus']['Active'] ?? "" }}">
                                </div>
                            </div>
                            <button type="submit" id="submit" class="btn btn-custom">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Page Wrapper -->
@section('script')

<script type="text/javascript">

    $('#submit').click(function() {
        $('#client_form').validate({
                rules: {
                    Code: 'required',
                    Name: 'required',
                    City: 'required',
                    ClientAddedDate: 'required',
                },
                messages: {
                    Code: 'Please enter your client code',
                    Name: 'Please enter your client name',
                    City: 'Please enter your city',
                    ClientAddedDate: 'Please enter your date',
                },
                submitHandler: function() {
                    $('#client_form').submit();
                }
            });
       
    });
</script>
@endsection

@endsection