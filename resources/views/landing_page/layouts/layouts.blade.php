<!DOCTYPE html>
<html class="no-js" lang="en">
<!--Awal Header-->
@include('landing_page/layouts/meta-header')
<!--Akhir Header-->

<body>
    <!--Awal Preloader/Animasi Load-->
    @include('landing_page/layouts/preloader')
    <!--Akhir Preloader/Animasi Load-->
    <!-- Awal Tombol Scroll-top -->
    @include('landing_page/layouts/scroll-top')
    <!-- Akhir Tombol Scroll-top -->
    <!-- Awal header-area -->
    @include('landing_page/layouts/header-menu')
    <!-- Akhir header-area -->
    <!-- main-area -->
    <main class="fix">
        @yield('content')
    </main>
    <!-- main-area-end -->
    <!-- footer-area -->
    @include('landing_page/layouts/footer')
    <!-- footer-area-end -->
    <!-- JS here -->
    @include('landing_page/layouts/meta-footer')
</body>

</html>