<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Hamza Admin</title>
    <link rel="stylesheet" href="{{ asset('admin_dashboard/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_dashboard/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_dashboard/vendors/jvectormap/jquery-jvectormap.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_dashboard/vendors/flag-icon-css/css/flag-icon.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_dashboard/vendors/owl-carousel-2/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_dashboard/vendors/owl-carousel-2/owl.theme.default.min.css') }}">
    <link rel="stylesheet" href="{{ asset('admin_dashboard/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('admin_dashboard/images/favicon.png') }}" />
    
    <style>
        /* Global deep dark background for professionalism */
        body, .container-scroller, .page-body-wrapper {
            background-color: #1cafe9 !important; /* Deep black-gray */
        }
        
        .content-wrapper {
            background-color: #0d0d0d !important;
            padding: 2.5rem 2rem !important;
        }

        .footer {
            background-color: #0d0d0d !important;
            border-top: 1px solid #2c2e33;
        }

        /* Sidebar Design: Orange Icons for Active State */
        .sidebar {
            background-color: #191c24 !important; /* Slightly lighter dark */
            box-shadow: 4px 0 15px rgba(0,0,0,0.5);
        }

        .sidebar .nav .nav-item.active > .nav-link .menu-icon i {
            color: #FF6600 !important; /* Bright Orange Accent */
        }

        .sidebar .nav .nav-item.active > .nav-link .menu-title {
            color: #FF6600 !important;
            font-weight: 700;
        }

        .sidebar .nav .nav-item .nav-link:hover .menu-icon i,
        .sidebar .nav .nav-item .nav-link:hover .menu-title {
            color: #FF8844 !important; /* Lighter Orange on Hover */
        }

        /* Top Navbar Design */
        .navbar {
            background-color: #191c24 !important;
            box-shadow: 0 4px 15px rgba(0,0,0,0.5);
        }

        /* Smooth Transition for all elements */
        * {
            transition: all 0.2s ease-in-out;
        }
    </style>
</head>

<body>
    <div class="container-scroller">
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
            <div class="sidebar-brand-wrapper d-none d-lg-flex align-items-center justify-content-center fixed-top" style="background-color: #191c24;">
                <a class="sidebar-brand brand-logo text-white" href="/dashboard" style="text-decoration: none; font-weight: 800; font-size: 26px; letter-spacing: 2px;">
                    H A M Z A
                </a>
                <a class="sidebar-brand brand-logo-mini text-white" href="/dashboard" style="text-decoration: none; font-weight: 800; font-size: 20px;">
                    H
                </a>
            </div>
            <ul class="nav">
                <li class="nav-item profile">
                    <div class="profile-desc">
                        <div class="profile-pic">
                            <div class="count-indicator">
                                <img class="img-xs rounded-circle " src="/admin_dashboard/images/faces/face15.jpg" alt="">
                                <span class="count bg-success"></span>
                            </div>
                            <div class="profile-name">
                                <h5 class="mb-0 font-weight-normal text-white">Hamza Raza</h5>
                                <span>Gold Member</span>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item nav-category mb-2">
                    <span class="nav-link" style="font-weight: bold; text-transform: uppercase; color: #6c7293;">Navigation</span>
                </li>
                <li class="nav-item menu-items active">
                    <a class="nav-link" href="/dashboard">
                        <span class="menu-icon"><i class="mdi mdi-speedometer text-primary"></i></span>
                        <span class="menu-title">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{url('all_users')}}">
                      <span class="menu-icon"><i class="mdi mdi-account-multiple text-success"></i></span>
                      <span class="menu-title">All Users</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{url('view_category')}}">
                      <span class="menu-icon"><i class="mdi mdi-format-list-bulleted-type text-info"></i></span>
                      <span class="menu-title">Categories</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{url('add_book')}}">
                      <span class="menu-icon"><i class="mdi mdi-book-plus text-warning"></i></span>
                      <span class="menu-title">Add New Book</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{ url('/show_book') }}">
                        <span class="menu-icon"><i class="mdi mdi-eye text-light"></i></span>
                        <span class="menu-title">Show All Books</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{ url('view_orders') }}">
                        <span class="menu-icon"><i class="mdi mdi-cart text-danger"></i></span>
                        <span class="menu-title">Manage Orders</span>
                    </a>
                </li>
                <li class="nav-item menu-items">
                    <a class="nav-link" href="{{ url('view_essays') }}">
                        <span class="menu-icon"><i class="mdi mdi-file-document text-muted"></i></span>
                        <span class="menu-title">View Essays</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="container-fluid page-body-wrapper">
            <nav class="navbar p-0 fixed-top d-flex flex-row">
                <div class="navbar-menu-wrapper flex-grow d-flex align-items-stretch">
                    <button class="navbar-toggler navbar-toggler align-self-center text-white" type="button" data-toggle="minimize">
                        <span class="mdi mdi-menu"></span>
                    </button>
                    
                    <ul class="navbar-nav navbar-nav-right">
                        <li class="nav-item dropdown">
                            <a class="nav-link" id="profileDropdown" href="#" data-toggle="dropdown">
                                <div class="navbar-profile">
                                    <img class="img-xs rounded-circle" src="admin_dashboard/images/faces/face15.jpg" alt="">
                                    <p class="mb-0 d-none d-sm-block navbar-profile-name text-white">Hamza Raza</p>
                                    <i class="mdi mdi-menu-down d-none d-sm-block text-white"></i>
                                </div>
                            </a>
                            <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="profileDropdown" style="background-color: #191c24; border: 1px solid #2c2e33;">
                                <h6 class="p-3 mb-0 text-white">Profile</h6>
                                <div class="dropdown-divider" style="border-top: 1px solid #2c2e33;"></div>
                                <a class="dropdown-item preview-item">
                                    <div class="preview-thumbnail">
                                        <div class="preview-icon bg-dark rounded-circle">
                                            <i class="mdi mdi-logout text-danger"></i>
                                        </div>
                                    </div>
                                    <div class="preview-item-content">
                                        <form method="POST" action="/logout" class="m-0 p-0">
                                            @csrf
                                            <button type="submit" class="dropdown-item p-0 m-0 text-white bg-transparent border-0" style="font-weight: 600;">Logout</button>
                                        </form>
                                    </div>
                                </a>
                            </div>
                        </li>
                    </ul>
                    <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center text-white" type="button" data-toggle="offcanvas">
                        <span class="mdi mdi-format-line-spacing"></span>
                    </button>
                </div>
            </nav>

            @yield('admin_dash')

        </div>
    </div>

    <script src="{{ asset('admin_dashboard/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('admin_dashboard/vendors/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('admin_dashboard/vendors/progressbar.js/progressbar.min.js') }}"></script>
    <script src="{{ asset('admin_dashboard/vendors/jvectormap/jquery-jvectormap.min.js') }}"></script>
    <script src="{{ asset('admin_dashboard/vendors/jvectormap/jquery-jvectormap-world-mill-en.js') }}"></script>
    <script src="{{ asset('admin_dashboard/vendors/owl-carousel-2/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('admin_dashboard/js/off-canvas.js') }}"></script>
    <script src="{{ asset('admin_dashboard/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('admin_dashboard/js/misc.js') }}"></script>
    <script src="{{ asset('admin_dashboard/js/settings.js') }}"></script>
    <script src="{{ asset('admin_dashboard/js/todolist.js') }}"></script>
    <script src="{{ asset('admin_dashboard/js/dashboard.js') }}"></script>
</body>

</html>