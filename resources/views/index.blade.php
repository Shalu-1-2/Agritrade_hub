@extends('layouts.base')

@section('title', 'Agritrade Hub - Home')

@section('content')
<main>
    <!-- slider start -->
    <div class="row">
        <div class="col-sm-12 p-0">
            <div id="carouselExampleRide" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active" data-bs-interval="3000">
                        <video autoplay muted loop class="d-block w-100">
                            <source src="{{ asset('video/1.mp4') }}" type="video/mp4">
                        </video>
                        <div class="carousel-caption d-none d-md-block">
                            <div class="display-1 fw-bold text-center" style="margin-top: -410px;">Agritrade Hub</div>
                            <p class="h4 mb-5 text-center">India's one of the largest and fastest-growing Hub of Agriculture.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- slider end -->

    <!-- About start -->
    <div class="row">
        <div class="col-sm-10 mx-auto" style="margin-top: 100px;">
            <div class="row">
                <div class="col-sm-6">
                    <h2><b>WHY CHOOSE US</b></h2>
                    <div class="display-6">
                        Why Agritrade Hub is the Smarter Choice
                    </div>
                    <p class="pt-1">Agritrade Hub connects farmers directly with merchants, cutting out middlemen
                        for better price and faster trade. With a simple interface and secure transactions, we empower local
                        farmers and support fair, sustainable agriculture.</p>
                    <div class="row py-4">
                        <div class="col-sm-2">
                            <i class="fa-solid fa-cloud p-3"
                                style="background-color:#1f6306; color: white; width: 50px; border-radius: 50%;"></i>
                        </div>
                        <div class="col-sm-10">
                            <span class="h5 fw-bold" style="color: black;">Direct Marketplace</span>
                            <br><span class="fs-6" style="color: grey;">We bridge the gap between farmers and
                                merchants, ensuring fair and transparent trade without middlemen</span>
                        </div>
                    </div>
                    <div class="row py-4">
                        <div class="col-sm-2">
                            <i class="fa-solid fa-heart p-3"
                                style="background-color:#1f6306; color: white; width: 50px; border-radius: 50%;"></i>
                        </div>
                        <div class="col-sm-10">
                            <span class="h5 fw-bold" style="color: black;">Better Profits for Farmers</span>
                            <br><span class="fs-6 text-secondary"> By selling directly, farmers earn more from their
                                hard work while merchants get fresh products at competitive rates.</span>
                        </div>
                    </div>
                    <div class="row py-4">
                        <div class="col-sm-2">
                            <i class="fa-solid fa-house p-3"
                                style="background-color:#1f6306; color: white; width: 50px; border-radius: 50%;"></i>
                        </div>
                        <div class="col-sm-10">
                            <span class="h5 fw-bold" style="color: black;">User Friendly Platform</span>
                            <br><span class="fs-6 text-secondary">Simple, intuitive interface designed for all users
                                - from small-scale farmers to large merchants.
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 mx-auto">
                    <img src="{{ asset('images/16.png') }}" alt="" data-aos="fade-left">
                </div>
            </div>
            <img src="{{ asset('images/21.png') }}" class="mt-5" data-aos="fade-right" data-aos-duration="3000">
        </div>
    </div>
    <!-- About end -->

    <!-- service start -->
    <div class="row" style="background-color: #f8f6f1;">
        <div class="col-sm-10 my-5 mx-auto">
            <div class="text-center mt-5 h2 fw-bold">SERVICES</div>
            <div class="display-6 text-center">
                Providing Fresh Produce Every Single Day
            </div>
            <div class="row my-5">
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-right" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/4.png') }}" class="card-img-top p-5" alt="...">
                    <div class="card-body">
                        <h5>Ordering</h5>
                        <p class="card-text" style="text-align: justify;">Let customers browse, select and place
                            orders for your products directly through the websites.</p>
                    </div>
                </div>
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-right" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/5.png') }}" class="card-img-top px-5 py-5" alt="...">
                    <div class="card-body">
                        <h5>Payments</h5>
                        <p class="card-text" style="text-align: justify;">Secure and encrypted payment gateway
                            integration for fast, reliable, and hassle-free transactions.</p>
                    </div>
                </div>
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-right" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/6.png') }}" class="card-img-top px-5 py-5 mt-4" alt="...">
                    <div class="card-body">
                        <h5>Tracking</h5>
                        <p class="card-text" style="text-align: justify;">Monitor order status in real time, from
                            purchase configuration to final delivery at your doorstep.</p>
                    </div>
                </div>
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-right" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/7.png') }}" class="card-img-top px-5 py-5" alt="...">
                    <div class="card-body">
                        <h5>Invoices</h5>
                        <p class="card-text" style="text-align: justify;">Automatically generate detailed,
                            downloadable payment slips and invoices for every completed transaction.</p>
                    </div>
                </div>
            </div>
            <div class="row mt-5" style="margin-bottom: 70px;">
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-left" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/9.png') }}" class="card-img-top py-5 px-5 mt-4" alt="...">
                    <div class="card-body">
                        <h5>Freshness</h5>
                        <p class="card-text" style="text-align: justify;">Delivers farm-fresh, high-quality products
                            directly from trusted local farmers to ensure peak taste and nutrition.</p>
                    </div>
                </div>
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-left" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/8.png') }}" class="card-img-top py-5 px-5" alt="...">
                    <div class="card-body">
                        <h5>Dashboard</h5>
                        <p class="card-text" style="text-align: justify;">User-friendly dashboard to manage your
                            profile, orders, products, and earning in one place.</p>
                    </div>
                </div>
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-left" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/11.png') }}" class="card-img-top py-5 px-5 mt-5 mb-3" alt="...">
                    <div class="card-body">
                        <h5>Analytics</h5>
                        <p class="card-text" style="text-align: justify;">Visual reports and performance metrics to
                            track sales, revenue, and customer engagement over time.</p>
                    </div>
                </div>
                <div class="card rounded-0 ms-3 zoom-in" data-aos="fade-left" style="width: 18rem; border-bottom: 0px; border-right: 0px;">
                    <img src="{{ asset('images/10.png') }}" class="card-img-top py-5 px-5" alt="...">
                    <div class="card-body">
                        <h5>Supports</h5>
                        <p class="card-text" style="text-align: justify;">Get responsive customer assistance through
                            live chat, email, or ticket-based support system.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- service end -->

    <!-- plant start -->
    <div class="row" id="hero">
        <div class="col-sm-12" style="background-color: #0e220799;">
            <div class="row">
                <div class="col-sm-8 mx-auto">
                    <div class="display-1 fw-bold text-center pt-5" style="color: white; margin-top: 400px;">Plants Make Life Better</div>
                    <p class="text-light pt-3 fw-semibold" style="text-align: justify; font-size: 17px;"><b>At Agritrade Hub, we believe that
                            plants are more than just greenery - they're a source of life, health, and sustainability.</b>
                        From boosting air quality to enhancing mental well-being and supporting our food systems, plants play
                        a vital role in making our lives better every day. Our platform connects farmers, nurseries,
                        traders, and enthusiasts to promote the growth, trade, and appreciation of plants. Whether you're
                        cultivating a garden or growing a business, Agritrade Hub is where green meets growth.
                        <br><br>
                        ⇾ Connects farmers directly with merchants to eliminate middlemen. <br>
                        ⇾ Helps farmers get better prices for their produce. <br>
                        ⇾ Allows real-time listing and browsing of farm products.
                    </p>
                </div>
                <div class="row">
                    <div class="col-sm-10 text-center mx-auto mt-4">
                        <a href="{{ url('/ContactUs') }}" class="btn btn-outline-warning px-5 py-2 rounded-5 fw-bold fs-4 text-decoration-none">Get in touch</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- plant end -->

    <!-- Gallery start -->
    <div class="row">
        <div class="col-sm-10 mx-auto mt-5" style="margin-bottom: 70px;">
            <div class="mt-5 h1 fw-bold" style="margin-top: -40px;">Gallery</div>
            <div class="display-1" style="margin-top: -10px;">Recent Image Gallery</div>
            <div class="row my-5">
                <div class="col-sm-4">
                    <div class="card zoom-in" style="width: 24rem;" data-aos="zoom-in-up">
                        <img src="{{ asset('images/img_sq_8.jpg') }}" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card zoom-in" style="width: 24rem;" data-aos="zoom-in-up">
                        <img src="{{ asset('images/img_sq_6.jpg') }}" class="card-img-top" alt="...">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="card zoom-in" style="width: 24rem;" data-aos="zoom-in-up">
                        <img src="{{ asset('images/img_sq_3.jpg') }}" class="card-img-top" alt="...">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Gallery end -->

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

    <!-- contact start -->
    <div class="row">
        <div class="col-sm-10 mx-auto my-5">
            <div class="row mt-5 mb-5">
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
                    <form action="{{ url('/ContactUs') }}" method="POST">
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
                                            style="height: 60px;" placeholder="Email Address" aria-label="Last name" required>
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
