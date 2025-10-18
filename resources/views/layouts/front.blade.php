<!doctype html>
<html lang="zxx">

<head>
    @include('front_includes.head')

    @yield('page_style')
</head>

<body>

    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="{{ asset('front_assets/images/logo.png') }}" alt="" loading="lazy"></div>
        </div>
    </div>

    <!-- ======= Header ======= -->
    <header class="main-header">
        @include('front_includes.header')
    </header>

    <!-- Start Content here -->
    @yield('content')
    <!-- end main content-->

    <footer class="main-footer bg-section dark-section">
        @include('front_includes.footer')
    </footer>

    <script src="{{ asset('front_assets/js/jquery-3.7.1.min.js') }}"></script>
    <!-- Bootstrap js file -->
    <script src="{{ asset('front_assets/js/bootstrap.min.js') }}"></script>
    <!-- Validator js file -->
    <script src="{{ asset('front_assets/js/validator.min.js') }}"></script>
    <!-- SlickNav js file -->
    <script src="{{ asset('front_assets/js/jquery.slicknav.js') }}"></script>
    <!-- Swiper js file -->
    <script src="{{ asset('front_assets/js/swiper-bundle.min.js') }}"></script>
    <!-- Counter js file -->
    <script src="{{ asset('front_assets/js/jquery.waypoints.min.js') }}"></script>
    <script src="{{ asset('front_assets/js/jquery.counterup.min.js') }}"></script>
    <!-- Magnific js file -->
    <script src="{{ asset('front_assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!-- SmoothScroll -->
    <script src="{{ asset('front_assets/js/SmoothScroll.js') }}"></script>
    <!-- Parallax js -->
    <script src="{{ asset('front_assets/js/parallaxie.js') }}"></script>
    <!-- MagicCursor js file -->
    <script src="{{ asset('front_assets/js/gsap.min.js') }}"></script>
    <script src="{{ asset('front_assets/js/magiccursor.js') }}"></script>
    <!-- Text Effect js file -->
    <script src="{{ asset('front_assets/js/SplitText.js') }}"></script>
    <script src="{{ asset('front_assets/js/ScrollTrigger.min.js') }}"></script>
    <!-- YTPlayer js File -->
    <script src="{{ asset('front_assets/js/jquery.mb.YTPlayer.min.js') }}"></script>
    <!-- Wow js file -->
    <script src="{{ asset('front_assets/js/wow.min.js') }}"></script>
    <!-- Main Custom js file -->
    <script src="{{ asset('front_assets/js/function.js') }}"></script>

    @yield('page_script')
</body>

</html>