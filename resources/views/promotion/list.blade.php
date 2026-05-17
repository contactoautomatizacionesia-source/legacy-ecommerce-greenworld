<div class="col-xl-12 mb-6">
   <p class="text-left">{!! $item->description !!}</p>
</div>
<div class="col-xl-12">
   <p class="text-center h4">{!! $item->title !!}</p>
   <p class="text-center">{{ strip_tags($item->description) }}</p>
   <p class="text-center">
      <a href="{{ $item->description }}" class="text-center">{!! $item->url_text !!}</a>
   </p>
</div>
<div class="shop-grid">
   <div class="row g-4 justify-content-start">
      <div class="rl-products-slider swiper mb-10 bg-blue">
         <div class="swiper-wrapper">
            @php
               $products = json_decode(Illuminate\Support\Facades\Http::post("{$api}get_products", ["products" => $item->products]));
            @endphp
            @foreach ($products as $row)
               @include('components.product-slider')
            @endforeach
         </div>
         <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-secondary fw-bold"></div>
         <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-secondary fw-bold"></div>
      </div>
   </div>
</div>