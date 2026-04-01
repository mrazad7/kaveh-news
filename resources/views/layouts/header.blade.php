
<!doctype html>
<html lang="ar" dir="rtl">
    <head>
        <!-- Required Meta Tags -->
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

         <!-- Bootstrap RTL CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.rtl.min.css') }}">
        <!-- Animate Min CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/animate.min.css') }}">
        <!-- Flaticon CSS -->
        <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon.css') }}">
        <!-- Boxicons CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/boxicons.min.css') }}">
        <!-- Magnific Popup CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/magnific-popup.css') }}">
        <!-- Owl Carousel Min CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/owl.theme.default.min.css') }}">
        <!-- Nice Select Min CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/nice-select.min.css') }}">
        <!-- Meanmenu CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/meanmenu.css') }}">
        <!-- Jquery Ui CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/jquery-ui.css') }}">
        <!-- Style CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
        <!-- Responsive CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}">
        <!-- Theme Dark CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/theme-dark.css') }}">
        <!-- RTL CSS -->
        <link rel="stylesheet" href="{{ asset('assets/css/rtl.css') }}">

        <!-- Favicon -->
        <link rel="icon" type="{{ asset('assets/img/main-logo.jpg') }}">

        <title> کاوه | @yield('title')</title>
    </head>
    <body>

        <!-- PreLoader Start -->
        <div class="preloader">
            <div class="d-table">
                <div class="d-table-cell">
                    <div class="sk-cube-area">
                        <div class="sk-cube1 sk-cube"></div>
                        <div class="sk-cube2 sk-cube"></div>
                        <div class="sk-cube4 sk-cube"></div>
                        <div class="sk-cube3 sk-cube"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- PreLoader End -->

        <!-- Start Navbar Area -->
        <div class="navbar-area">
            <!-- Menu For Mobile Device -->
            <div class="mobile-nav">
                <a href="index.html" class="logo">
                    <img style="width: 80px;" src="{{ asset('assets/img/main-logo.jpg') }}" class="logo-one" alt="Logo">
                    <img style="width: 80px;" src="{{ asset('assets/img/main-logo.jpg') }}" class="logo-two" alt="Logo">
                </a>
            </div>

            <!-- Menu For Desktop Device -->
            <div class="main-nav nav-two">
                <div class="container">
                    <nav class="navbar navbar-expand-md navbar-light ">
                        <a class="navbar-brand" href="index.html">
                            <img style="width: 80px;" src="{{ asset('assets/img/main-logo.jpg') }}" class="logo-one" alt="Logo">
                            <img style="width: 80px;" src="{{ asset('assets/img/main-logo.jpg') }}" class="logo-two" alt="Logo">
                        </a>


                        <div class="collapse navbar-collapse mean-menu" id="navbarSupportedContent">
                            <ul class="navbar-nav m-auto">
                                <li class="nav-item">
                                    <a href="{{ route('index') }}" class="nav-link @yield('main-page')">
                                        صفحه اصلی
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('news') }}" class="nav-link @yield('last-news')">
                                        آخرین اخبار
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="about.html" class="nav-link @yield('about')">
                                        درباره ما
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="#" class="nav-link @yield('contact')">
                                        تماس با ما
                                    </a>
                                </li>
                            </ul>

                            <div class="other-option">
                                <div class="option-item d-in-line">
                                    @guest
                                    <div class="menu-icon">
                                        <a href="{{ route('getSignIn') }}" class="burger-menu menu-icon-one d-in-line">
                                            <i class='bx bx-log-in'></i>
                                        </a>
                                    </div>
                                    @endguest
                                    @auth
                                    <div class="nav-item dropdown d-flex align-items-center">
                                        <a href="#" class="nav-link dropdown-toggle rounded-pill" data-bs-toggle="dropdown">
                                            <img class="rounded-circle me-lg-2 prof-image" src="{{ asset('storage/' . auth()->user()->image()->first()->path )}}" alt="" style="width: 40px; height: 40px;">
                                            <span class="d-lg-inline-flex">{{ auth()->user()->name }}</span>
                                        </a>
                                        <div class="dropdown-menu text-start bg-light border-0 rounded-0 rounded-bottom m-0">
                                                <a href="" class="dropdown-item d-flex align-items-center justify-content-between">نمایه من <i class="bx bx-user"></i></a>
                                                <a href="{{ route('addNewPostGet') }}" class="dropdown-item d-flex align-items-center justify-content-between">نوشتن خبر<i class="bx bx-plus"></i></a>
                                            <a href="{{ route('signOut') }}" class="dropdown-item d-flex align-items-center justify-content-between">خروج از حساب <i class="bx bx-log-out"></i></a>
                                        </div>
                                    </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>

        </div>
        <!-- End Navbar Area -->
