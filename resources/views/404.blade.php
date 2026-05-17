@extends('layouts.app')
@section('content')
<div class="container-fluid mb-20">
   <div class="row justify-content-center">
      <div class="col-md-12 p-0 text-sm text-muted">
         @include('components.viewHeader')

         <section class="section-404 position-relative overflow-hidden z-1">
            <div class="container">
               <div class="row justify-content-center">
                  <div class="col-xl-6">
                     <div class="content-404 text-center">
                        <img src="{{ env('APP_URL') }}/assets/img/shapes/error-404.jpg" alt="not found" class="img-fluid">
                        <h2 class="mt-4">{{ __('Sorry, Something Went Wrong') }}</h2>
                        <p class="mb-6">{{ __('The page you are looking for might have been removed had its name changed or is temporarily unavailable.') }}</p>
                        <a href="{{ $error['url'] }}" class="btn btn-outline-success btn-sm">{{ _('Back to') }} {{ $error['title'] }}</a>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>
@endsection
