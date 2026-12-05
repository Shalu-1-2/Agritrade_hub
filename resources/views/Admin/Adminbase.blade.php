<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
    <title>Admin Zone - Agritrade Hub</title>
    <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0, shrink-to-fit=no' name='viewport' />
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i">
    <!--Data Table CSS  -->
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.css" />

    <link rel="stylesheet" href="{{ asset('assets/css/ready.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/table.css') }}"> --}}

    <style type="text/css">
        td, th {
            white-space: nowrap !important;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="main-header">
            <div class="logo-header text-center">
                <a href="{{ url('/Admin/AdminDashboard') }}" class="logo" style="text-decoration: none"> Agritrade Hub </a>
                <button class="navbar-toggler sidenav-toggler ml-auto" type="button"
                    data-toggle="collapse" data-target="collapse"
                    aria-controls="sidebar" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <button class="topbar-toggler more">
                    <i class="la la-ellipsis-v"></i>
                </button>
            </div>
            <nav class="navbar navbar-header navbar-expand-lg">
                <div class="container-fluid">
                    <ul class="navbar-nav topbar-nav ml-md-auto align-items-center">
                        <li class="nav-item dropdown">
                            @php
                                $admin = session('loggedInAdmin');
                            @endphp
                            <a class="dropdown-toggle profile-pic" data-toggle="dropdown" href="#" aria-expanded="false">
                                @if($admin && $admin->profile_pic)
                                    <img src="{{ asset('ProfilePic/' . $admin->profile_pic) }}" alt="user-img" width="36" class="img-circle">
                                @else
                                    <img src="{{ asset('assets/img/profile.jpg') }}" alt="user-img" width="36" class="img-circle">
                                @endif
                                <span>{{ $admin->name ?? 'Administrator' }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-user">
                                <li>
                                    <div class="user-box">
                                        <div class="u-img">
                                            @if($admin && $admin->profile_pic)
                                                <img src="{{ asset('ProfilePic/' . $admin->profile_pic) }}" alt="user">
                                            @else
                                                <img src="{{ asset('assets/img/profile.jpg') }}" alt="user">
                                            @endif
                                        </div>
                                        <div class="u-text">
                                            <h4>{{ $admin->name ?? 'Administrator' }}</h4>
                                            <p class="text-muted">{{ $admin->email ?? 'business@Agritrade.in' }}</p>
                                        </div>
                                    </div>
                                </li>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ url('/Admin/ChangePassword') }}">
                                    <i class="ti-settings"></i> Change Password
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ url('/Admin/logout') }}">
                                    <i class="fa fa-power-off"></i> Logout
                                </a>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
        <div class="sidebar">
            <div class="scrollbar-inner sidebar-wrapper">
                <div class="user">
                    <div class="photo">
                        @if($admin && $admin->profile_pic)
                            <img src="{{ asset('ProfilePic/' . $admin->profile_pic) }}" alt="user-img">
                        @else
                            <img src="{{ asset('assets/img/profile.jpg') }}" alt="user-img">
                        @endif
                    </div>
                    <div class="info">
                        <a data-toggle="collapse" href="#collapseExample" aria-expanded="true">
                            <span>
                                <span>{{ $admin->name ?? 'Administrator' }}</span>
                                <span class="user-level">Administrator</span>
                            </span>
                        </a>
                    </div>
                </div>
                <ul class="nav">
                    <li class="nav-item {{ request()->is('Admin/AdminDashboard*') ? 'active' : '' }}">
                        <a href="{{ url('/Admin/AdminDashboard') }}">
                            <i class="la la-dashboard"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('Admin/ManageMerchant*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('/Admin/ManageMerchant') }}">
                            <i class="la la-user-plus"></i>
                            <p style="white-space: nowrap;">Manage Merchants</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('Admin/ManageFarmer*') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ url('/Admin/ManageFarmer') }}">
                            <i class="la la-user-plus"></i>
                            <p>Manage Farmers</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('Admin/ViewOrder*') ? 'active' : '' }}">
                        <a href="{{ url('/Admin/ViewOrder') }}">
                            <i class="la la-fonticons"></i>
                            <p>View Orders</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('Admin/ProductCategory*') ? 'active' : '' }}">
                        <a href="{{ url('/Admin/ProductCategory') }}">
                            <i class="la la-bell"></i>
                            <p>Add Category</p>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('Admin/ManageEnquiry*') ? 'active' : '' }}">
                        <a href="{{ url('/Admin/ManageEnquiry') }}">
                            <i class="la la-bullhorn"></i>
                            <p>Enquiries</p>
                        </a>
                    </li>
                    <li class="nav-item py-4">
                        &nbsp;
                    </li>
                </ul>
            </div>
        </div>

        <div class="main-panel">
            <div class="content">
                @yield('content')
            </div>
            <footer class="footer">
                <div class="container-fluid">
                    <nav class="pull-left">
                        <ul class="nav">
                            <li class="nav-item"><a class="nav-link" href="{{ url('/Admin/AdminDashboard') }}"> Dashboard </a></li>
                            <li class="nav-item"><a class="nav-link" href="#"> Help </a></li>
                            <li class="nav-item"><a class="nav-link" href="#"> Licenses </a></li>
                        </ul>
                    </nav>
                    <div class="copyright ml-auto">
                        2025, made with <i class="la la-heart heart text-danger"></i> by <a href="#" target="_blank">Agritrade Hub</a>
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
    <script src="{{ asset('assets/js/demo.js') }}"></script>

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
