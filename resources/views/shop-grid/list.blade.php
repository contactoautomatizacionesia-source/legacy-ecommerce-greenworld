<div class="shop-grid">
   @if ($level_cat === 3)
      @if ( $shopGridProducts !== null && $shopGridProducts->total > 0 )
         <div class="row g-4 justify-content-start">
            @foreach ( $shopGridProducts->data as $row )
               @include('components.product-list-shop-grid')
            @endforeach
         </div>
         <nav class="d-flex">
            <ul class="pagination mt-10 mb-10">
               @foreach( $shopGridProducts->links as $link )
                  <li class="page-item {{ ( is_null($link->url) ? 'disabled' : ($link->active ? 'active' : '') ) }}">
                     <a class="page-link btn-sm text-sm" href="{{ !is_null($link->url) ? route('shop_grid.index', [ 'category_id' => str($category_slug .'?'. explode('?', $link->url)[1]) ]) : 'javascript:void(0)' }}">{!! $link->label !!}</a>
                  </li>
               @endforeach
            </ul>
            <ul class="pagination mt-10 mb-10 ms-auto">
               <li class="page-item page-link rounded">
                  {{ trans($locale.'.total') }}: <span class="me-3"></span> 
                  {{ $shopGridProducts->total }} <span class="me-3"></span> 
                  {{ trans($locale.'.Products') }}.
               </li>
            </ul>
         </nav>
      @else
         <div class="row g-4 justify-content-center">
            <h6>
               <strong>{!! trans($locale.'.Records not found 1') !!}.</strong>
               <br><br>
               <small class="text-muted mb-6">{!! trans($locale.'.Records not found 2') !!}</small>
               <br><br>
               <strong>{!! trans($locale.'.Records not found 3') !!}</strong>
            </h6>
         </div>
      @endif
   @elseif($level_cat === 2)
      @if ( $shopGridProducts !== null && $shopGridProducts->total > 0 )
         <div class="row g-4 justify-content-start">
            @foreach ( $shopGridProducts->data as $row )
               @include('components.product-list-shop-grid-2')
            @endforeach
         </div>
         <nav class="d-flex">
            <ul class="pagination mt-10 mb-10">
               @foreach( $shopGridProducts->links as $link )
                  <li class="page-item {{ ( is_null($link->url) ? 'disabled' : ($link->active ? 'active' : '') ) }}">
                     <a class="page-link btn-sm text-sm" href="{{ !is_null($link->url) ? route('shop_grid.index', [ 'category_id' => str($category_slug .'?'. explode('?', $link->url)[1]) ]) : 'javascript:void(0)' }}">{!! $link->label !!}</a>
                  </li>
               @endforeach
            </ul>
            <ul class="pagination mt-10 mb-10 ms-auto">
               <li class="page-item page-link rounded">
                  {{ trans($locale.'.total') }}: <span class="me-3"></span> 
                  {{ $shopGridProducts->total }} <span class="me-3"></span> 
                  {{ trans($locale.'.Products') }}.
               </li>
            </ul>
         </nav>
      @else
         <div class="row g-4 justify-content-center">
            <h6>
               <strong>{!! trans($locale.'.Records not found 1') !!}.</strong>
               <br><br>
               <small class="text-muted mb-6">{!! trans($locale.'.Records not found 2') !!}</small>
               <br><br>
               <strong>{!! trans($locale.'.Records not found 3') !!}</strong>
            </h6>
         </div>
      @endif
   @else
      @if ( $categoriesGroup !== null && count($categoriesGroup) > 0 )
         @php
            $sinProductos = TRUE;
         @endphp
         @foreach ( $categoriesGroup as $ri )
            @php
               if ($level_cat === 0) {
                  $cat_id = $ri->cat1_id;
                  $products = is_array($shopGridProducts) ? array_filter($shopGridProducts, function($sgp) use ($cat_id){
                     return strval($sgp->cat1_id) == $cat_id;
                  }) : [];
               }
               if ($level_cat === 1) {
                  $cat_id = $ri->cat2_id;
                  $products = is_array($shopGridProducts) ? array_filter($shopGridProducts, function($sgp) use ($cat_id){
                     return strval($sgp->cat2_id) == $cat_id;
                  }) : [];
               }
               if ($level_cat === 2) {
                  $cat_id = $ri->cat_id;
                  $products = is_array($shopGridProducts) ? array_filter($shopGridProducts, function($sgp) use ($cat_id){
                     return strval($sgp->cat_id) == $cat_id;
                  }) : [];
               }
            @endphp
            @if ( $products !== null && count($products) > 0 )
               @php
                  $sinProductos = FALSE;
               @endphp
               <div class="row g-4 justify-content-start">
                  <div class="d-flex">
                     @if ($level_cat === 0)
                        <h5 class="text-success">
                           <a href="{{route('shop_grid.index', [ 'category_id' => $ri->cat1_slug ])}}">
                              <!-- TRADUCCIÓN PARA CAT1_NAME -->
                              @php
                                 $translationKey = $locale . '.' . $ri->cat1_name;
                                 $translated = __($translationKey);
                              @endphp

                              @if ($translated === $translationKey)
                                 {{ $ri->cat1_name }}
                              @else
                                 {{ $translated }}
                              @endif
                              <!-- FIN TRADUCCIÓN -->
                           </a>
                        </h5>
                        <a href="{{route('shop_grid.index', [ 'category_id' => $ri->cat1_slug ])}}" class="btn btn-primary-light btn-sm ms-auto fs-5 py-0 d-none d-sm-block">
                           {{trans($locale.'.explore more') }} 
                           <!-- TRADUCCIÓN PARA CAT1_NAME EN EL BOTÓN -->
                           @php
                              $translationKey = $locale . '.' . $ri->cat1_name;
                              $translated = __($translationKey);
                           @endphp

                           @if ($translated === $translationKey)
                              {{ $ri->cat1_name }}
                           @else
                              {{ $translated }}
                           @endif
                           <!-- FIN TRADUCCIÓN -->
                           <span class="ms-2 "><i class="fas fa-arrow-right"></i></span>
                        </a>
                     @endif
                     @if ($level_cat === 1)
                        <h5 class="text-success">
                           <a href="{{route('shop_grid.index', [ 'category_id' => $ri->cat2_slug ])}}">
                              <!-- TRADUCCIÓN PARA CAT2_NAME -->
                              @php
                                 $translationKey = $locale . '.' . $ri->cat2_name;
                                 $translated = __($translationKey);
                              @endphp

                              @if ($translated === $translationKey)
                                 {{ $ri->cat2_name }}
                              @else
                                 {{ $translated }}
                              @endif
                              <!-- FIN TRADUCCIÓN -->
                           </a>
                        </h5>
                        <a href="{{route('shop_grid.index', [ 'category_id' => $ri->cat2_slug ])}}" class="btn btn-primary-light btn-sm ms-auto fs-5 py-0 d-none d-sm-block">
                           {{trans($locale.'.explore more') }} 
                           <!-- TRADUCCIÓN PARA CAT2_NAME EN EL BOTÓN -->
                           @php
                              $translationKey = $locale . '.' . $ri->cat2_name;
                              $translated = __($translationKey);
                           @endphp

                           @if ($translated === $translationKey)
                              {{ $ri->cat2_name }}
                           @else
                              {{ $translated }}
                           @endif
                           <!-- FIN TRADUCCIÓN -->
                           <span class="ms-2"><i class="fas fa-arrow-right"></i></span>
                        </a>
                     @endif
                  </div>
                  @if(count($products) < 3)
                     @foreach ($products as $row)
                        <div class="col-sm-3">
                           @include('components.product-slider')
                        </div>
                     @endforeach
                  @else
                     <div class="rl-products-slider swiper mb-10 bg-blue">
                        <div class="swiper-wrapper">
                           @foreach ($products as $row)
                              @include('components.product-slider')
                           @endforeach
                        </div>
                        <div class="rl-slider-btn slider-btn-prev swiper-button-prev bg-transparent text-secondary fw-bold"></div>
                        <div class="rl-slider-btn slider-btn-next swiper-button-next bg-transparent text-secondary fw-bold"></div>
                     </div>
                  @endif
               </div>
            @endif
         @endforeach
         @if ($sinProductos)
            <div class="row g-4 justify-content-center">
               <h6>
                  <strong>{!! trans($locale.'.Records not found 1') !!}.</strong>
                  <br><br>
                  <small class="text-muted mb-6">{!! trans($locale.'.Records not found 2') !!}</small>
                  <br><br>
                  <strong>{!! trans($locale.'.Records not found 3') !!}</strong>
               </h6>
            </div>
         @endif
      @endif
   @endif
</div>