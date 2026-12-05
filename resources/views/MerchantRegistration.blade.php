@extends('layouts.base')

@section('title', 'Merchant Registration - Agritrade Hub')

@section('content')
<main>
    <!-- slider start -->
    <div class="row" id="aboutR">
        <div class="col-sm-12" style="background-color:#0e22079a;">
            <div style="width: 230px; background-color:#f8f6f155; border-radius: 50px; margin-top: 120px;"
                class="py-3 px-5 text-light mx-auto"><a href="{{ url('/') }}"
                    style="text-decoration: none; color: #ffffff;">Home</a>&nbsp;&nbsp;/&nbsp;&nbsp;Registration
            </div>
            <div class="display-4 fw-bold text-center text-light">
                Agritrade Hub
            </div>
        </div>
    </div>
    <!-- slider end -->

    <!-- register start -->
    <div class="row">
        <div class="col-sm-12" style="background-color:#f8f2e5;">
            <div class="row">
                <div class="col-sm-9 mx-auto py-5 border rounded-5"
                    style="margin-top: 150px; margin-bottom: 150px; background-color: #0e2207;">
                    <div class="row">
                        <div class="col-sm-6"></div>
                        <div class="col-sm-6">
                            <div class="display-1 text-light ps-5">
                                Registration
                            </div>
                            <p class="text-light ms-2 pb-5">Log in to explore your favorite natural vinegar & jaggery products</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6 text-center">
                            <img src="{{ asset('images/13.png') }}" alt="" class="w-85" style="margin-top:-90px;">
                        </div>
                        <div class="col-sm-6">
                            @if(session('msg'))
                                <div class="alert alert-warning alert-dismissible fade show me-5" role="alert">
                                    <span>{{ session('msg') }}</span>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            <form method="post" action="{{ url('/MerchantRegistration') }}">
                                @csrf
                                <div class="row me-5">
                                    <div class="col-sm-6 mb-4">
                                        <input name="name" type="text" placeholder="Your Name"
                                            required class="form-control border-0 p-4" style="height: 60px;" />
                                    </div>
                                    <div class="col-sm-6 mb-4">
                                        <input name="email" type="email"
                                            class="form-control border-0 p-4" placeholder="Your UserId (email)"
                                            required style="height: 60px;" />
                                    </div>
                                    <div class="col-sm-6 mb-4">
                                        <input name="password" type="password"
                                            class="form-control border-0 p-4" placeholder="Password"
                                            required style="height: 60px;" />
                                    </div>
                                    <div class="col-sm-6 mb-4">
                                        <input name="contactNumber" type="text" maxlength="10"
                                            class="form-control border-0 p-4" placeholder="Your Contact Number"
                                            required style="height: 60px;" />
                                    </div>
                                    <div class="col-sm-6 mb-4">
                                        <input name="aadharNumber" type="text"
                                            class="form-control border-0 p-4" placeholder="Your Aadhar Number"
                                            required style="height: 60px;" maxlength="12" />
                                    </div>
                                    <div class="col-sm-6 mb-4">
                                        <input name="panCard" type="text"
                                            class="form-control border-0 p-4" placeholder="Your PANCARD Number"
                                            required style="height: 60px;" />
                                    </div>
                                    <div class="col-sm-12">
                                        <textarea name="address" style="height: 90px;"
                                            class="form-control border-0 p-4" placeholder="Permanent Address"
                                            required></textarea>
                                    </div>
                                    <div class="col-sm-12 mt-4 text-center">
                                        <button type="submit"
                                            class="btn btn-success px-5 w-50 rounded-4 fw-bold fs-4">Register</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- register end -->
</main>
@endsection
