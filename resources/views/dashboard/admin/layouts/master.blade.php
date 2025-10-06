<!DOCTYPE html>
<html lang="en">

  <!-- ======= Head styles ======= -->
  @include('dashboard.admin.layouts.head')

  <body>
<style>
.container {
  direction: rtl;
  width: 60%;
}
</style>
    <!-- ======= Header ======= -->
    @include('dashboard.admin.layouts.header')

    <!-- ======= Sidebar ======= -->
    @include('dashboard.admin.layouts.sidebar')
        <!-- Vendor JS Files -->
    @include('dashboard.admin.layouts.javascripts')

    <!-- ======= main content ======= -->
    @yield('content')

    <!-- ======= Footer ======= -->
    @include('dashboard.admin.layouts.footer')

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i
        class="bi bi-arrow-up-short"></i></a>



  </body>

</html>