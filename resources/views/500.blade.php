@extends('layouts.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="section-404 position-relative overflow-hidden z-1">
            <div class="container">
               <div class="row align-items-center justify-content-center">
                  <div class="col-xl-6">
                     <div class="content-404 text-center">
                        <img src="{{ env('APP_URL') }}/assets/img/shapes/error-500.jpg" width="50%" alt="error 500" class="img-fluid mb-5 d-none d-md-inline-block">
                        <h3 class="fw-bold display-1 mb-0">500</h3>
                        <h2 class="mt-3">{{ __('Sorry, Internal Server Error') }}</h2>
                        <p class="mb-6">{{ __('The page you are looking for might have been removed had its name changed or is temporarily unavailable.') }}</p>
                        <a href="{{ $error['url'] }}" class="btn btn-outline-danger btn-sm">
                           <p>{{ __('Back to') }}</p>
                           {{ $error['title'] }}
                        </a>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>
@endsection
