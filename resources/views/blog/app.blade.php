@include('blog.head')
<body style="overflow-x: hidden;">
   <div class="main-wrapper">
      @if ($options['notif_toolbar_status'] !== null)
         <div class="alert {!! $options['notif_toolbar_status'] !!} mb-0 text-center p-1 rounded-0" role="alert">
            {!! $options['notif_toolbar_text'] !!}
         </div>
      @endif
      @include('blog.header')
      @yield('content')
      @include('blog.footer')
      {{-- @include('components.quickview_modal') --}}
      @include('components.loading-modal')
      @include('components.dialog-modal')
   </div>
   <button class="scroll-top-btn text-white"><i class="fa fa-arrow-up"></i></button>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/jquery-3.6.0.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/jquery-ui.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/swiper-bundle.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/countdown.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/range-slider.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/waypoints.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/counterup.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/typer.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/bootstrap.bundle.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/app.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/utilities.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/jquery.magnific-popup.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/simplebar.min.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/parallax-scroll.js"></script>
   <script src="{{ env('APP_URL') }}/assets/js/vendors/isotop.pkgd.min.js"></script>
   @include('components.policies-cookies')
</body>
</html>
