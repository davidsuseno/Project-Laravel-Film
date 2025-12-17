<!doctype html>
<html lang="en">

@include('admin.layouts.head')

<body>

    <!--start wrapper-->
    <div class="wrapper">

        <!--start top header-->
        @include('admin.layouts.header')
        <!--end top header-->

        <!--start sidebar-->
        @include('admin.layouts.sidebar')
        <!--end sidebar-->

        <!--start page content-->
        <div class="page-wrapper">
            @yield('content')
        </div>
        <!--end page content-->

        <!--start overlay-->
        <div class="overlay nav-toggle-icon"></div>
        <!--end overlay-->

        <!--Start Back To Top Button-->
        <a href="javascript:;" class="back-to-top"><i class='bx bxs-up-arrow-alt'></i></a>
        <!--End Back To Top Button-->

        <!--start switcher-->
        @include('admin.layouts.switcher')
        <!--end switcher-->

    </div>
    <!--end wrapper-->

    @include('admin.layouts.script')

    @yield('script')

</body>

</html>
