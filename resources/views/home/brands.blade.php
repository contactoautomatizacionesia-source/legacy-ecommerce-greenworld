<section class="featured-products pb-20 position-relative overflow-hidden z-1">
   <div class="container-fluid">
      <div class="row justify-content-center">
         <div class="col-xl-5 col-md-8">
            <div class="section-title text-center">
               <h2 class="mb-3">{{ trans($locale.'.Featured Brand') }}</h2>
               <p class="mb-0">{{ trans($locale.'.Featured Brand Text') }}</p>
            </div>
         </div>
      </div>
      <div class="rl-selections-slider swiper mt-8">
         <div class="swiper-wrapper">
            @foreach ($featured_brands as $key => $row)
               <div class="vertical-product-card position-relative swiper-slide bg-white shadow rounded p-1" style="border: solid 3px!important; ">
                  <div class="banner-box overflow-hidden position-relative p-3 mb-1">
                     <h1 class="display-1 text-center">
                        <span class="gshop-subtitle text-dark mb-1 d-inline-block" >
                           {!! $row->name !!}
                        </span>
                     </h1>
                     {{-- <a href="{{ env('APP_URL') }}{{ $row->slug }}" class="btn btn-primary-light btn-md">
                        {{ trans($locale.'.view more') }}<span class="ms-1">
                        <i class="fas fa-arrow-right"></i></span>
                     </a> --}}
                  </div>
               </div>
            @endforeach
         </div>
         <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-gray"></div>
         <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-gray"></div>
      </div>
   </div>
</section>
