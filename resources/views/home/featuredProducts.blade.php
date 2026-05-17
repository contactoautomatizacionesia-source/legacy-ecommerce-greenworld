<section class="featured-products pb-20 position-relative overflow-hidden z-1 trending-products-area">
   <div class="container-fluid">
      <div class="row justify-content-center">
         <div class="col-xl-6">
            <div class="section-title text-center mb-4">
               <h3 class="mb-2">{{ trans($locale.'.Featured Brand Products') }}</h3>
            </div>
         </div>
      </div>
      <div class="rl-featured-products-slider swiper">
         <div class="swiper-wrapper">
            @foreach ($config_featured as $row)
               @include('components.product-slider-home')
            @endforeach
         </div>
         <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-gray"></div>
         <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-gray"></div>
      </div>
   </div>
</section>