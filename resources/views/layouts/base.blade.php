<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Agritrade Hub')</title>
    <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <!-- Top Nav start -->
        <div class="row">
            <div class="col-sm-8 mx-auto">
                <div class="row rounded-5 text-light p-2 mt-2" style="background-color: black;">
                    <div class="col-sm-3 text-center">
                        <a href="#" style="color: white; text-decoration: none;">
                            <i class="fa-solid fa-envelope pe-4" style="color: #FFD43B;"></i>info@agritradehub.com
                        </a>
                    </div>
                    <div class="col-sm-6 text-center">
                        <i class="fa-solid fa-location-dot pe-4" style="color: #FFD43B;"></i>Address: Jankipuram, Lucknow Uttar Pradesh, 226021
                    </div>
                    <div class="col-sm-3 text-center">
                        <a href="#" style="color: white; text-decoration: none;"><i class="fa-brands fa-twitter px-3 pt-1" style="color: #ffffff;"></i></a>
                        <a href="#" style="color: white; text-decoration: none;"><i class="px-3 pt-1 fa-brands fa-facebook-f" style="color: #ffffff;"></i></a>
                        <a href="#" style="color: white; text-decoration: none;"><i class="fa-brands pt-1 fa-pinterest-p px-3" style="color: #ffffff;"></i></a>
                        <a href="#" style="color: white; text-decoration: none;"><i class="fa-brands pt-1 fa-instagram px-3" style="color: #ffffff;"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <!-- top nav end -->

        <!-- nav start -->
        <div class="row pt-2">
            <div class="col-sm-2 text-end">
                <img src="{{ asset('images/logo1.png') }}" alt="Logo" class="p-1" height="80px">
            </div>
            <div class="col-sm-8">
                <nav class="navbar navbar-expand-lg">
                    <div class="container-fluid">
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse" id="navbarNavDropdown">
                            <ul class="navbar-nav mx-auto py-2">
                                <li class="nav-item">
                                    <a class="nav-link active pe-4 ms-2" aria-current="page" href="{{ url('/') }}">Home</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link px-4" href="{{ url('/aboutus') }}">About us</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link px-4" href="{{ url('/OurServices') }}">Our Services</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link px-4" href="{{ url('/FarmerRegistration') }}">Farmer Registration</a>
                                </li>
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle px-4" href="#" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Login
                                    </a>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="{{ url('/AdminLogin') }}">Admin</a></li>
                                        <li><a class="dropdown-item" href="{{ url('/FarmerLogin') }}">Farmer</a></li>
                                        <li><a class="dropdown-item" href="{{ url('/MerchantLogin') }}">Merchant</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link px-4" href="{{ url('/ContactUs') }}">Contact us</a>
                                </li>
                                <a class="navbar-brand px-4 ms-5 btn text-light fs-6" style="background-color: #ffc800;"
                                    href="{{ url('/MerchantRegistration') }}">Be a Merchant</a>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="col-sm-2 text-start">
                <div class="row">
                    <div class="col-sm-2">
                        <i class="fa-solid fa-phone p-3"
                            style="background-color:#1f6306; color: white; width: 50px; border-radius: 50%;"></i>
                    </div>
                    <div class="col-sm-10">
                        <span class="fw-semibold px-3" style="color: grey;">We're available</span>
                        <br><span class="fw-semibold h6 px-3">+91 9876543210</span>
                    </div>
                </div>
            </div>
        </div>
        <!-- nav end -->

        @yield('content')

        <!-- footer start -->
        <!-- part I start -->
        <div class="row">
            <div class="col-sm-10 mx-auto"
                style="background-color: #ffcd1e; border-radius: 15px; margin-bottom: -130px; position: relative; z-index: 10;">
                <div class="row">
                    <div class="col-sm-4 text-center">
                        <img src="{{ asset('images/logo2.png') }}" alt="" height="200px" class="ms-5 mt-5">
                    </div>
                    <div class="col-sm-8" style="margin-top: 70px; margin-bottom: 70px;">
                        <h1 class="fw-bold">
                            Connecting Farmers & Merchants Seamlessly
                        </h1>
                        <h6>Bridge the gap between products and buyers with real-time access to fresh produce and fair
                            pricing.
                        </h6>
                    </div>
                </div>
            </div>
        </div>
        <!-- part I end -->
        <!-- part II start -->
        <div class="row" style="background-color: #0e2207;">
            <div class="col-sm-11 mx-auto my-5">
                <div class="row" style="margin-top: 150px;">
                    <div class="col-sm-1"></div>
                    <div class="col-sm-3">
                        <img src="{{ asset('images/logo.jpg') }}" alt="" width="100%">
                        <p class="text-light mt-2 fw-semibold" style="text-align: justify;">
                            Welcome to our Agritrade Hub. Agritrade Stands For Collective Growth & Collective Prosperity For The Farmers.</p>
                    </div>
                    <div class="col-sm-2">
                        <h3 class="text-light" style="margin-left: 60px;">Useful Links</h3>
                        <ul style="list-style-type: none; margin-left: 30px;">
                            <li class="py-2 fw-semibold"><a href="{{ url('/') }}" style="color:grey; text-decoration: none;">Home</a></li>
                            <li class="py-2 fw-semibold"><a href="{{ url('/aboutus') }}" style="color: grey; text-decoration: none;">About us</a></li>
                            <li class="py-2 fw-semibold"><a href="{{ url('/OurServices') }}" style="color: grey; text-decoration: none;">Services</a></li>
                            <li class="py-2 fw-semibold"><a href="#" style="color: grey; text-decoration: none;">Terms of service</a></li>
                            <li class="py-2 fw-semibold"><a href="#" style="color: grey; text-decoration: none;">Privacy Policy</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-3">
                        <h3 class="text-light" style="margin-left: 60px;">Our Services</h3>
                        <ul style="list-style-type: none; margin-left: 30px;">
                            <li class="py-2 fw-semibold"><a href="#" style="color:grey; text-decoration: none;">Secure Login</a></li>
                            <li class="py-2 fw-semibold"><a href="#" style="color: grey; text-decoration: none;">Live Product Listings</a></li>
                            <li class="py-2 fw-semibold"><a href="#" style="color: grey; text-decoration: none;">Easy Order Management</a></li>
                            <li class="py-2 fw-semibold"><a href="#" style="color: grey; text-decoration: none;">Marketing</a></li>
                            <li class="py-2 fw-semibold"><a href="#" style="color: grey; text-decoration: none;">Category-wise Product Filtering</a></li>
                        </ul>
                    </div>
                    <div class="col-sm-2">
                        <div style="margin-left: 60px;">
                            <h3 class="text-light">Follow Us</h3>
                            <a href="#" style="color: grey; text-decoration: none;"><i style="padding-top:20px;" class="fa-brands me-2 text-warning fa-facebook-f"></i>Facebook</a><br>
                            <a href="#" style="color: grey; text-decoration: none;"><i style="padding-top:20px;" class="fa-brands me-2 text-warning fa-twitter"></i>Twitter</a><br>
                            <a href="#" style="color: grey; text-decoration: none;"><i style="padding-top:20px;" class="fa-brands me-2 text-warning fa-instagram"></i>Instagram</a><br>
                            <a href="#" style="color: grey; text-decoration: none;"><i style="padding-top:20px;" class="fa-brands me-2 text-warning fa-linkedin"></i>Linkedin</a><br>
                            <a href="#" style="color: grey; text-decoration: none;"><i style="padding-top:20px;" class="fa-brands me-2 text-warning fa-youtube"></i>Youtube</a><br>
                        </div>
                    </div>
                    <div class="col-sm-1"></div>
                </div>
            </div>
        </div>
        <!-- part II end -->
        <!-- footer end -->

    </div>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/bootstrap.bundle.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script>
      AOS.init();
    </script>
</body>
</html>
