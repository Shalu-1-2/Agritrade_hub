@extends('layouts.base')

@section('title', 'Our Services - Agritrade Hub')

@section('content')
    <main>
        <!-- slider start -->
        <div class="row" id="about">
            <div class="col-sm-12" style="background-color:#0e22079a;">
                <div style="width: 230px; background-color:#f8f6f155; border-radius: 50px; margin-top: 120px;"
                    class="py-3 px-5 text-light mx-auto"><a href="{{ url('/') }}"
                        style="text-decoration: none; color: #ffffff;">Home</a>&nbsp;&nbsp;/&nbsp;&nbsp;Services
                </div>
                <div class="display-4 fw-bold text-center text-light">
                    Agritrade Hub
                </div>
            </div>
        </div>
        <!-- slider end -->

        <!-- About Us start -->
        <div class="row" style="background-color:#f8f6f1;">
            <div class="col-sm-10 mx-auto my-5">
                <h1 class="text-center"><b>What we Offer</b></h1>
                <h5 class="text-center">Explore the key features and services of AgriTrade Hub</h5>
                <div class="row my-5 g-4">
                    <div class="col-sm-4">
                        <div class="card service-card h-100">
                            <div class="service-icon mx-auto">🤝</div>
                            <div class="card-body text-center">
                                <h5><b>Direct Farmer to Merchant Trading</b></h5>
                                <p class="px-3">Eliminate middlemen and get fair prices by connecting directly with
                                    verified merchants.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card service-card h-100">
                            <div class="service-icon mx-auto">🌾</div>
                            <div class="card-body text-center">
                                <h5><b>Easy Product Listing</b></h5>
                                <p class="px-3">List your crops in minutes with name, category, price, quantity and a
                                    photo.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card service-card h-100">
                            <div class="service-icon mx-auto">💰</div>
                            <div class="card-body text-center">
                                <h5><b>Fair & Transparent Pricing</b></h5>
                                <p class="px-3">Farmers set their own rates, so merchants always see a clear and honest
                                    price.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row my-5 g-4">
                    <div class="col-sm-4">
                        <div class="card service-card h-100">
                            <div class="service-icon mx-auto">📦</div>
                            <div class="card-body text-center">
                                <h5><b>Order Management</b></h5>
                                <p class="px-3">View all your orders in one place and track completed and cancelled
                                    orders.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card service-card h-100">
                            <div class="service-icon mx-auto">📊</div>
                            <div class="card-body text-center">
                                <h5><b>Sales & Revenue Dashboard</b></h5>
                                <p class="px-3">See sold revenue, monthly earnings, stock value and your top selling
                                    product at a glance.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="card service-card h-100">
                            <div class="service-icon mx-auto">🔒</div>
                            <div class="card-body text-center">
                                <h5><b>Secure Account & Login</b></h5>
                                <p class="px-3">Separate secure logins for farmers and merchants, with profile photo and
                                    password change.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <style>
                    .service-card {
                        border: 0;
                        border-top: 4px solid #2e6b3a;
                        border-radius: 12px;
                        background: #ffffff;
                        box-shadow: 0 2px 10px rgba(30, 58, 36, .08);
                        transition: transform .2s, box-shadow .2s;
                    }

                    .service-card:hover {
                        transform: translateY(-5px);
                        box-shadow: 0 10px 24px rgba(30, 58, 36, .18);
                    }

                    .service-icon {
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        width: 90px;
                        height: 90px;
                        margin-top: 24px;
                        font-size: 42px;
                        border-radius: 50%;
                        background: #e6f2e8;
                    }

                    .service-card h5 {
                        color: #1e3a24;
                    }

                    .service-card p {
                        color: #5a665e;
                        text-align: justify;
                    }
                </style>
            </div>
        </div>
        <!-- About Us end -->
    </main>
@endsection
