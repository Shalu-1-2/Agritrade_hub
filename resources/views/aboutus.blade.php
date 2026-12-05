@extends('layouts.base')

@section('title', 'About Us - Agritrade Hub')

@section('content')
    <main>
        <!-- slider start -->
        <div class="row">
            <div class="col-sm-12 p-0" style="background-color:#0e22079a;">
                <video autoplay muted loop class="d-block w-100">
                    <source src="{{ asset('video/2.mp4') }}" type="video/mp4">
                </video>
            </div>
        </div>
        <!-- slider end -->

        <!-- About Us start -->
        <div class="row" style="background-color:#f8f6f1;">
            <div class="col-sm-10 mx-auto my-5">
                <div class="row my-5">
                    <div class="col-sm-6">
                        <h1 class="mb-4"><b>Who We Are</b></h1>
                        <p style="text-align: justify;">
                            <b>AgriTrade Hub</b> is a powerful platform built to bridge the gap between hardworking
                            farmers and dedicated merchants. Our goal is to create a transparent and efficient agricultural
                            trading ecosystem that empowers both parties by simplifying the process of buying and selling
                            agriculture products online.
                        </p>
                        <p style="text-align: justify;">
                            Founded by a team of passionate developers and agriculture enthusiasts. <br>
                            Agritrade hub leverages the power of technology to solve real-life problems in the
                            agri-business sector.
                        </p>
                        <p style="text-align: justify;">
                            Founded by a team of passionate developers and agriculture enthusiasts. <br>
                            Agritrade hub leverages the power of technology to solve real-life problems in the
                            agri-business sector.
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <img src="{{ asset('images/former-2.png') }}" alt="" class="img-fluid">
                    </div>
                </div>
            </div>
        </div>
        <!--logo start-->
        <div class="row" style="background-color:#f8f6f1;">
            <div class="col-sm-8 mx-auto">
                <div class="row my-5">
                    <div class="col-sm-3 mx-auto">
                        <img src="{{ asset('images/22.png') }}">
                    </div>
                    <div class="col-sm-3 mx-auto">
                        <img src="{{ asset('images/23.png') }}">
                    </div>
                    <div class="col-sm-3 mx-auto">
                        <img src="{{ asset('images/24.png') }}">
                    </div>
                    <div class="col-sm-3 mx-auto">
                        <img src="{{ asset('images/25.png') }}">
                    </div>
                </div>
            </div>
        </div>
        <!--logo end-->
        <div class="row" style="background-color:#f8f6f1;">
            <div class="col-sm-10 mx-auto my-5">
                <div class="row" style="margin-top: 50px; margin-bottom: 50px;">
                    <div class="col-sm-6">
                        <div class="card" data-aos="fade-up" data-aos-anchor-placement="bottom-center"
                            style="border-left: 5px solid #0e2207; height: 200px;">
                            <h3 class="ms-5 mt-4"><b>🌱Our Mission</b></h3>
                            <p class="ms-5 mb-3 mt-2 zoom-in">
                                To empower farmers by giving them direct access to genuine merchants and fair trade
                                opportunities while ensuring merchants get quality products at the best prices.
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="card" data-aos="fade-up" data-aos-anchor-placement="bottom-center"
                            style="border-left: 5px solid #0e2207; height: 200px;">
                            <h3 class="ms-5 mt-3"><b>🚜 What we Offer</b></h3>
                            <ul class="ms-5 mb-3">
                                <li>Secure Farmer and Merchant Registration</li>
                                <li>Live Product Listings</li>
                                <li>Dynamic Product Categories</li>
                                <li>Order Tracking System</li>
                                <li>Easy-to-use Dashboard for All Users</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- About Us end -->
    </main>
@endsection