@extends('layouts.base')

@section('title', 'Contact Us - Agritrade Hub')

@section('content')
<main>
    <!-- slider start -->
    <div class="row" id="about">
        <div class="col-sm-12" style="background-color:#0e22079a;">
            <div style="width: 230px; background-color:#f8f6f155; border-radius: 50px; margin-top: 120px;"
                class="py-3 px-5 text-light mx-auto">
                <a href="{{ url('/') }}" style="text-decoration: none; color: #ffffff;">Home</a>&nbsp;&nbsp;/&nbsp;&nbsp;Contact
            </div>
            <div class="display-4 fw-bold text-center text-light">
                Agritrade Hub
            </div>
        </div>
    </div>
    <!-- slider end -->

    <!-- contact start -->
    <div class="row">
        <div class="col-sm-10 mx-auto mt-5 mb-5">
            <div class="row my-5">
                <div class="col-sm-4 mb-5">
                    <h5 style="color: #1f6306;">Contact Now</h5>
                    <h1>GET IN TOUCH NOW</h1>
                    <div class="row py-4">
                        <div class="col-sm-2">
                            <i class="fa-solid fa-phone p-3"
                                style="background-color:#1f6306; color: white; width: 50px; border-radius: 50%;"></i>
                        </div>
                        <div class="col-sm-10">
                            <span class="fs-6 fw-semibold" style="color: grey;">Have questions ?</span>
                            <br><span class="fw-bold h5">+91 9876543210</span>
                        </div>
                    </div>
                    <div class="row py-4">
                        <div class="col-sm-2">
                            <i class="fa-solid fa-envelope p-3"
                                style="background-color:#1f6306; color: white; width: 50px; border-radius: 50%;"></i>
                        </div>
                        <div class="col-sm-10">
                            <span class="fs-6 fw-semibold" style="color: grey;">Write Email</span>
                            <br><span class="fw-bold h5">info@agritradehub.com</span>
                        </div>
                    </div>
                    <div class="row py-4">
                        <div class="col-sm-2">
                            <i class="fa-solid fa-location-dot p-3"
                                style="background-color:#1f6306; color: white; width: 50px; border-radius: 50%;"></i>
                        </div>
                        <div class="col-sm-10">
                            <span class="fs-6 fw-semibold" style="color: grey;">Visit Now</span>
                            <br><span class="fw-bold h5">Jankipuram, Lucknow Uttar Pradesh, 226021</span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-8" style="border-radius: 10px; background-color: #f8f6f1;">
                    @if(session('msg'))
                        <div class="alert alert-success alert-dismissible fade show mt-3 mx-4" role="alert">
                            {{ session('msg') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form method="post" action="{{ url('/ContactUs') }}">
                        @csrf
                        <div class="row">
                            <div class="col-sm-10 mx-auto">
                                <div class="row" style="margin-top: 50px;">
                                    <div class="col">
                                        <input type="text" name="name" class="form-control border-0 rounded-3 px-4"
                                            style="height: 60px;" placeholder="Your Name" aria-label="First name" required>
                                    </div>
                                    <div class="col">
                                        <input type="email" name="email" class="form-control border-0 rounded-3 px-4"
                                            style="height: 60px;" placeholder="Email Address" aria-label="Email" required>
                                    </div>
                                </div>
                                <div class="row mt-4">
                                    <div class="col">
                                        <input type="text" name="contactNo" class="form-control border-0 rounded-3 px-4"
                                            style="height: 60px;" placeholder="Phone" aria-label="Phone" required>
                                    </div>
                                    <div class="col">
                                        <input type="text" name="subject" class="form-control border-0 rounded-3 px-4"
                                            style="height: 60px;" placeholder="Subject" aria-label="Subject">
                                    </div>
                                </div>
                                <div class="form-floating mt-4">
                                    <textarea class="form-control border-0 rounded-3" name="message" placeholder="Leave a comment here"
                                        id="floatingTextarea2" style="height: 100px"></textarea>
                                    <label for="floatingTextarea2" class="px-4">Comments</label>
                                </div>
                                <div class="row mt-4">
                                    <div class="col-sm-3"></div>
                                    <div class="col-sm-6">
                                        <button type="submit"
                                            class="btn btn-dark border-0 btn-lg rounded-5 w-75 ms-5 fw-bold"
                                            style="height: 60px;">Send a message</button>
                                    </div>
                                    <div class="col-sm-3"></div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- contact end -->
</main>
@endsection
