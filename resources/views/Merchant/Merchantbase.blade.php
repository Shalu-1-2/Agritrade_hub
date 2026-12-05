<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Agritrade Hub - Merchant</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
    <!--Data Table CSS  -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.css" />

    <link rel="stylesheet" href="{{ asset('assets/css/ready.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">

    <style type="text/css">
        @media (max-width:490px) {
            .nav-text {
                display: none;
            }
        }
        .profile-bg {
            background-image: url("{{ asset('assets/img/profile_bg.jpg') }}");
            background-size: cover;
            background-repeat: no-repeat;
        }
        .alumniprofile {
            height: 118px;
            width: 120px;
            border-radius: 50%;
            border: 1px solid gray;
            background: white;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-header">
            <div class="logo-header">
                <a href="{{ url('/Merchant/MerchantDashboard') }}" class="logo"> Agritrade Hub </a>
                <button class="topbar-toggler more mt-2">
                    <i class="la la-ellipsis-v"></i>
                </button>
            </div>
            <nav class="navbar navbar-header navbar-expand-lg">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/Merchant/MerchantDashboard') }}">
                                <i class="la la-list"></i> <span class="nav-text">Browse Products</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/Merchant/MyOrders') }}">
                                <i class="la la-calendar"></i> <span class="nav-text">My Orders</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            @php
                                $merchant = session('loggedInMerchant');
                            @endphp
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                                @if($merchant && $merchant->profile_pic)
                                    <img src="{{ asset('ProfilePic/' . $merchant->profile_pic) }}" alt="user-img" width="35" class="img-circle">
                                @else
                                    <img src="{{ asset('assets/img/profile.jpg') }}" alt="user-img" width="35" class="img-circle">
                                @endif
                                <span>{{ $merchant->name ?? 'Merchant' }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-user" style="z-index: 99999;">
                                <li>
                                    <div class="user-box">
                                        <div class="u-img">
                                            @if($merchant && $merchant->profile_pic)
                                                <img src="{{ asset('ProfilePic/' . $merchant->profile_pic) }}" alt="user">
                                            @else
                                                <img src="{{ asset('assets/img/profile.jpg') }}" alt="user">
                                            @endif
                                        </div>
                                        <div class="u-text">
                                            <h4>{{ $merchant->name ?? 'Merchant' }}</h4>
                                            <p class="text-muted">{{ $merchant->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </li>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ url('/Merchant/ChangePassword') }}">
                                    <i class="ti-email"></i> Change Password
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ url('/Merchant/logout') }}">
                                    <i class="fa fa-power-off"></i> Logout
                                </a>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>

        <div class="main-panel" style="width: 100%;">
            <div class="content" style="width: 100%;">
                @yield('content')
            </div>
            <footer class="footer">
                <div class="container-fluid">
                    <nav class="pull-left">
                        <ul class="nav">
                            <li class="nav-item"><a class="nav-link" href="#"> Agritrade Hub </a></li>
                            <li class="nav-item"><a class="nav-link" href="#"> Help </a></li>
                            <li class="nav-item"><a class="nav-link" href="#"> Licenses </a></li>
                        </ul>
                    </nav>
                    <div class="copyright ml-auto">
                        2025, made with <i class="la la-heart heart text-danger"></i> by <a href="#">Agritrade Hub</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="{{ asset('assets/js/core/jquery.3.2.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-ui-1.12.1.custom/jquery-ui.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chartist/chartist.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chartist/plugin/chartist-plugin-tooltip.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/bootstrap-toggle/bootstrap-toggle.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-mapael/jquery.mapael.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-mapael/maps/world_countries.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/ready.min.js') }}"></script>

    <!-- Data table js -->
    <script type="text/javascript" src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>

    <script type="text/javascript">
        $(document).ready(function () {
            if ($('#example').length) {
                $('#example').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'copy', 'csv', 'excel', 'pageLength'
                    ],
                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        ['10', '25', '50', '100', 'all']
                    ]
                });
            }
        });
    </script>
</body>
</html>
