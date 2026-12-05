@extends('layouts.base')

@section('title', 'Admin Login - Agritrade Hub')

@section('content')
<main>
    <!-- slider start -->
    <div class="row" id="about">
        <div class="col-sm-12" style="background-color:#0e22079a;">
            <div style="width: 230px; background-color:#f8f6f155; border-radius: 50px; margin-top: 120px;"
                class="py-3 px-5 text-light mx-auto"><a href="{{ url('/') }}"
                    style="text-decoration: none; color: #ffffff;">Home</a>&nbsp;&nbsp;/&nbsp;&nbsp;Admin
            </div>
            <div class="display-4 fw-bold text-center text-light">
                Agritrade Hub
            </div>
        </div>
    </div>
    <!-- slider end -->

    <!-- login start -->
    <div class="row">
        <div class="col-sm-12" style="background-color:#f8f6f1;">
            <div class="row">
                <div class="col-sm-9 mx-auto py-5 border rounded-5"
                    style="margin-top: 150px; margin-bottom: 150px; background-color: #0e2207;">
                    <div class="row">
                        <div class="col-sm-12">
                            <span class="display-1 text-light ps-5 fw-semibold">
                                LOGIN
                            </span>
                            <span class="text-light pb-5 fs-1">Admin</span>
                            <p class="text-light ms-5 pb-5">Log in to explore your favorite natural vinegar & jaggery products</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            @if(session('msg'))
                                <div class="alert alert-warning alert-dismissible fade show ms-5"
                                    style="width: 500px;" role="alert">
                                    <span>{{ session('msg') }}</span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif

                            <form class="ms-5 text-light" action="{{ url('/AdminLogin') }}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="exampleInputEmail1" class="form-label h4">Email address</label>
                                    <input type="email" name="email" required class="form-control p-3 ps-4" id="exampleInputEmail1"
                                        placeholder="abc123@gmail.com">
                                    <div id="emailHelp" class="form-text text-light">We'll never share your email with anyone else.</div>
                                </div>
                                <div class="mb-3">
                                    <label for="exampleInputPassword1" class="form-label h4">Password</label>
                                    <input type="password" name="password" required class="form-control ps-4 p-3" placeholder="Password"
                                        id="exampleInputPassword1">
                                </div>
                                <button type="submit" class="btn fw-bold text-light w-100 mt-4"
                                    style="background-color: #f8a01d;">Sign in</button>
                                <p class="text-center mt-4">or register with</p>
                                <div class="row">
                                    <div class="col-4">
                                        <button type="button" class="btn btn-outline-light rounded-5 w-100"><i class="fa-brands fa-google"></i></button>
                                    </div>
                                    <div class="col-4">
                                        <button type="button" class="btn btn-outline-light rounded-5 w-100"><i class="fa-brands fa-github-alt"></i></button>
                                    </div>
                                    <div class="col-4">
                                        <button type="button" class="btn btn-outline-light rounded-5 w-100"><i class="fa-brands fa-facebook-f"></i></button>
                                    </div>
                                </div>
                                <p class="text-center text-light pt-5 pb-4">Don't have an account yet?&nbsp;&nbsp;
                                    <a class="fw-bold" href="{{ url('/MerchantRegistration') }}" style="text-decoration: none; color: white;">Register for free</a>
                                </p>
                            </form>
                        </div>
                        <div class="col-sm-6 text-center">
                            <img src="{{ asset('images/15.png') }}" alt="" style="width: 350px; margin-top: -70px;">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- login end -->
</main>
@endsection
