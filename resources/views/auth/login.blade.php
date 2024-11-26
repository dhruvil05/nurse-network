@extends('layouts.app')
@section('content')
    <div class="main-wrapper">
        <div class="account-content p-0">
            <!-- <a href="{{ route('form/job/list') }}" class="btn btn-primary apply-btn">Apply Job</a> -->
            <div class="container">
                <!-- Account Logo -->
                <!-- <div class="account-logo"> -->
                    <!-- <a href="index.html"><img src="{{ URL::to('assets/img/logo2.png') }}" alt="Soeng Souy"></a> -->
                    <!-- <a href="#"><img src="/shift_demo/assets/img/tnn-nurse_logo.png" alt="Site Logo"></a>
                </div> -->
                {{-- message --}}
                {!! Toastr::message() !!}
                <!-- /Account Logo -->
               <!--  <div class="account-box">
                        <div class="account-wrapper">
                            <h3 class="account-title">Login</h3>
                            <p class="account-subtitle">Access to our dashboard</p> -->
                            <!-- Account Form -->
                           <!--  <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Enter email">
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col">
                                            <label>Password</label>
                                        </div>
                                    </div>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Enter Password">
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group">
                                    <div class="row">
                                        <div class="col">
                                            <label></label>
                                        </div>
                                        <div class="col-auto">
                                            <a class="text-muted" href="{{ route('forget-password') }}">
                                                Forgot password?
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group text-center">
                                    <button class="btn btn-primary account-btn" type="submit">Login</button>
                                </div> -->
                                <!-- <div class="account-footer">
                                    <p>Don't have an account yet? <a href="{{ route('register') }}">Register</a></p>
                                </div> -->
                            <!-- </form> -->
                            <!-- /Account Form -->
                        <!-- </div>
                </div> -->
            </div>
        </div>
    </div>
    <section class="login_page">
        <div class="container-fluid p-0">
            <div class="row m-0 align-items-center">
                <div class="col col-12 col-lg-5 order-1 order-lg-0 p-0">
                    <div class="login_left_side">
                        <div class="login-page-img text-center">
                            <img src="{{ URL::to('assets/images/login-page-nurse-img.png') }}" alt="">
                        </div>
                        <ul class="icon-list">
                            <li>Hospital Staffing <p>All areas and all specialty are available such as medical centers, rehab hospitals and specialty hospitals.</p></li>
                            <li>Home Care Agencies<p>Hospice, Home Care/ Private Duty, Nursing Homes, skilled and unskilled-assisted living.</p></li>
                        </ul>
                    </div>
                </div>
                <div class="col col-12 col-lg-7 p-0">
                    <div class="login_right_side">
                        <div class="site_logo text-center mb-4 mt-3">
                            <img src="{{ URL::to('assets/img/tnn-nurse_logo.png') }}" alt="Site Logo">
                        </div>
                        <div class="account-box">
                            <div class="account-wrapper">
                                <h3 class="account-title">Login</h3>
                                <p class="account-subtitle">Access to our dashboard</p>
                                <!-- Account Form -->
                                <form method="POST" action="{{ route('login') }}">
                                    @csrf
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="Enter email">
                                        @error('email')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col">
                                                <label>Password</label>
                                            </div>
                                        </div>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Enter Password">
                                        @error('password')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col">
                                                <label></label>
                                            </div>
                                            <div class="col-auto">
                                                <a class="text-muted" href="{{ route('forget-password') }}">
                                                    Forgot password?
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group text-center">
                                        <button class="btn btn-primary account-btn" type="submit">Login</button>
                                    </div>
                                    <!-- <div class="account-footer">
                                        <p>Don't have an account yet? <a href="{{ route('register') }}">Register</a></p>
                                    </div> -->
                                </form>
                                <!-- /Account Form -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
