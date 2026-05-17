<section class="gshop-category-section pt-3 position-relative z-1 overflow-hidden">
   <img src="assets/img/shapes/bg-shape.png" alt="bg shape" class="position-absolute bottom-0 start-0 w-100 z--1">
   <div class="container-fluid">
      <div class="gshop-category-box border-secondary rounded-3">
         <div class="text-center section-title">
            <h4 class="d-inline-block px-2 bg-white mb-4">{{ trans($locale.'.Our Top Category') }}</h4>
         </div>
         <div class="row justify-content-center g-4">
            @foreach ($categories as $category)
               @if ($category['id'] <= 40)
                  <div class="col-xxl-2 col-lg-3 col-md-4 col-sm-6">
                     <div class="gshop-animated-iconbox py-5 px-4 text-center border rounded-3 position-relative overflow-hidden">
                        <div class="animated-icon d-inline-flex align-items-center justify-content-center rounded-circle position-relative">
                           <img src="{{ env('APP_URL') }}/assets/img/category/{{ $category['name'] }}.png" alt="flower" class="img-fluid">
                        </div>
                        <a href="{{ route('shop_grid.index', ['category_id'=>$category['name']]) }}" class="text-dark fs-sm fw-bold d-block mt-3">
                           <!-- USA LA ESTRUCTURA EXISTENTE DE TRADUCCIÓN -->
                           @php
                              $translationKey = $locale . '.' . $category['name'];
                              $translated = __($translationKey);
                           @endphp

                           @if ($translated === $translationKey)
                              {{ $category['name'] }}
                           @else
                              {{ $translated }}
                           @endif
                           <!-- FIN DEL CÓDIGO MODIFICADO -->
                        </a>
                        <!-- <span class="total-count position-relative ps-3 fs-sm fw-medium doted-primary">
                           {{ $category['woo_id'] }}
                        </span> -->
                        <a href="{{ route('shop_grid.index', ['category_id'=>$category['name']]) }}" class="explore-btn position-absolute">
                           <i class="fa-solid fa-arrow-up"></i>
                        </a>
                     </div>
                  </div>
               @endif
            @endforeach
         </div>
      </div>
   </div>
</section>